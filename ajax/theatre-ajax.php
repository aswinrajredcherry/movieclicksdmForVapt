<?php
include("../includes/config.php");
include("../includes/MysqliDb.php");
include("../includes/functions.php");
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
	//die("cheating");
}
$action = $_REQUEST['action'];
switch ($action):


	case "manageTheatre":
		$thobj = new MysqliDb(HOST, USER, PWD, DB);
		$thid = $_POST["thid"];
		$thname = $_POST["txtThName"];
		$mobile = $_POST["txtThMob"];
		$email = $_POST["txtThEmail"];
		$zone = $_POST["selZone"];
		$district = $_POST["selDistrict"];
		$town = $_POST["selTown"];
		$addrs = $_POST["txtThAddr"];
		$panno = $_POST["txtThPan"];
		$gstno = $_POST["txtThgst"];
		$delscreen = $_POST["delscreen"];
		$delclas = $_POST["delcls"];
		$screenids = $_POST["scrnId"];
		$screenames = $_POST["txtScName"];
		$reslutions = $_POST["selResln"];
		$experiences = $_POST["txtScExp"];
		$dgtls = $_POST["selDgtl"];
		$acs = $_POST["chkThac"];
		$clsids = $_POST["clsId"];
		$clsnames = $_POST["txtClsname"];
		$clcnts = $_POST["txtClsCnt"];
		$clrates = $_POST["txtClsRt"];
		// print_r($_POST);


		$thobj->startTransaction();
		$sqlarray = array("th_sname" => $thname, "th_mobile" => $mobile, "th_email" => $email, "th_zone" => $zone, "th_district" => $district, "th_town" => $town, "th_address" => $addrs, "th_pan" => $panno, "th_gst" => $gstno);
		if ($thid) {
			$thobj->where("th_id", $thid);
			$thobj->update("mv_theatre", $sqlarray);
		} else {
			$thobj->insert("mv_theatre", $sqlarray);
			$thid = $thobj->getInsertId();
		}
		if ($delscreen) {
			$thobj->where("sc_id", $delscreen, "IN");
			$thobj->update("mv_screen", array("sc_status" => 9));
			$thobj->where("sc_id", $delscreen, "IN");
			$thobj->update("mv_class", array("cl_status" => 9));
		}
		if ($delclas) {
			$thobj->where("cl_id", $delclas, "IN");
			$thobj->update("mv_class", array("cl_status" => 9));
		}
		foreach ($screenids as $i => $id) {
			$scid = $id ? $id : "null";
			$csac = $acs[$i] ? $acs[$i] : 0;
			$scsql[] = "($scid,$thid,'$screenames[$i]','$reslutions[$i]','$experiences[$i]','$dgtls[$i]','$csac')";
		}

		$scqry = "INSERT INTO mv_screen (sc_id,th_id,sc_name,sc_resolution,sc_exp,sc_digital,sc_ac) VALUES " . implode(",", $scsql) . " ON DUPLICATE KEY UPDATE sc_name=VALUES(sc_name),sc_resolution=VALUES(sc_resolution),sc_exp=VALUES(sc_exp),sc_digital=VALUES(sc_digital),sc_ac=VALUES(sc_ac)";
		$thobj->rawQuery($scqry);
		//print_r($thobj->getLastQuery());exit;

		$thobj->where("th_id", $thid);
		$thobj->where("sc_status", 0);
		$curscr = $thobj->getValue("mv_screen", "sc_id", null);

		foreach ($curscr as $k => $scid) {
			foreach ($clsids[$k] as $j => $cid) {
				$clid = $cid ? $cid : "null";
				$clname = $clsnames[$k][$j];
				$clcnt = $clcnts[$k][$j] ? $clcnts[$k][$j] : 0;
				$clrt = $clrates[$k][$j] ? $clrates[$k][$j] : "";
				$clsql[] = "($clid,$scid,'$clname','$clcnt','$clrt')";
			}
		}
		//print_r($clsids);exit;
		$clqry = "INSERT INTO mv_class (cl_id,sc_id,cl_name,cl_count,cl_rate) VALUES " . implode(",", $clsql) . "ON DUPLICATE KEY UPDATE cl_name=VALUES(cl_name),cl_count=VALUES(cl_count),cl_rate=VALUES(cl_rate)";
		$thobj->rawQuery($clqry);
		$thobj->commit();
		//echo $clqry;
		echo json_encode(array("status" => "done"));

		break;
	case "inputData":
		$thobj = new MysqliDb(HOST, USER, PWD, DB);

		$txtdt = $_POST["txtdt"];
		$shtm = $_POST["txtStime"];

		$movie = $_POST["selMovie"];
		$admins = $_POST["clsadmin"];
		$screen = $_POST["selScreen"];
		//$gstinpt=$_POST["gstinpt"];
		$clsid = $_POST["clsid"];
		$cntar = $_POST["clscnt"];
		$entax = 0;
		$thid = $_SESSION["THUSER"];
		$thobj->where("th_id", $thid);
		$thobj->where("mv_id", $movie);
		$distid = $thobj->getValue("mv_mvtheatre", "dist_id");
		if (!$thid) {
			echo json_encode(array("status" => "logout", "msg" => "Session expired Please login again"));
			exit;
		}
		$cess = 3;
		$sc = 2;
		 $inshdt=date("Y-m-d", strtotime($txtdt));
		if ($inshdt >= "2022-01-01") {
			$applyentax = true;
		}

		$showsql = array("th_id" => $thid, "sc_id" => $screen, "mv_id" => $movie, "sh_date" =>$inshdt, "sh_ftime" => date("Y-m-d H:i:s", strtotime($txtdt . " " . $shtm)));
		$shid = $thobj->insert("mv_show", $showsql);
		foreach ($clsid as $index => $cid) {
			try {
				$cnt = $cntar[$index] ? $cntar[$index] : 0;
				$jsnrt = json_decode($admins[$index], true);
				if (is_array($jsnrt)) {
					$net = $jsnrt["adm"];
					$gst = $jsnrt["gst"];
					$entax = $jsnrt["ent"];
					$rate = round(($net + $gst + $entax + $sc + $cess), 2);
				} else {
					$rate = $admins[$index] ? $admins[$index] : 0;
					$gstper=$inshdt>="2025-09-22"?1.05:1.12;
					if ($rate <= 105 && $rate > 0) {
						$rtclc = $rate / $gstper;
					} else {
						$rtclc = $rate / 1.18;
					}

					$gst = round($rate - $rtclc, 3);
					$net = round($rtclc - 5, 3);
					if ($applyentax) {
						if ($rate<=129.8 && $rtclc > 0) {
							$ennet = ($net / 1.05);
						} else {
							$ennet = ($net / 1.085);
						}
						$entax = $net - $ennet;
						$net = round($ennet, 3);
					}
				}
			} catch (Exception $ex) {
				echo $ex;
			}

			$qry[] = "($shid,$cid,$movie,$thid,$distid,$screen,$rate,$gst,$gst,$net,$cess,$sc,$cnt,$entax)";
		}

		$sql = "INSERT INTO  mv_ticket (sh_id,cl_id,mv_id,th_id,dist_id,sc_id,td_total,td_taxrate,td_gst,td_admin,td_cess,td_sc,td_cnt,td_entax) VALUES " . implode(",", $qry);
		//echo $sql;
		$thobj->rawQuery($sql);
		echo json_encode(array("status" => "done"));
		break;
	case "validateShotime":
		$thobj = new MysqliDb(HOST, USER, PWD, DB);
		$thid = $_SESSION["THUSER"];
		if (!$thid) {
			echo json_encode(array("status" => "logout", "msg" => "Session expired Please login again"));
			exit;
		}
		$txtdt = date("Y-m-d H:i:s", strtotime($_POST["txtdt"] . " " . $_POST["txtTime"]));
		$screen = $_POST["selScreen"];
		$thobj->where("sc_id", $screen);
		$thobj->where("sh_ftime", $txtdt);
		$exist = $thobj->getValue("mv_show", "COUNT(sh_id)");
		echo json_encode(array("status" => "done", "exist" => $exist));
		break;
	case "getShowdetail":
		$shid = $_POST["shid"];
		$thobj = new MysqliDb(HOST, USER, PWD, DB);
		$thobj->where("td.sh_id", $shid);
		$thobj->join("mv_class cl", "cl.cl_id=td.cl_id");
		$data = $thobj->get("mv_ticket td", null, "td.td_total,td.td_gst,td.td_entax,td.td_admin,td.td_cess,td.td_sc,td.td_cnt,cl.cl_name,cl.cl_id");
		$out["data"] = $data;
		$out["status"] = "done";
		echo json_encode($out);
		break;
	case "getPaydetail":
		$thid = $_POST["thid"];
		$mvid = $_POST["mvid"];

		// print_r($_POST);exit;

		$thobj = new MysqliDb(HOST, USER, PWD, DB);
		$thobj->where("th_id", $thid);
		$thobj->where("mv_id", $mvid);


		$data = $thobj->get("mv_dist_payment", null, "amount,note,payment_date,dp_id");
		// print_r($thobj->getLastQuery());exit;

		$out["data"] = $data;
		$out["status"] = "done";
		echo json_encode($out);
		break;
	case "dcrPercent":
		$dmid = $_POST["dmid"];
		$percent = $_POST["txtPrcent"] ? $_POST["txtPrcent"] : 0;
		$bata = $_POST["txtBata"] ? $_POST["txtBata"] : 0;
		$kfc = $_POST["txtKFC"] ? $_POST["txtKFC"] : 0;
		$mvid = $_POST["mvid"];
		$thid = $_POST["thid"];
		$dmdate = $_POST["dmdate"];
		$distid = $_POST["distid"];
		// print_r($_POST);exit;
		$thobj = new MysqliDb(HOST, USER, PWD, DB);
		$data = array("th_id" => $thid, "mv_id" => $mvid, "dm_bata" => $bata, "dm_kfc" => $kfc, "dm_percent" => $percent, "dm_date" => $dmdate, "dist_id" => $distid, "updated_at" => $thobj->now());
		$updateColumns = array("updated_at", "dm_date", "mv_id", "th_id", "dm_bata", "dm_percent", "dm_kfc");
		$thobj->onDuplicate($updateColumns, "dm_id");
		$dmid = $thobj->insert('mv_dcrmaster', $data);
		echo json_encode(array("status" => "done", "dmid" => $dmid));
		//    
		break;
	case "updateDetails":
		$thobj = new MysqliDb(HOST, USER, PWD, DB);
		$shid = $_POST["shDetailId"];
		$soldar = $_POST["inptSold"];
		$txtdt = $_POST["txtdt"];
		$shtm = $_POST["txtStime"];
		//$grossar=$_POST["inptGross"];
		$netar = $_POST["inptNet"];
		$gstar = $_POST["inptGst"];
		$classar = $_POST["inptCls"];
		$entaxar = $_POST["inptEnt"];
		foreach ($classar as $key => $cls) {
			$gst = $gstar[$key] ? $gstar[$key] : 0;
			$admin = $netar[$key] ? $netar[$key] : 0;
			$cnt = $soldar[$key] ? $soldar[$key] : 0;
			$ent = $entaxar[$key] ? $entaxar[$key] : 0;
			$gross = $admin + $gst + $ent + 5;
			$qry[] = "($shid,$cls,$gross,$gst,$gst,$admin,$cnt,$ent)";
		}
		if ($qry) {
			$showsql = array("sh_date" => date("Y-m-d", strtotime($txtdt)), "sh_ftime" => date("Y-m-d H:i:s", strtotime($txtdt . " " . $shtm)));
			$thobj->where("sh_id", $shid);
			$shid = $thobj->update("mv_show", $showsql);
			$sql = "INSERT INTO mv_ticket (sh_id,cl_id,td_total,td_taxrate,td_gst,td_admin,td_cnt,td_entax)VALUES " . implode(",", $qry) . " ON DUPLICATE KEY UPDATE sh_id=VALUES(sh_id),cl_id=VALUES(cl_id),td_total=VALUES(td_total),td_admin=VALUES(td_admin),td_taxrate=VALUES(td_taxrate),td_gst=VALUES(td_gst),td_cnt=VALUES(td_cnt),td_entax=VALUES(td_entax)";
			$thobj->rawQuery($sql);
			//echo $sql;
		}
		echo json_encode(array("status" => "done"));
		break;
	case "changePwd":
		$thPwdid = $_POST["thPwdid"];
		$pwd = md5($_POST["txtEmpPwd"]);
		$empobj = new MysqliDb(HOST, USER, PWD, DB);
		$empobj->where("th_id", $thPwdid);
		$empobj->update("mv_theatre", array("th_pwd" => $pwd));
		//echo $empobj->getLastQuery();
		echo json_encode(array("status" => "done"));
		break;
	case "getPending":
		//ini_set("display_errors",1);
		$date = $_POST['dat'];
		$mvid = $_POST['mvid'];
		$dcobj = new MysqliDb(HOST, USER, PWD, DB);
		if($mvid){
			$mvqry = " WHERE mv.mv_id='$mvid'";
		}else
		{$dcobj->where("mm_id",$_COOKIE["movieid"]);
				$mvidar=$dcobj->getValue("mv_movie","mv_id",null);
				if($dcobj->count){
				$mvqry = " WHERE mv.mv_id IN(".implode(",", $mvidar).") ";
				}}
		$theateres = array();
		$joinqry = "";
		if ($_SESSION['UTYPE'] != 8) {
			$joinqry = " JOIN mv_usertheatre ut ON ut.th_id=th.th_id AND ut.u_id='$_SESSION[LOGGED]'";
		}
		$collrptarr = "SELECT mv.mv_title,mv.mv_lang,mv.mv_3d,COUNT(DISTINCT sh.sh_id) AS cnt,th.th_sname,ds.dst_name as th_district,th.th_town,th.th_zone,mz.zn_name FROM mv_mvtheatre mth JOIN mv_theatre th ON th.th_id=mth.th_id JOIN mv_zone mz ON mz.zn_id = th.th_zone  LEFT JOIN mv_movie mv ON mv.mv_id=mth.mv_id  LEFT JOIN mv_show sh ON th.th_id=sh.th_id AND sh.mv_id=mth.mv_id AND sh.sh_ftime LIKE '$date%' LEFT JOIN mv_ticket td ON td.sh_id=sh.sh_id  $joinqry JOIN  mv_district ds ON ds.dst_id = th.th_district $mvqry  GROUP BY th.th_id,mv.mv_title,th.th_sname,th.th_district,th.th_town,th.th_zone  HAVING cnt<20  ORDER BY cnt,mz.zn_id  ASC";
		$pending = $dcobj->rawQuery($collrptarr);
		// echo $dcobj->getLastQuery();

		foreach ($pending as $index => $th) {
			$vername=$LANGAR[$th["mv_lang"]]." ".$VERSIONAR[$th["mv_3d"]];
			$theateres[] = array($index + 1, $th["zn_name"], $th["th_district"], $th["th_sname"],$vername , $th["cnt"]);
		}
		$out["data"] = array_values($theateres);
		echo json_encode($out);
		break;
	case "setMovCook":
		$movid = $_POST["mvid"];
		setcookie("movieid", $movid, time() + (86400 * 30), "/"); // 86400 = 1 day
		$out["status"] = "done";
		echo json_encode($out);
		break;
	case "distPayment":
		$amount = $_POST["txtAmt"] ? $_POST["txtAmt"] : 0;
		$note = $_POST["txtNote"] ? $_POST["txtNote"] : 0;
		$mvid = $_POST["mvid"];
		$thid = $_POST["thid"];
		$distid = $_POST["distid"];
		$paydate = $_POST["txtdt"];
		// print_r($_POST);exit;
		$thobj = new MysqliDb(HOST, USER, PWD, DB);
		$data = array("amount" => $amount, "note" => $note, "th_id" => $thid, "mv_id" => $mvid, "dist_id" => $distid, "created_at" => $thobj->now(), "payment_date" => $paydate);
		$dmid = $thobj->insert('mv_dist_payment', $data);
		// print_r($thobj->getLastQuery());
		echo json_encode(array("status" => "done"));
		// 
		break;
	case "getPrevCollection":

		$thid = $_POST["thid"];
		$mvid = $_POST["mvid"];
		$mmid=$_POST['mmid'];
		$curdt = $_POST["curdate"];
		// print_r($_POST);exit;
		$dcobj = new MysqliDb(HOST, USER, PWD, DB);
		if($_SESSION['UTYPE']!=8){
    	$joinqry=" JOIN mv_usertheatre ut ON ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'";
		}

		$collrptarr = "SELECT  DATE_FORMAT(sh.sh_date,'%b %d,%Y') as dmdate ,th_sname,SUM(td_cnt) AS cnt,SUM(td_cnt*td_admin) AS admin,SUM(dm.dm_bata+dm.dm_kfc) as exp,COUNT(sh.sh_id) as scnt,SUM(td_cnt*td_total) AS ttl,dm.dm_percent,dm.dm_bata,dm.dm_kfc,dm.dm_id,dm.dist_id FROM mv_ticket td  JOIN mv_show sh ON sh.sh_id=td.sh_id JOIN mv_theatre th ON th.th_id=td.th_id LEFT JOIN mv_dcrmaster dm on dm.th_id=td.th_id AND dm.dm_date=sh.sh_date AND sh.mv_id=dm.mv_id
		 $joinqry 
		WHERE sh.sh_date <='$curdt' AND sh.mv_id=$mvid and td.th_id=$thid  GROUP BY sh.sh_date ORDER BY sh.sh_date DESC";
		//  echo$collrptarr;
		$data = $dcobj->rawQuery($collrptarr);
		// $out["dataq"] = $dcobj->getLastQuery();
		$dcobj->where("mv.mm_id",$mmid);
		$dcobj->where("mt.th_id",$thid);
