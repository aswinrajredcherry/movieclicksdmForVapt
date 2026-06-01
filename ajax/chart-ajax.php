<?php
include("../includes/config.php");
include("../includes/MysqliDb.php");
include("../includes/functions.php");
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
	//die("cheating");
}
// ini_set("display_errors", 1);
$action = $_REQUEST['action'];
switch ($action):
	case "auience":
		$chartobj = new MysqliDb(HOST, USER, PWD, DB);
		$mvidar = array();
		if ($_COOKIE["movieid"]) {
			$chartobj->where("mm_id", $_COOKIE["movieid"]);
			$mvidar = $chartobj->getValue("mv_movie", "mv_id", null);
			$chartobj->where("tm.mv_id", $mvidar, "IN");
		}
		if ($_SESSION['UTYPE'] != 8) {
			$chartobj->join("mv_usertheatre ut", "ut.th_id=tm.th_id AND ut.u_id='$_SESSION[LOGGED]'");
		}
		$chartobj->orderBy("d.dst_id", "ASC");
		$chartobj->groupBy("label,d.dst_id");
		$chartobj->join("mv_theatre th", "th.th_id=tm.th_id");
		$chartobj->join("mv_district d", "d.dst_id=th.th_district");
		$res["data"] = $chartobj->get("mv_ticket tm", null, "d.dst_name as label,SUM(td_cnt) AS value");
		$res["status"] = "done";
		echo json_encode($res, JSON_NUMERIC_CHECK);
		break;


	case "shows":
		$chartobj = new MysqliDb(HOST, USER, PWD, DB);
		$mvidar = array();
		if ($_COOKIE["movieid"]) {
			$chartobj->where("mm_id", $_COOKIE["movieid"]);
			$mvidar = $chartobj->getValue("mv_movie", "mv_id", null);
			$chartobj->where("sh.mv_id", $mvidar, "IN");
		}
		$chartobj->orderBy("d.dst_id", "ASC");
		$chartobj->groupBy("label,d.dst_id");
		$chartobj->join("mv_theatre th", "th.th_id=sh.th_id");
		$chartobj->join("mv_district d", "d.dst_id=th.th_district");
		if ($_SESSION['UTYPE'] != 8) {
			$chartobj->join("mv_usertheatre ut", "ut.th_id=th.th_id AND ut.u_id='$_SESSION[LOGGED]'");
		}
		$res["data"] = $chartobj->get("mv_show sh", null, "d.dst_name as label,COUNT(sh_id) AS value");
		$res["status"] = "done";
		echo json_encode($res, JSON_NUMERIC_CHECK);
		break;
	case "gross":
		$chartobj = new MysqliDb(HOST, USER, PWD, DB);

		if ($_COOKIE["movieid"]) {
			$chartobj->where("mm_id", $_COOKIE["movieid"]);
			$mvidar = $chartobj->getValue("mv_movie", "mv_id", null);
			$chartobj->where("tm.mv_id", $mvidar, "IN");
		}
		if ($_SESSION['UTYPE'] != 8) {
			$chartobj->join("mv_usertheatre ut", "ut.th_id=tm.th_id AND ut.u_id='$_SESSION[LOGGED]'");
		}
		$chartobj->orderBy("d.dst_id", "ASC");
		$chartobj->groupBy("label,d.dst_id");
		$chartobj->join("mv_theatre th", "th.th_id=tm.th_id");
		$chartobj->join("mv_district d", "d.dst_id=th.th_district");
		$res["data"] = $chartobj->get("mv_ticket tm", null, "d.dst_name as label,ROUND(SUM(td_cnt*td_total),2) AS value");
		$res["status"] = "done";
		// echo $chartobj->getLastQuery();
		echo json_encode($res, JSON_NUMERIC_CHECK);
		break;
	case "net":
		$chartobj = new MysqliDb(HOST, USER, PWD, DB);
		$mvidar = array();
		if ($_COOKIE["movieid"]) {
			$chartobj->where("mm_id", $_COOKIE["movieid"]);
			$mvidar = $chartobj->getValue("mv_movie", "mv_id", null);
			$chartobj->where("tm.mv_id", $mvidar, "IN");
		}
		if ($_SESSION['UTYPE'] != 8) {
			$chartobj->join("mv_usertheatre ut", "ut.th_id=tm.th_id AND ut.u_id='$_SESSION[LOGGED]'");
		}
		$chartobj->orderBy("d.dst_id", "ASC");
		$chartobj->groupBy("label,d.dst_id");
		$chartobj->join("mv_theatre th", "th.th_id=tm.th_id");
		$chartobj->join("mv_district d", "d.dst_id=th.th_district");
		$res["data"] = $chartobj->get("mv_ticket tm", null, "d.dst_name as label,ROUND(SUM(td_cnt*td_admin),2) AS value");
		$res["status"] = "done";
		echo json_encode($res, JSON_NUMERIC_CHECK);
		break;
	case "theatre":
		$chartobj = new MysqliDb(HOST, USER, PWD, DB);
		$mvidar = array();
		if ($_COOKIE["movieid"]) {
			$chartobj->where("mm_id", $_COOKIE["movieid"]);
			$mvidar = $chartobj->getValue("mv_movie", "mv_id", null);
			$mvqry = "AND sh.mv_id IN(" . implode(",", $mvidar) . ")";
		}
		$chartobj->orderBy("d.dst_id", "ASC");
		$chartobj->groupBy("label,d.dst_id");
		if ($_SESSION['UTYPE'] != 8) {
			$chartobj->join("mv_usertheatre ut", "ut.th_id=th.th_id AND ut.u_id='$_SESSION[LOGGED]'");
		}
		$chartobj->join("mv_theatre th", "d.dst_id=th.th_district");
		$chartobj->join("mv_show sh", "th.th_id=sh.th_id $mvqry AND sh.sh_date LIKE '" . date("Y-m-d") . "'", "LEFT");
		$res["data"] = $chartobj->get("mv_district d", null, "d.dst_name as label,COUNT(DISTINCT sh.th_id) AS value");
		$res["status"] = "done";
		echo json_encode($res, JSON_NUMERIC_CHECK);
		break;
	case "screen":
		$chartobj = new MysqliDb(HOST, USER, PWD, DB);
		$mvidar = array();
		if ($_COOKIE["movieid"]) {
			$chartobj->where("mm_id", $_COOKIE["movieid"]);
			$mvidar = $chartobj->getValue("mv_movie", "mv_id", null);
			$mvqry = "AND sh.mv_id IN(" . implode(",", $mvidar) . ")";
		}
		$chartobj->orderBy("d.dst_id", "ASC");
		$chartobj->groupBy("label,d.dst_id");
		$chartobj->join("mv_theatre th", "d.dst_id=th.th_district");
		if ($_SESSION['UTYPE'] != 8) {
			$chartobj->join("mv_usertheatre ut", "ut.th_id=th.th_id AND ut.u_id='$_SESSION[LOGGED]'");
		}
		$chartobj->join("mv_show sh", "th.th_id=sh.th_id $mvqry AND sh.sh_date LIKE '" . date("Y-m-d") . "'", "LEFT");
		$res["data"] = $chartobj->get("mv_district d", null, "d.dst_name as label,COUNT(DISTINCT sh.sc_id) AS value");
		$res["status"] = "done";
		echo json_encode($res, JSON_NUMERIC_CHECK);
		break;
	/*GET TOP TEN MOVIES*/
	case 'topTenGrs':
		break;
		$chartobj = new MysqliDb(HOST, USER, PWD, DB);
		$mvidar = array();
		if ($_COOKIE["movieid"]) {
			$chartobj->where("mm_id", $_COOKIE["movieid"]);
			$mvidar = $chartobj->getValue("mv_movie", "mv_id", null);
			$chartobj->where("tm.mv_id", $mvidar, "IN");


		}
		// if ($_SESSION['UTYPE'] != 8) {
		$chartobj->join("mv_usertheatre ut", "ut.th_id=tm.th_id AND ut.u_id='$_SESSION[LOGGED]'");


		// }
		$chartobj->orderBy("grs", "DESC");
		$chartobj->groupBy("mv");
		$chartobj->join("mv_show sh", "sh.sh_id=tm.sh_id");
		$chartobj->join("mv_theatre th", "th.th_id=tm.th_id");
		$res = $chartobj->JsonBuilder()->get("mv_ticket tm", 25, "th.th_sname as mv,SUM(td_cnt*td_total) AS grs");
		echo $chartobj->getLastQuery();
		exit;
		// echo "testtt";
		echo $res;
		break;
	/*GET TOP TEN MOVIES ENDS*/
	case 'bookChart':
		$opt = $_POST['opt'];
		$chartobj = new MysqliDb(HOST, USER, PWD, DB);
		switch ($opt) {
			case "Shows":
				$mvidar = array();
				if ($_COOKIE["movieid"]) {
					$chartobj->where("mm_id", $_COOKIE["movieid"]);
					$mvidar = $chartobj->getValue("mv_movie", "mv_id", null);
					$chartobj->where("sh.mv_id", $mvidar, "IN");
				}
				$chartobj->groupBy("sh_date");
				$chartobj->join("mv_theatre th", "th.th_id=sh.th_id");
				if ($_SESSION['UTYPE'] != 8) {
					$chartobj->join("mv_usertheatre ut", "ut.th_id=th.th_id AND ut.u_id='$_SESSION[LOGGED]'");
				}
				$res = $chartobj->get("mv_show sh", null, "DATE_FORMAT(sh.sh_date,'%d  %M,%Y') as mnth,COUNT(sh_id) AS value");
				break;
			case "Audience":
				$optsql = $opt == "Gross" ? "ROUND(SUM(td_cnt*td_total),2) as value" : "SUM(td_cnt) as value";
				$today = date("Y-m-d");
				$mvidar = array();
				if ($_COOKIE["movieid"]) {
					$chartobj->where("mm_id", $_COOKIE["movieid"]);
					$mvidar = $chartobj->getValue("mv_movie", "mv_id", null);
					$chartobj->where("tm.mv_id", $mvidar, "IN");
				}
				if ($_SESSION['UTYPE'] != 8) {
					$chartobj->join("mv_usertheatre ut", "ut.th_id=tm.th_id AND ut.u_id='$_SESSION[LOGGED]'");
				}
				$chartobj->groupBy("sh_date");
				$chartobj->join("mv_show sh", "sh.sh_id=tm.sh_id");
				$res = $chartobj->get("mv_ticket tm", null, "$optsql,DATE_FORMAT(sh.sh_date,'%d  %M,%Y') as mnth");
				break;
		}//echo $chartobj->getLastQuery();

		echo json_encode($res);
		break;
	case "todayTotshare":
		break;
	case "share":
		$mvidar = array();
		$chartobj = new MysqliDb(HOST, USER, PWD, DB);
		$chartobj->where("mm_id", $_COOKIE["movieid"]);
		$mvidar = $chartobj->getValue("mv_movie", "mv_id", null);
		$chartobj->where("td.mv_id", $mvidar, "IN");
		if ($_SESSION['UTYPE'] != 8) {
			$chartobj->join("mv_usertheatre ut", "ut.th_id=tm.th_id AND ut.u_id='$_SESSION[LOGGED]'");
		}
		if ($_POST["today"]) {
			$chartobj->where("sh.sh_date", date("Y-m-d"), "LIKE");
		}
		if ($_SESSION['UTYPE'] != 8) {
			$chartobj->join("mv_usertheatre ut", "ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'");
		}
		$chartobj->groupBy("dm.dm_date,dm.dm_percent,dm.dm_bata");
		$chartobj->join("mv_show sh", "sh.sh_id = td.sh_id");
		$chartobj->join("mv_dcrmaster dm", "dm.dist_id = td.dist_id AND td.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date AND sh.th_id=dm.th_id");
		$shreslt = $chartobj->get("mv_ticket td", null, "COUNT(sh.sh_id) as scnt,SUM(td.td_cnt) AS cnt,SUM(td.td_total*td.td_cnt) AS gross,SUM((td.td_admin*td.td_cnt)) AS net,SUM(dm.dm_bata+dm.dm_kfc) AS totot,dm.dm_percent");
		//$out["qry"]=$chartobj->getLastQuery();
		$share = 0;
		foreach ($shreslt as $shr) {
			$net = $shr["net"];
			$scnt = $shr["scnt"];
			$otamt = $shr["scnt"] ? $shr["totot"] / $shr["scnt"] : $shr["totot"];
			$prc = $shr["dm_percent"];
			$share += ($net - $otamt) * ($prc / 100);
		}
		$share = $share ? $share / 100000 : 0;
		$out["share"] = IND_money_format(round($share, 2)) . " L";
		echo json_encode($out);
		break;
	case "totalshare":
	case "todayshare":
		$mvidar = array();
		$chartobj = new MysqliDb(HOST, USER, PWD, DB);
		$chartobj->where("mm_id", $_COOKIE["movieid"]);
		$mvidar = $chartobj->getValue("mv_movie", "mv_id", null);
		$chartobj->where("td.mv_id", $mvidar, "IN");
		if ($action == "todayshare") {
			$chartobj->where("sh.sh_date", date("Y-m-d"), "LIKE");
		}
		if ($_SESSION['UTYPE'] != 8) {
			$chartobj->join("mv_usertheatre ut", "ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'");
		}
		$chartobj->join("mv_theatre th", "th.th_id=td.th_id");

		$chartobj->join("mv_district d", "d.dst_name=th.th_district");
		$chartobj->orderBy("d.dst_id", "ASC");
		$chartobj->groupBy("dm.dm_date,dm.dm_percent,dm.dm_bata,d.dst_name,d.dst_id");
		$chartobj->join("mv_show sh", "sh.sh_id = td.sh_id");
		$chartobj->join("mv_dcrmaster dm", "dm.dist_id = td.dist_id AND td.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date AND sh.th_id=dm.th_id");
		$shreslt = $chartobj->get("mv_ticket td", null, "COUNT(sh.sh_id) as scnt,SUM(td.td_cnt) AS cnt,SUM(td.td_total*td.td_cnt) AS gross,SUM((td.td_admin*td.td_cnt)) AS net,SUM(dm.dm_bata+dm.dm_kfc) AS totot,dm.dm_percent,d.dst_name,d.dst_id");
		$share = 0;
		foreach ($shreslt as $shr) {
			$net = $shr["net"];
			$scnt = $shr["scnt"];
			$otamt = $shr["scnt"] ? $shr["totot"] / $shr["scnt"] : $shr["totot"];
			$prc = $shr["dm_percent"];
			$dshare[$shr["dst_id"]] += ($net - $otamt) * ($prc / 100);
			$shdist[$shr["dst_id"]] = $shr["dst_name"];
		}
		foreach ($dshare as $dist => $sh) {
			$data[] = array("label" => $shdist[$dist], "value" => round($sh), 2);
		}
		$out["data"] = $data;

		echo json_encode($out);
		break;
endswitch;
?>