<?php
include("template.php");
head("Movieclick - Weekly Report");
main_nav();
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
</style>
<script src="<?php echo ROOT?>js/bootstrap-datepaginator.js"></script>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script>

$(document).ready(function(){
maxcnt=parseInt($("#maxcnt").val());
 //alert(maxcnt);
 shcnt=[];    
 excelhead='';
let rupee = new Intl.NumberFormat('en-IN');
// otable=$('#tblCollection').DataTable({
// "paging": true,
// "lengthChange": false,
// "searching": true,
// "ordering": true,
// "info": true,
// "autoWidth": false,
// "pageLength": 100,
// "aaSorting": [],
// });    
// clicked=false;
// }); 
/*EXPORT TO EXCEL*/
// $(document).on("click","#btnExcel",function(){

// exsinum=0;ttlamnt=0;sbttl=0;taxttl=0;grttl=0;pdttl=0;
// totsgst=0;totcgst=0;totcess=0;
// dtrw=otable.rows();
// console.log(dtrw);
// grttl=sbttl+taxttl;

// tmpColDelim = String.fromCharCode(11), 
// tmpRowDelim = String.fromCharCode(0),
// colDelim = '","',
// rowDelim = '"\r\n"';
// exrow="";
// excelhead='';
// exclbdy='';
// counter=1;
// for(var i in shcnt){
// excelhead+='"Show '+counter+'",';
// counter++;
//  }
// exrow='"Si.No","Zone","District","Town","Theatre","Screen","Movie",'+excelhead+'"Audience","Gross","Net","Term","Share","Upto date Net","Upto date Share"\r\n';
// dtrw.every( function ( rowIdx, tableLoop, rowLoop ) {
// var data = this.data();
// exsinum++;
// thname=data[4].replace(/(&amp;|<([^>]+)>)/ig, " ");
// exclbdy='';
// for(var i in shcnt){
// exclbdy+='"'+data[i]+'",';
//  }
// exrow+='"'+exsinum+'","'+data[1]+'","'+data[2]+'","'+data[3]+'","'+thname+'","'+data[5]+'","'+data[6]+'",'+exclbdy+'"'+data[maxcnt+8]+'","'+data[maxcnt+9]+'","'+data[maxcnt+10]+'","'+data[maxcnt+11]+'","'+data[maxcnt+12]+'","'+data[maxcnt+13]+'","'+data[maxcnt+14]+'"\r\n';
// });
// csvData = 'data:application/vnd.ms-excel;charset=utf-8,' + encodeURIComponent(exrow);
// var a=$("#exprtTag").attr({"href":csvData,"download":('producer-cash-tally-on-<?php echo date("d-m-Y",strtotime($date));?>').replace(/ /g, '-') + '.csv'});
// $("#exprtTag").get(0).click();

});
/*EXPORT TO EXCEL ENDS*/ 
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
              $movobj->where("mv.mv_status",0);
              $movobj->orderBy("mv.mv_id");
              if($_SESSION["DIST"]){
              $movobj->where("dst.dist_id",$_SESSION["DIST"]);  
              }
              $movobj->join("mv_distributor dst","dst.dist_id=mv.dist_id");
              $mvarray=$movobj->get("mv_movie mv",null,"mv.mv_id,mv.mv_title");?>
        <select class="form-control selCookMov" >
          <option value="">Select Movie</option>
          <?php foreach($mvarray as $mov){
            $selected=$_COOKIE['movieid']==$mov["mv_id"]?'selected="selected"':"";
            echo "<option value='$mov[mv_id]' $selected>$mov[mv_title]</option>";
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
$throbj->where("mv_id",$_COOKIE["movieid"]);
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
$curwkobj->where("td.mv_id",$_COOKIE["movieid"]);
if($_POST["today"]){
$curwkobj->where("sh.sh_date",date("Y-m-d"),"LIKE");
}
if($_SESSION['UTYPE']!=8){
$curwkobj->join("mv_usertheatre ut","ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'");
}
// $curwkobj->groupBy("dm.dm_date");

$curwkobj->orderBy("sh.sh_date","ASC");
$curwkobj->groupBy("sh.sh_date,dm.dm_percent,dm.dm_bata");
$curwkobj->join("mv_show sh","sh.sh_id = td.sh_id");
$curwkobj->join("mv_movie mv","mv.mv_id = sh.mv_id");
$curwkobj->join("mv_class cl","cl.cl_id = td.cl_id");
$curwkobj->join("mv_dcrmaster dm","dm.dist_id = td.dist_id AND td.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date AND sh.th_id=dm.th_id","LEFT");
$curwkobj->where("mv.mv_id","$_COOKIE[movieid]");
$curwkobj->where("sh.sh_date","$latfdrday",">=");
$curwkobj->where("sh.sh_date","$nxtthsday","<=");
$shreslt=$curwkobj->get("mv_ticket td",null,"COUNT(DISTINCT sh.sh_id) as scnt,COUNT(DISTINCT sh.sc_id) as sccnt,SUM(cl.cl_count) as cnt,COUNT(DISTINCT sh.th_id) as thcnt,SUM(td_cnt*td_admin) AS admin,SUM(td.td_cnt) AS aud,SUM(td.td_total*td.td_cnt) AS gross,SUM((td.td_admin*td.td_cnt)) AS net,SUM(dm.dm_bata+dm.dm_kfc) AS totot,dm.dm_percent,sh.sh_date");
foreach($shreslt as $shr){
$net=$shr["net"];
$scnt=$shr["scnt"];
$otamt=$shr["scnt"]?$shr["totot"]/$shr["scnt"]:$shr["totot"];
$prc=$shr["dm_percent"];
$dtsc[$shr["sh_date"]]+=($shr["sccnt"]);
$dtth[$shr["sh_date"]]+=($shr["thcnt"]);
$dtshow[$shr["sh_date"]]+=($shr["scnt"]);
$dtcnt[$shr["sh_date"]]+=($shr["cnt"]);
$dtaud[$shr["sh_date"]]+=($shr["aud"]);
$dtgross[$shr["sh_date"]]+=($shr["gross"]);
// $dtnet[$shr["sh_date"]]+=($net-$otamt);
$dtnet[$shr["sh_date"]]+=($shr["admin"]);
$share[$shr["sh_date"]]+=(($net-$otamt)*($prc/100));
// if($shr["cnt"]<=0){
//  $showocc=false;   
// }
}
?>
<div class="row">
<div class="col-xs-12">
<div class="box">
<div class="box-body">
<div class=" col-md-4" >
<div id="dtpage"></div>
<br>    
</div>
<?php /*if($curwkobj->count>0){*/
    ?>
<div id="tblWrpr" class="table-responsive col-md-12"> 
<table id="tblCollection" class="table table-bordered table-hover">
<thead>
<tr>
<th>Date</th>    
<th>Theatres</th>  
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
$totshows=0;
$totaudience=0;
$totgross=0;
$totnet=0;
$totshare=0;
for($i=0;$i<=6;$i++){
$curwdy=date("D : d",strtotime($latfdrday."+$i Day"));
$date=$share?array_keys($share)[$i]:date("d-m-Y");
$net=$dtnet[$date]?$dtnet[$date]/100000:'0';
$gross=$dtgross[$date]?$dtgross[$date]/100000:'0';
$shr=$share[$date]?$share[$date]/100000:'0';
$tottheatre+=$dtth[$date];
$totshows+=$dtshow[$date];
$totaudience+=$dtaud[$date];
$totgross+=IND_money_format(round($gross,2));
$totnet+=IND_money_format(round($net,2));
$totshare+=IND_money_format(round($shr,2));
?>
<tr>
<td><?php echo $curwdy?></td>
<td><?php echo $dtth[$date]?$dtth[$date]:'0'?></td>
<td><?php echo $dtshow[$date]?$dtshow[$date]:'0'?></td>
<td><?php echo $dtaud[$date]?$dtaud[$date]:'0'?></td>
<td><?php echo $gross?IND_money_format(round($gross,2))." L":'0L';?></td>
<td><?php echo $net?IND_money_format(round($net,2))." L":'0L';?></td>
<td><?php echo $shr?IND_money_format(round($shr,2))." L":'0L';?></td>
</tr>
<?php }
?>
<tfoot>
<th>Total</th>
<th><?php echo $tottheatre?></th>
<th><?php echo $totshows?></th>
<th><?php echo $totaudience?></th>
<th><?php echo $totgross?$totgross." L":'0L';?></th>
<th><?php echo $totnet?$totnet." L":'0L';?></th>
<th><?php echo $totshare?$totshare." L":'0L';?></th>
</tfoot>

</tbody>
</table>
</div>
<?php /*}  else { 
$disbtn=true; */
?>
<!-- <div class="clearfix"></div>
<div class="callout callout-danger row">
<h4><i class="icon fa fa-warning"></i> Alert!</h4>
Oops No Report on <?php echo date("d-m-Y",strtotime($date))?>.
</div><br> -->
<?php
 // } 
?>


</div>
<!-- /.box-body -->

</div>
<!-- /.box -->
</div>
<!-- /.col -->
</div>
<!-- /.row -->
</section>
<section class="content-header">
<h1>Weekly Report</h1>
</section>
<section class="content">
<div class="row">
<div class="col-xs-12">
<div class="box">
<div class="box-body">
<table class="table table-bordered">
<thead>
<tr>
<th>Week</th>    
<th>Theatres</th>    
<th>Shows</th> 
<th>Audience</th> 
<th>Gross</th> 
<th>Net</th> 
<th>Share</th>  

</tr>	
</thead>
<?php

$allsql=$latfdrday<$nxtthsday?$latfdrday:$nxtthsday;
// echo $allsql;
$curwkobj->orderBy("sh.sh_date","ASC");
$curwkobj->groupBy("sh.sh_date,dm.dm_percent,dm.dm_bata");
$curwkobj->join("mv_show sh","sh.sh_id = td.sh_id");
$curwkobj->join("mv_movie mv","mv.mv_id = sh.mv_id");
$curwkobj->where("dm.mv_id","$_COOKIE[movieid]");
$curwkobj->where("sh.sh_date",$allsql,"<");
$curwkobj->join("mv_class cl","cl.cl_id = td.cl_id");
$curwkobj->join("mv_dcrmaster dm","dm.dist_id = td.dist_id AND td.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date AND sh.th_id=dm.th_id","LEFT");
$shreslt=$curwkobj->get("mv_ticket td",null,"COUNT(DISTINCT sh.sh_id) as scnt,SUM(cl.cl_count) as cnt,COUNT(DISTINCT sh.th_id) as thcnt,SUM(td_cnt*td_admin) AS admin,SUM(td.td_cnt) AS aud,SUM(td.td_total*td.td_cnt) AS gross,SUM((td.td_admin*td.td_cnt)) AS net,SUM(dm.dm_bata+dm.dm_kfc) AS totot,dm.dm_percent,sh.sh_date,dm.dm_id");
foreach($shreslt as $shr){
$wnet=$shr["net"];
$wkscnt=$shr["scnt"];
$wkotamt=$shr["scnt"]?$shr["totot"]/$shr["scnt"]:$shr["totot"];
$wkprc=$shr["dm_percent"];
$wkth[$shr["sh_date"]]+=($shr["thcnt"]);
$wkshow[$shr["sh_date"]]+=($shr["scnt"]);
$wkcnt[$shr["sh_date"]]+=($shr["cnt"]);
$wkaud[$shr["sh_date"]]+=($shr["aud"]);
$wkgross[$shr["sh_date"]]+=($shr["gross"]);
// $dtnet[$shr["sh_date"]]+=($net-$otamt);
$wknet[$shr["sh_date"]]+=($shr["admin"]);
$wkshare[$shr["sh_date"]]+=(($wnet-$wkotamt)*($wkprc/100));
}
$wshcnt=0;	
$wtnet=0;
$wkhsnet=0;
$curwk=-1;
$lstftim=strtotime($latfdrday);	
$looptime=strtotime($latfdrday);
$fshtm=strtotime($fshdt);
$ffdtime=strtotime($fstfrdy);
while($ffdtime<$lstftim ){
$alshcnt=0;
$alticnt=0;
$alhsnet=0;
$alnet=0;
$ffdtime+=604800;
$curwk++;
$prvthcnt=$wkthtr;
$prvshcnt=$wkshowcnt;
$prvaudcnt=$wkaudcnt;
$prvgrs=$wkgrs;
$prvnet=$wknt;
$wkthtr=0;
$wkshowcnt=0;
$wkaudcnt=0;
$wshare=0;	
$wkgrs=0;
$wknt=0;

foreach($wkth as $tmstmp=> $crwk){
if(strtotime($tmstmp)<$ffdtime){
$wkthtr+=$wkth[$tmstmp]?$wkth[$tmstmp]:0;
unset($wkth[$tmstmp]);	
$wkshowcnt+=$wkshow[$tmstmp]?$wkshow[$tmstmp]:0;
unset($wkshow[$tmstmp]);
$wkaudcnt+=$wkaud[$tmstmp]?$wkaud[$tmstmp]:0;
unset($wkaud[$tmstmp]);
$wkgrs+=$wkgross[$tmstmp]?$wkgross[$tmstmp]:0;
unset($wkgross[$tmstmp]);
$wknt+=$wknet[$tmstmp]?$wknet[$tmstmp]:0;
unset($wknet[$tmstmp]);
$wshare+=$wkshare[$tmstmp]?$wkshare[$tmstmp]:0;
unset($wkshare[$tmstmp]);
}
}
$wkgr=$wkgrs?$wkgrs/100000:'0';
$wnt=$wknt?$wknt/100000:'0';
$wksh=$wshare?$wshare/100000:'0';
$thprc=$prvthcnt?((($wkthtr-$prvthcnt)/$prvthcnt)*100):0;
$thprc="<span style='margin-left:10px;font-size:10px;".($thprc>0?"color:#28c31a;'>":"color:#c31a1a;'>").(round($thprc,2))." %</span>";
$shprc=$prvshcnt?((($wkshowcnt-$prvshcnt)/$prvshcnt)*100):0;
$shprc="<span style='margin-left:10px;font-size:10px;".($shprc>0?"color:#28c31a;'>":"color:#c31a1a;'>").(round($shprc,2))." %</span>";
$audprc=$prvaudcnt?((($wkaudcnt-$prvaudcnt)/$prvaudcnt)*100):0;
$audprc="<span style='margin-left:10px;font-size:10px;".($audprc>0?"color:#28c31a;'>":"color:#c31a1a;'>").(round($audprc,2))." %</span>";
?>
<tr>

<td><?php  
echo "Week : $curwk";
?></td>	
<td><?php echo $wkthtr."<small>$thprc </small>"?></td>	
<td><?php echo $wkshowcnt."<small>$shprc </small>"?></td>	
<td><?php echo $wkaudcnt."<small>$audprc </small>"?></td>	
<td><?php echo $wkgr?IND_money_format(round($wkgr,2))." L":'0L';?></td>	
<td><?php echo $wnt?IND_money_format(round($wnt,2))." L":'0L';?></td>
<td><?php echo $wksh?IND_money_format(round($wksh,2))." L":'0L';?></td>	



</tr>
<?php
}
?>	

</table>
</div>
</div>
</div>
</div>
</section>
<!-- <?php }?> -->
<!-- /.content -->
</div>
<!-- /.content-wrapper -->

