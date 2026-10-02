<?php
include("../includes/config.php");
include("../includes/MysqliDb.php");
include("../includes/functions.php");


if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])){
		die("cheating");
	}
$action=$_REQUEST['action'];
switch($action):
case "delrlsplan":
$delobj=new MysqliDb(HOST,USER,PWD,DB);
$delid=$_POST["delid"];

$sqlarray=Array("rp_status"=>9);
if($delid)
{
$delobj->where("rp_id",$delid); 
$delobj->where("rp_status",1,"!="); 
$delobj->update("mv_release_plan",$sqlarray);  
}
echo json_encode(Array("status"=>"done"));
break;
case "delTickSale":
$delobj=new MysqliDb(HOST,USER,PWD,DB);
$delid=$_POST["delid"];
$delsql="INSERT INTO mv_ticket_sale_delete (td_id,td_showtime,dist_id,th_id,sc_id,mv_id,td_cnt,td_net,td_gross,td_gst,td_entax,td_time,td_ctime,login_id) SELECT td_id,td_showtime,dist_id,th_id,sc_id,mv_id,td_cnt,td_net,td_gross,td_gst,td_entax,td_time'".date("Y-m-d H:i:s")."',$_SESSION[LOGID] FROM mv_ticket_sale WHERE td_id IN ($delid)";
$delobj->rawQuery($delsql);
$delobj->where("td_id",$delid);
$delobj->delete("mv_ticket_sale");
echo json_encode(Array("status"=>"done"));

break;
case "delTick":
$delobj=new MysqliDb(HOST,USER,PWD,DB);
$delid=$_POST["delid"];
$deluer=$_SESSION["RPUSER"]??-1;
$delsql="INSERT INTO mv_ticket_delete (td_id, sh_id, td_showtime, td_numint, td_numstr, cl_id, sc_id, td_total, td_taxrate, td_gst, td_admin, td_cess, td_sc, td_extra, td_td, td_kfca, td_entax, td_type, td_cnt, td_time, td_status, mv_id, th_id, dist_id, r_id, u_id, d_uid) SELECT td_id, sh_id, td_showtime, td_numint, td_numstr, cl_id, sc_id, td_total, td_taxrate, td_gst, td_admin, td_cess, td_sc, td_extra, td_td, td_kfca, td_entax, td_type, td_cnt, '".date("Y-m-d H:i:s")."', td_status, mv_id, th_id, dist_id, r_id, u_id, '$deluer' FROM mv_ticket WHERE sh_id IN ($delid)";
$showsql="INSERT INTO  mv_show_delete (sh_id,th_id,sc_id,mv_id,sh_date,sh_ftime,sh_status) SELECT sh_id,th_id,sc_id,mv_id,sh_date,sh_ftime,sh_status FROM mv_show WHERE sh_id=$delid ON DUPLICATE KEY UPDATE sh_date=VALUES(sh_date),sh_ftime=VALUES(sh_ftime),th_id=values(th_id),sc_id=VALUES(sc_id),mv_id=VALUES(mv_id)";
$delobj->rawQuery($showsql);
$delobj->rawQuery($delsql);
$delobj->where("sh_id",$delid);
$delobj->delete("mv_ticket");
$delobj->where("sh_id",$delid);
$delobj->delete("mv_show");
echo json_encode(Array("status"=>"done"));

break;
case "deldistributor":
$delobj=new MysqliDb(HOST,USER,PWD,DB);
$delid=$_POST["delid"];

$sqlarray=Array("dist_status"=>9);
if($delid)
{
$delobj->where("dist_id",$delid); 
$delobj->update("mv_distributor",$sqlarray);  
}
break;
case "delmovvmap":
$delobj=new MysqliDb(HOST,USER,PWD,DB);
$delid=$_POST["delid"];

if($delid)
{
$delobj->where("md_id",$delid); 
$delobj->delete("mv_mmdistributor");  
}


echo json_encode(Array("status"=>"done"));
break;
case "delmovie":
$delobj=new MysqliDb(HOST,USER,PWD,DB);
$delid=$_POST["delid"];

$sqlarray=Array("mm_status"=>9);
if($delid)
{
$delobj->where("mm_id",$delid); 
$delobj->update("mv_moviemaster",$sqlarray);  
}
echo json_encode(Array("status"=>"done"));
break;
case "deltheatre":
$delobj=new MysqliDb(HOST,USER,PWD,DB);
$delid=$_POST["delid"];

