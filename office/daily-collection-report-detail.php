<?php
include("template.php");
head("Movieclick Ticketting System - DCR Detail",false);
main_nav();
$mvid=$_POST["godcrmvid"];
$dmdt=$_POST["dmdt"];
$dmid=$_POST["godcrId"];
$thid=$_POST["godcrThid"];
if(!$dmid)
{
echo "<script>window.close();</script>";
}
$movobj=new MysqliDb(HOST,USER,PWD,DB);
$movobj->where("th_id",$thid);
$thname=$movobj->getValue("mv_theatre","CONCAT(th_sname,' ',th_town)");
if($_SESSION["DIST"]){
$movobj->where("d.dist_id",$_SESSION["DIST"]);	
} 
$movobj->join("mv_movie m","dm.mv_id=m.mv_id");
$movobj->where("m.mv_id",$mvid);
$movobj->where("dm.dm_id",$dmid);
$movobj->join("mv_distributor d","d.dist_id=dm.dist_id","INNER");
$mvarray=$movobj->getOne("mv_dcrmaster dm","m.mv_title,m.mv_lang,m.mv_certificate,m.mv_3d,d.dist_name,d.dist_id,dm.dm_percent,dm.dm_date,dm.dm_percent,dm.dm_bata");
if($movobj->count <=0){
echo "<script>window.close();</script>";
}
//echo $movobj->getLastQuery();
$dmdate=$mvarray["dm_date"];
$distid=$mvarray["dist_id"];
$repbata=$mvarray["dm_bata"];
$percent=$mvarray["dm_percent"];

$movobj->where("dm_date",$dmdate,"<");
$movobj->where("mv_id",$mvid);
$movobj->where("dist_id",$distid);
$movobj->where("th_id",$thid);
$prvdates=$movobj->getValue("mv_dcrmaster","dm_date",null);
//echo $movobj->getLastQuery();
//echo $prvdates;
if($prvdates){
$movobj->where("sh.sh_date",$prvdates,"IN");
$movobj->where("dm.dm_date",$prvdates,"IN");
$movobj->where("td.th_id",$thid);
$movobj->where("dm.th_id",$thid);
$movobj->where("td.dist_id",$distid);
$movobj->where("dm.dist_id",$distid);
$movobj->where("td.mv_id",$mvid);
$movobj->orderBy("td.td_showtime","ASC");
$movobj->join("mv_show sh","sh.sh_id = td.sh_id");
$movobj->join("mv_dcrmaster dm","dm.dist_id = td.dist_id AND td.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date");
$prvresult=$movobj->get("mv_ticket_sale td",null,"td.td_cnt AS cnt,td.td_gross AS gross,td.td_net AS net,td.td_gst AS gst,td.td_entax AS entax,DATE_FORMAT(td.td_showtime,'%b %d,%Y %h:%i %p') AS shtime,dm.dm_date,dm.dm_percent,dm.dm_bata");
//echo $movobj->getLastQuery();
}
$prvexist=$movobj->count;
$prevobj=new MysqliDb(HOST,USER,PWD,DB); 



//echo $prevobj->getLastQuery();exit;
/*WEEK*/
$throbj=new MysqliDb(HOST,USER,PWD,DB);
$throbj->where("mv_id",$mvid);
$throbj->where("th_id",$thid);
$fshdt=$throbj->getValue("mv_show","MIN(sh_date)",1);
$sdt=$fshdt;
$edt=date("Y-m-d",strtotime($dmdate));
$curwk=0;
$thsdy=date('w', strtotime($fshdt))==4?true:false;
while (strtotime($sdt) <= strtotime($edt)) {
	$curwk++;
	if($thsdy){$end=$sdt;$thsdy=false;}
		else{
		$end = date('Y-m-d', strtotime("next thursday", strtotime($sdt)));}
		$wkend=strtotime($edt)<strtotime($end)?$edt:$end;
        $sdt = date ("Y-m-d", strtotime("+1 day", strtotime($end)));
               $wekar[$wkend]=$curwk;
	}