$dcobj->join("mv_mvtheatre mt","mt.mv_id=mv.mv_id");
$mvres=$dcobj->get("mv_movie mv",null,"mv.mv_id,mv_title,mv_lang,mv_3d"); 
//$data["qry"]=$dcobj->getLastQuery();
foreach($mvres as $mv){
$movies[]=Array("id"=>$mv["mv_id"],"title"=>"[".$LANGAR[$mv["mv_lang"]]." ".$VERSIONAR[$mv["mv_3d"]]."] $mv[mv_title]")	;
}
		$out["data"] = $data;
		$out["status"] = "done";
		$out["movies"] = $movies;
		echo json_encode($out);
		break;
	case "editPaydetail":
		$pid = $_POST["payIds"];
		$thobj = new MysqliDb(HOST, USER, PWD, DB);
		$thobj->where("dp_id", $pid,"IN");
		$thobj->delete("mv_dist_payment");
		$thobj->getLastQuery();
		$out["status"] = "done";
 		echo json_encode($out);
		break;
	case "getShowtime":

			$thid = $_POST["thid"];
			$mvid = $_POST["mvid"];
			$date =$_POST["date"]; 
			$formattedDate = date('Y-m-d', strtotime($date));
		
			// print_r($_POST);exit;
			$dcobj = new MysqliDb(HOST, USER, PWD, DB);
			if($_SESSION['UTYPE']!=8){
			$joinqry=" JOIN mv_usertheatre ut ON ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'";
			}
			$collrptarr = "SELECT SUM(td_cnt) AS cnt,SUM(cl.cl_count) as capacity,SUM(td_cnt*td_admin) AS admin,SUM(dm.dm_bata+dm.dm_kfc) as exp,mv.mv_title,sc.sc_name,DATE_FORMAT(sh.sh_ftime, '%h:%i %p') as shtime,
			DATE_FORMAT(sh.sh_ftime, '%Y-%m-%d') as shdate,SUM(td_cnt*td_total) AS ttl,th.th_id,sh.sh_id,td.sc_id,td.mv_id FROM mv_ticket td  
			JOIN mv_show sh ON sh.sh_id=td.sh_id JOIN mv_screen sc ON sc.sc_id=td.sc_id JOIN mv_movie mv ON mv.mv_id=td.mv_id JOIN mv_class cl ON td.cl_id=cl.cl_id JOIN mv_theatre th ON th.th_id=td.th_id 
			left JOIN mv_dcrmaster dm on dm.th_id=td.th_id AND mv.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date $joinqry 
			WHERE sh.mv_id=$mvid and th.th_id=$thid AND  sh.sh_date LIKE '%$formattedDate%' GROUP BY sh.sh_id ORDER BY sh.sh_ftime ASC ";
			//  echo$collrptarr;
			$showdata = $dcobj->rawQuery($collrptarr);
			$out["data"] = $showdata;
			$out["status"] = "done";

			echo json_encode($out);
			break;
	case "getClass":
			
				$scid=$_POST["scid"];
				$shid=$_POST["shid"];
				// print_r($_POST);exit;
				$mvobj=new MysqliDb(HOST,USER,PWD,DB);
				$mvobj->where("cl.sc_id",$scid);
				  $mvobj->where("cl.cl_status",9,"!=");
				  $scres=$mvobj->get("mv_class cl",null,"cl.sc_id,cl.cl_id,cl.cl_count,cl.cl_name,cl.cl_rate");
				  foreach($scres as $sc){
				  $classes[$sc["cl_id"]]=Array("name"=>$sc["cl_name"],"cnt"=>$sc["cl_count"],"rate"=>$sc["cl_rate"]);
				  }
				$mvobj->where("sh_id",$shid);
				$tickar=$mvobj->get("mv_ticket",null,"cl_id,td_total,td_cnt");
				foreach($tickar as $tick){
				  $tickets[$tick["cl_id"]]=Array("rate"=>$tick["td_total"],"cnt"=>$tick["td_cnt"]);
				  }
				$out["classes"]=$classes;  
				$out["tickets"]=$tickets;  
				$out["status"]="done";  
				echo json_encode($out);
				break;
	case "getDistrictTheatres":

				$dstid = $_POST["dstid"];
				$mvid = $_POST["mvid"];
				$fdt = $_POST["fdt"];
				$tdt = $_POST["tdt"];

				// print_r($_POST);exit;

					$dcobj = new MysqliDb(HOST, USER, PWD, DB);
					if($_SESSION['UTYPE']!=8){
					$joinqry=" JOIN mv_usertheatre ut ON ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'";
					}
					$distharr="SELECT SUM(td_cnt) AS cnt,SUM(td_cnt*td_admin) AS admin,td.th_id,th.th_sname as thname,SUM(dm.dm_bata+dm.dm_kfc) as exp,COUNT(sh.sh_id) as scnt,
					COUNT(DISTINCT sh.sh_id) as shcnt,SUM(td_cnt*td_total) AS ttl FROM mv_district ds JOIN  mv_theatre th ON ds.dst_id = th.th_district 
					JOIN mv_show sh ON sh.th_id=th.th_id AND sh.sh_date  >= '$fdt' AND sh.sh_date <= '$tdt' AND sh.mv_id='$mvid' JOIN  mv_ticket td ON th.th_id=td.th_id AND td.sh_id=sh.sh_id 
					AND td.mv_id='$mvid' LEFT JOIN mv_dcrmaster dm on dm.th_id=th.th_id AND td.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date $joinqry 
					WHERE ds.dst_id='$dstid' GROUP BY td.th_id,sh.sh_date ORDER BY ttl DESC";
					//  echo$distharr;
					$data = $dcobj->rawQuery($distharr);
					// $out["dataq"] = $dcobj->getLastQuery();

					foreach ($data as $dt) {
						$net = $dt["admin"] - ($dt["exp"] / $dt["scnt"]);
						$index=$dt["th_id"];
						$out["data"]["netar"][$index] += $net;
						$out["data"]["cntar"][$index] += $dt["cnt"];
						$out["data"]["grsar"][$index] += $dt["ttl"];
						$out["data"]["shcnt"][$index] += $dt["shcnt"];
						$out["data"]["theatres"][$index] =$dt["thname"];
					}
					
				
					//$out["data"]=$theatres;
					arsort($out["data"]["grsar"],SORT_NUMERIC);