$sqlarray=Array("th_status"=>9);
if($delid)
{
$delobj->where("th_id",$delid); 
$delobj->update("mv_theatre",$sqlarray);  
}
echo json_encode(Array("status"=>"done"));
break;

case "deldcr":
$delobj=new MysqliDb(HOST,USER,PWD,DB);
$delid=$_POST["delid"];
if($delid)
{
$chobj=new MysqliDb(HOST,USER,PWD,DB);
$chobj->where("dm_id",$delid);
$chobj->delete("mv_dcrmaster");
if($chobj->getLastError())
{
$out["status"]="error";	
}
else
{
$out["status"]="done";
}	
}
echo json_encode($out);
break;
case "delcharge":
$delchid=$_POST["delid"];
if($delchid)
{
$chobj=new MysqliDb(HOST,USER,PWD,DB);
$chobj->where("tpm_id",$delchid);
$chobj->delete("mv_ticpricemaster");
$chobj->where("tpm_id",$delchid);
$chobj->delete("mv_ticketprice");
if($chobj->getLastError())
{
$out["status"]="error";	
}
else
{
$out["status"]="done";
}	
}
echo json_encode($out);
break;
/*DELETE EMPLOYEE*/	
case 'delemployees':
//print_r($_POST);exit;
$delId=$_POST['delid'];
$delobj=new MysqliDb(HOST,USER,PWD,DB);
$delobj->where("u_id",$delId);
$delobj->update("mv_user",Array("u_status"=>9));
if(!$delobj->getLastError()){
	echo json_encode(Array("status"=>"done"));
}
else{
	echo json_encode(Array("status"=>"error"));
}
	break;
/*DELETE EMPLOYEE ENDS*/

/*DELETE REP*/	
case 'delrep':
//print_r($_POST);exit;
$delId=$_POST['delid'];
$delobj=new MysqliDb(HOST,USER,PWD,DB);
$delobj->where("r_id",$delId);
$delobj->update("mv_rep",Array("r_status"=>9));
if(!$delobj->getLastError()){
	echo json_encode(Array("status"=>"done"));
}
else{
	echo json_encode(Array("status"=>"error"));
}
	break;
/*DELETE REP ENDS*/

/*DELETE User Type */
case 'delusertype':
$delId=$_POST['delid'];
$delobj=new MysqliDb(HOST,USER,PWD,DB);
$delobj->where('ut_id',$delId);
$delobj->delete("mv_utype");
if(!$delobj->getLastError()){
	echo json_encode(Array("status"=>"done"));
}
else{
	echo json_encode(Array("status"=>"error"));
}
break;
/*DELETE User Type ENDS*/
/*DELETE  SHOWS STARTS*/
case "delshows":
$delid=$_POST["delid"];

$delobj=new MysqliDb(HOST,USER,PWD,DB);
/******************CODE SHOULD COME TO CHECK IS THERE ANY BOOKING DONE FOR THIS SHOW *********************/
$delobj->where("sh_id",explode(",",$delid),"IN"); 
$booked = $delobj->getValue ("mv_ticket_detail", "tm_id");

if(!$booked)
{
	
if($delid)
{
$delobj->where("sh_id",explode(",",$delid),"IN"); 
$delobj->delete("mv_show"); 
//echo $delobj->getLastQuery(); 
$out["status"]="done";	
}

}
else
{
$out["error"]="Error!! Tickets booked for this show. Cancel the tickets first";	

}
echo json_encode($out);
break;
/*DELETE SHOWS ENDS*/
case"delpes":
$peid=$_POST["delid"];
$peobj=new MysqliDb(HOST,USER,PWD,DB);
$peobj->where("pm_id",$peid);
$peobj->delete("mv_pes_master");
$peobj->where("pm_id",$peid);
$peobj->delete("mv_pes_detail");
if($peobj->getLastError())
{
$out["status"]="error";	
}
else
{
$out["status"]="done";
}
echo json_encode($out);
break;
case"delattachment":
$mfid=$_POST["delid"];
$tachobj=new MysqliDb(HOST,USER,PWD,DB);
$tachobj->where("mf_id",$mfid);
$file=$tachobj->getvalue("mv_files","mf_file");
$tachobj->where("mf_id",$mfid);
$tachobj->delete("mv_files");
if($tachobj->getLastError())
{
$out["status"]="error"; 
}
else
{
$out["status"]="done";
unlink("../uploads/$file");
}
echo json_encode($out);
break;
endswitch;