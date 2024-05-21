<?php
include("template.php");

head("Movieclick - Date Wise Zone Report");
main_nav();
ini_set("display_errors",0);

$dtarr=explode("to",$_GET["txtDate"]);
// print_r($dtarr);

$tdt=$dtarr[1]?$dtarr[1]:date('d-m-Y');
$fdt = $dtarr[0]?$dtarr[0]:date("d-m-Y",strtotime("-7 day". $tdt));

?>
<style type="text/css">

.dropleft{right: 100%!important;left: auto!important;top: -10px!important;}
.table-bordered thead {
  
  color: #b62a2b !important;
}
.table-bordered thead .color-head:nth-child(odd),.bgcell {
  background-color: #c3000114 !important;
}
.table-bordered th,td{
  border: 1px solid #83838359  !important;

}


/* .zone {
  background-color: #c3000114 !important;
  color: #b62a2b !important;
} */
</style>
<script src="<?php echo ROOT?>js/bootstrap-datepaginator.js"></script>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>

<link rel="stylesheet" href="<?php echo ROOT?>css/flatpickr.min.css">
<script src="<?php echo ROOT?>js/flatpickr.min.js"></script>
<script>
$(document).on("click","#btnExcel",function () { });
var exportThis = (function () {  
            var uri = 'data:application/vnd.ms-excel;base64,',
            template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel"  xmlns="http://www.w3.org/TR/REC-html40"><head> <!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets> <x:ExcelWorksheet><x:Name>{worksheet}</x:Name> <x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions> </x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook> </xml><![endif]--></head><body> <table>{table}</table><div style="text-align:center"><h4>Solution by <span style="color:red;"> MovieClicks</span></h4></div><div style="text-align:center"><small>Powered by Integrated Redcherry Solutions</small></div></body></html>',  

                base64 = function (s) {  
                    return window.btoa(unescape(encodeURIComponent(s)))  
                },  
                format = function (s, c) {  
                    return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; })  
                }  
            return function () {  
                var ctx = { worksheet:'zone-report'|| 'Worksheet', table: document.getElementById("tblDcm").innerHTML }  
                window.location.href = uri + base64(format(template, ctx))  
            }  
        })();
        
$(document).ready(function(){

fdt="<?php echo $fdt?>";
tdt="<?php echo $tdt?>";
flatpickr("#txtdt", { mode: "range",
maxDate: "today",
dateFormat: "d-m-Y",
defaultDate: [fdt, tdt],
// defaultDate: "today",

onChange: function(selectedDates, dateStr, instance){
var fdt=selectedDates[0]?convert(selectedDates[0]):"";
var tdt=selectedDates[1]?convert(selectedDates[1]):"";
if(fdt && tdt){
location.href = '<?php echo ADMINROOT ?>zone-report?txtDate=' + encodeURIComponent(fdt + 'to' + tdt);
}
},
});
function convert(str) {
var date = new Date(str),
mnth = ("0" + (date.getMonth()+1)).slice(-2),
day  = ("0" + date.getDate()).slice(-2);
console.log( [ date.getFullYear(), mnth,day  ].join("-"));
return [ day, mnth, date.getFullYear()  ].join("-");
}

});  
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<form id="frmDate" method="post" action="">
<input type="hidden" name="txtDate" id="txtDate" value="<?php echo $date;?>" >
</form>
<section class="content-header">
<h1> Date Wise Zone Report</h1>
<ol class="breadcrumb">
<li><a href="<?php echo ROOT?>"><i class="fa fa-dashboard"></i> Home</a></li>
<li><a href="#">Report</a></li>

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
$disbtn=false; 
$dcobj=new MysqliDb(HOST,USER,PWD,DB);
if($_SESSION['UTYPE']!=8){
    $joinqry=" JOIN mv_usertheatre ut ON ut.th_id=th.th_id AND ut.u_id='$_SESSION[LOGGED]'";
}


//ini_set("display_errors", 1);
$fdt_cnvt = date('Y-m-d', strtotime($fdt));
$tdt_cnvt = date('Y-m-d', strtotime($tdt));