//exit;
					$out["keys"]=array_keys($out["data"]["grsar"]);

					$out["status"] = "done";
					echo json_encode($out);
					break;
	case "getDistrictTheatresVersion":
	$dcobj=new MysqliDb(HOST,USER,PWD,DB);
if($_SESSION['UTYPE']!=8){
    $joinqry=" JOIN mv_usertheatre ut ON ut.th_id=th.th_id AND ut.u_id='$_SESSION[LOGGED]'";
}
$fdt = $_POST["fdt"];
$tdt = $_POST["tdt"];
$mvids = $_POST["mvids"];
$dstid=$_POST["dstid"];


$collrptarr="SELECT SUM(td_cnt) AS cnt,td.mv_id,SUM(td_cnt*td_admin) AS admin,td.th_id,SUM(dm.dm_bata+dm.dm_kfc) as exp,COUNT(DISTINCT td.th_id) as thcnt,COUNT(sh.sh_id) as scnt,
COUNT(DISTINCT sh.sh_id) as shcnt,SUM(td_cnt*td_total) AS ttl,MAX(sh.sh_date)AS sh_date,MAX(td_id) AS td_id,mv.mv_lang,mv.mv_3d  FROM   mv_theatre th JOIN mv_show sh ON sh.th_id=th.th_id AND sh.sh_date  >= '$fdt' AND sh.sh_date  <= '$tdt' AND sh.mv_id IN($mvids)  JOIN  mv_ticket td  ON th.th_id=td.th_id AND td.sh_id=sh.sh_id 
AND td.mv_id IN($mvids) LEFT JOIN mv_dcrmaster dm on dm.th_id=th.th_id AND td.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date  JOIN mv_movie mv ON mv.mv_id=td.mv_id 
$joinqry  WHERE th.th_district=$dstid GROUP BY  td.mv_id,td.th_id,sh.sh_date,dm.dm_date";
 //echo $collrptarr;exit;
