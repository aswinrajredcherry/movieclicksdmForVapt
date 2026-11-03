<?php
include("../includes/config.php");
include("../includes/MysqliDb.php");
include("../includes/functions.php");
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
	//die("cheating");
}
$action = $_REQUEST['action'];
switch ($action):
	case "moveMaster":
		//ini_set("display_errors",1);
		$movobj = new MysqliDb(HOST, USER, PWD, DB);
		$mmId = $_POST["mmId"];
		$mvids = $_POST['mvid'];
		$versions = $_POST["chkVer"];
		$txtMovName = addslashes($_POST["txtMovName"]);
		$txtMovDate = date("Y-m-d", strtotime($_POST["txtMovDate"]));
		$posar = $_FILES["poster"];
		$sqlarray = array("mm_title" => $txtMovName, "mm_date" => $txtMovDate);

		if ($mmId) {
			$movobj->where("mm_id", $mmId);
			$movobj->update("mv_moviemaster", $sqlarray);
			$movobj->where("mm_id", $mmId);
			$mvidar = $movobj->getValue("mv_moviemaster", "mv_id", null);
			$movobj->where("mv_id", $mvidar, "IN");
			$movobj->update("mv_movie", array("mv_status" => 9));
		} else {
			$movobj->insert("mv_moviemaster", $sqlarray);
			$mmId = $movobj->getInsertId();
		}
		$insqry = "INSERT INTO mv_movie (mv_id,mm_id,mv_title,mv_date,mv_lang,mv_3d,mv_status) VALUES ";
		foreach ($mvids as $id => $itm) {
			$curmvid = $itm ?: "NULL";
			if ($versions[$id]) {
				$curver = explode("|", $versions[$id]);
				$mvqry[] = "($curmvid,$mmId,'$txtMovName','$txtMovDate','$curver[0]','$curver[1]',0)";
			}
		}
		$mvsql = $insqry . implode(",", $mvqry) . " ON DUPLICATE KEY UPDATE mv_title=VALUES(mv_title),mv_date=VALUES(mv_date),mv_status=VALUES(mv_status)";
		$movobj->rawQuery($mvsql);
		if ($posar["tmp_name"]) {
			move_uploaded_file($posar["tmp_name"], "../uploads/mov$mmId.jpg");
		}
		echo json_encode(array("status" => "done"));

		break;
	case "movManage":
		$movobj = new MysqliDb(HOST, USER, PWD, DB);
		$mmId = $_POST["mmId"];
		$txtMovName = $_POST["txtMovName"];
		$tag = $_POST["txtMovTag"];
		$trail = $_POST["txtMvTrail"];
		$posname = $_POST["postername"];
		$bname = $_POST["bannername"];
		$txtMovDir = $_POST["txtMovDir"];
		$txtMovProd = $_POST["txtMovProd"];
		$txtMovDate = date("Y-m-d", strtotime($_POST["txtMovDate"]));
		$selDist = $_POST["selDist"] ? $_POST["selDist"] : 0;
		$txtMovCert = $_POST["txtMovCert"];
		$txtMovStar = $_POST["txtMovStar"];
		$chk3D = $_POST["chk3D"];
		$txtMovDesc = $_POST["txtMovDesc"];
		$txtMovDur = 0;//$_POST["txtMovDur"];
		$lang = $_POST["selMvLang"];
		$posar = $_FILES["poster"];

		$sqlarray = array("mv_title" => $txtMovName, "mv_tag" => $tag, "mv_dir" => $txtMovDir, "mv_dur" => $txtMovDur, "mv_date" => $txtMovDate, "mv_prod" => $txtMovProd, "dist_id" => $selDist, "mv_desc" => $txtMovDesc, "mv_cast" => $txtMovStar, "mv_lang" => $lang, "mv_certificate" => $txtMovCert, "mv_3d" => $chk3D, "mv_trailer" => $trail, "mv_banner" => $banfile, "mv_poster" => $posfile, "mv_status" => 0);


		if ($mmId) {
			$movobj->where("mv_id", $mmId);
			$movobj->update("mv_movie", $sqlarray);
		} else {
			$movobj->insert("mv_movie", $sqlarray);
			$mmId = $movobj->getInsertId();

		}

		echo json_encode(array("status" => "done"));

		break;

	case "mapMovie":
		$mapobj = new MysqliDb(HOST, USER, PWD, DB);
		$mvid = $_POST["selMovie"];
		$distid = $_POST["selDist"];
		$data = array("mm_id" => $mvid, "dist_id" => $distid, "updated_at" => $mapobj->now());
		$updateColumns = array("updated_at");
		$mapobj->onDuplicate($updateColumns, "md_id");
		$id = $mapobj->insert('mv_mmdistributor', $data);
		$mapobj->where("mm_id", $mvid);
		$mvidar = $mapobj->getValue("mv_movie", "mv_id", null);
		foreach ($mvidar as $mv) {
			$mvqry[] = array("mv_id" => $mv, "dist_id" => $distid, "updated_at" => $mapobj->now());
		}
		$updateColumns = array("updated_at");
		$mapobj->onDuplicate($updateColumns, "md_id");
		$id = $mapobj->insertMulti('mv_mvdistributor', $mvqry);
		echo json_encode(array("status" => "done", "qry" => $mapobj->getLastQuery()));
		break;
	case "updateCharge":
		$chrgname = $_POST["txtChrgName"];
		$chrges = $_POST["txtChrg"];
		$curid = $_POST["tpmid"] ? $_POST['tpmid'] : "null";
		$chobj = new MysqliDb(HOST, USER, PWD, DB);
		$mstsql = "INSERT INTO mv_ticpricemaster (tpm_id,tpm_title,tpm_date) VALUES ($curid,'$chrgname','" . date("Y-m-d H:i:s") . "')ON DUPLICATE KEY UPDATE tpm_title=VALUES(tpm_title),tpm_date=VALUES(tpm_date)";
		$chobj->rawQuery($mstsql);
		$tpmid = $_POST["tpmid"] ? $_POST['tpmid'] : $chobj->getInsertId();
		$qry = array();
		foreach ($chrges as $index => $chg) {
			$key = explode("|", $index);
			$qry[] = "($tpmid,'$key[0]','$key[1]','$key[2]','" . ($key[3] ? $key[3] : 0) . "','$chg')";
		}
		$sql = "INSERT INTO mv_ticketprice (tpm_id,sc_id,cl_id,tp_type,tp_tax,tp_price) VALUES " . implode(",", $qry) . " ON DUPLICATE KEY UPDATE tp_price=VALUES(tp_price)";
		$chobj->rawQuery($sql);
		if ($chobj->getLastError()) {
			$out["status"] = "error";
		} else {
			$out["status"] = "done";
		}
		echo json_encode($out);
		break;
	case "copyTheatre":
		//ini_set("display_errors",1);
		$out["status"] = "error";
		$thobj = new MysqliDb(HOST, USER, PWD, DB);
		$vrobj = new MysqliDb(HOST, USER, PWD, DB);
		$dist = $_POST["dist"];
		$mvid = $_POST["mvid"];
		$theatres = json_decode($_POST["thlist"], true);
		$thobj->where("mm_id", $mvid);
		$thobj->where("dist_id", $dist);
		$vrobj->where("dist_id", $dist);
		$vrobj->where("mm_id", $mvid);
		if ($theatres) {
			$thobj->where("th_id", $theatres, "NOT IN");
			$vrobj->where("th_id", $theatres, "NOT IN");
		}
		$thobj->delete("mv_mmtheatre");
		$vrobj->delete("mv_mvtheatre");
		//echo $thobj->getLastQuery();
		if ($theatres) {
			foreach ($theatres as $key => $th) {
				$qry[] = "($mvid,$th,$dist,NOW())";
			}
			$sql = "INSERT INTO mv_mmtheatre (mm_id,th_id,dist_id,mt_time) VALUES " . implode(",", $qry) . "ON DUPLICATE KEY UPDATE mt_time=VALUES(mt_time)";
			$thobj->rawQuery($sql);
		}
		if ($thobj->getLastError()) {
			$out["status"] = "error";
		} else {
			$out["status"] = "done";
		}
		echo json_encode($out);
		break;
	case "mapVersion":
		//echo json_encode($_POST);
		$mmid = $_POST["mmId"];
		$dist = $_POST["distId"];
		$vrmvth = $_POST["curth"] ? explode(",", $_POST["curth"]) : null;
		$delids = $_POST["delIds"];
		$thobj = new MysqliDb(HOST, USER, PWD, DB);
		foreach ($vrmvth as $key => $mvth) {
			$mt = explode("|", $mvth);
			$qry[] = "($mmid,$mt[0],$mt[1],$dist,NOW())";
			$thdel[$mt[0]][] = $mt[1];
		}

		if ($delids) {
			$thobj->where("mt_id", $delids, "IN");
			$thobj->delete("mv_mvtheatre");
		}
		if ($qry) {
			$sql = "INSERT INTO mv_mvtheatre (mm_id,th_id,mv_id,dist_id,mt_time) VALUES " . implode(",", $qry) . "ON DUPLICATE KEY UPDATE mt_time=VALUES(mt_time),mm_id=VALUES(mm_id)";
			$thobj->rawQuery($sql);
		}
		//$out["qry"]=$sql;	

		if ($thobj->getLastError()) {
			$out["status"] = "error";
		} else {
			$out["status"] = "done";
		}
		echo json_encode($out);
		break;
	case "activateRp":
		$rpid = $_POST["rpid"];
		$thobj = new MysqliDb(HOST, USER, PWD, DB);
		$thobj->where("rp_id", $rpid);
		$single = $thobj->getOne("mv_release_plan", "mm_id,dist_id");
		$thobj->where("mm_id", $single["mm_id"]);
		$thobj->where("dist_id", $single["dist_id"]);
		$thobj->delete("mv_mvtheatre");
		$sql = "INSERT INTO mv_mvtheatre (mv_id, th_id,dist_id,mm_id,mt_time)SELECT mv_id, th_id,dist_id,mm_id,'" . date("Y-m-d H:i:s") . "' FROM mv_release_plan_detail WHERE rp_id=$rpid";
		$thobj->rawQuery($sql);
		$thobj->where("mm_id", $single["mm_id"]);
		$thobj->where("rp_id", $rpid, "!=");
		$thobj->where("dist_id", $single["dist_id"]);
		$thobj->where("rp_status", 9, "!=");
		$thobj->update("mv_release_plan", ["rp_status" => 0]);
		$thobj->where("rp_id", $rpid);
		$thobj->update("mv_release_plan", ["rp_status" => 1]);
		echo json_encode(["status" => "done"]);
		break;
	case "releasePlan":
		//echo json_encode($_POST);
		$rpid = $_POST["rpid"];
		$rpname = $_POST["rpname"];
		$mmid = $_POST["mmId"];
		$dist = $_POST["distId"];
		$vrmvth = $_POST["curth"] ? explode(",", $_POST["curth"]) : null;
		$delids = $_POST["delIds"];
		$thobj = new MysqliDb(HOST, USER, PWD, DB);

		$msql = array("mm_id" => $mmid, "dist_id" => $dist, "rp_name" => $rpname, "rp_date" => date("Y-m-d H:i:s"));
		if ($rpid) {
			$thobj->where("rp_id", $rpid);
			$thobj->update("mv_release_plan", $msql);
			if ($delids) {
				$thobj->where("rpd_id", $delids, "IN");
				$thobj->delete("mv_release_plan_detail");
			}

		} else {
			$rpid = $thobj->insert("mv_release_plan", $msql);
		}
		$thobj->where("rp_id", $rpid);
		$checkactive = $thobj->getValue("mv_release_plan", "rp_status");
		//echo $thobj->getLastQuery();
		foreach ($vrmvth as $key => $mvth) {
			$mt = explode("|", $mvth);
			$qry[] = "($rpid,$mmid,$mt[0],$mt[1],$dist)";
			$thdel[$mt[0]][] = $mt[1];
		}
		if ($qry) {
			$sql = "INSERT INTO mv_release_plan_detail (rp_id,mm_id,th_id,mv_id,dist_id) VALUES " . implode(",", $qry) . "ON DUPLICATE KEY UPDATE mm_id=VALUES(mm_id)";
			$thobj->rawQuery($sql);
		}
		if ($checkactive == 1) {
			if ($delids) {
				$thobj->where("mt_id", $delids, "IN");
				$thobj->delete("mv_mvtheatre");
			}
			//echo $checkactive;exit;
			$sql = "INSERT INTO mv_mvtheatre (mm_id,th_id,mv_id,dist_id,mt_time) SELECT mm_id, th_id,mv_id,dist_id,'" . date("Y-m-d H:i:s") . "' FROM mv_release_plan_detail rpd WHERE rp_id=$rpid ON DUPLICATE KEY UPDATE mt_time='" . date("Y-m-d H:i:s") . "'";
			//$out["qry"]=$sql;	
			$thobj->rawQuery($sql);
			//echo $sql;
		}
		//$out["qry"]=$sql;	

		if ($thobj->getLastError()) {
			$out["status"] = "error";
		} else {
			$out["status"] = "done";
		}
		echo json_encode($out);
		break;
	case "userTheatre":
		$out["status"] = "error";
		$thobj = new MysqliDb(HOST, USER, PWD, DB);
		$dist = $_POST["dist"];
		$uid = $_POST["user"];
		$theatres = json_decode($_POST["thlist"], true);
		$thobj->where("u_id", $uid);
		if ($theatres) {
			$thobj->where("th_id", $theatres, "NOT IN");
		}
		$thobj->delete("mv_usertheatre");
		//echo $thobj->getLastQuery();
		if ($theatres) {
			foreach ($theatres as $key => $th) {
				$qry[] = "($uid,$th,NOW())";
			}
			$sql = "INSERT INTO mv_usertheatre (u_id,th_id,ut_time) VALUES " . implode(",", $qry) . "ON DUPLICATE KEY UPDATE ut_time=VALUES(ut_time)";
			$thobj->rawQuery($sql);
		}
		if ($thobj->getLastError()) {
			$out["status"] = "error";
		} else {
			$out["status"] = "done";
		}
		echo json_encode($out);
		break;
	case "manageShow":
		//ini_set("display_errors", 1);
		$out["status"] = "error";
		$screen = $_POST["selScreen"];
		$fdt = strtotime($_POST["txtFdate"]);
		$tdt = strtotime($_POST["txtTdate"]);
		$thid = $_POST["thid"];
		$stimearr = $_POST["txtStime"];
		$ratear = $_POST["selRt"];
		$mvar = $_POST["selMov"];
		$durar = $_POST["mvDur"];
		foreach ($stimearr as $stm) {
			$stmsp[] = strtotime($stm);
		}
		asort($stmsp);
		$chkobj = new MysqliDb(HOST, USER, PWD, DB);

		$sql = "INSERT INTO mv_show (sh_id,sc_id,mv_id,sh_date,sh_ftime,sh_ttime,th_id,tpm_id,sh_online) VALUES";
		while ($fdt <= $tdt) {
			$nowend = 0;
			foreach ($stmsp as $index => $stm) {
				$stime = $stimearr[$index];
				$nextstart = strtotime(date("Y-m-d", $fdt) . " " . $stime);
				if ($nextstart <= $nowend) {
					$current++;
					$out["errrr"][] = date("Y-m-d", $fdt) . " " . $stime . "<=" . date("Y-m-d", $fdt) . " $stime + " . $durar[$index] . " Minutes";

				}
				$curid = "NULL";
				$nowend = strtotime(date("Y-m-d", $fdt) . " $stime + " . $durar[$index] . " Minutes");
				$fdtime = date("Y-m-d H:i:s", strtotime(date("Y-m-d", $fdt) . $stime));
				$edtime = $fdtime;
				$chkdtsql[] = "(sh_ftime <='$fdtime' AND  sh_ttime >='$fdtime' OR sh_ftime <='$edtime' AND  sh_ttime >='$edtime') ";
				$sqlarr[] = "(NULL,'$screen','$mvar[$index]','" . date("Y-m-d", $fdt) . "','$fdtime','$edtime','$thid',$ratear[$index],'1')";
			}
			$fdt = strtotime("+1 day", $fdt);

		}
		if ($current > 0) {
			$out["status"] = "bad";
			$out["count"] = $current;
		} else {

			$chksql = "SELECT COUNT(mv_id) AS cnt  FROM mv_show WHERE sc_id= $screen AND (" . implode(" OR ", $chkdtsql) . ") AND sh_status<> 9 ";
			// print_r($chkdtsql);exit;
			$chkresult = $chkobj->rawQuery($chksql);

			if ($chkresult[0]["cnt"] > 0):
				$out["status"] = "exist";
			else:
				$finalsql = $sql . implode(",", $sqlarr) . " ON DUPLICATE KEY UPDATE sh_ftime=VALUES(sh_ftime),sh_ttime=VALUES(sh_ttime),mv_id=VALUES(mv_id),sc_id=VALUES(sc_id),tpm_id=VALUES(tpm_id)";
				$srvqry = "";

				//echo $finalsql;

				$chkobj->rawQuery($finalsql);
				if (!$chkobj->getLastError()) {
					$out["status"] = "done";
				}

			endif;
		}
		$out["err"] = $chkobj->getLastError();
		echo json_encode($out);
		break;
	case "getExt":
		$exdt = date("Y-m-d", strtotime($_POST["exDt"]));
		$scr = $_POST["selExScreen"];
		$extobj = new MysqliDb(HOST, USER, PWD, DB);
		$extobj->where("sh.sh_date", $exdt);
		$extobj->where("sh.sc_id", $scr);
		$extobj->where("sh.sh_status", 9, "!=");
		echo $extobj->jsonBuilder()->get("mv_show sh", null, "sh.sc_id,sh.tpm_id,sh.mv_id,DATE_FORMAT(sh.sh_ftime,'%h:%i %p') AS ftime,TIMESTAMPDIFF(MINUTE, sh.sh_ftime, sh.sh_ttime) AS len,DATE_FORMAT(sh.sh_ttime,'%h:%i %p') AS etime");
		break;
	case "emptyShow":
		$showid = $_POST["showid"];
		$shobj = new MysqliDb(HOST, USER, PWD, DB);
		$srvResp = curlInit(RHOST . "ajax/curl-ajax.php", $_POST);
		//print_r($srvResp);
		$jsnsrv = json_decode($srvResp);
		if ($jsnsrv->status == "done") {
			$shobj->where("sh_id", $showid);
			$shobj->update("mv_show", array("sh_ttime" => "0000-00-00 00:00:00", "sh_online" => 1));
			$out["status"] = "done";
			$out["qruy"] = $shobj->getLastQuery();
		} else {
			$out["status"] = "offline";
		}

		echo json_encode($out);
		break;
	case "editShow":
		$edShid = $_POST["edShid"];
		$shdt = $_POST["txtEdSdate"];
		$shtm = $_POST["txtEdStime"];
		$shscr = $_POST["selEdScreen"];
		$shmv = $_POST["selEdMv"];
		$shdur = $_POST["mvDur"];
		$shrt = $_POST["selEdrt"];
		$thid = $_POST["thid"];
		$fdtime = date("Y-m-d H:i:s", strtotime($shdt . $shtm));
		$edtime = date("Y-m-d H:i:s", strtotime($shdt . $shtm . " + $shdur Minutes"));
		$shobj = new MysqliDb(HOST, USER, PWD, DB);
		$shobj->where("sh_id", $edShid, "!=");
		$shobj->where("sc_id", $shscr);
		$shobj->where("(sh_ftime <=? AND  sh_ttime >=? OR sh_ftime <=? AND  sh_ttime >=?)", array($fdtime, $fdtime, $edtime, $edtime));
		$exist = $shobj->getValue("mv_show", "COUNT(mv_id)");
		if ($exist):
			$out["status"] = "exist";
		else:

			$shobj->where("sh_id", $edShid);
			$shobj->update("mv_show", array("mv_id" => $shmv, "sc_id" => $shscr, "tpm_id" => $shrt, "sh_date" => date("Y-m-d", strtotime($shdt)), "sh_ftime" => $fdtime, "sh_ttime" => $edtime));
			$out["status"] = "done";

		endif;
		echo json_encode($out);
		break;
	case "distribute":
		//ini_set("display_errors",1);
		$distobj = new MysqliDb(HOST, USER, PWD, DB);

		$distid = $_POST["distId"];
		$txtDistname = $_POST["txtDistname"];
		$txtCperson = $_POST["txtCperson"];
		$txtDistphone = $_POST["txtDistphone"];
		$txtDistEmail = $_POST["txtDistEmail"];
		$txtDistAdd = $_POST["txtDistAdd"];
		$txtDistDesc = $_POST["txtDistDesc"];
		$txtDistpan = $_POST["txtDistpan"];
		$txtDistgst = $_POST["txtDistgst"];


		$sqlarray = array("dist_name" => $txtDistname, "dist_person" => $txtCperson, "dist_email" => $txtDistEmail, "dist_contact" => $txtDistphone, "dist_pan" => $txtDistpan, "dist_gst" => $txtDistgst, "dist_addresss" => $txtDistAdd, "dist_desc" => $txtDistDesc, "dist_status" => 0);
		if ($distid) {
			$distobj->where("dist_id", $distid);
			$distobj->update("mv_distributor", $sqlarray);
		} else {
			$distobj->insert("mv_distributor", $sqlarray);
		}
		$out["status"] = "done";

		echo json_encode($out);
		break;

	case "delshows":
		$delid = $_POST["delid"];

		$delobj = new MysqliDb(HOST, USER, PWD, DB);
		/******CODE SHOULD COME TO CHECK IS THERE ANY BOOKING DONE FOR THIS SHOW *********************/
		$delobj->where("sh_id", explode(",", $delid), "IN");
		$booked = $delobj->getValue("mv_ticket_detail", "COUNT(tm_id)");

		if (!$booked) {
			$srvResp = curlInit(RHOST . "ajax/curl-ajax.php", $_POST);
			$jsnsrv = json_decode($srvResp);
			//echo $jsnsrv->status;
			if ($jsnsrv->status == "done") {
				if ($delid) {
					$delobj->where("sh_id", explode(",", $delid), "IN");
					$delobj->delete("mv_show");
					$out["status"] = "done";
				}
			} else {
				$out["status"] = "offline";
			}
		} else {
			$out["error"] = "Error!! Tickets booked for this show. Cancel the tickets first";

		}
		echo json_encode($out);
		break;
	/*USER PERMISSION*/
	case 'accPrmsn':
		$etype = $_POST['etype'];
		$prntarr = $_POST['chkPrnt'];
		$sbmnuarr = $_POST['chkchld'];
		$delids = $_POST['delids'];
		//print_r($prntarr);
		$out["status"] = "done";
		$mastr = array();
		foreach ($prntarr as $mindex => $menu) {
			if ($menu == "NULL") {
				$mastr[] = array($mindex, NULL, $etype);
			}

			foreach ($sbmnuarr[$mindex] as $sbindex => $sub) {
				if ($sub == "NULL") {
					$mastr[] = array($mindex, $sbindex, $etype);

				}
			}
		}
		$menuobj = new MysqliDb(HOST, USER, PWD, DB);
		$ids = $menuobj->insertMulti("mv_upermit", $mastr, array("mm_id", "md_id", "u_type"));
		//echo $menuobj->getLastQuery();

		if ($delids[0]) {
			$menuobj->where("up_id", $delids, "IN");
			$menuobj->delete("mv_upermit");
		}
		if ($menuobj->getLastError()) {
			$out["status"] = "error";
			$out["err"] = $menuobj->getLastError();
		}
		echo json_encode($out);
		break;
	case "autocomplete":
		$autoobj = new MysqliDb(HOST, USER, PWD, DB);
		$qr = $_REQUEST["query"];
		$autoobj->where("ph_phone", "%$qr%", "LIKE");
		$autores = $autoobj->get("mv_phone", null, "ph_phone AS value,CONCAT(ph_id,'||',ph_name,'||',ph_email,'||',ph_addr) AS data");

		$data['suggestions'] = $autores;
		echo json_encode($data);
		break;
	/*CREATE/UPDATE USER TYPE*/
	case 'userType':
		//print_r($_POST);exit;
		$utid = $_POST["utId"];
		$uname = $_POST["txtUser"];
		$usrobj = new MysqliDb(HOST, USER, PWD, DB);
		$updtarr = array("ut_name" => $uname);
		if ($utid) {
			$usrobj->where("ut_id", $utid);
			$usrobj->update("mv_utype", $updtarr);
		} else {
			$usrobj->insert("mv_utype", $updtarr);
		}
		if ($usrobj->getLastError()) {
			$out["status"] = "error";
		} else {
			$out["status"] = "done";
		}
		echo json_encode($out);

		break;
	/*CREATE/UPDATE USER TYPE ENDS*/

	case 'employee':
		//print_r($_POST);exit;
		$uid = $_POST["uId"];
		$name = $_POST["txtEmpnm"];
		$usrtyp = $_POST["selType"];
		$phone = $_POST["txtMobile"];
		$email = $_POST["txtEmail"];
		$addr = $_POST["txtAddr"];
		$dist = $_POST['selDist'];
		$empobj = new MysqliDb(HOST, USER, PWD, DB);
		$emparr = array("u_name" => $name, "u_type" => $usrtyp, "u_email" => $email, "u_phone" => $phone, "u_address" => $addr, "dist_id" => $dist);
		if ($uid) {
			$empobj->where("u_id", $uid);
			$empobj->update("mv_user", $emparr);
		} else {
			$emparr["u_pwd"] = md5("123456");
			$empobj->insert("mv_user", $emparr);
		}
		$out["status"] = "done";
		if ($empobj->getLastError()) {
			$out["status"] = "error";
		}
		//echo $empobj->getLastError();