$collrptarr="SELECT DATE_FORMAT(sh.sh_date,'%d-%m-%Y') AS sh_date,SUM(td_cnt) AS cnt,SUM(td_cnt*td_admin) AS admin,SUM(dm.dm_bata+dm.dm_kfc) as exp,COUNT(sh.sh_id) as scnt,SUM(td_cnt*td_total) AS ttl,th.th_zone,
zn.zn_name,dm.dist_id FROM mv_zone zn LEFT JOIN mv_theatre th ON zn.zn_id = th.th_zone 
LEFT JOIN mv_show sh ON sh.th_id=th.th_id AND sh.sh_date  >= '$fdt_cnvt' AND sh.sh_date  <= '$tdt_cnvt' AND sh.mv_id='$_COOKIE[movieid]' LEFT JOIN  mv_ticket td  ON th.th_id=td.th_id AND td.sh_id=sh.sh_id 
AND td.mv_id='$_COOKIE[movieid]' LEFT JOIN mv_dcrmaster dm on dm.dist_id = td.dist_id AND td.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date AND sh.th_id=dm.th_id 
$joinqry  GROUP BY th.th_zone,dm.dm_percent,dm.dm_date ORDER BY sh.sh_date,zn.zn_id ASC";
//echo $collrptarr;

$dcollrpt=$dcobj->rawQuery($collrptarr);
//print_r($collrptarr);
$grdttlgrs=0;
foreach($dcollrpt as $colrpt):
  $zonesar[$colrpt["th_zone"]]=Array("zone"=>$colrpt["zn_name"]);
  if($colrpt["sh_date"]){
  $net=$colrpt["scnt"]?$colrpt["admin"]-($colrpt["exp"]/$colrpt["scnt"]):0;
  $valuesar[$colrpt["th_zone"]][$colrpt["sh_date"]]=Array("cnt"=>$colrpt["cnt"],"net"=>$net,"gross"=>$colrpt["ttl"],"date"=>$colrpt["sh_date"]);

  $shdatear[$colrpt["sh_date"]]=1;
  $grdttlgrs+=$colrpt["ttl"];
  $grdttlcnt+=$colrpt["cnt"];
  $grdttlnet+=$net;
$net=$colrpt["admin"]-($colrpt["exp"]/$colrpt["scnt"]);
$netar[$colrpt["th_zone"]][$colrpt["sh_date"]]+=$net;
$countar[$colrpt["th_zone"]][$colrpt["sh_date"]]+=$colrpt["cnt"];
$grsar[$colrpt["th_zone"]][$colrpt["sh_date"]]+=$colrpt["ttl"];
/*$countar[$colrpt["dst_id"]]+=$colrpt["cnt"];

$shcnt[$colrpt["dst_id"]]+=$colrpt["shcnt"];
$thcnt[$colrpt["dst_id"]]+=$colrpt["thcnt"];

$theatres[$colrpt["dst_id"]]=Array("dist"=>$colrpt["th_district"]);
$grttl+=$colrpt["ttl"];*/

}
  
endforeach; 
  
  // print_r($zonesar);echo"<br>";

  ?>
<div class="row">
<div class="col-xs-12">
<div class="box">
<div class="box-body">
<div class=" col-md-4" >
<div id="dtpage"><input type="text" class="form-control" name="txtdt" id="txtdt"></div>
<br>    
</div>

<!-- <div id="dtpage"></div> -->
<br>    