$dcollrpt=$dcobj->rawQuery($collrptarr);
foreach($dcollrpt as $colrpt):
$net=$colrpt["admin"]-($colrpt["exp"]/$colrpt["scnt"]);
$countar[$colrpt["mv_id"]]+=$colrpt["cnt"];
$netar[$colrpt["mv_id"]]+=round($net,2);
$grsar[$colrpt["mv_id"]]+=round($colrpt["ttl"],2);
$shcnt[$colrpt["mv_id"]]+=$colrpt["shcnt"];
$maxthcnt[$colrpt["mv_id"]][$colrpt["sh_date"]]+=$colrpt["thcnt"];
$master[$colrpt["mv_id"]]=Array("version"=>$LANGAR[$colrpt["mv_lang"]]." ".$VERSIONAR[$colrpt["mv_3d"]]);
$totgross+=round($colrpt["ttl"],2);
endforeach;
foreach($master as $mv=>$mst){
$thcnt[$mv]=$maxthcnt[$mv]?max(array_values($maxthcnt[$mv])):"";
}
$out=Array("countar"=>$countar,"netar"=>$netar,"grsar"=>$grsar,"shcnt"=>$shcnt,"maxthcnt"=>$thcnt,"master"=>$master,"totgross"=>$totgross);
echo json_encode($out);
	break;					
	case "getWeekdates":
			$mvid = $_POST["mvid"];
			$version=$_POST['version'];
			$wkstart = $_POST["wkstart"];
			$wkend = $_POST["wkend"];
			// print_r($_POST);exit;
			$curwkobj=new MysqliDb(HOST,USER,PWD,DB);
				/*$curwkobj->where("mm_id",$mvid);
				$mvidar=$curwkobj->getValue("mv_movie","mv_id",null);*/
			if($_SESSION['UTYPE']!=8){
			$curwkobj->join("mv_usertheatre ut","ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'");
			}
			// $curwkobj->groupBy("dm.dm_date");

			$curwkobj->orderBy("sh.sh_date","ASC");
