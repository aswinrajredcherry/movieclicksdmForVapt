<?php
include("template.php");

head("Movieclick - Day Wise District Report");
main_nav();
ini_set("display_errors",0);

$dtarr=explode("to",$_GET["txtDate"]);
// print_r($dtarr);

$tdt=$dtarr[1]?$dtarr[1]:date('d-m-Y');
$fdt = $dtarr[0]?$dtarr[0]:date("d-m-Y",strtotime("-7 day". $tdt));

?>
<style type="text/css">
    .table-bordered thead {
  background-color: #c3000114 !important;
  color: #b62a2b !important;
}

.dropleft{right: 100%!important;left: auto!important;top: -10px!important;}
</style>
<script src="<?php echo ROOT?>js/bootstrap-datepaginator.js"></script>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>

<link rel="stylesheet" href="<?php echo ROOT?>css/flatpickr.min.css">
<script src="<?php echo ROOT?>js/flatpickr.min.js"></script>
<script>

$(document).ready(function(){

// Date Range Selector

var rptdt="<?php echo date("d-m-Y",strtotime($date));?>";
wekdt="<?php echo $wekdt?>";
fdt="<?php echo $fdt?>";
tdt="<?php echo $tdt?>";
flatpickr("#txtdt", { mode: "range",
maxDate: "today",
dateFormat: "d-m-Y",
defaultDate: [fdt, tdt],

onChange: function(selectedDates, dateStr, instance){
var fdt=selectedDates[0]?convert(selectedDates[0]):"";
var tdt=selectedDates[1]?convert(selectedDates[1]):"";
if(fdt && tdt){
location.href = '<?php echo ADMINROOT ?>occupancy-report?txtDate=' + encodeURIComponent(fdt + 'to' + tdt);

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

<section class="content-header">
<h1>Zone Wise Occupancy Report</h1>
<ol class="breadcrumb">
<li><a href="<?php echo ROOT?>"><i class="fa fa-dashboard"></i> Home</a></li>
<li><a href="#">Occupancy Report</a></li>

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
              $movobj->join("mv_mmdistributor dst","dst.mm_id=mv.mm_id");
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
$fdt_cnvt = date('Y-m-d', strtotime($fdt));
$tdt_cnvt = date('Y-m-d', strtotime($tdt));
$mvidar=Array();
$dcobj->where("mm_id",$_COOKIE["movieid"]);
$mvidar=$dcobj->getValue("mv_movie","mv_id",null);
$mvidstr=implode(",",$mvidar);

$collrptarr="SELECT DATE_FORMAT(sh.sh_date,'%d-%m-%Y') AS sh_date, SUM(cl.cl_count) AS occ,SUM(td_cnt) AS cnt,SUM(td_cnt*td_admin) AS admin,SUM(dm.dm_bata+dm.dm_kfc) as exp,COUNT(sh.sh_id) as scnt,SUM(td_cnt*td_total) AS ttl,th.th_zone,
zn.zn_name,dm.dist_id FROM mv_zone zn LEFT JOIN mv_theatre th ON zn.zn_id = th.th_zone 
LEFT JOIN mv_show sh ON sh.th_id=th.th_id AND sh.sh_date  >= '$fdt_cnvt' AND sh.sh_date  <= '$tdt_cnvt' AND sh.mv_id IN($mvidstr) LEFT JOIN  mv_ticket td  ON th.th_id=td.th_id AND td.sh_id=sh.sh_id 
AND td.mv_id IN($mvidstr) JOIN mv_class cl ON cl.cl_id=td.cl_id  LEFT JOIN mv_dcrmaster dm on dm.dist_id = td.dist_id AND td.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date AND sh.th_id=dm.th_id 
$joinqry  GROUP BY th.th_zone,dm.dm_percent,dm.dm_date ORDER BY sh.sh_date,zn.zn_id ASC";
// echo $collrptarr;
$dcollrpt=$dcobj->rawQuery($collrptarr);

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

<?php if($dcobj->count){?>
<div id="tblWrpr" class="table-responsive col-md-12"> 
<table id="tblDcm" class="table table-bordered table-hover">
<thead>
<tr>
<th width="5%" >Si NO</th>
<th width="15%" >Zone</th>
<th width="10%" style="text-align: right;">Audience</th>
<th width="10%" style="text-align: right;">Net</th>
<th width="10%" style="text-align: right;">Gross</th>
<th width="10%" style="text-align: center;">Occupancy</th>

</tr>

</thead>
<tbody>
<?php
$counter=0;
//print_r($dcollrpt);

foreach($dcollrpt as $colrpt):
$net=$colrpt["admin"]-($colrpt["exp"]/$colrpt["scnt"]);
$tcountar[$colrpt["th_zone"]]+=$colrpt["cnt"];

$tnetar[$colrpt["th_zone"]]+=$net;
$tgrsar[$colrpt["th_zone"]]+=$colrpt["ttl"];
$tshcnt[$colrpt["th_zone"]]+=$colrpt["shcnt"];
$tthcnt[$colrpt["th_zone"]]+=$colrpt["thcnt"];
$tcapcty[$colrpt["th_zone"]]+=$colrpt["occ"];

$zones[$colrpt["th_zone"]]=Array("zone"=>$colrpt["zn_name"]);

endforeach;

foreach($zones as $id=>$zn):
$occpncy=($tcapcty[$id] == 0) ? "Nil" : (($tcountar[$id] / $tcapcty[$id]) * 100);

$counter++;?>
<tr>
<td style="text-align: right;"><?php echo $counter?></td>
<td><?php echo $zn["zone"]?></td>
<td style="text-align: right;"><?php echo IND_money_format($tcountar[$id]);?></td>
<td style="text-align: right;"><?php echo IND_money_format($tnetar[$id]);?></td>
<td style="text-align: right;"><?php echo IND_money_format($tgrsar[$id]);?></td>
<td align="center"><?php echo ($occpncy == "Nil") ? "<div style='color:red;font-weight:bolder;text-align:center;'>Nil</div>" : number_format($occpncy,2)." %"; ?></td>

</tr>
<?php endforeach;?>

</tbody>

</table>
</div>
<?php }  else { 
$disbtn=true; 
?>
<div class="clearfix"></div>
<div class="callout callout-danger row">
<h4><i class="icon fa fa-warning"></i> Alert!</h4>
Oops No Report on <?php echo date("d-m-Y",strtotime($fdt))." to ".date("d-m-Y",strtotime($tdt))?>.

</div><br>
<?php } 
// echo $disbtn?"":"<button type='button' id='btnExcel' onclick='exportThis()' class='btn btn-success pull-right'>Export to Excel</button>";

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

<!-- District OCCUPANCY REPORT -->

<section class="content-header">
<h1>District Wise Occupancy Report</h1>
</section>

<section class="content">
<?php
$disbtn=false; 
$dcobj=new MysqliDb(HOST,USER,PWD,DB);
if($_SESSION['UTYPE']!=8){
    $joinqry=" JOIN mv_usertheatre ut ON ut.th_id=th.th_id AND ut.u_id='$_SESSION[LOGGED]'";
}

$collrptarr="SELECT SUM(td_cnt) AS cnt, SUM(cl.cl_count) AS occ,td.mv_id,SUM(td_cnt*td_admin) AS admin,td.th_id,SUM(dm.dm_bata+dm.dm_kfc) as exp,COUNT(DISTINCT td.th_id) as thcnt,COUNT(sh.sh_id) as scnt,
COUNT(DISTINCT sh.sh_id) as shcnt,SUM(td_cnt*td_total) AS ttl,MAX(sh.sh_date)AS sh_date,ds.dst_name as th_district,MAX(td_id) AS td_id,ds.dst_id  FROM mv_district ds  JOIN  mv_theatre th ON ds.dst_id = th.th_district 
 JOIN mv_show sh ON sh.th_id=th.th_id AND sh.sh_date  >= '$fdt_cnvt' AND sh.sh_date  <= '$tdt_cnvt' AND sh.mv_id IN($mvidstr)  JOIN  mv_ticket td  ON th.th_id=td.th_id AND td.sh_id=sh.sh_id 
AND td.mv_id IN($mvidstr) JOIN mv_class cl ON cl.cl_id=td.cl_id LEFT JOIN mv_dcrmaster dm on dm.th_id=th.th_id AND td.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date  
$joinqry  GROUP BY  th.th_district,td.th_id,sh.sh_date ORDER BY ds.dst_id ASC";
// echo $collrptarr;
$dcollrpt=$dcobj->rawQuery($collrptarr);

  ?>
<div class="row">
<div class="col-xs-12">
<div class="box">
<div class="box-body">

<?php if($dcobj->count){?>
<div id="tblWrpr" class="table-responsive col-md-12"> 
<table id="tblDcm" class="table table-bordered table-hover">
<thead>
<tr>
<th width="5%" >Si NO</th>
<th width="15%" >District</th>
<th width="10%" style="text-align: right;">Audience</th>
<th width="10%" style="text-align: right;">Net</th>
<th width="10%" style="text-align: right;">Gross</th>
<th width="10%" style="text-align: center;">Occupancy</th>

</tr>

</thead>
<tbody>
<?php
$counter=0;
//print_r($dcollrpt);

foreach($dcollrpt as $colrpt):
$net=$colrpt["admin"]-($colrpt["exp"]/$colrpt["scnt"]);
$countar[$colrpt["dst_id"]]+=$colrpt["cnt"];

$netar[$colrpt["dst_id"]]+=$net;
$grsar[$colrpt["dst_id"]]+=$colrpt["ttl"];
$shcnt[$colrpt["dst_id"]]+=$colrpt["shcnt"];
$thcnt[$colrpt["dst_id"]]+=$colrpt["thcnt"];
$capcty[$colrpt["dst_id"]]+=$colrpt["occ"];

$dist[$colrpt["dst_id"]]=Array("dist"=>$colrpt["th_district"],"distid"=>$colrpt["dst_id"],"mvid"=>$colrpt["mv_id"]);

endforeach;

foreach($dist as $id=>$ds):
$occpncy=($capcty[$id] == 0) ? "Nil" : (($countar[$id] / $capcty[$id]) * 100);

$counter++;?>
<tr>
<td style="text-align: right;"><?php echo $counter?></td>
<td><?php echo $ds["dist"]?></td>
<td style="text-align: right;"><?php echo IND_money_format($countar[$id]);?></td>
<td style="text-align: right;"><?php echo IND_money_format($netar[$id]);?></td>
<td style="text-align: right;"><?php echo IND_money_format($grsar[$id]);?></td>
<td align="center"><?php echo ($occpncy == "Nil") ? "<div style='color:red;font-weight:bolder;text-align:center;'>Nil</div>" : number_format($occpncy,2)." %"; ?></td>

</tr>
<?php endforeach;?>

</tbody>

</table>
</div>
<?php }  else { 
$disbtn=true; 
?>
<div class="clearfix"></div>
<div class="callout callout-danger row">
<h4><i class="icon fa fa-warning"></i> Alert!</h4>
Oops No Report on <?php echo date("d-m-Y",strtotime($fdt))." to ".date("d-m-Y",strtotime($tdt))?>.

</div><br>
<?php } 
// echo $disbtn?"":"<button type='button' id='btnExcel' onclick='exportThis()' class='btn btn-success pull-right'>Export to Excel</button>";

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

<?php }?>
</div>
<!-- /.content-wrapper -->


<?php footer();?>