//print_r($out);exit;
		echo json_encode($out);
		break;
	/*CREATE/UPDATE employee ENDS*/
	case "opClOnline":
		$srvResp = curlInit(RHOST . "ajax/curl-ajax.php", $_POST);
		$jsnsrv = json_decode($srvResp);

		if ($jsnsrv->status == "done") {
			$showobj = new MysqliDb(HOST, USER, PWD, DB);
			$showid = $_POST["showid"];
			$online = $_POST["online"] ? $_POST["online"] : 0;
			$showobj->where("sh_id", $showid);
			$showobj->update("mv_show", array("sh_online" => $online));
			//echo $showobj->getLastQuery();
			$out["status"] = "done";
		} else {
			$out["status"] = "offline";
		}
		echo json_encode($out);
		break;
	case "getuserPayAmt":
		$colobj = new MysqliDb(HOST, USER, PWD, DB);
		$colobj->where("lg.u_id", $_SESSION["LOGGED"]);
		$colobj->where("cl.col_paymode", "0");
		$colobj->join("tbl_login lg", "lg.log_id=cl.log_id");
		$amt = $colobj->getValue("tbl_collection cl", "SUM(col_amount-col_refund)");
		echo number_format($amt);
		break;
	/*GET INDIVIDUAL REPORT*/
	case 'getIndrpt':
		//ini_set('display_errors',1);
		$fdt = trim($_REQUEST["fromdt"], "+");
		$frmdt = date("Y-m-d", strtotime($fdt));
		$tdt = trim($_REQUEST["todt"], "+");
		$todt = date("Y-m-d", strtotime($tdt));
		$uid = $_REQUEST["uid"] ? $_REQUEST["uid"] : "";
		$usr = $uid != "" ? "AND mu.u_id=" . $uid : "";
		$repobj = new MysqliDb(HOST, USER, PWD, DB);
		$indrpt = "SELECT DATE_FORMAT(lg.login_time,'%d-%m-%Y') AS dtxt,SUM(IF(col.col_paymode=0 AND col.col_type=0,col.col_amount,0)) AS tktcshamt,SUM(IF(col.col_paymode=1 AND col.col_type=0,col.col_amount,0)) AS tktcrdamt,SUM(IF(col.col_paymode=0 AND col.col_type=1,col.col_amount,0)) AS ctcshamt,SUM(IF(col.col_paymode=1 AND col.col_type=1,col.col_amount,0)) AS ctcrdamt,SUM(IF(col.col_type=0,col.col_refund,0)) AS tktrefnd,SUM(IF(col.col_type=1,col.col_refund,0)) AS ctrefnd, mu.u_name as uname,mu.u_id as usr FROM tbl_login lg JOIN mv_user mu on mu.u_id=lg.u_id INNER JOIN tbl_collection_paid col on col.log_id=lg.log_id  WHERE col.col_status=1 $usr AND (lg.login_time >= '$frmdt 00:00:00' AND login_time <='$todt 23:59:59') GROUP BY dtxt,mu.u_id ORDER BY lg.login_time DESC";
		$indarr = $repobj->rawQuery($indrpt);
		$json_data = array("data" => $indarr);
		//echo $repobj->getLastQuery();
		echo json_encode($json_data);
		break;
	/*GET INDIVIDUAL REPORT ENDS*/
	/*GET TOP TEN MOVIES*/
	case 'topTen':
		$chartobj = new MysqliDb(HOST, USER, PWD, DB);
		if ($_COOKIE["movieid"]) {
			$chartobj->where("mm_id", $_COOKIE["movieid"]);
			$mvidar = $chartobj->getValue("mv_movie", "mv_id", null);
			$chartobj->where("tm.mv_id", $mvidar, "IN");
		}
		if ($_SESSION['UTYPE'] != 8) {
			$chartobj->join("mv_usertheatre ut", "ut.th_id=tm.th_id AND ut.u_id='$_SESSION[LOGGED]'");
		}
		$chartobj->orderBy("cnt", "DESC");
		$chartobj->groupBy("th.th_id");
		$chartobj->join("mv_show sh", "sh.sh_id=tm.sh_id");
		$chartobj->join("mv_theatre th", "th.th_id=tm.th_id");
		$res = $chartobj->JsonBuilder()->get("mv_ticket tm", 25, "th.th_sname as mv,SUM(td_cnt) AS cnt");
		//echo $chartobj->getLastQuery();exit;
		echo $res;
		break;
	/*GET TOP TEN MOVIES ENDS*/
	/*GET TOP TEN MOVIES*/
	case 'topTenGrs':
		$chartobj = new MysqliDb(HOST, USER, PWD, DB);

		if ($_COOKIE["movieid"]) {
			$chartobj->where("mm_id", $_COOKIE["movieid"]);
			$mvidar = $chartobj->getValue("mv_movie", "mv_id", null);
			$chartobj->where("tm.mv_id", $mvidar, "IN");
		}
		if ($_SESSION['UTYPE'] != 8) {
			$chartobj->join("mv_usertheatre ut", "ut.th_id=tm.th_id AND ut.u_id='$_SESSION[LOGGED]'");
		}
		$chartobj->orderBy("grs", "DESC");
		$chartobj->groupBy("th.th_id");
		$chartobj->join("mv_show sh", "sh.sh_id=tm.sh_id");
		$chartobj->join("mv_theatre th", "th.th_id=tm.th_id");
		$res = $chartobj->JsonBuilder()->get("mv_ticket tm", 25, "th.th_sname as mv,ROUND(SUM(td_cnt*td_total)) AS grs");
		// echo $chartobj->getLastQuery();exit;
		echo $res;
		break;
	/*GET TOP TEN MOVIES ENDS*/
	/*SCREEN SALE REPORT*/
	case 'screensale':
		$chartobj = new MysqliDb(HOST, USER, PWD, DB);
		if ($_COOKIE["movieid"]) {
			$chartobj->where("mm_id", $_COOKIE["movieid"]);
			$mvidar = $chartobj->getValue("mv_movie", "mv_id", null);
			$chartobj->where("tm.mv_id", $mvidar, "IN");
		}
		$chartobj->where("(sh_date > ? AND sh_date < ?)", array(date('Y-m-d', strtotime('-7 days')), date('Y-m-d')));

		$chartobj->groupBy("sh_date");
		$chartobj->join("mv_show sh", "sh.sh_id=tm.sh_id");
		$res = $chartobj->JsonBuilder()->get("mv_ticket tm", null, "DATE_FORMAT(sh.sh_date,'%d  %M,%Y') AS sh_date,SUM(IF(sh.sc_id=1,td_cnt,0)) AS scrn1,SUM(IF(sh.sc_id=2,td_cnt,0)) AS scrn2");
		//echo $chartobj->getLastQuery();exit;
		echo $res;
		break;
	/*SCREEN SALE REPORT ENDS*/
	/*GET SALES CHART*/


	case 'manbookChart':
		//ini_set("display_errors",1);
		$chartobj = new MysqliDb(HOST, USER, PWD, DB);
		//$chartobj->where("td_time",$past." 00:00:00",">=");
		if ($_COOKIE["movieid"]) {
			$chartobj->where("mm_id", $_COOKIE["movieid"]);
			$mvidar = $chartobj->getValue("mv_movie", "mv_id", null);
			$chartobj->where("tm.mv_id", $mvidar, "IN");
		}
		if ($_SESSION["DIST"]) {
			$chartobj->where("tm.dist_id", $_SESSION["DIST"]);
		}

		$chartobj->groupBy("sh_date");
		$res = $chartobj->get("mv_ticket_sale tm", null, "SUM(td_cnt) as cnt,ROUND(SUM(td_gross),2) as gross,DATE_FORMAT(tm.td_showtime,'%d  %M,%Y') as mnth,DATE_FORMAT(tm.td_showtime,'%d  %M,%Y') as sh_date");
		//echo $chartobj->getLastQuery();
		echo json_encode($res);
		break;

	case 'mantopTen':
		$chartobj = new MysqliDb(HOST, USER, PWD, DB);
		if ($_COOKIE["movieid"]) {
			$chartobj->where("mm_id", $_COOKIE["movieid"]);
			$mvidar = $chartobj->getValue("mv_movie", "mv_id", null);
			$chartobj->where("tm.mv_id", $mvidar, "IN");
		}
		if ($_SESSION["DIST"]) {
			$chartobj->where("tm.dist_id", $_SESSION["DIST"]);
		}

		$chartobj->orderBy("cnt", "DESC");
		$chartobj->groupBy("mv");
		$chartobj->join("mv_theatre th", "th.th_id=tm.th_id");
		$res = $chartobj->JsonBuilder()->get("mv_ticket_sale tm", 10, "th.th_sname as mv,SUM(td_gross) AS cnt");
		//echo $chartobj->getLastQuery();exit;
		echo $res;
		break;
	/*GET SALES CHART ENDS*/

	/*GET STOCK DETAILS IN STORE*/

	/*GET STOCK DETAILS IN STORE ENDS*/
	case "changePwd":
		$empIdPwd = $_POST["empIdPwd"];
		$pwd = md5($_POST["txtEmpPwd"]);
		$empobj = new MysqliDb(HOST, USER, PWD, DB);
		$empobj->where("u_id", $empIdPwd);
		$empobj->update("mv_user", array("u_pwd" => $pwd));
		echo json_encode(array("status" => "done"));
		break;
	case "mthRev":
		$sdt = $_POST["sdt"];
		$edt = $_POST["edt"];
		$dcobj = new MysqliDb(HOST, USER, PWD, DB);
		$collrptarr = "SELECT mv.mv_title,DATE_FORMAT(sh.sh_date,'%d,%b %Y') AS sh_date, SUM(IF(td.td_type=1,td.td_cnt,0)) AS oncnt,SUM(IF(td.td_type=0,td.td_cnt,0)) AS nmcnt,SUM(IF(td.td_type=1,td_total*td_cnt,0)) AS onttl,SUM(IF(td.td_type=0,td_total*td_cnt,0)) AS nmttl FROM mv_ticket td JOIN mv_show sh ON sh.sh_id=td.sh_id JOIN mv_movie mv ON mv.mv_id=sh.mv_id WHERE    (sh.sh_ftime >= '" . date("Y-m-d", strtotime($sdt)) . " 00:00:00' AND sh.sh_ftime <= '" . date("Y-m-d", strtotime($edt)) . " 23:59:59') GROUP BY sh.mv_id,sh.sh_date ORDER BY sh.sh_date ASC";
		//echo $collrptarr;exit;
		$out["data"] = $dcobj->rawQuery($collrptarr);
		echo json_encode($out);
		break;
	case 'rep':
		//print_r($_POST);exit;
		$uid = $_POST["rId"];
		$name = $_POST["txtRname"];
		$phone = $_POST["txtMobile"];
		$email = $_POST["txtEmail"];
		$addr = $_POST["txtAddr"];
		$dist = $_POST['selDist'] ? json_encode($_POST['selDist'], JSON_NUMERIC_CHECK) : "[]";
		$robj = new MysqliDb(HOST, USER, PWD, DB);
		if ($uid) {
			$robj->where("r_id", $uid, "!=");
		}
		$robj->where("r_status", 9, "!=");
		$robj->where("r_mobile", $phone);
		$exist = $robj->getValue("mv_rep", "COUNT(r_id)");
		if ($exist) {
			$out["status"] = "exists";
			echo json_encode($out);
			exit;
		}
		$emparr = array("r_name" => $name, "r_email" => $email, "r_mobile" => $phone, "r_address" => $addr, "r_dist" => $dist);
		if ($uid) {
			$robj->where("r_id", $uid);
			$robj->update("mv_rep", $emparr);
		} else {
			$emparr["r_pwd"] = md5("123456");
			$robj->insert("mv_rep", $emparr);
		}
		$out["status"] = "done";
		if ($robj->getLastError()) {
			$out["status"] = "error";
		}
		//echo $robj->getLastError();
