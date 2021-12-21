<?php
include("../includes/config.php");
include("../includes/MysqliDb.php");
include("../includes/functions.php");


if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])){
//die("cheating");
}
$action=$_REQUEST['action'];
switch($action):
case "getGstReport":
//ini_set("display_errors",1);
$frmdt=date("Y-m-d",strtotime($_REQUEST["fromdt"]));
$todt=date("Y-m-d",strtotime($_REQUEST["todt"]));
$gstobj=new MysqliDb(HOST,USER,PWD,DB);
$gstsql="SELECT mm.mv_title,td.td_taxrate, SUM(td.td_cnt*(td.td_admin)) AS txval, SUM((td.td_cnt*td_gst))AS tax,SUM(td.td_cnt) AS tkt,SUM(td.td_kfca*td.td_cnt) AS kfca,SUM(td.td_entax*td.td_cnt) AS entax,SUM(td.td_cess*td.td_cnt) AS td_cess,SUM(td.td_sc*td.td_cnt) AS td_sc FROM mv_ticket td JOIN mv_show ms on td.sh_id=ms.sh_id JOIN mv_movie mm on ms.mv_id=mm.mv_id WHERE (ms.sh_date>='$frmdt' AND ms.sh_date <='$todt')  AND td.td_taxrate>0 GROUP BY mm.mv_id,td.td_taxrate ORDER BY td.td_taxrate ASC";
//echo $gstsql;exit;
$gstarr=$gstobj->rawQuery($gstsql);
foreach ($gstarr as $ind=>$gst) {
	$gsts[$gst['td_taxrate']][]=Array('movie'=>$gst['mv_title'],'taxbl'=>$gst['txval'],'tktcnt'=>$gst['tkt'],"tax"=>$gst['tax'],"kfca"=>$gst["kfca"],"entax"=>$gst["entax"],"cess"=>$gst["td_cess"],"sc"=>$gst["td_sc"]);
}
	echo json_encode($gsts);

break;
case "extraGstRep":
$frmdt=date("Y-m-d",strtotime($_REQUEST["fromdt"]));
$todt=date("Y-m-d",strtotime($_REQUEST["todt"]));
//print_r($_POST);
$gstobj=new MysqliDb(HOST,USER,PWD,DB);
$gstsql="SELECT mm.mv_title,mm.mv_id,SUM(td.td_extra) AS extra, SUM(td.td_td) AS 3d,IF(td.td_extra>100,28,18) AS exrate,IF(td.td_td>100,28,18) AS 3drate,td.td_type,td.td_extra,td.td_td FROM mv_ticket_detail td JOIN mv_show ms on td.sh_id=ms.sh_id JOIN mv_movie mm on ms.mv_id=mm.mv_id WHERE (ms.sh_date>='$frmdt' AND ms.sh_date <='$todt')  AND td.td_status=1 AND (td.td_extra>0 OR td.td_td>0) GROUP BY mm.mv_id,td.td_type,td.td_td,td.td_extra ORDER BY exrate,3drate";
//echo $gstsql;exit;
//  UNION SELECT mm.mv_title,mm.mv_id,SUM(td.td_extra) AS extra, SUM(td.td_td) AS 3d,IF(td.td_extra>100,18,12) AS exrate,IF(td.td_td>100,18,12) AS 3drate,td.td_type,td.td_extra,td.td_td FROM mv_ticket_detail td JOIN mv_show ms on td.sh_id=ms.sh_id JOIN mv_movie mm on ms.mv_id=mm.mv_id WHERE (ms.sh_date>='$frmdt' AND ms.sh_date <='$todt') AND ms.sh_date > '2018-12-31' AND td.td_status=1 AND (td.td_extra>0 OR td.td_td>0) GROUP BY mm.mv_id,td.td_type,td.td_td,td.td_extra 
$gstarr=$gstobj->rawQuery($gstsql);
foreach ($gstarr as $ind=>$gst) {
	$movie[$gst['mv_id']]=Array('movie'=>$gst['mv_title']);
	$gstarr[$gst['mv_id']][]=Array('ttlextr'=>$gst['extra'],'ttl3d'=>$gst['3d'],"extax"=>$gst['exrate'],"tax3d"=>$gst['3drate'],"typ"=>$gst['td_type'],"exval"=>$gst['td_extra'],"3dval"=>$gst['td_td']);
}
$tax=Array('18','28');
$gsts['tax']=$tax;
$gsts['movie']=$movie;
$gsts['gst']=$gstarr;
//$gsts['exgst']=$gstex;
//print_r($tax);exit;
echo json_encode($gsts);

break;
endswitch;

?>