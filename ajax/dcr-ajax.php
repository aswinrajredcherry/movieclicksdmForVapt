<?php
include("../includes/config.php");
include("../includes/MysqliDb.php");
include("../includes/functions.php");
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])){
die("cheating");
}
$action=$_REQUEST['action'];
switch($action):
case"getAllMovie":
$dt=$_POST["date"];
$mvobj=new MysqliDb(HOST,USER,PWD,DB);
$mvobj->where("sh_date",date("Y-m-d",strtotime($dt)));
$mvobj->join("mv_show sh","sh.mv_id=mv.mv_id");
$mvobj->groupBy("mv.mv_id");
$mvobj->groupBy("sh.sc_id");
$mvar=$mvobj->get("mv_movie mv",null,"sh.sc_id,mv.mv_title,mv.mv_id");
//echo $mvobj->getLastQuery();
echo json_encode($mvar);
break;
case "getShow":
$dt=date("Y-m-d",strtotime($_POST["dt"]));
$mvid=$_POST["mvid"];
$scr=$_POST["scr"];
$dcobj=new MysqliDb(HOST,USER,PWD,DB);
$dcobj->where("dm_date",$dt);
$dcobj->where("mv_id",$mvid);
$dcobj->where("sc_id",$scr);
$cnt=$dcobj->getValue("mv_dc_master","COUNT(dm_id)");
if($cnt>0){
$out["status"]="exist";	
$out["msg"]="DCR for the specified show already created.";	
}else{
$dcobj->where("sh_date",$dt,"<");	
$dcobj->where("sh_dcr",0);	
$dcobj->where("sc_id",$scr);	
$empty=$dcobj->getValue("mv_show","COUNT(sh_id)");
if($empty>0){
$out["status"]="exist";	
$out["msg"]=$empty." show(s) yet to generate DCR";	
}else{
$dcobj->where("sh.sh_date",$dt);	
$dcobj->where("sh.sc_id",$scr);	
$dcobj->where("sh.mv_id",$mvid);
$dcobj->where("sh.sh_status",1,"!=");
$open=$dcobj->getValue("mv_show sh","GROUP_CONCAT(DATE_FORMAT(sh_ftime,'%h:%i %p'))");
if($open){
$out["status"]="exist";	
$out["msg"]=$open." show(s) yet to close";	
}else{	
//ini_set("display_errors",1);

$dcobj->where("sh.sh_date",$dt);	
$dcobj->where("sh.sc_id",$scr);	
$dcobj->where("sh.mv_id",$mvid);
//$dcobj->where("td.td_status",1);
$dcobj->join("mv_show sh","sh.sc_id=cl.sc_id","LEFT");
$dcobj->join("mv_ticket td","td.sh_id=sh.sh_id AND cl.cl_id=td.cl_id","LEFT");
$dcobj->groupBy("sh.sh_id");
$dcobj->groupBy("cl.cl_id");
$dcobj->orderBy("sh.sh_ftime","ASC");
$shar=$dcobj->get("mv_class cl",null,"sh.sh_id,sh.sh_ftime,SUM(td.td_cnt)AS ticket,0 AS fcnt,cl.cl_id,cl.cl_sname,cl.cl_stcode");
//$out["qry"]=$dcobj->getLastQuery();
$dcobj->where("sc_id",$scr);
$dcobj->groupBy("dc_class");
$counter=$dcobj->get("mv_dc_count",null,"MAX(dc_count) AS cnt,dc_class");
//echo $dcobj->getLastQuery();
foreach ($counter as $index => $cntr) {
$totcnt[$cntr["dc_class"]]=	$cntr["cnt"];
}

//print_r($shar);
foreach ($shar as $key => $value) {
$shows[$value["sh_id"]]=Array("ftime"=>date("d-m-Y h:i a",strtotime($value["sh_ftime"])));
$ticcnt[$value["sh_id"]][$value["cl_id"]]=Array("name"=>$value["cl_sname"],"fcnt"=>$value["fcnt"],"cnt"=>$value["ticket"],"code"=>$value["cl_stcode"]);
}

$out["status"]="done";
$out["show"]=$shows;	
$out["scnt"]=$ticcnt;	
$out["cnt"]=$totcnt;	
}
}
}
echo json_encode($out);
break;
case "writeDCR":
//ini_set("display_errors", 1);
$rpdate=date("Y-m-d",strtotime($_POST["txtDate"]));
$screen=$_POST["selScreen"];
$mov=$_POST["selMovie"];
$inr=$_POST["txtInr"]?$_POST["txtInr"]:0;
$atax=$_POST["txtAtax"]?$_POST["txtAtax"]:0;
$kfc=$_POST["txtKfc"];
$rep=$_POST["txtRep"]?$_POST["txtRep"]:0;
$dist=$_POST["txtDist"]?$_POST["txtDist"]:0;
$showarray=array_values($_POST["txtShow"]);
$fnoarray=$_POST["txtFsino"];
$lnoarray=$_POST["txtLsino"];
$scntarray=$_POST["txtTcount"];
$txtStime=$_POST["txtStime"];
$txtFcount=$_POST["txtFcount"];
$totcount=0;
$gtotamt=0;
$gtottax=0;
$gtotcount=0;
$dcobj=new MysqliDb(HOST,USER,PWD,DB);
$dcobj->startTransaction();
$dcobj->where("mv_id",$mov);
$dcobj->where("dm_date",$rpdate);
$dcobj->where("sc_id",$screen);
$chkexist=$dcobj->getValue("mv_dc_master","COUNT(dm_id)");
if($chkexist>0){
$out["status"]="exists";
}
else{
/*NO REPORT GENERATED FOR THE SAME MOVIE ON SAME DAY*/	
$chrgeobj=new MysqliDb(HOST,USER,PWD,DB);
$chrgeobj->where("td.sh_id",$showarray,"IN");
$chrgeobj->groupBy("td.td_admin,td.td_cess,td.td_sc,td.td_gst,td.td_kfca ,td.td_entax ,td.td_taxrate ,td.sh_id,td.cl_id");
//$chrgeobj->groupBy("td.cl_id");
$chrgeobj->join("mv_show sh","sh.sh_id=td.sh_id");
$chrgeobj->orderBy("sh.sh_ftime");
$ticketarray=$chrgeobj->get("mv_ticket td",null,"td.td_admin,td.td_cess,td.td_sc,td.td_gst,td.td_kfca AS kfca,td.td_entax AS entax,td.td_taxrate AS tax,td.sh_id,td.cl_id,SUM(td.td_cnt)AS td_cnt,DATE_FORMAT(sh.sh_ftime,'%d-%m-%Y %h %i %p') as shtime");

//print_r($scntarray);
//echo $chrgeobj->getLastQuery();exit;


if($chrgeobj->count){
foreach($ticketarray as $index=>$ticket):
	$show=$ticket["sh_id"];
	$key=$ticket["cl_id"];
	$crcnt=$ticket["td_cnt"];
	$crfcnt=0;
	$admin=round($ticket["td_admin"],2);
	$gst=round($ticket["td_gst"],2);
	$cess=round($ticket["td_cess"],2);
	$sc=round($ticket["td_sc"],2);
	$tax=$ticket["tax"];
	$kfca=$ticket["kfca"];
	$entax=$ticket["entax"];
$detail[]="(?,$ticket[sh_id],'".$ticket["shtime"]."',$ticket[cl_id],'".$admin."','".$gst."','".$cess."','".$sc."','".$fnoarray[$show][$key]."','".$lnoarray[$show][$key]."','".$crcnt."','".$crfcnt."','$tax','$gst','$kfca','$entax')";
$crfcnt=$txtFcount[$show][$key];
$totadmin+=$crcnt*$admin;
$dmcess+=$crcnt*$cess;
$dmkfca+=$crcnt*$kfca;
$dmentax+=$crcnt*$entax;
$dmsc+=$crcnt*$sc;
$totcrcnt+=$crcnt;
$totfrcnt+=$crfcnt;
$counter[$key]+=$crcnt;
$gtottax+=$crcnt*($gst);

endforeach;
}
$detailsql="INSERT INTO mv_dc_detail(dm_id,sh_id,dd_stime,dd_class,dd_admrate,dd_taxrate,dd_cessrt,dd_scrt,dd_fsno,dd_lsno,dd_scount,dd_free,dd_gstrt,dd_taxtotal,dd_kfca,dd_entax) VALUES ";

$gtottax=round($gtottax,2);
$otamt=$inr+$atax+$kfc+$rep;
$mastsql="INSERT INTO mv_dc_master(dm_date,dm_distrate,mv_id,sc_id,dm_count,dm_totamt,dm_cess,dm_sc,dm_taxamt,dm_otamt,dm_repbata,dm_inr,dm_distshare,dm_atax,dm_free,dm_kfca,dm_entax)VALUES('$rpdate','$dist','$mov','$screen','$totcrcnt','$totadmin','$dmcess','$dmsc','$gtottax','$otamt','$rep','$inr','$dist','$atax','$totfrcnt','$dmkfca','$dmentax')";
//echo $mastsql;exit;	
$dcobj->rawQuery($mastsql);
//echo $dcobj->getLastQuery();

$dmid=$dcobj->getInsertId();
$detailstring=implode(",",$detail);
$detailsql.=str_replace("?", $dmid, $detailstring);
$dcobj->rawQuery($detailsql);
//echo $detailsql;
foreach($counter as $cindex=>$ncnt){
$qry[]="WHEN dc_class=$cindex THEN `dc_count`+$ncnt";
}
//ini_set("display_errors",1);
$upsql="UPDATE mv_dc_count SET `dc_count` = CASE ".implode(" ",$qry)." ELSE dc_count END WHERE sc_id='$screen'";

$dcobj->rawQuery($upsql);
$dcobj->where("sh_id",$showarray,"IN");
$dcobj->update("mv_show",Array("sh_dcr"=>1));
$dcobj->commit();

$out["status"]="done";
}
echo json_encode($out);
exit;