//print_r($out);exit;
		echo json_encode($out);
		break;
	case "repPwd":
		$empIdPwd = $_POST["empIdPwd"];
		$pwd = md5($_POST["txtEmpPwd"]);
		$robj = new MysqliDb(HOST, USER, PWD, DB);
		$robj->where("r_id", $empIdPwd);
		$robj->update("mv_rep", array("r_pwd" => $pwd));
		echo json_encode(array("status" => "done"));
		break;
	case "mapRep":
		$robj = new MysqliDb(HOST, USER, PWD, DB);
		$mtid = $_POST["mtId"];
		$rids = $_POST["selRep"] ? json_encode($_POST["selRep"], JSON_NUMERIC_CHECK) : "[]";
		$robj->where("mt_id", $mtid);
		$robj->update("mv_mmtheatre mm", array("mt_rep" => $rids));
		$robj->where("mm.mt_id", $mtid);
		$robj->join("mv_moviemaster mv", "mv.mm_id=mm.mm_id");
		$robj->join("mv_theatre th", "th.th_id=mm.th_id");
		$robj->join("mv_rep rp", "JSON_CONTAINS(mm.mt_rep,rp.r_id)");
		$threp = $robj->get("mv_mmtheatre mm", null, "rp.r_mobile,mv.mm_title,th.th_sname");
		foreach ($threp as $tr) {
			$smsbdy = "Dear Sir, Your are Assigned as Rep for the Movie $tr[mm_title] at $tr[th_sname] Please Enter the Show By Show Data at dm.movieclicks.in Your User name will be $tr[r_mobile] and Password 123456 -Integrated Redcherry Solutions Pvt Ltd";
			sendSMS($tr["r_mobile"], $smsbdy, SMSUSER, SENDEID, "1307173770777037733");
		}
		//echo json_encode(Array("status"=>"done"));
		break;

		case "getRepTheatres":
		$robj = new MysqliDb(HOST, USER, PWD, DB);
		$fdt = $_POST["fdt"];
		$tdt = $_POST["tdt"];
		// $mvids = $_POST["mvids"];
		$rpid = $_POST["rpid"];
		$reptheatreqry="SELECT th.th_sname,th.th_town,COUNT(sh.sh_id) as shows FROM mv_theatre th JOIN mv_show sh ON sh.th_id=th.th_id WHERE  sh.sh_date >= '$fdt' AND sh.sh_date <= '$tdt' AND sh.r_id=$rpid GROUP BY sh.th_id";
		$reptheatredata = $robj->rawQuery($reptheatreqry);
		echo json_encode(Array("result"=>$reptheatredata));
		break;
		case "getRepMovies":
		$robj = new MysqliDb(HOST, USER, PWD, DB);
		$fdt = $_POST["fdt"];
		$tdt = $_POST["tdt"];
		// $mvids = $_POST["mvids"];
		$rpid = $_POST["rpid"];
		$repmovieqry="SELECT mv.mv_title,mv.mv_3d,mv.mv_lang,COUNT(sh.sh_id) as shows FROM mv_movie mv JOIN mv_show sh ON sh.mv_id=mv.mv_id WHERE  sh.sh_date >= '$fdt' AND sh.sh_date <= '$tdt' AND sh.r_id=$rpid GROUP BY sh.mv_id";
		$repmoviedata = $robj->rawQuery($repmovieqry);
		echo json_encode(Array("result"=>$repmoviedata));
		break;
		
endswitch;
?>