$dtweek=$wekar[$edt];
$daydiff=strtotime($dmdate)-strtotime($fshdt);
$curday=round($daydiff / 86400);
$day=date("l",strtotime($dmdate));
?>
<script>
$(function () {
$(document).on("click","#btnPrintWD",function(){
$("iframe").remove();
var cnt=$("#printWrpr").clone();
$(cnt).find("button").remove();
var head="<!DOCTYPE html><html><head><title>Movieclick ticket</title><style type='text/css' > @page { size: portrait; } @page{margin-left: 20px;margin-right: 20px;margin-top: 5px;margin-bottom: 0px;} body{font-family: Helvetica,Arial,sans-serif;font-weight:400;font-size:10px}h3,h4,h5{margin: 2px;} table {border-collapse: collapse;width:100%;margin:auto;}td,th{text-align:center;padding:2px!important;border:1px solid #000;}.greybg{background-color:#ccc}.no-border{padding: 5px 0!important;border: none!important;vertical-align: top;}.text-center{text-align: center;}h3,h4{margin:0px;}</style></head><body>";
var foot="<div style='text-align: center;position: absolute;bottom:20px;width:100%;'> <strong>Movieclicks Copyright © 2018-2019 Integrated Redcherry Solutions.</strong> All rights reserved</div></body></html>";
var ifrm = document.createElement('iframe');
ifrm.width = '0';ifrm.height = '0';
ifrm.src = 'about:blank'; 
document.body.appendChild(ifrm);
//var ifrm = document.getElementById('prtFrame');
ifrm = (ifrm.contentWindow) ? ifrm.contentWindow : (ifrm.contentDocument.document) ? ifrm.contentDocument.document : ifrm.contentDocument;
ifrm.document.open();
ifrm.document.write(head+cnt.html()+foot);
ifrm.document.close();
ifrm.focus();
//console.log(head+cnt.html()+foot);
ifrm.print();

});


});  
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->

<section class="content-header">
<h1>DCR Details </h1>
<ol class="breadcrumb">
<li><a href="<?php echo ROOT?>"><i class="fa fa-dashboard"></i> Home</a></li>
<li><a href="<?php echo ROOT?>dc-report.php"><i class=""></i>DCR</a></li>
<li class="active">DCR Details</li>
</ol>
</section>

<!-- Main content -->
<section class="content">
<div class="row">
<div class="col-md-12">
<div class="box" id="printWrpr">

<div class="box-body">
<div class='text-center'>
<h3>DAILY COLLECTION REPORT</h3>
<h4><?php echo $thname?></h4>

 </div>
<table width="95%" align="center">
<tr>
<td class="no-border" width="25%"></td>	
<td class="no-border text-center" width="50%"> 
<h3><?php echo $mvarray["mv_title"]." [".$LANGAR[$mvarray["mv_lang"]]."][".$mvarray["mv_certificate"]."]".($mvarray["mv_3d"]?"[3D]":""); ?></h3>
<h3><?php echo $mvarray["dist_name"] ?></h3>
<h4><?php echo $dcsname ?></h4>
</td>
<td class="no-border" style="text-align: right;">
	<div>Week : <?php echo $dtweek;?></div>
	<div>Day&nbsp;&nbsp;&nbsp;&nbsp;: <?php echo $curday+1;echo " - ".$day?> </div>
	<div>Date&nbsp;&nbsp;&nbsp;: <?php echo date("d-m-Y",strtotime($dmdate)); ?></div>
</td>
</tr></table><div class="clearfix"></div>
<?php 
$movobj->where("td.td_showtime","$dmdate%","LIKE");
$movobj->where("td.th_id",$thid);
$movobj->where("td.dist_id",$distid);
$movobj->where("td.mv_id",$mvid);
$movobj->orderBy("td.td_showtime","ASC");
$movobj->join("mv_screen sc","sc.sc_id=td.sc_id");
$result=$movobj->get("mv_ticket_sale td",null,"td.td_id,td.td_cnt AS cnt,td.td_gross AS gross,td.td_net AS net,td.td_gst AS gst,td.td_entax AS entax,sc.sc_name,DATE_FORMAT(td.td_showtime,'%b %d,%Y %h:%i %p') AS shtime");
//print_r($showarray);
//echo $movobj->getLastQuery();
$scnt=0;
$shcnt=sizeof($result);
$gcnt=0;
$gnet=0;
$gtax=0;
$gcess=0;
$gsc=0;
$ggrs=0;
foreach($result as $index=>$detail){
	$shows[$detail["td_id"]]=Array("screen"=>$detail["sc_name"],"showtime"=>$detail["shtime"]);
	$revenues[$detail["td_id"]][]=Array("class"=>$detail["cl_name"],"rate"=>$detail["td_total"],"cnt"=>$detail["cnt"],"net"=>$detail["net"],"gross"=>$detail["gross"],"gst"=>$detail["gst"],"cess"=>$detail["cess"],"sc"=>$detail["sc"],"entax"=>$detail["entax"]);
}
//print_r($shows);exit;
foreach($shows as $index=>$show){
echo "<h4>Show Time $show[showtime] @ $show[screen]</h4>";
?>
<table class="table table-bordered table-hover">

<tr>

<th width="10%" >Total Sold</th>
<!-- <th width="10%" >CGST</th>
<th width="10%" >SGST</th>
<th width="10%" >CESS</th>
<th width="10%" >TMC</th>
<th width="10%" >KFC-A</th>
<th width="10%" >Ent. Tax</th> -->
<th width="10%" >Nett</th>
<th width="15%" >Gross Reciepts</th>
</tr>

<tbody>
<?php 
$tcnt=0;
$tamt=0;
$ttax=0;
$tgrs=0;
$tgst=0;
$tcess=0;
$tsc=0;
$tkfca=0;
$tentax=0;
$tnet=0;
foreach($revenues[$index] as $detail) {
$scnt++;
$counter++;
$cess=$detail["cess"];
$tcess+=$cess;
$sc=$detail["sc"];
$tsc+=$sc;
$curtax=$detail["gst"];
$ttax+=$curtax/2;
$gcnt+=$detail["cnt"];
$gtax+=$curtax;
$curkfca=$detail["kfca"]; 
$tkfca+=$curkfca;
$curentax=$detail["entax"]; 
$tentax+=$curentax;
$grs=$detail["gross"];
$tgrs+=$grs;
$rate=$detail["rate"];
$net=$detail["net"];
$tnet+=$net;
$gnet+=$net;
?>
<tr>
<td><?php echo $detail["cnt"];?></td>
<td><?php echo $detail["cnt"]>0?number_format($net,2):"0.00";?></td>
<td><?php echo number_format($grs,2);?></td>
</tr>
<?php
$tcnt+=$detail["cnt"];
}
$gsc+=$tsc;	
$gcess+=$tcess;
$ggrs+=$tgrs;
//$gtkfca+=$tkfca;
$gtentax+=$tentax;

?>

</tbody>

</table>
<?php } 
$gnet-=$repbata;