<?php 
//print_r($zonesar);
if($shdatear){?>
<div id="tblWrpr" class="table-responsive col-md-12"> 
<table id="tblDcm" class="table table-bordered table-hover">
<thead>
<tr>
<th width="5%" rowspan="2">Si NO</th>
<th width="15%" rowspan="2">Zone</th>
 
<?php foreach($shdatear as $dt=>$sh){?>
<th colspan="3" style="text-align: center;" class="color-head"><?php echo $dt;?></th>
<?php }?>
<th width="15%" colspan="3" style="text-align: center;">Total</th>
<th width="10%" rowspan="2" style="text-align: center;">%</th>
</tr>
<tr>

<?php
$Limit = count($shdatear);
for($i=1;$i<=$Limit;$i++){
  $cls=$i%2?"class='bgcell'":"";
  ?>
<th style="text-align: right;" <?php echo $cls?> >Audience</th>
<th style="text-align: right;" <?php echo $cls?> >Net</th>
<th style="text-align: right;" <?php echo $cls?> >Gross</th>
<?php }?>
<th style="text-align: right;" >Audience</th>
<th style="text-align: right;">Net</th>
<th style="text-align: right;">Gross</th>
</tr>
</thead>
<tbody>
<?php
$counter=0;
$cnt=0;
$dateSums = array();

foreach($zonesar as $id=>$zn):
$rowttlcnt=0;
$rowttlnet=0;$rowttlgrs=0;
$counter++;
?>
<tr>
<td><?php echo $counter?></td>
<td ><?php echo $zn["zone"];?></td>

<?php 
$rowcounter=0;
foreach($shdatear as $dt=>$sh){
  $rowcounter++;
  $cls=$rowcounter%2?"class='bgcell'":"";

  $rowttlcnt+=$countar[$id][$dt];
  $rowttlnet+=$netar[$id][$dt];
  $rowttlgrs+=$grsar[$id][$dt];

  $dateSums[$dt]['ttlcnt'] +=$countar[$id][$dt];
  $dateSums[$dt]['ttlnet'] +=$netar[$id][$dt];
  $dateSums[$dt]['ttlgrs'] +=$grsar[$id][$dt];

?>

<td style="text-align: right;" <?php echo $cls?>><?php echo $countar[$id][$dt]?IND_money_format($countar[$id][$dt]):"0" ;?></td>
<td style="text-align: right;" <?php echo $cls?>><?php echo $netar[$id][$dt]?IND_money_format($netar[$id][$dt]/100000)."L":"0" ;?></td>
<td style="text-align: right;" <?php echo $cls?>><?php echo $grsar[$id][$dt]?IND_money_format($grsar[$id][$dt]/100000)."L":"0" ;?></td>

<?php }?>

<td style="text-align: right;"><?php echo $rowttlcnt?IND_money_format($rowttlcnt):"0" ;?></td>
<td style="text-align: right;"><?php echo $rowttlnet?IND_money_format($rowttlnet/100000)."L":"0" ;?></td>
<td style="text-align: right;"><?php echo $rowttlgrs?IND_money_format($rowttlgrs/100000)."L":"0"; ?></td>
<td style="text-align: right;"><?php echo  $grdttlgrs?IND_money_format(($rowttlgrs/$grdttlgrs)*100):"--" ;?></td>
</tr>

<?php endforeach;?>
<tr></tr>

</tbody>

<tfoot>
<th colspan="2" style="text-align: right;">Total</th>
<?php
  $ttlrowcounter=0;
 foreach($shdatear as $dt=>$sh){
  $ttlrowcounter++;
  $cls=$ttlrowcounter%2?"class=bgcell":"";

  $colttlcnt = $dateSums[$dt]['ttlcnt'];
  $colttlnet = $dateSums[$dt]['ttlnet'];
  $colttlgrs = $dateSums[$dt]['ttlgrs'];

?>
 
<th style="text-align: right;" <?php echo $cls?> ><?php echo $colttlcnt?IND_money_format($colttlcnt):"0" ?></th>
<th style="text-align: right;" <?php echo $cls?> ><?php echo $colttlnet?IND_money_format($colttlnet/100000)."L":"0"; ?></th>
<th style="text-align: right;" <?php echo $cls?> ><?php echo $colttlgrs?IND_money_format($colttlgrs/100000)."L":"0"; ?></th>

<?php } ?>
<th style="text-align: right;"><?php echo IND_money_format($grdttlcnt) ?></th>
<th style="text-align: right;"><?php echo $grdttlnet?IND_money_format($grdttlnet/100000)."L":"0"; ?></th>

<th style="text-align: right;"><?php echo $grdttlgrs?IND_money_format($grdttlgrs/100000)."L":"0"; ?></th>
<th style="text-align: right;"></th>
</tfoot>
</table>
</div>
<?php }  else { 
$disbtn=true; 
?>
<div class="clearfix"></div>
<div class="callout callout-danger row">
<h4><i class="icon fa fa-warning"></i> Alert!</h4>
Oops No Report on <?php echo date("d-m-Y",strtotime($fdt))." to ".date("d-m-Y",strtotime($tdt)); ?>.


</div><br>
<?php } 
echo $disbtn?"":"<button type='button' id='btnExcel' onclick='exportThis()' class='btn btn-success pull-right'>Export to Excel</button>";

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
<!-- /.content -->
<?php }?>
</div>
<!-- /.content-wrapper -->

<?php footer();?>