$curwkobj->groupBy("dm_date,sh_date,td.th_id,dm_percent");
$curwkobj->join("mv_show sh","sh.sh_id = td.sh_id");
$curwkobj->join("mv_movie mv","mv.mv_id = sh.mv_id");
$curwkobj->join("mv_class cl","cl.cl_id = td.cl_id");
$curwkobj->join("mv_dcrmaster dm","dm.dist_id = td.dist_id AND td.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date AND sh.th_id=dm.th_id","LEFT");
			$curwkobj->where("mv.mm_id",$mvid);
			if($version){
			$curwkobj->where("mv.mv_id",$version);
			$curwkobj->where("td.mv_id",$version);
					}
			$curwkobj->where("sh.sh_date",$wkstart,">=");
			$curwkobj->where("sh.sh_date",$wkend,"<");
			$shreslt=$curwkobj->get("mv_ticket td",null,"COUNT(sh.sh_id) as scnt,COUNT(DISTINCT sh.sh_id) as showcnt,COUNT(DISTINCT sh.sc_id) as sccnt,SUM(cl.cl_count) as cnt,COUNT(DISTINCT sh.th_id) as thcnt,SUM(td.td_cnt) AS aud,SUM(td.td_total*td.td_cnt) AS gross,SUM((td.td_admin*td.td_cnt)) AS net,SUM(dm.dm_bata+dm.dm_kfc) AS totot,dm.dm_percent,DATE_FORMAT(sh.sh_date,'%b %d,%Y') as sh_date");
			//echo $curwkobj->getLastQuery();
			foreach($shreslt as $shr){
				$net=$shr["net"];
				$scnt=$shr["scnt"];
				$otamt=$shr["scnt"]?$shr["totot"]/$shr["scnt"]:$shr["totot"];
				$prc=$shr["dm_percent"];
				$dtsc[$shr["sh_date"]]+=($shr["sccnt"]);
				$dtth[$shr["sh_date"]]+=($shr["thcnt"]);
				$dtshow[$shr["sh_date"]]+=($shr["showcnt"]);
				$dtcnt[$shr["sh_date"]]+=($shr["cnt"]);
				$dtaud[$shr["sh_date"]]+=($shr["aud"]);
				$dtgross[$shr["sh_date"]]+=($shr["gross"]);
				$dtnet[$shr["sh_date"]]+=($net-$otamt);
				$share[$shr["sh_date"]]+=(($net-$otamt)*($prc/100));
				$wkresult[$shr["sh_date"]]=["dates" =>$shr["sh_date"],"theatres" => $dtth[$shr["sh_date"]],"shows" =>$dtshow[$shr["sh_date"]],"gross" =>$dtgross[$shr["sh_date"]],"net" =>$dtnet[$shr["sh_date"]],"share" =>$share[$shr["sh_date"]],"audience" =>$dtaud[$shr["sh_date"]],"screens" =>$dtsc[$shr["sh_date"]]];
				
				}
				// print_r($wkresult);exit;
				
				$out["data"]=$wkresult;
				$out["status"] = "done";
				echo json_encode($out);
				break;