$tdstshare=$percent>0?$gnet-($gnet*($percent/100)):0;
$tnet=$curdcarray["dm_totamt"]-($curdcarray["dm_taxamt"]+$curdcarray["dm_otamt"]);
$textshare=$percent>0?$gnet-$tdstshare:0;
$tenttax=$curdcarray["dm_taxamt"];
?>
<table class="table table-bordered table-hover">
<tr>
	<th>Rep. Allow.</th>
	<th><?php echo number_format($repbata,2)?></th>
	<th>Dist Share(%)</th>
	<th><div class="dontprint"><?php echo number_format($percent,2)?>%</div></th>
	<th>Exht. Share(%)</th><th><div class="dontprint"><?php echo number_format((100-$percent),2)?>%</div></th></tr>


</table>
<p style="height: 10px;"></p>
<table class="table table-bordered">
<tr><th colspan='10'><h3 class="text-center">UP TO DATE STATEMENT</h3></th></tr>
<tr><th></th><th>Audience</th><th>Gross</th><th>Other Items</th><th>Net</th><th>Dist. Share</th><th>Exht. Share</th></tr>
<?php if($prvexist){
$prvrep=$prvbta?array_sum($prvbta):0;
foreach ($prvresult as $index => $prvsh) {
$prvcnt+=$prvsh["cnt"];
$prvgross+=$prvsh["gross"];
$prvcesstmc+=($prvsh["cess"]+$prvsh["sc"]);
$prvgst+=$prvsh["gst"];
$prventax+=$prvsh["entax"];
$prvrep+=$prvsh["dm_bata"];
$prvnet+=$prvsh["net"];
$distrt+=$prvsh["dm_percent"]>0?($prvsh["net"]-$prvsh["dm_bata"])*($prvsh["dm_percent"]/100):0;
}
?>
<tr>
<td>Previous</td>
<td><?php echo $prvcnt?></td>
<td><?php echo number_format($prvrep,2) ?></td>
<td><?php 
$prvnetcharge=$prvnet-$prvrep;
echo number_format($prvnetcharge,2) ?></td>
<td><?php echo number_format($prvgross,2) ?></td>
<td><div class="dontprint"><?php echo number_format(($distrt),2) ?></div></td>
<td><div class="dontprint"><?php
echo number_format($distrt>0?$prvnetcharge-$distrt:0,2);
 ?></div></td>
</tr>
<?php }?>
<tr class='greybg'>
<th>Todays</th>
<th><?php echo $gcnt?></th>
<th>
  <?php echo $repbata?>
</th><th>
  <?php echo number_format($gnet,2); ?>
</th>
<th><?php echo number_format($ggrs,2);?></th>
<th><div class="dontprint"><?php echo number_format($textshare,2) ?></div></th>
<th><div class="dontprint"><?php echo number_format($tdstshare,2)?></div></th>
</tr>
<tr>
<td>Total</td><td>
<?php echo $gcnt+$prvcnt?></td>
<td><?php echo number_format($repbata+$prvrep,2)?></td>
<td><?php echo number_format($prvnetcharge+$gnet,2)?></td>
<td><?php echo number_format($prvgross+$ggrs,2);?></td>
<td><div class="dontprint"><?php echo number_format($textshare+$distrt,2)?></div></td>
<td><div class="dontprint"><?php echo number_format($tdstshare+($prvnetcharge-$distrt),2)?></div></td>
</tr>
</table>

<div class="clearfix"></div>

</div>

<div class="pull-right mt20">
<button type="button" id="btnPrintWD" class="btn btn-lg btn-danger no-print"><i class="fa fa-print"></i> Print DCR</button>

</div>
<?php ?>

</div>
<!-- box body -->
</div>
<!-- box -->
</div>
</div>  



<!-- /.row -->
</section>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php footer();