break;




case "getMovie":
$dt=date("Y-m-d",strtotime($_POST["date"]));
$scr=$_POST["scr"];
$movobj=new MysqliDb(HOST,USER,PWD,DB);
$movobj->where("sh.sc_id",$scr);
$movobj->where("sh.sh_date",$dt);
$movobj->join("mv_movie m","m.mv_id=sh.mv_id","INNER");
$movobj->groupBy("sh.mv_id");
$movobj->orderBy("sh.sh_id","ASC");
$mvsharray=$movobj->get("mv_show sh",null," GROUP_CONCAT(DATE_FORMAT(sh_ftime,'%h:%i %p')) AS stime,GROUP_CONCAT(sh.sh_id) AS shid,m.mv_title,m.mv_date,m.mv_id");
//echo $movobj->getLastQuery();
echo json_encode($mvsharray);
break;


case "seatMgt":
$damaged=$_POST["damaged"];
$catmyseat=$_POST["catmyseat"];
$activated=$_POST["activated"];
$renamed=$_POST["renamed"];
$namearray=$_POST["namearray"];
$stqry="UPDATE mv_seat ";
$stssql=$damaged? " WHEN st_id IN (".implode(",",$damaged).") THEN 2 ":"";
$stssql.=$catmyseat? " WHEN st_id IN (".implode(",",$catmyseat).") THEN 1 ":"";
$stssql.=$activated? " WHEN st_id IN (".implode(",",$activated).") THEN 0 ":"";
$stqry.=$stssql?"SET st_status= CASE ".$stssql." ELSE st_status END ":"";
if($renamed)
{
$stqry.=$stssql?", st_name= CASE ":" st_name= CASE";

foreach($renamed as $index=> $id)
{
$stqry.=" WHEN st_id=$id THEN '$namearray[$index]'";
}
$stqry.="ELSE st_name END  ";
}
//echo $stqry;
$stobj=new MysqliDb(HOST,USER,PWD,DB);
$stobj->rawQuery($stqry);
//echo $sql;
if($stobj->getLastError())
{
$out["status"]="error";	
}
else
{
$out["status"]="done";
}
echo json_encode($out);
break; 
case "autocomplete":
$autoobj=new MysqliDb(HOST,USER,PWD,DB);
$qr=$_REQUEST["query"];
$autoobj->where("ph_phone","%$qr%","LIKE");
$autores=$autoobj->get("mv_phone",null,"ph_phone AS value,CONCAT(ph_id,'||',ph_name,'||',ph_email,'||',ph_addr) AS data");
//$autores[110]["value"]=$autoobj->getLastQuery();
//$autores[110]["data"]="";
$data['suggestions']=$autores;
echo json_encode($data);
break;
case "getDateShow":
$dt=$_REQUEST["date"];
$showobj=new MysqliDb(HOST,USER,PWD,DB); 
$showobj->where("sh_status",9,"<>");
$showobj->where("sh_date",$dt);
$showobj->orderBy("sh_ftime","ASC");
$showobj->join("mv_screen s","s.sc_id=sh.sc_id","LEFT");
$showobj->join("mv_movie mv","mv.mv_id=sh.mv_id","LEFT");
$showarray=$showobj->get("mv_show sh",null,"mv.mv_title,sh.sh_id,sh.sc_id,sh.sh_date,sh.sh_ftime,sh.sh_ttime,sh.sh_status,s.sc_name");
if($showobj->count >0)
{
//echo json_encode($showarray);
echo json_encode(Array(0=>Array("asas","asas","asas","assa","asas")));
}
else
echo json_encode(Array("error"=>"Error !! No shows created on ".date ("d-m-Y",strtotime($dt))));
break;
case "getPePart":
$period=$_POST["period"];
$movie=$_POST["movie"];
$ftime=$_POST["ftime"];
$ttime=$_POST["ttime"];
$picobj=new MysqliDb(HOST,USER,PWD,DB); 
$picobj->where("dm.dm_date",date("Y-m-d",strtotime($period[0])),">=");
$picobj->where("dm.dm_date",date("Y-m-d",strtotime($period[1])),"<=");
$picobj->where("dm.mv_id",$movie);
$curent=$picobj->getOne("mv_dc_master dm","SUM(dm.dm_count) AS tick,ROUND(SUM(dm.dm_totamt-dm.dm_repbata),2) AS nett,SUM(dm.dm_cess) AS cess,SUM(dm.dm_sc) AS sc,SUM(dm.dm_taxamt) AS tax");