case "getSoldCls":
if(!$_SESSION["LOGGED"]){
$out["status"]="logout";
$out["msg"]="You are logged out please login again";
echo json_encode($out);exit;	
}
$scid=$_POST["scid"];
$shid=$_POST["shid"];
$thid=$_POST["thid"];
$mvobj=new MysqliDb(HOST,USER,PWD,DB);
$mvobj->where("cl.sc_id",$scid);
  $mvobj->where("cl.cl_status",9,"!=");
  $scres=$mvobj->get("mv_class cl",null,"cl.sc_id,cl.cl_id,cl.cl_count,cl.cl_name,cl.cl_rate");
  foreach($scres as $sc){
  $classes[$sc["cl_id"]]=Array("name"=>$sc["cl_name"],"cnt"=>$sc["cl_count"],"rate"=>$sc["cl_rate"]);
  }
$mvobj->where("sh_id",$shid);
$tickar=$mvobj->get("mv_ticket",null,"cl_id,td_total,td_cnt,mv_id");
foreach($tickar as $tick){
  $tickets[$tick["cl_id"]]=Array("rate"=>$tick["td_total"],"cnt"=>$tick["td_cnt"]);
  $out["curshowmvid"]=$tick["mv_id"];
  }
$mvobj->join("mv_mvtheatre mt","mt.mm_id=mv.mm_id AND mt.mv_id=mv.mv_id");
$mvobj->where("mt.th_id",$thid);
$mvobj->where("mt.mm_id",$_COOKIE['movieid']);
$mvobj->groupBy("mv.mv_id");
$movies=$mvobj->get("mv_movie mv",null,"mv.mv_id,mv_title,mv_lang,mv_3d"); 
foreach($movies as $mv){
$jsnmovies[]=Array("id"=>$mv["mv_id"],"name"=>"[".$LANGAR[$mv["mv_lang"]]." ".$VERSIONAR[$mv["mv_3d"]]."] $mv[mv_title]");
}

