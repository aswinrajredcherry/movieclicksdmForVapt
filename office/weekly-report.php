<?php
include("template.php");
head("Movieclick - Weekly Report");
main_nav();
$version=$_GET['version'];
?>
<style type="text/css">
.table-bordered thead {
  background-color: #c3000114 !important;
  color: #b62a2b !important;
}
.padbt5{padding-bottom: 5px;
padding-top: 5px;}
.padlr5{padding-left: 5px !important;
padding-right: 5px!important;}
.padl5{padding-left: 5px !important;
}
.pt10{padding-top: 10px!important;}
.padr5{
padding-right: 5px!important;}
.colred{color: #ff2121 !important;}
.fontw{font-weight: 700!important;}
.inputsty{border: 1px solid #858585;box-shadow: none!important;
color: #4a4a4a;margin: 10px 0px;font-size: 12px;
padding-left: 10px;}
.dropleft{right: 100%!important;left: auto!important;top: -10px!important;}
.padicon{float: right;color: #811;}
.table-child th{background-color: #b83132;color:#fff;font-size: 15px;padding: 5px;}
.table-child td{padding: 5px;font-size: 12px;border-bottom: 1px dashed #c1c1c1 !important;}
#weekTbdy tr{cursor: pointer;}
</style>
<script src="<?php echo ROOT?>js/bootstrap-datepaginator.js"></script>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script>
$(document).on("change","#selVersion",function () {
window.location.href="<?php echo ADMINROOT?>weekly-report?version="+$(this).val()
 });

</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<form id="frmDate" method="post" action="">
<input type="hidden" name="txtDate" id="txtDate" value="<?php echo $date;?>" >
</form>
<section class="content-header">
<h1>Weekly Report</h1>
<ol class="breadcrumb">
<li><a href="<?php echo ROOT?>"><i class="fa fa-dashboard"></i> Home</a></li>
<li><a href="#">Weekly Report</a></li>

</ol>
</section>
<!-- Main content -->
<?php if(!$_COOKIE['movieid']){?>
    <div  style="width: 400px; margin:auto;">
        <strong>Please Select Movie first</strong>
<div class="mt20">
        <?php $movobj=new MysqliDb(HOST,USER,PWD,DB); 
              $movobj->where("mv.mm_status",0);
              $movobj->orderBy("mv.mm_id");
              if($_SESSION["DIST"]){
              $movobj->where("dst.dist_id",$_SESSION["DIST"]);  
              }
              $movobj->join("mv_mmdistributor dst","dst.mm_id=mv.mm_id");
              $mvarray=$movobj->get("mv_moviemaster mv",null,"mv.mm_id,mv.mm_title");?>
        <select class="form-control selCookMov" >
          <option value="">Select Movie</option>
          <?php foreach($mvarray as $mov){
            $selected=$_COOKIE['movieid']==$mov["mm_id"]?'selected="selected"':"";
            echo "<option value='$mov[mm_id]' $selected>$mov[mm_title]</option>";
             }?>
        </select>
      </div>
  </div>
<?php }else{?>      
<section class="content">
<?php
$dmdt=date("d-m-Y");
// $dmdt="30-04-2024";

$throbj=new MysqliDb(HOST,USER,PWD,DB);
$throbj->where("mm_id",$_COOKIE["movieid"]);
$single=$throbj->getOne("mv_moviemaster","mv_id,mm_title");
$throbj->where("mm_id",$_COOKIE["movieid"]);
$mvidar=$throbj->getValue("mv_movie","mv_id",null);
if($version){
$throbj->where("mv_id",$version);
}else{
$throbj->where("mv_id",$mvidar,"IN");
}
$throbj->where("sh_status",9,"!=");
$fshdt=$throbj->getValue("mv_show","MIN(sh_date)",1);
$fstfrdy= date("w",strtotime($fshdt))==5?$fshdt:date("d-m-Y",strtotime('last Friday', strtotime($fshdt)));

$curtmstp=strtotime($dmdt);
$latfdrday= date('Y-m-d',(date("w",$curtmstp)==5?$curtmstp:strtotime('last Friday',$curtmstp)) );
$nxtmstmp=strtotime($latfdrday+"7 Days");
$nxtthsday=date('Y-m-d',($nxtmstmp>$curtmstp?$curtmstp:$nxtmstmp));
$sdt=$fshdt;
$edt=date("Y-m-d",strtotime($dmdt));
$curwk=-1;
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
$daydiff=strtotime($dmdt)-strtotime($fshdt);
$curday=round($daydiff / 86400);
$day=date("l",strtotime($dmdt));
$curwkobj=new MysqliDb(HOST,USER,PWD,DB);
if($version){
$curwkobj->where("mv.mv_id",$version);
}else{
$curwkobj->where("mv.mv_id",$mvidar,"IN");
}
if($_POST["today"]){
$curwkobj->where("sh.sh_date",date("Y-m-d"),"LIKE");
}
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

$curwkobj->where("sh.sh_date",date("Y-m-d",strtotime($latfdrday."- 1 Day")),">=");
$curwkobj->where("sh.sh_date",$nxtthsday,"<=");
$shreslt=$curwkobj->get("mv_ticket td",null,"COUNT(sh.sh_id) as scnt,COUNT(DISTINCT sh.sh_id) as showcnt,COUNT(DISTINCT sh.sc_id) as sccnt,SUM(cl.cl_count) as cnt,COUNT(DISTINCT sh.th_id) as thcnt,SUM(td.td_cnt) AS aud,SUM(td.td_total*td.td_cnt) AS gross,SUM((td.td_admin*td.td_cnt)) AS net,SUM(dm.dm_bata+dm.dm_kfc) AS totot,dm.dm_percent,sh.sh_date");
$crwkcnt=$curwkobj->count;
// echo $curwkobj->getLastQuery();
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
// $dtnet[$shr["sh_date"]]+=($net-$otamt);
$dtnet[$shr["sh_date"]]+=($shr["net"]-$otamt);
$share[$shr["sh_date"]]+=(($net-$otamt)*($prc/100));

}
// print_r($share);
?>
<div class="row">
<div class="col-xs-12">
<div class="box">
<div class="box-body">
<div class="col-md-10" >
<h2><?php echo $single["mm_title"]?><span id="vrsnTxt"></span></h2>    
</div>
<div class="col-md-2 mt20">
    <?php if(sizeof($mvidar)>1){?>
    <select class="form-control" name="selVersion" id="selVersion">
        <option value="">All Versions</option>
        <?php 
$throbj->where("mv_id",$mvidar,"IN");
$verar=$throbj->get("mv_movie",null,"mv_id,mv_lang,mv_3d");
//echo $throbj->getLastQuery();
foreach($verar as $ver){
    $selected=$version==$ver["mv_id"]?"selected='selected'":"";
    echo "<option $selected value='$ver[mv_id]'>".$LANGAR[$ver["mv_lang"]]." ".$VERSIONAR[$ver["mv_3d"]]."</option>";
}        ?>
    </select>
<?php }?>
</div>
<div id="tblWrpr" class="table-responsive col-md-12"> 
<table id="tblCollection" class="table table-bordered table-hover">
<?php
 if($curwkobj->count>0){
    ?>

<thead>
    <tr><td colspan="8" style="background-color:#fff;color:#000;"><h4>Running week</h4></td> </tr>
<tr>
<th>Date</th>    
<th>Theatres</th>
<th>Screens</th>  
<th>Shows</th> 
<th>Audience</th>
<th>Gross</th> 
<th>Net</th>  
<th>Share</th>   
</tr>
</thead>
<tbody>
<?php
$tottheatre=0;
$totscreen=0;

$totshows=0;
$totaudience=0;
$totgross=0;
$totnet=0;
$totshare=0;
for($i=0;$i<=6;$i++){
$curwdy=date("D : d",strtotime($latfdrday."+$i Day"));
//$date=$share?array_keys($share)[$i]:date("d-m-Y");
$date=date("Y-m-d",strtotime($latfdrday."+$i Day"));
$prvdate=date("Y-m-d",strtotime($date."-1 Day"));
$prvdythcnt=$dtth[$prvdate]?$dtth[$prvdate]:'0';
$prvdysccnt=$dtsc[$prvdate]?$dtsc[$prvdate]:'0';
$prvdyshcnt=$dtshow[$prvdate]?$dtshow[$prvdate]:'0';
$prvdyaudcnt=$dtaud[$prvdate]?$dtaud[$prvdate]:'0';
$prvdyshr=$share[$prvdate]?$share[$prvdate]:'0';  
$prvdygrs=$dtgross[$prvdate]?$dtgross[$prvdate]:'0';
$prvdynet=$dtnet[$prvdate]?$dtnet[$prvdate]:'0';

$dythtr=0;
$dyscrn=0;

$dyshowcnt=0;
$dyaudcnt=0;
$dyshare=0;  
$dygrs=0;
$dynt=0;
$dythtr=$dtth[$date]?$dtth[$date]:'0';

$dyscrn=$dtsc[$date]?$dtsc[$date]:'0';

$dyshowcnt=$dtshow[$date]?$dtshow[$date]:'0';
$dyaudcnt=$dtaud[$date]?$dtaud[$date]:'0';
$dyshare=$share[$date]?$share[$date]:'0';  
$dygrs=$dtgross[$date]?$dtgross[$date]:'0';
$dynt=$dtnet[$date]?$dtnet[$date]:'0';
$net=$dtnet[$date]?$dtnet[$date]/100000:'0';
$gross=$dtgross[$date]?$dtgross[$date]/100000:'0';
$shr=$share[$date]?$share[$date]/100000:'0';
$tottheatre+=$dtth[$date];
$totscreen+=$dtsc[$date];

$totshows+=$dtshow[$date];
$totaudience+=$dtaud[$date];
$totgross+=IND_money_format(round($gross,2));
$totnet+=IND_money_format(round($net,2));
$totshare+=IND_money_format(round($shr,2));
$scdyprc=$prvdysccnt?((($dyscrn-$prvdysccnt)/$prvdysccnt)*100):0;
$scdyprc="<span style='margin-left:10px;font-size:10px;".($scdyprc>0?"color:#28c31a;'>":"color:#c31a1a;'>").(round($scdyprc,2))." %</span>";

$thdyprc=$prvdythcnt?((($dythtr-$prvdythcnt)/$prvdythcnt)*100):0;
$thdyprc="<span style='margin-left:10px;font-size:10px;".($thdyprc>0?"color:#28c31a;'>":"color:#c31a1a;'>").(round($thdyprc,2))." %</span>";
$shcntdyprc=$prvdyshcnt?((($dyshowcnt-$prvdyshcnt)/$prvdyshcnt)*100):0;
$shcntdyprc="<span style='margin-left:10px;font-size:10px;".($shcntdyprc>0?"color:#28c31a;'>":"color:#c31a1a;'>").(round($shcntdyprc,2))." %</span>";
$auddyprc=$prvdyaudcnt?((($dyaudcnt-$prvdyaudcnt)/$prvdyaudcnt)*100):0;
$auddyprc="<span style='margin-left:10px;font-size:10px;".($auddyprc>0?"color:#28c31a;'>":"color:#c31a1a;'>").(round($auddyprc,2))." %</span>";
$grossdyprc=$prvdygrs?((($dygrs-$prvdygrs)/$prvdygrs)*100):0;
$grossdyprc="<span style='margin-left:10px;font-size:10px;".($grossdyprc>0?"color:#28c31a;'>":"color:#c31a1a;'>").(round($grossdyprc,2))." %</span>";
$shrdyprc=$prvdyshr?((($dyshare-$prvdyshr)/$prvdyshr)*100):0;
$shrdyprc="<span style='margin-left:10px;font-size:10px;".($shrdyprc>0?"color:#28c31a;'>":"color:#c31a1a;'>").(round($shrdyprc,2))." %</span>";
$netdyprc=$prvdynet?((($dynt-$prvdynet)/$prvdynet)*100):0;
$netdyprc="<span style='margin-left:10px;font-size:10px;".($netdyprc>0?"color:#28c31a;'>":"color:#c31a1a;'>").(round($netdyprc,2))." %</span>";
?>
<tr>
<td><a href="<?php echo $date?ADMINROOT."daily-collection/$date":"javascript:void(0)"?>"><?php echo $curwdy?></a></td>
<td><?php echo $dtth[$date]?$dtth[$date]."<small>$thdyprc </small>":'0'?></td>
<td><?php echo $dtsc[$date]?$dtsc[$date]."<small>$scdyprc </small>":'0'?></td>
<td><?php echo $dtshow[$date]?$dtshow[$date]."<small>$shcntdyprc </small>":'0'?></td>
<td><?php echo $dtaud[$date]?number_format($dtaud[$date],2)."<small>$auddyprc </small>":'0'?></td>
<td><?php echo $gross?IND_money_format(round($gross,2))." L"."<small>$grossdyprc </small>":'0L';?></td>
<td><?php echo $net?IND_money_format(round($net,2))." L"."<small>$netdyprc </small>":'0L';?></td>
<td><?php echo $shr?IND_money_format(round($shr,2))." L"."<small>$shrdyprc </small>":'0L';?></td>
</tr>
<?php }
?>
<tfoot>
<th colspan="2">Total</th>
<th><?php echo $totscreen?></th>
<th><?php echo $totshows?></th>
<th><?php echo number_format($totaudience,2)?></th>
<th><?php echo $totgross?$totgross." L":'0L';?></th>
<th><?php echo $totnet?$totnet." L":'0L';?></th>
<th><?php echo $totshare?$totshare." L":'0L';?></th>
</tfoot>

</tbody>


<?php

 }  else { 
?>
<tr>
<td colspan="8">
<div class="callout callout-danger row">
<h4><i class="icon fa fa-warning"></i> Alert!</h4>
No records on current week
</div>
</td>
</tr>
<?php
 } 
$curwkobj->where("mv_id",$mvidar,"IN"); 
$lastshdate=$curwkobj->getValue("mv_show","MAX(UNIX_TIMESTAMP(sh_date))");

$allsql=$latfdrday<$nxtthsday?$latfdrday:$nxtthsday;

$curwkobj->orderBy("sh.sh_date","ASC");
$curwkobj->groupBy("dm_date,sh_date,td.th_id,dm_percent");
$curwkobj->join("mv_show sh","sh.sh_id = td.sh_id");
$curwkobj->join("mv_movie mv","mv.mv_id = sh.mv_id");
$curwkobj->join("mv_class cl","cl.cl_id = td.cl_id");
$curwkobj->join("mv_dcrmaster dm","dm.dist_id = td.dist_id AND td.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date AND sh.th_id=dm.th_id","LEFT");
if($version){
$curwkobj->where("mv.mv_id",$version);
}else{
$curwkobj->where("mv.mv_id",$mvidar,"IN");
}
$curwkobj->where("sh.sh_date",$allsql,"<");
if($_SESSION['UTYPE']!=8){
$curwkobj->join("mv_usertheatre ut","ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'");
}
$shreslt=$curwkobj->get("mv_ticket td",null,"COUNT(sh.sh_id) as scnt,COUNT(DISTINCT sh.sh_id) as showcnt,COUNT(DISTINCT sh.sc_id) as sccnt,SUM(cl.cl_count) as cnt,COUNT(DISTINCT sh.th_id) as thcnt,SUM(td.td_cnt) AS aud,SUM(td.td_total*td.td_cnt) AS gross,SUM((td.td_admin*td.td_cnt)) AS net,SUM(dm.dm_bata+dm.dm_kfc) AS totot,dm.dm_percent,sh.sh_date");
//echo $curwkobj->getLastQuery();

foreach($shreslt as $shr){
$wnet=$shr["net"];
$wkotamt=$shr["scnt"]?$shr["totot"]/$shr["scnt"]:$shr["totot"];
//echo $wkotamt."<br>";
$wkprc=$shr["dm_percent"];
$wkth[$shr["sh_date"]]+=($shr["thcnt"]);
$wksc[$shr["sh_date"]]+=($shr["sccnt"]);
$wkshow[$shr["sh_date"]]+=($shr["showcnt"]);
$wkcnt[$shr["sh_date"]]+=($shr["cnt"]);
$wkaud[$shr["sh_date"]]+=($shr["aud"]);
$wkgross[$shr["sh_date"]]+=($shr["gross"]);
// $dtnet[$shr["sh_date"]]+=($net-$otamt);
$wknet[$shr["sh_date"]]+=($shr["net"]-$wkotamt);
$wkshare[$shr["sh_date"]]+=(($wnet-$wkotamt)*($wkprc/100));
}
$wshcnt=0;  
$wtnet=0;
$wkhsnet=0;
$curwk=0;
$lstftim=strtotime($latfdrday); 
$looptime=strtotime($latfdrday);
$fshtm=strtotime($fshdt);
$ffdtime=strtotime($fstfrdy);
if($curwkobj->count>0){
?>

<tr><td colspan="8"><h4>Previous weeks</h4></td> </tr>
<thead>
   
<tr>
<th>Week</th>    
<th>Theatres</th>  
<th>Screens</th>    
<th>Shows</th> 
<th>Audience</th> 
<th>Gross</th> 
<th>Net</th> 
<th>Share</th>  

</tr>   
</thead>
<tbody id="weekTbdy">
<?php
while($ffdtime<$lstftim ){
if($ffdtime >$lastshdate)    
{
    break;
}   
$alshcnt=0;
$alticnt=0;
$alhsnet=0;
$alnet=0;
$ffdtime+=604800;
$curwk++;
$prvthcnt=$wkthtr;
$prvsccnt=$wkscrn;

$prvshcnt=$wkshowcnt;
$prvaudcnt=$wkaudcnt;
$prvgrs=$wkgrs;
$prvnet=$wknt;
$prvshr=$wshare;
$wkthtr=0;
$wkscrn=0;
$wkshowcnt=0;
$wkaudcnt=0;
$wshare=0;  
$wkgrs=0;
$wknt=0;
$wkarr=Array();
$wkscar=Array();
foreach($wkshow as $tmstmp=> $crwk){
if(strtotime($tmstmp)<$ffdtime){
array_push($wkarr,$wkth[$tmstmp]);
$wkthtr=max($wkarr);
unset($wkth[$tmstmp]);  

array_push($wkscar,$wksc[$tmstmp]);
$wkscrn=max($wkscar);
unset($wksc[$tmstmp]);  
$wkshowcnt+=$wkshow[$tmstmp]?$wkshow[$tmstmp]:0;
unset($wkshow[$tmstmp]);
$wkaudcnt+=$wkaud[$tmstmp]?$wkaud[$tmstmp]:0;
unset($wkaud[$tmstmp]);
$wkgrs+=$wkgross[$tmstmp]?$wkgross[$tmstmp]:0;
unset($wkgross[$tmstmp]);
$wknt+=$wknet[$tmstmp]?$wknet[$tmstmp]:0;
unset($wknet[$tmstmp]);
// print_r($wkshare[$tmstmp]);
$wshare+=$wkshare[$tmstmp]?$wkshare[$tmstmp]:0;
unset($wkshare[$tmstmp]);


}
}
$wkgr=$wkgrs?$wkgrs/100000:'0';
$wnt=$wknt?$wknt/100000:'0';
$wksh=$wshare?$wshare/100000:'0';
$thprc=$prvthcnt?((($wkthtr-$prvthcnt)/$prvthcnt)*100):0;
$thprc="<span style='margin-left:10px;font-size:10px;".($thprc>0?"color:#28c31a;'>":"color:#c31a1a;'>").(round($thprc,2))." %</span>";
$scprc=$prvsccnt?((($wkscrn-$prvsccnt)/$prvsccnt)*100):0;
$scprc="<span style='margin-left:10px;font-size:10px;".($scprc>0?"color:#28c31a;'>":"color:#c31a1a;'>").(round($scprc,2))." %</span>";
$shprc=$prvshcnt?((($wkshowcnt-$prvshcnt)/$prvshcnt)*100):0;
$shprc="<span style='margin-left:10px;font-size:10px;".($shprc>0?"color:#28c31a;'>":"color:#c31a1a;'>").(round($shprc,2))." %</span>";
$audprc=$prvaudcnt?((($wkaudcnt-$prvaudcnt)/$prvaudcnt)*100):0;
$audprc="<span style='margin-left:10px;font-size:10px;".($audprc>0?"color:#28c31a;'>":"color:#c31a1a;'>").(round($audprc,2))." %</span>";
$grsprc=$prvgrs?((($wkgrs-$prvgrs)/$prvgrs)*100):0;
$grsprc="<span style='margin-left:10px;font-size:10px;".($grsprc>0?"color:#28c31a;'>":"color:#c31a1a;'>").(round($grsprc,2))." %</span>";
$netprc=$prvnet?((($wknt-$prvnet)/$prvnet)*100):0;
$netprc="<span style='margin-left:10px;font-size:10px;".($netprc>0?"color:#28c31a;'>":"color:#c31a1a;'>").(round($netprc,2))." %</span>";
$shrprc=$prvshr?((($wshare-$prvshr)/$prvshr)*100):0;
$shrprc="<span style='margin-left:10px;font-size:10px;".($shrprc>0?"color:#28c31a;'>":"color:#c31a1a;'>").(round($shrprc,2))." %</span>";
?>

<tr class="drpdown" data-mvid=<?php echo "$_COOKIE[movieid]" ?> data-version='<?php echo $version ?>'  data-wkstart='<?php echo date("Y-m-d",$ffdtime-604800); ?>' data-wkend='<?php echo date("Y-m-d",($ffdtime)); ?>' >

<td><?php echo "Week : $curwk"; ?></td> 
<td><?php echo $wkthtr."<small>$thprc </small>"?></td>  
<td><?php echo $wkscrn."<small>$scprc </small>"?></td>  
<td><?php echo $wkshowcnt."<small>$shprc </small>"?></td>   
<td><?php echo number_format($wkaudcnt,2)."<small>$audprc </small>"?></td>  
<td><?php echo $wkgr?IND_money_format(round($wkgr,2))." L"."<small>$grsprc </small>":'0L';?></td>   
<td><?php echo $wnt?IND_money_format(round($wnt,2))." L"."<small>$netprc </small>":'0L';?></td>
<td><?php echo $wksh?IND_money_format(round($wksh,2))." L"."<small>$shrprc </small>":'0L';?><i class="icon fa fa-caret-down padicon"></i></td>  
</tr>

<?php
$totshocnt+=$wkshowcnt;
$totaudcnt+=$wkaudcnt;
$totgrs+=$wkgr;
$gtotnet+=$wnt;
$totshr+=$wksh;
 } ?>   
<tr>
    <th colspan="3"></th>
    <th ><?php echo IND_money_format(round($totshocnt,2))." L"?></th>
    <th ><?php echo IND_money_format(round($totaudcnt,2))." L"?></th>
    <th ><?php echo IND_money_format(round($totgrs,2))." L"?></th>
    <th ><?php echo IND_money_format(round($gtotnet,2))." L"?></th>
    <th ><?php echo IND_money_format(round($totshr,2))." L"?></th>
    
</tr>
</tbody>
<?php } ?>
</table>

<?php }?>
</div>

</div>
<!-- /.box-body -->

</div>
<!-- /.box -->
</div>
<!-- /.col -->
</div>
<!-- /.row -->
</section>


<!-- /.content -->
</div>
<!-- /.content-wrapper -->

  

<?php footer();?>
<script>
$("#vrsnTxt").html($("#selVersion").val()?" ["+$("#selVersion option:selected").html()+"]":"")  
$(document).on("click","#weekTbdy .drpdown",function(){ 
   
   var tr = $(this);
   var mvid = $(this).data("mvid");
   var wkstart = tr.data("wkstart");
   var wkend = tr.data("wkend");
   var version= tr.data("version")

   if($(this).hasClass("iamparent")){
     $(this).next(".iamchild").remove();
   }
   else{

     $.ajax({
       url: '<?php echo ROOT?>ajax/theatre-ajax.php',
       type: 'POST',
       data: {"action": 'getWeekdates', "wkstart": wkstart, "mvid": mvid, "wkend": wkend,"version":version},
   })
   .done(function(response) {
     jsnresp=$.parseJSON(response);
     chldrw=$("<tr class='iamchild'>").insertAfter(tr);
     chldcel=$("<td>").appendTo(chldrw);
     chldcel=$("<td colspan='7'>").appendTo(chldrw);
     chldtbl=$("<table class='table table-child'>").appendTo(chldcel);
     hedarw=$("<tr>").appendTo(chldtbl);
     // $("<th>").html("Si.No").appendTo(hedarw);
     $("<th>").html("Date").appendTo(hedarw);
     $("<th>").html("Theatres").appendTo(hedarw);
     $("<th>").html("Screens").appendTo(hedarw);
     $("<th>").html("Shows").appendTo(hedarw);
     $("<th>").html("Audience").appendTo(hedarw);
     $("<th>").html("Gross").appendTo(hedarw);
     $("<th>").html("Net").appendTo(hedarw);
     $("<th>").html("Share").appendTo(hedarw);

console.log(response)

      dythtr = 0;
      dyscrn = 0;
      dyaud = 0;
      dyshows = 0;
      dygross = 0;
      dynet = 0;
      dygross = 0;
      dyshare = 0;

      

     $.each(jsnresp.data, function(index,wkdt) {

            prvdythcnt=dythtr;
            prvdysccnt=dyscrn;
            prvdyaudcnt=dyaud;
            prvdyshcnt=dyshows;
            prvdygrs=dygross;
            prvdynet=dynet;
            prvdyshr=dyshare;
            
            gross=(wkdt.gross?wkdt.gross/100000:'0').toFixed(2);
            net=(wkdt.net?wkdt.net/100000:'0').toFixed(2);
            share=(wkdt.share?wkdt.share/100000:'0').toFixed(2);

            dythtr=wkdt.theatres?wkdt.theatres:'0';
            thdyprc=prvdythcnt?(((dythtr-prvdythcnt)/prvdythcnt)*100):0;
            thdyprc="<span style='margin-left:10px;font-size:10px;"+(thdyprc>0?"color:#28c31a;'>":"color:#c31a1a;'>")+thdyprc.toFixed(2)+" %</span>";
            
            dyscrn=wkdt.screens?wkdt.screens:'0';
            scdyprc=prvdysccnt?(((dyscrn-prvdysccnt)/prvdysccnt)*100):0;
            scdyprc="<span style='margin-left:10px;font-size:10px;"+(scdyprc>0?"color:#28c31a;'>":"color:#c31a1a;'>")+scdyprc.toFixed(2)+" %</span>";
            
            dyshows=wkdt.shows?wkdt.shows:'0';
            shdyprc=prvdyshcnt?(((dyshows-prvdyshcnt)/prvdyshcnt)*100):0;
            shdyprc="<span style='margin-left:10px;font-size:10px;"+(shdyprc>0?"color:#28c31a;'>":"color:#c31a1a;'>")+shdyprc.toFixed(2)+" %</span>";
            
            dyaud=wkdt.audience?wkdt.audience:'0';
            auddyprc=prvdyaudcnt?(((dyaud-prvdyaudcnt)/prvdyaudcnt)*100):0;
            auddyprc="<span style='margin-left:10px;font-size:10px;"+(auddyprc>0?"color:#28c31a;'>":"color:#c31a1a;'>")+auddyprc.toFixed(2)+" %</span>";
            
            dynet=wkdt.net?wkdt.net:'0';
            netdyprc=prvdynet?(((dynet-prvdynet)/prvdynet)*100):0;
            netdyprc="<span style='margin-left:10px;font-size:10px;"+(netdyprc>0?"color:#28c31a;'>":"color:#c31a1a;'>")+netdyprc.toFixed(2)+" %</span>";
            
            dygross=wkdt.gross?wkdt.gross:'0';
            grsdyprc=prvdygrs?(((dygross-prvdygrs)/prvdygrs)*100):0;
            grsdyprc="<span style='margin-left:10px;font-size:10px;"+(grsdyprc>0?"color:#28c31a;'>":"color:#c31a1a;'>")+grsdyprc.toFixed(2)+" %</span>";
            
            dyshare=wkdt.share?wkdt.share:'0';
            shrdyprc=prvdyshr?(((dyshare-prvdyshr)/prvdyshr)*100):0;
            shrdyprc="<span style='margin-left:10px;font-size:10px;"+(shrdyprc>0?"color:#28c31a;'>":"color:#c31a1a;'>")+shrdyprc.toFixed(2)+" %</span>";
            
            gross=(wkdt.gross?wkdt.gross/100000:'0').toFixed(2);
            net=(wkdt.net?wkdt.net/100000:'0').toFixed(2);
            share=(wkdt.share?wkdt.share/100000:'0').toFixed(2);


                   var bdrow = $("<tr>").appendTo(chldtbl);
                   $("<td>").html(wkdt.dates).appendTo(bdrow);
                   $("<td>").html(wkdt.theatres+"<small>"+thdyprc+"</small>").appendTo(bdrow);
                   $("<td>").html(wkdt.screens+"<small>"+scdyprc+"</small>").appendTo(bdrow);
                   $("<td>").html(wkdt.shows+"<small>"+shdyprc+"</small>").appendTo(bdrow);
                   $("<td>").html(wkdt.audience+"<small>"+thdyprc+"</small>").appendTo(bdrow);  
                   $("<td>").html(gross+" L <small>"+grsdyprc+"</small>").appendTo(bdrow);
                   $("<td>").html(net+" L <small>"+netdyprc+"</small>").appendTo(bdrow);
                   $("<td>").html(share+" L <small>"+shrdyprc+"</small>").appendTo(bdrow); 

               });
   });

         }
   $(this).toggleClass("iamparent");
 });
</script>
