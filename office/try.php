<?php
include("../includes/config.php");
include("../includes/MysqliDb.php");
//ini_set("display_errors",1);
$obj=new MysqliDb(HOST,USER,PWD,DB);
$sql="SELECT * FROM `mv_theatre` WHERE th_id IN(220)";
$theatres=$obj->rawQuery($sql);
$thqry=[];
foreach($theatres as $th){
	$qry=[];
	foreach($th as $tf)
	{
		$qry[]="'$tf'";
	}
$thqry[]=implode(",", $qry);
	
}
//print_r($thqry);
echo "INSERT INTO `mv_theatre` (`th_id`, `th_email`, `th_mobile`, `th_gst`, `th_pan`, `th_ip`, `th_db`, `th_user`, `th_pwd`, `th_code`, `th_sname`, `th_lname`, `th_address`, `th_link`, `th_location`, `th_town`, `th_zone`, `th_district`, `th_ilocation`, `th_pg`, `th_pgkey`, `th_pgpwd`, `th_acc_id`, `th_senderid`, `th_smsuser`, `th_dlt`, `th_date`, `th_status`) VALUES(".str_replace("''", "NULL",implode("),(", $thqry)).");<br>";

$sql="SELECT * FROM mv_screen WHERE th_id IN(220)";
$screens=$obj->rawQuery($sql);
$scqry=[];
foreach($screens as $sc){
	$qry=[];
	foreach($sc as $sf)
	{
		$qry[]="'$sf'";
	}
$scqry[]=implode(",", $qry);
	
}
//print_r($scqry);
echo "INSERT INTO `mv_screen` (`sc_id`, `th_id`, `sc_sname`, `sc_name`, `sc_digital`, `sc_ac`, `sc_exp`, `sc_status`, `sc_rowseats`, `sc_resolution`) VALUES(".str_replace("''", "NULL",  implode("),(", $scqry)).");<br>";

$sql="SELECT * FROM mv_class WHERE sc_id IN (SELECT sc_id FROM mv_screen WHERE th_id IN(220))";
$classes=$obj->rawQuery($sql);
$clqry=[];
foreach($classes as $cl){
	$qry=[];
	foreach($cl as $cf)
	{
		$qry[]="'$cf'";
	}
$clqry[]=implode(",", $qry);
	
}
//print_r($clqry);
echo "INSERT INTO `mv_class` (`cl_id`, `sc_id`, `cl_sname`, `cl_name`, `cl_stcode`, `cl_count`, `cl_rate`, `cl_status`) VALUES(".str_replace("''", "NULL",implode("),(", $clqry)).");";

//echo $sql;