$out["classes"]=$classes;  
$out["tickets"]=$tickets;  
$out["movies"]=$jsnmovies;  
$out["status"]="done";  
echo json_encode($out);
break;

case "getClass":
			
				$scid=$_POST["scid"];
				$shid=$_POST["shid"];
				// print_r($_POST);exit;
				$mvobj=new MysqliDb(HOST,USER,PWD,DB);
				$mvobj->where("cl.sc_id",$scid);
				  $mvobj->where("cl.cl_status",9,"!=");
				  $scres=$mvobj->get("mv_class cl",null,"cl.sc_id,cl.cl_id,cl.cl_count,cl.cl_name,cl.cl_rate");
				  foreach($scres as $sc){
				  $classes[$sc["cl_id"]]=Array("name"=>$sc["cl_name"],"cnt"=>$sc["cl_count"],"rate"=>$sc["cl_rate"]);
				  }
				$mvobj->where("sh_id",$shid);
				$tickar=$mvobj->get("mv_ticket",null,"cl_id,td_total,td_cnt");
				foreach($tickar as $tick){
				  $tickets[$tick["cl_id"]]=Array("rate"=>$tick["td_total"],"cnt"=>$tick["td_cnt"]);
				  }
				$out["classes"]=$classes;  
				$out["tickets"]=$tickets;  
				$out["status"]="done";  
				echo json_encode($out);
				break;


endswitch;