<div class="modal fade " id="mdlShowDetail" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="mdlShowDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title pull-left" id="mdlShowDetailLabel">Show details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
      <form name="frmshowDetail" id="frmshowDetail" action="" method="post">
        <input type="hidden" name="action" value="updateDetails">
        <input type="hidden" name="shDetailId" id="shDetailId" >
      <div class="modal-body">
        <div id="overlay" >
    
<div class="col-xs-12 ">
  <div class="col-xs-6 padlr5 ">

    <div>
     <span class="fontw"> Movie : </span> <span class="colred" id="mvname">  </span>
    </div>
    
  </div>
   <div class="col-xs-6 padlr5 ">

    <div>
     <span class="fontw"> Screen :
 </span> <span class="" id="scname">  </span>
    </div>
    
  </div>
</div>
<div class="col-xs-12 pt10">
 <div class="col-xs-6 padlr5 ">

    <div>
     <span class="fontw"> Date : 
 </span> <span class="" id="shdat">  </span>
    </div>
    
  </div><div class="col-xs-6 padlr5 ">

    <div>
     <span class="fontw"> Show Time :  </span> <span id="shtime">  </span>
    </div>
    
  </div>
  
</div>
<div id="dispWrp"></div>


<hr>
<div class="clearfix"></div>

  </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" id='btnUpdateDetail'>Save</button>
      </div>
  </form>
    </div>
  </div>
</div>

<a id="exprtTag" class="hide"></a>

<?php footer();