$picobj->where("dm.dm_date",date("Y-m-d",strtotime($period[1])),">");
$picobj->where("dm.mv_id",$movie);
$fut=$picobj->getOne("mv_dc_master dm","SUM(dm.dm_count) AS tick,ROUND(SUM(dm.dm_totamt-dm.dm_repbata),2) AS nett,SUM(dm.dm_cess) AS cess,SUM(dm.dm_sc) AS sc,SUM(dm.dm_taxamt) AS tax");

$out["current"]=$curent;
$out["next"]=$fut;
$out["datestr"]=date("d-m-Y",strtotime($period[1]."+1 Day"))." to ".date("d-m-Y",$ttime);
$out["fdt"]=date("m/d/Y",strtotime($period[1]."+1 Day"));
$out["edt"]=date("m/d/Y",$ttime);
echo json_encode($out);

break;
case "savePES":$mftime=$_POST["mftime"];
$mttime=$_POST["mttime"];
$mgst=$_POST["mgst"];
$mtick=$_POST["mtick"];
$mcess=$_POST["mcess"];
$mkfca=$_POST["mkfca"];
$mentax=$_POST["mentax"];
$msc=$_POST["msc"];
$mtot=$_POST["mtot"];
$mrep=$_POST["mrep"];
$pmnote=nl2br($_POST["txtPemnote"]);
$mcess=$_POST["mcess"];
$datear=$_POST["txtdate"];
$percentar=$_POST["txtpercent"];
$tickar=$_POST["txtTick"];
$netar=$_POST["txtNet"];
$extar=$_POST["txtExt"];
$distar=$_POST["txtDist"];
$mvid=$_POST["mvid"];
$pesid=$_POST["pesid"];
$pedid=$_POST["txtPdid"];
$delids=$_POST["delids"];
//ini_set("display_errors", 1);
$exidar=$_POST["hidExid"];
$extypear=$_POST["hidcType"];
$exnamear=$_POST["txtExtName"];
$examtar=$_POST["txtExtAmt"];
$delpextra=$_POST["delExtra"];
$peobj=new MysqliDb(HOST,USER,PWD,DB);
$peobj->startTransaction();
$mstqry=Array("mv_id"=>$mvid,"pm_fdate"=>date("Y-m-d",$mftime),"pm_tdate"=>date("Y-m-d",$mttime),"pm_tick"=>$mtick,"pm_gst"=>$mgst,"pm_kfca"=>$mkfca,"pm_entax"=>$mentax,"pm_cess"=>$mcess,"pm_sc"=>$msc,"pm_nett"=>round(($mtot-$mrep),2),"pm_repbta"=>$mrep,"login_id"=>$_SESSION["LOGID"],"pm_note"=>$pmnote);
if($pesid){
$peobj->where("pm_id",$pesid);	
$peobj->update("mv_pes_master",$mstqry);
}
else{
$peobj->insert("mv_pes_master",$mstqry);
$pesid=$peobj->getInsertId();
}
$pedsql="INSERT INTO mv_pes_detail (pd_id,pm_id,pd_fdate,pd_tdate,pd_rate,pd_ticket,pd_net,pd_dstamt,pd_extamt) VALUES ";
foreach($pedid as $index=>$id){
$detdtar=explode("to",$datear[$index]);
$detfdt=date("Y-m-d",strtotime($detdtar[0]));
$dettdt=date("Y-m-d",strtotime($detdtar[1]));
$pedqry[]="(".$pedid[$index].",$pesid,'$detfdt','$dettdt','".$percentar[$index]."','".$tickar[$index]."','".$netar[$index]."','".$distar[$index]."','".$extar[$index]."')";	
}
if($pedqry[0]){
$pedsql.=implode(",",$pedqry)." ON DUPLICATE KEY UPDATE pd_fdate=VALUES(pd_fdate),pd_tdate=VALUES(pd_tdate),pd_rate=VALUES(pd_rate),pd_ticket=VALUES(pd_ticket),pd_net=VALUES(pd_net),pd_dstamt=VALUES(pd_dstamt),pd_extamt=VALUES(pd_extamt)";
$peobj->rawQuery($pedsql);
}
$exsql="INSERT INTO mv_pes_extra (pex_id,pm_id,pm_name,pm_amount,pm_type) VALUES ";
foreach ($exidar as $exkey => $extr) {
$exqry[]="($extr,'$pesid','".$exnamear[$exkey]."','".$extypear[$exkey].$examtar[$exkey]."','".$extypear[$exkey]."')";
}
if($exqry[0]){
$peobj->rawQuery($exsql.implode(",",$exqry)."ON DUPLICATE KEY UPDATE pm_name=VALUES(pm_name),pm_amount=VALUES(pm_amount),pm_type=VALUES(pm_type)");	
}
if($delpextra[0]){
$peobj->where("pd_id",$delpextra,"IN");
$peobj->delete("mv_pes_extra");	
}
if($delids[0]){
$peobj->where("pd_id",$delids,"IN");
$peobj->delete("mv_pes_detail");
$out["qry"]=$peobj->getLastQuery();	
}
if(!$peobj->getLastError()){
$peobj->commit();
$out["status"]="done";	
}
echo json_encode($out);
break;
/*DCR UPDATE*/
case 'updatedcr':
$dmid=$_POST["dmId"];
$dshr=$_POST["txtdishr"];
$txtUpBata=$_POST["txtUpBata"];
$dcobj=new MysqliDb(HOST,USER,PWD,DB);
$dcobj->where("dm_id",$dmid);
$uparr=Array("dm_distshare"=>$dshr,"dm_distrate"=>$dshr,"dm_repbata"=>$txtUpBata,"dm_otamt"=>$txtUpBata);
$dcobj->update("mv_dc_master",$uparr);
//echo $dcobj->getLastQuery();
if(!$dcobj->getLastError()){
$out["status"]="done";	
}
else{
$out["status"]="error";	
}
echo json_encode($out);
break;
/*DCR UPDATE ENDS*/
endswitch;

?>