<?php
include("../includes/config.php");
include("../includes/MysqliDb.php");
include("../includes/functions.php");
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])){
		//die("cheating");
	}
$action=$_REQUEST['action'];
switch($action):

case"mangerShow":
$thobj=new MysqliDb(HOST,USER,PWD,DB);
$id=$_POST["saleId"];
$txtdt=$_POST["inptDt"];
$shtm=$_POST["inptStime"];
$showtime=date("Y-m-d H:i:s",strtotime("$txtdt $shtm"));
$movie=$_POST["inptMv"];
$admins=$_POST["clsadmin"];
$screen=$_POST["inptSc"];
$sold=$_POST["inptSold"];
$net=$_POST["inptNet"];
$gross=$_POST["inptGross"];
$entax=0;
$thid=$_POST["inptTh"];
$distid=$_SESSION["DIST"];
if(!$distid){
echo json_encode(Array("status"=>"logout","msg"=>"Session expired Please login again"));
exit;
}
$showsql=Array("td_showtime"=>$showtime,"dist_id"=>$distid,"th_id"=>$thid,"sc_id"=>$screen,"mv_id"=>$movie,"td_cnt"=>$sold,"td_net"=>$net,"td_gross"=>$gross);
if($id)
{
$thobj->where("td_id",$id);
$thobj->update("mv_ticket_sale",$showsql);
}else{
$shid=$thobj->insert("mv_ticket_sale",$showsql);
}
$out["status"]="done";
$out["msg"]="Show details updated successfully";
//$out["qry"]=$thobj->getLastQuery();
echo json_encode($out);
break;
case "validateShotime":
$thobj=new MysqliDb(HOST,USER,PWD,DB);
$thid=$_SESSION["THUSER"];
if(!$thid){
echo json_encode(Array("status"=>"logout","msg"=>"Session expired Please login again"));
exit;
}
$txtdt=date("Y-m-d H:i:s",strtotime($_POST["txtdt"]." ".$_POST["txtTime"]));
$screen=$_POST["selScreen"];
$thobj->where("sc_id",$screen);
$thobj->where("sh_ftime",$txtdt);
$exist=$thobj->getValue("mv_show","COUNT(sh_id)");
echo json_encode(Array("status"=>"done","exist"=>$exist));
break;
case "getShowdetail":
$shid=$_POST["shid"];
$thobj=new MysqliDb(HOST,USER,PWD,DB);
$thobj->where("td.sh_id",$shid);
$thobj->join("mv_class cl","cl.cl_id=td.cl_id");
$data=$thobj->get("mv_ticket td",null,"td.td_total,td.td_gst,td.td_entax,td.td_admin,td.td_cess,td.td_sc,td.td_cnt,cl.cl_name,cl.cl_id");
$out["data"]=$data;
$out["status"]="done";
echo json_encode($out);
break;
case"dcrPercent":
$dmid=$_POST["dmid"];
$percent=$_POST["txtPrcent"]?$_POST["txtPrcent"]:0;
$bata=$_POST["txtBata"]?$_POST["txtBata"]:0;
$mvid=$_POST["mvid"];
$thid=$_POST["thid"];
$dmdate=$_POST["dmdate"];
$distid=$_POST["distid"];
$thobj=new MysqliDb(HOST,USER,PWD,DB);
$data = Array ("th_id" => $thid,"mv_id" => $mvid,"dm_bata"=>$bata,"dm_percent"=>$percent,"dm_date"=>$dmdate,"dist_id"=>$distid,"updated_at" => $thobj->now());
$updateColumns = Array ("updated_at","dm_date","mv_id","th_id","dm_bata","dm_percent");
$thobj->onDuplicate($updateColumns,"dm_id");
$dmid = $thobj->insert ('mv_dcrmaster', $data);
echo json_encode(Array("status"=>"done","dmid"=>$dmid));
//    
break;
case "updateDetails":
$thobj=new MysqliDb(HOST,USER,PWD,DB);
$shid=$_POST["shDetailId"];
$soldar=$_POST["inptSold"];
//$grossar=$_POST["inptGross"];
$netar=$_POST["inptNet"];
$gstar=$_POST["inptGst"];
$classar=$_POST["inptCls"];
$entaxar=$_POST["inptEnt"];
foreach($classar as $key=>$cls){
$gst=$gstar[$key]?$gstar[$key]:0;
$admin=$netar[$key]?$netar[$key]:0;
$cnt=$soldar[$key]?$soldar[$key]:0;
$ent=$entaxar[$key]?$entaxar[$key]:0;
$gross=$admin+$gst+$ent+5;
$qry[]="($shid,$cls,$gross,$gst,$gst,$admin,$cnt,$ent)";
}
if($qry){
$sql="INSERT INTO mv_ticket (sh_id,cl_id,td_total,td_taxrate,td_gst,td_admin,td_cnt,td_entax)VALUES ".implode(",",$qry)." ON DUPLICATE KEY UPDATE sh_id=VALUES(sh_id),cl_id=VALUES(cl_id),td_total=VALUES(td_total),td_admin=VALUES(td_admin),td_taxrate=VALUES(td_taxrate),td_gst=VALUES(td_gst),td_cnt=VALUES(td_cnt),td_entax=VALUES(td_entax)";
$thobj->rawQuery($sql);
//echo $sql;
}
echo json_encode(Array("status"=>"done"));
break;
case"changePwd":
$thPwdid=$_POST["thPwdid"];
$pwd=md5($_POST["txtEmpPwd"]);
$empobj=new MysqliDb(HOST,USER,PWD,DB);
$empobj->where("th_id",$thPwdid);
$empobj->update("mv_theatre",Array("th_pwd"=>$pwd));
//echo $empobj->getLastQuery();
echo json_encode(Array("status"=>"done"));
break;
case "getPending":
//ini_set("display_errors",1);
$date=$_POST['dat'];
$dcobj=new MysqliDb(HOST,USER,PWD,DB);
$theateres=Array();
$distqry=$_SESSION['DIST']?" AND td.dist_id = '$_SESSION[DIST]'":"";
$mvqry=$_COOKIE["movieid"]?" WHERE mv.mv_id='$_COOKIE[movieid]'":"";
$collrptarr="SELECT mv.mv_title,COUNT(DISTINCT sh.sh_id) AS cnt,th.th_sname,th.th_district,th.th_town,th.th_zone FROM mv_mvtheatre mth JOIN mv_theatre th ON th.th_id=mth.th_id  LEFT JOIN mv_movie mv ON mv.mv_id=mth.mv_id  LEFT JOIN mv_show sh ON th.th_id=sh.th_id AND sh.sh_ftime LIKE '$date%' LEFT JOIN mv_ticket td ON td.sh_id=sh.sh_id  $distqry $mvqry GROUP BY th.th_id,mv.mv_title,th.th_sname,th.th_district,th.th_town,th.th_zone  HAVING cnt<4  ORDER BY cnt,th_sname ASC";
//echo $collrptarr;exit;
$pending=$dcobj->rawQuery($collrptarr);
foreach($pending as $index=>$th){
$theateres[]=Array($index+1,$th["th_zone"],$th["th_district"],$th["th_sname"],$th["mv_title"],$th["cnt"]);
}
$out["data"]=array_values($theateres);
echo json_encode($out);
break;
case "setMovCook":
$movid=$_POST["mvid"];
setcookie("movieid", $movid, time() + (86400 * 30), "/"); // 86400 = 1 day
$out["status"]="done";
echo json_encode($out);
break;
endswitch;
?>