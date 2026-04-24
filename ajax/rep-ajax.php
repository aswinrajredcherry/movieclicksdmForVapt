<?php
include("../includes/config.php");
include("../includes/MysqliDb.php");
include("../includes/functions.php");
include_once("../includes/PHPMailerAutoload.php");
ini_set("display_errors", 0);
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
	die("cheating");
}
$action = $_REQUEST['action'];
switch ($action):
	case "getScANDMv":
		//ini_set("display_errors",1);
		if (!$_SESSION["RPUSER"]) {
			$out["status"] = "logout";
			$out["msg"] = "You are logged out please login again";
			echo json_encode($out);
			exit;
		}
		$myth = $_POST["myth"];
		$mvobj = new MysqliDb(HOST, USER, PWD, DB);
		$mvobj->where("mv.mv_status", 0);
		$mvobj->where("mt.th_id", $myth);
		$mvobj->where("mm.th_id", $myth);
		$mvobj->where("mv.mv_date", date("Y-m-d"), "<=");
		$mvobj->where("JSON_CONTAINS(mm.mt_rep,'$_SESSION[RPUSER]')");
		$mvobj->join("mv_mmtheatre mm", "mm.mm_id=mv.mm_id");
		$mvobj->join("mv_mvtheatre mt", "mt.mm_id=mv.mm_id AND mv.mv_id=mt.mv_id AND mt.th_id=mm.th_id");
		$mvar = $mvobj->get("mv_movie mv", null, "mv.mv_id,mv_title,mv_lang,mv_3d");
		foreach ($mvar as $mv) {
			$out["movies"][] = array("mv_id" => $mv["mv_id"], "mv_title" => "[" . $LANGAR[$mv["mv_lang"]] . " " . $VERSIONAR[$mv["mv_3d"]] . "] $mv[mv_title]");
		}
		//$out["qry"]=$mvobj->getLastQuery();
		$mvobj->where("sc.th_id", $myth);
		$mvobj->where("sc.sc_status", 9, "!=");
		$mvobj->where("cl.cl_status", 9, "!=");
		$mvobj->join("mv_class cl", "cl.sc_id=sc.sc_id");
		$scres = $mvobj->get("mv_screen sc", null, "sc.sc_id,cl.cl_id,sc.sc_name,cl.cl_count,cl.cl_name,cl.cl_rate");
		foreach ($scres as $sc) {
			$screens[$sc["sc_id"]] = $sc["sc_name"];
			$classes[$sc["sc_id"]][$sc["cl_id"]] = array("name" => $sc["cl_name"], "cnt" => $sc["cl_count"], "rate" => $sc["cl_rate"]);
		}
		$out["screens"] = $screens;
		$out["classes"] = $classes;
		echo json_encode($out);
		break;
	case "getSoldCls":
		if (!$_SESSION["LOGGED"]) {
			$out["status"] = "logout";
			$out["msg"] = "You are logged out please login again";
			echo json_encode($out);
			exit;
		}
		$scid = $_POST["scid"];
		$shid = $_POST["shid"];
		$thid = $_POST["thid"];
		$mvobj = new MysqliDb(HOST, USER, PWD, DB);
		$mvobj->where("cl.sc_id", $scid);
		$mvobj->where("cl.cl_status", 9, "!=");
		$scres = $mvobj->get("mv_class cl", null, "cl.sc_id,cl.cl_id,cl.cl_count,cl.cl_name,cl.cl_rate");
		foreach ($scres as $sc) {
			$classes[$sc["cl_id"]] = array("name" => $sc["cl_name"], "cnt" => $sc["cl_count"], "rate" => $sc["cl_rate"]);
		}
		$mvobj->where("sh_id", $shid);
		$tickar = $mvobj->get("mv_ticket", null, "cl_id,td_total,td_cnt,mv_id");
		foreach ($tickar as $tick) {
			$tickets[$tick["cl_id"]] = array("rate" => $tick["td_total"], "cnt" => $tick["td_cnt"]);
			$out["curshowmvid"] = $tick["mv_id"];
		}
		$mvobj->join("mv_mvtheatre mt", "mt.mm_id=mv.mm_id AND mt.mv_id=mv.mv_id");
		$mvobj->where("mt.th_id", $thid);
		$mvobj->where("mt.mm_id", $_COOKIE['movieid']);
		$mvobj->groupBy("mv.mv_id");
		$movies = $mvobj->get("mv_movie mv", null, "mv.mv_id,mv_title,mv_lang,mv_3d");
		foreach ($movies as $mv) {
			$jsnmovies[] = array("id" => $mv["mv_id"], "name" => "[" . $LANGAR[$mv["mv_lang"]] . " " . $VERSIONAR[$mv["mv_3d"]] . "] $mv[mv_title]");
		}

		$out["classes"] = $classes;
		$out["tickets"] = $tickets;
		$out["movies"] = $jsnmovies;
		$out["status"] = "done";
		echo json_encode($out);
		break;
	case "validateShotime":
		$thobj = new MysqliDb(HOST, USER, PWD, DB);
		$rpid = $_SESSION["RPUSER"];
		//echo json_encode($rpid.$_POST);
		if (!$rpid) {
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

	case "inputData":
		$thobj = new MysqliDb(HOST, USER, PWD, DB);
		$txtdt = $_POST["txtdt"];
		$shid = $_POST["shid"];
		$shtm = $_POST["txtStime"];
		$movie = $_POST["selMovie"];
		$admins = $_POST["clsadmin"];
		$screen = $_POST["selScreen"];
		//$gstinpt=$_POST["gstinpt"];
		$clsid = $_POST["clsid"];
		$cntar = $_POST["clscnt"];
		$clscap = $_POST["clscap"];
		$entax = 0;
		$thid = $_POST["selTheatre"];
		$repid = $_SESSION["RPUSER"] ?: 0;
		$user = $_SESSION["LOGGED"] ?: 0;
		if ($clscap) {
			foreach ($clsid as $key => $currentClsid) {
				$currentClscap = $clscap[$key];

				$sql = "UPDATE `mv_class` SET `cl_count` = $currentClscap WHERE `cl_id` = $currentClsid";
				$thobj->rawQuery($sql);
			}
		}


		$sqlshtm = date("Y-m-d H:i:s", strtotime($txtdt . " " . $shtm));
		if (!$repid && !$user) {
			echo json_encode(array("status" => "logout", "msg" => "Session expired Please login again"));
			exit;
		}
		$thobj->where("sc_id", $screen);
		$thobj->where("sh_ftime", $sqlshtm);
		if ($shid) {
			$thobj->where("sh_id", $shid, "!=");

		}
		$exist = $thobj->getValue("mv_show","COUNT(sh_id)");
		// echo $thobj->getLastQuery();exit;
		if ($exist) {
			echo json_encode(array("status" => "exist", "msg" => "Sorry show exists on same time"));
			exit;
		}
		$thobj->where("th_id", $thid);
		$thobj->where("mv_id", $movie);
		$distid = $thobj->getValue("mv_mvtheatre", "dist_id");
		$cess = 3;
		$sc = 2;
		$inshdt = date("Y-m-d", strtotime($txtdt));
		if ($inshdt >= "2022-01-01") {
			$applyentax = true;
		}
		$showsql = array("u_id" => $user, "r_id" => $repid, "th_id" => $thid, "sc_id" => $screen, "mv_id" => $movie, "sh_date" => $inshdt, "sh_ftime" => $sqlshtm);
		if ($shid) {
			$thobj->where("sh_id", $shid);
			$thobj->update("mv_show", $showsql);
			$thobj->where("sh_id", $shid);
			$thobj->delete("mv_ticket");
		} else {
			$shid = $thobj->insert("mv_show", $showsql);
		}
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
					$rate = round($rate, 2);
					$gstper = $inshdt >= "2025-09-22" ? 1.05 : 1.12;
					if ($rate <= 105 && $rate > 0) {
						$rtclc = $rate / $gstper;
					} else {
						$rtclc = $rate / 1.18;
					}

					$gst = round($rate - $rtclc, 3);
					$net = round($rtclc - 5, 3);
					if ($applyentax) {
						if ($rate <= 129.8 && $rtclc > 0) {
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
			$qry[] = "($user,$repid,$shid,$cid,$movie,$thid,$distid,$screen,$rate,$gst,$gst,$net,$cess,$sc,$cnt,$entax)";
		}
		$sql = "INSERT INTO  mv_ticket (u_id,r_id,sh_id,cl_id,mv_id,th_id,dist_id,sc_id,td_total,td_taxrate,td_gst,td_admin,td_cess,td_sc,td_cnt,td_entax) VALUES " . implode(",", $qry);
			$thobj->rawQuery($sql);
		echo json_encode(array("status" => "done"));

		break;
	case "inputDaily":
		$thobj = new MysqliDb(HOST, USER, PWD, DB);
		//echo json_encode($_POST);exit;
		$txtdt = $_POST["txtdt"];
		$shid = $_POST["shid"];
		$shtm = $_POST["txtStime"];
		$movie = $_POST["selMovie"];
		$nets = $_POST["clsnet"];
		$grosses = $_POST["clsgrs"];
		$entaxes = $_POST["clsentax"];

		$screen = $_POST["selScreen"];
		$clsid = $_POST["clsid"];
		$cntar = $_POST["clscnt"];

		$entax = 0;
		$thid = $_POST["selTheatre"];
		$repid = $_SESSION["RPUSER"] ?: 0;
		$user = $_SESSION["LOGGED"] ?: 0;

		$sqlshtm = date("Y-m-d H:i:s", strtotime($txtdt . " " . $shtm));
		if (!$repid && !$user) {
			echo json_encode(array("status" => "logout", "msg" => "Session expired Please login again"));
			exit;
		}
		$thobj->where("sc_id", $screen);
		$thobj->where("sh_ftime", $sqlshtm);
		if ($shid) {
			$thobj->where("sh_id", $shid, "!=");
		}
		$exist = $thobj->getValue("mv_show", "COUNT(sh_id)");
		// echo $thobj->getLastQuery();exit;
		if ($exist) {
			echo json_encode(array("status" => "exist", "msg" => "Sorry show exists on same time"));
			exit;
		}
		$thobj->where("th_id", $thid);
		$thobj->where("mv_id", $movie);
		$distid = $thobj->getValue("mv_mvtheatre", "dist_id");
		$cess = 3;
		$sc = 2;
		$chkdt = date("Y-m-d", strtotime($txtdt));

		if ($chkdt >= "2022-01-01") {
			$applyentax = true;
		}


		$showsql = array("u_id" => $user, "r_id" => $repid, "th_id" => $thid, "sc_id" => $screen, "mv_id" => $movie, "sh_date" => date("Y-m-d", strtotime($txtdt)), "sh_ftime" => $sqlshtm);
		if ($shid) {
			$thobj->where("sh_id", $shid);
			$thobj->update("mv_show", $showsql);
			$thobj->where("sh_id", $shid);
			$thobj->delete("mv_ticket");
		} else {
			$shid = $thobj->insert("mv_show", $showsql);
		}
		foreach ($clsid as $index => $cid) {
			if ($cntar[$index] > 0) {
				try {
					$cnt = $cntar[$index] ?: 0;
					$rate = $grosses[$index] ?: 0;
					$rate = $cnt > 0 ? $rate / $cnt : 0;

					$net = $nets[$index] ?: 0;
					$net = $cnt > 0 ? $net / $cnt : 0;
					$entax = $entaxes[$index] ?: 0;
					$entax = $cnt > 0 ? $entax / $cnt : 0;
					$gst = $rate - $net - $entax - $cess - $sc;
				} catch (Exception $ex) {
					echo $ex;
				}

				$qry[] = "($user,$repid,$shid,$cid,$movie,$thid,$distid,$screen,$rate,$gst,$gst,$net,$cess,$sc,$cnt,$entax)";
			}
		}

		$sql = "INSERT INTO  mv_ticket (u_id,r_id,sh_id,cl_id,mv_id,th_id,dist_id,sc_id,td_total,td_taxrate,td_gst,td_admin,td_cess,td_sc,td_cnt,td_entax) VALUES " . implode(",", $qry);
		// echo $sql;exit;
		$thobj->rawQuery($sql);
		echo json_encode(array("status" => "done"));
		break;
	case "getSoldDaily":
		if (!$_SESSION["LOGGED"]) {
			$out["status"] = "logout";
			$out["msg"] = "You are logged out please login again";
			echo json_encode($out);
			exit;
		}
		$scid = $_POST["scid"];
		$shid = $_POST["shid"];
		$thid = $_POST["thid"];
		$mvobj = new MysqliDb(HOST, USER, PWD, DB);
		$mvobj->where("cl.sc_id", $scid);
		$mvobj->where("cl.cl_status", 9, "!=");
		$scres = $mvobj->get("mv_class cl", null, "cl.sc_id,cl.cl_id,cl.cl_count,cl.cl_name,cl.cl_rate");
		foreach ($scres as $sc) {
			$classes[$sc["cl_id"]] = array("name" => $sc["cl_name"], "cnt" => $sc["cl_count"], "rate" => $sc["cl_rate"]);
		}
		$mvobj->where("sh_id", $shid);
		$tickar = $mvobj->get("mv_ticket", null, "cl_id,ROUND(td_total*td_cnt,2) AS gross,ROUND(td_admin*td_cnt,2) AS net,ROUND(td_entax*td_cnt,2) AS entax,td_cnt,mv_id");
		foreach ($tickar as $tick) {
			$tickets[$tick["cl_id"]] = array("gross" => $tick["gross"], "net" => $tick["net"], "ent" => $tick["entax"], "cnt" => $tick["td_cnt"]);
			$out["curshowmvid"] = $tick["mv_id"];
		}
		$mvobj->join("mv_mvtheatre mt", "mt.mm_id=mv.mm_id AND mt.mv_id=mv.mv_id");
		$mvobj->where("mt.th_id", $thid);
		$mvobj->where("mt.mm_id", $_COOKIE['movieid']);
		$mvobj->groupBy("mv.mv_id");
		$movies = $mvobj->get("mv_movie mv", null, "mv.mv_id,mv_title,mv_lang,mv_3d");
		foreach ($movies as $mv) {
			$jsnmovies[] = array("id" => $mv["mv_id"], "name" => "[" . $LANGAR[$mv["mv_lang"]] . " " . $VERSIONAR[$mv["mv_3d"]] . "] $mv[mv_title]");
		}
		$out["classes"] = $classes;
		$out["tickets"] = $tickets;
		$out["movies"] = $jsnmovies;
		$out["status"] = "done";
		echo json_encode($out);
		break;
	case "rpFields":
		$rdid = $_POST["rdid"];
		$typ = $_POST["typ"];
		$val = $_POST["val"];
		$rpobj = new MysqliDb(HOST, USER, PWD, DB);
		$rpobj->where("rpd_id", $rdid);
		$rpobj->update("mv_release_plan_detail", array($typ => $val));
		break;
endswitch;
