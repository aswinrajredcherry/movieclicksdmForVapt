<?php
include("../includes/config.php");
include("../includes/MysqliDb.php");
include("../includes/functions.php");
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])){
		//die("cheating");
	}
$dlt=Array("ticket"=>"1307160860894800999","show"=>"1307163454627447507","fail"=>"1307161162838500394","pwd"=>"1307160861097624798","revenue"=>"1307161162832140548");

$action=$_REQUEST['action'];
switch($action):
case 'closeShow':
$shid=$_REQUEST["shid"];
$dt=$_REQUEST["dt"];
$tm=$_REQUEST["tm"];
$trd=$_REQUEST["thd"];
$mvttl=$_REQUEST["mvttl"];
$actfor=$_REQUEST["actfor"];
$screen=$_REQUEST["screen"];
$tkobj=new MysqliDb(HOST,USER,PWD,DB);
if($actfor==3){
$tkobj->where("sh.sh_id",$shid);
$tkobj->where("tp.sc_id",$screen);
$tkobj->where("tp.tp_type",Array(0,1,2,3,4,5,6,11,12),"IN");
$tkobj->join("mv_ticpricemaster tpm","tpm.tpm_id=tp.tpm_id");
$tkobj->join("mv_class cl","cl.cl_id=tp.cl_id");
$tkobj->join("mv_show sh","tpm.tpm_id=sh.tpm_id");
$charges=$tkobj->get("mv_ticketprice tp",null,"tp.tp_price,tp.cl_id,tp.tp_type,cl.cl_count,cl.cl_name");
foreach($charges as $charge){
	$seats[$charge["cl_id"]]=Array("cnt"=>$charge["cl_count"],"name"=>$charge["cl_name"]);
	$prices[$charge["cl_id"]][$charge["tp_type"]]=$charge["tp_price"];
}
$out["seats"]=$seats;
$out["prices"]=$prices;
$tkobj->where("sh_id",$shid);
$tottick=$tkobj->get("mv_ticket",null,"cl_id,td_type,td_cnt,td_total");
foreach($tottick as $tick){
$tickets[$tick["cl_id"]][$tick["td_type"]]=Array("cnt"=>$tick["td_cnt"],"ttl"=>$tick["td_total"]);	
} 
$out["tickets"]=$tickets;
$out["status"]="detail";
}
else if($actfor==1){
$tkobj->where("sh_id",$shid);
$submited=$tkobj->getValue("mv_ticket","COUNT(td_id)");
if($submited){
$tkobj->where("sh_id",$shid);
$tkobj->update("mv_show",Array("sh_status"=>1));
$tkobj->where("td.sh_id",$shid);
$sowarray=$tkobj->get("mv_ticket td",null,"td_total,td_cnt,td_type,cl_id");
$namcnt=0;
$oncnt=0;
$nmttl=0;$onttl=0;
foreach($sowarray as $rev){
if($rev["td_cnt"]>0){
if($rev["td_type"]==1){
$oncnt+=$rev["td_cnt"];	
$onttl+=($rev["td_cnt"]*$rev["td_total"]);
}else{
$namcnt+=$rev["td_cnt"];	
$nmttl+=($rev["td_cnt"]*$rev["td_total"]);
}
}
}
$out["status"]="done";
try{
$scobj=new MysqliDb(HOST,USER,PWD,DB);
$scobj->where("sc_id",$screen);
$scres=$scobj->getOne("mv_screen","sc_name,sc_exp");	
$smsbdy="Show closing report at Shadow Cinemas for $mvttl on $dt $tm @ $scres[sc_name].\n Offline : $namcnt/$nmttl  Online : $oncnt/$onttl Ticket Sold : ".($namcnt+$oncnt."/".$nmttl+$onttl)." www.movieclicks.in";

$smsuser=SMSUSER;
$sendrid=SENDEID;
//sendSMS("7012243734",$smsbdy,$smsuser,$sendrid,$dlt["show"]);
//sendSMS("9895041413",$smsbdy,$smsuser,$sendrid,$dlt["show"]);
sendSMS("9497390999",$smsbdy,$smsuser,$sendrid,$dlt["show"]);
$credit=ceil(strlen($smsbdy)/180);
$tkobj->where("sh_id",$shid);
$tkobj->update("mv_show",Array("sh_status"=>1));
$tkobj->insert("tbl_sms",Array("debit"=>$credit));
//echo $tkobj->getLastQuery();
$out["status"]="done";
//$out["sms"]=$smsbdy;
}catch(Exception $exp){
//echo $exp;
}
}
else{
$out["status"]="empty";
}
}


echo json_encode($out);exit;
break;
case "updateTicket":
$detscid=$_POST["detscid"];
$detshowid=$_POST["detshowid"];
$normalticks=$_POST["normaltick"];
$onlineticks=$_POST["onlinetick"];
$classar=$_POST["class"];
$chargear=$_POST["charge"];
$sql="INSERT INTO  mv_ticket (sc_id,sh_id,cl_id,td_total,td_taxrate,td_gst,td_admin,td_cess,td_sc,td_kfca,td_entax,td_type,td_cnt) VALUES ";
foreach($classar as $index=> $class){
	$charge=json_decode($chargear[$index],1);
	$gst=$charge[4]+$charge[5]+$charge[6];
	$ttl =$charge[0]+$charge[1]+$charge[2]+$charge[4]+$charge[5]+$charge[6]+$charge[11]+$charge[12];
	$qry[]="('$detscid','$detshowid','$class','$ttl','$charge[3]','$gst','$charge[0]','$charge[1]','$charge[2]','$charge[11]','$charge[12]',0,$normalticks[$index]),('$detscid','$detshowid','$class','$ttl','$charge[3]','$gst','$charge[0]','$charge[1]','$charge[2]','$charge[11]','$charge[12]',1,$onlineticks[$index])";
}
//echo implode(",", $qry);exit;
if($qry){
$sql.=implode(",", $qry)." ON DUPLICATE KEY UPDATE td_cnt=VALUES(td_cnt),td_total=VALUES(td_total),td_taxrate=VALUES(td_taxrate),td_gst=VALUES(td_gst),td_admin=VALUES(td_admin),td_cess=VALUES(td_cess),td_sc=VALUES(td_sc),td_kfca=VALUES(td_kfca),td_entax=VALUES(td_entax)";	
}
//echo $sql;exit;
$showobj=new MysqliDb(HOST,USER,PWD,DB);
$showobj->rawQuery($sql);
$out["status"]="done";
echo json_encode($out);
break;
endswitch;
?>