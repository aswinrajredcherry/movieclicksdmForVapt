<?php
include("template.php");
head("Movieclick - Day Wise Theatre Report");
main_nav();
ini_set("display_errors",0);
$date=$_GET["txtDate"]?$_GET["txtDate"]:date("Y-m-d");
$today=date("Y-m-d");
$dtarr=explode("to",$_GET["txtDate"]);
$tdt=$dtarr[1]?$dtarr[1]:date('d-m-Y');
$fdt = $dtarr[0]?$dtarr[0]:date("d-m-Y",strtotime("-7 day". $tdt));
$version=$_GET["version"];
?>
<style type="text/css">
  /* .table-bordered thead {
  
  color: #b62a2b !important;
} */
.table-bordered th,td{
  border: 1px solid #83838359  !important;

}
.tblhd{
  color: #b62a2b !important;
}
.table-bordered thead .color-head:nth-child(odd),.bgcell {
  background-color: #c3000114 !important;
}
.dropleft{right: 100%!important;left: auto!important;top: -10px!important;}

/*.sticky {
  position: sticky;
  left: 0;
  background: #fff;
  z-index: 10;
  border-right: 1px solid #ccc; 
}

.sticky-1 { left: -15px; }
.sticky-2 { left:25px; } 
.sticky-3 { left: 140px; } 
.sticky-4 { left: 260px; } 
.sticky-5 { left: 340px; } 
.sticky-6 { left: 420px;} 
.sticky-7 { left: 420px;} */


 
</style>
<script src="<?php echo ROOT?>js/bootstrap-datepaginator.js"></script>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<link rel="stylesheet" href="<?php echo ROOT?>css/flatpickr.min.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script src="<?php echo ROOT?>js/flatpickr.min.js"></script>
<script type="text/javascript" src="<?php echo ROOT?>plugins/xlsx/xlsx.js"></script>


<script>
   
function html_table_to_excel(type)
    {
        var data = document.getElementById('tblDcm');

        var file = XLSX.utils.table_to_book(data, {sheet: "sheet1"});

        XLSX.write(file, { bookType: type, bookSST: true, type: 'base64' });

        XLSX.writeFile(file, 'day-wise-theatre-report.' + type);
    }
$(document).ready(function(){  
    const export_button = document.getElementById('btnExcel');
if(export_button){
    export_button.addEventListener('click', () =>  {
        html_table_to_excel('xlsx');
    }); 
}
 $(document).on("change","#selVersion",function () {
    qs="<?php echo $_GET["txtDate"]?"?txtDate=".$_GET["txtDate"]."&version=":"?version=";?>"
window.location.href="<?php echo ADMINROOT."day-wise-theatre-report"?>"+qs+$(this).val()
 });
 $("#vrsnTxt").html($("#selVersion").val()?" ["+$("#selVersion option:selected").html()+"]":"")   
var selecteddt;
var rptdt="<?php echo date("d-m-Y",strtotime($date));?>";
wekdt="<?php echo $wekdt?>";
fdt="<?php echo $fdt?>";
tdt="<?php echo $tdt?>";
flatpickr("#txtdt", { mode: "range",
maxDate: "today",
dateFormat: "d-m-Y",
defaultDate: [fdt, tdt],
onChange: function(selectedDates, dateStr, instance){
    // console.log(selectedDates[0].fp_incr(7));
selecteddt=selectedDates[0];
var fdt=selectedDates[0]?convert(selectedDates[0]):"";
var tdt=selectedDates[1]?convert(selectedDates[1]):"";
 if (fdt && tdt) {
            var fdtPlus7 = new Date(selecteddt);
            fdtPlus7.setDate(selecteddt.getDate() + 7);
            if (selectedDates[1] && selectedDates[1] > fdtPlus7) {
                instance.setDate([selecteddt, fdtPlus7]);
            }
qs="<?php echo $_GET["version"]?"?version=".$_GET["version"]."&txtDate=":"?txtDate=";?>"
window.location.href="<?php echo ADMINROOT."day-wise-theatre-report"?>"+qs+ encodeURIComponent(fdt + 'to' + tdt)
        }
}
});
function convert(str) {
var date = new Date(str),
mnth = ("0" + (date.getMonth()+1)).slice(-2),
day  = ("0" + date.getDate()).slice(-2);
// console.log( [ date.getFullYear(), mnth,day  ].join("-"));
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
<h1>Day Wise Theatre Report <span id="vrsnTxt"></span></h1>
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
$disbtn=false; 
$dcobj=new MysqliDb(HOST,USER,PWD,DB);
if($_SESSION['UTYPE']!=8){
    $joinqry=" JOIN mv_usertheatre ut ON ut.th_id=th.th_id AND ut.u_id='$_SESSION[LOGGED]'";
}

$fdt_cnvt = date('Y-m-d', strtotime($fdt));
$tdt_cnvt = date('Y-m-d', strtotime($tdt));
$dcobj->where("mm_id",$_COOKIE["movieid"]);
$mvidar=$dcobj->getValue("mv_movie","mv_id",null);
//ini_set("display_errors",1);
$mvqry=$version?"mv.mv_id=$version":"mv.mv_id IN(".implode(",",$mvidar).")";
$collrptarr="SELECT COUNT(DISTINCT sh.sh_id) as shcnt,mv.mv_id,mv.mv_3d,mv.mv_lang,sh.sh_ftime,SUM(td_cnt) AS cnt,SUM(td_cnt*td_admin) AS net,SUM(td_cnt*td_total) AS ttl,SUM(td_gst*td_cnt) AS gst,SUM(td_entax*td_cnt) AS entax,sc.sc_name,sh.sh_date,th.th_sname,ds.dst_name as th_district,sc.sc_digital,th.th_town,th.th_zone,MAX(td_id) AS td_id,sh.sh_id,th.th_id,GROUP_CONCAT(DISTINCT TIME_FORMAT(sh.sh_ftime, '%H:%i') SEPARATOR ', ') AS shtime,mz.zn_name,mz.zn_id,SUM(dm.dm_bata+dm.dm_kfc) as exp,dm.dm_percent,COUNT(sh.sh_id) as scnt FROM mv_ticket td JOIN mv_show sh ON sh.sh_id=td.sh_id JOIN mv_movie mv ON mv.mv_id=sh.mv_id JOIN mv_screen sc ON sc.sc_id=sh.sc_id JOIN mv_theatre th ON th.th_id=sc.th_id $joinqry JOIN mv_zone mz ON mz.zn_id = th.th_zone JOIN  mv_district ds ON ds.dst_id = th.th_district LEFT JOIN mv_dcrmaster dm on dm.th_id=th.th_id AND td.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date WHERE sh.sh_date  >= '$fdt_cnvt' AND sh.sh_date  <= '$tdt_cnvt' AND  $mvqry GROUP BY mv.mv_id,th.th_id,sh.sh_date ORDER BY mz.zn_id,th.th_town,th.th_id,sh.sh_date ASC";

//echo $collrptarr;
$dcollrpt=$dcobj->rawQuery($collrptarr);
$resexist=$dcobj->count;
  ?>
<div class="row">
<div class="col-xs-12">
<div class="box">
<div class="box-body">
<div class=" col-md-4" >
<div id="dtpage"><input type="text" class="form-control" name="txtdt" id="txtdt"></div>
<br>    
</div>
<div class=" col-md-6" ></div>
<div class="col-md-2 text-right">
    <?php if(sizeof($mvidar)>1){?>
    <select class="form-control" name="selVersion" id="selVersion">
        <option value="">All Versions</option>
        <?php 
$dcobj->where("mv_id",$mvidar,"IN");
$verar=$dcobj->get("mv_movie",null,"mv_id,mv_lang,mv_3d");
//echo $throbj->getLastQuery();
foreach($verar as $ver){
    $selected=$version==$ver["mv_id"]?"selected='selected'":"";
    echo "<option $selected value='$ver[mv_id]'>".$LANGAR[$ver["mv_lang"]]." ".$VERSIONAR[$ver["mv_3d"]]."</option>";
}        ?>
    </select>
<?php }?>
</div>
<?php if($resexist){?>
<div id="tblWrpr" class="table-responsive col-md-12"> 
<table id="tblDcm" class="table table-bordered table-hover">
<?php
$counter=0;$ongttl=0;
$grttl=0; $oftkt=0;$ttlnet=0;$ttlgst=0;
$onttl=0;$ontkt=0; 
foreach($dcollrpt as $colrpt):
$zonesar[$colrpt["zn_name"]]=Array("zone"=>$colrpt["zn_name"]);

$admn[$colrpt["zn_name"]][$colrpt["sh_date"]] += $colrpt["net"];

$net=$colrpt["net"]-($colrpt["exp"]/$colrpt["scnt"]);
$countar[$colrpt["th_id"]]+=$colrpt["cnt"];
$netar[$colrpt["th_id"]]+=$net;
$grsar[$colrpt["th_id"]]+=$colrpt["ttl"];
$prc=$colrpt["dm_percent"];
$shr=($net*($prc/100));
$dispver=$LANGAR[$colrpt["mv_lang"]]." [".$VERSIONAR[$colrpt["mv_3d"]]."]";
$theatres[$colrpt["th_id"]."|".$colrpt["mv_id"]]=Array("zone"=>$colrpt["zn_name"],"dist"=>$colrpt["th_district"],"name"=>$colrpt["th_sname"],"shtime"=>$colrpt["shtime"],"digital"=>$colrpt["sc_digital"],"town"=>$colrpt["th_town"],"version"=>$dispver);

$thdtres[$colrpt["th_id"]."|".$colrpt["mv_id"]][$colrpt["sh_date"]]=Array("net"=>$net,"aud"=>$colrpt["cnt"],"gross"=>$colrpt["ttl"],"showcnt"=>$colrpt["shcnt"],"share"=>$shr);
endforeach;
$movobj=new MysqliDb(HOST,USER,PWD,DB); 
$movobj->where("mv.mm_status",0);
$movobj->where("mv.mm_id",$_COOKIE['movieid']);  
$mvname=$movobj->getValue("mv_moviemaster mv","mv.mm_title");
?>
<thead>
    <tr>
    <th colspan='6' class='tblhd sticky sticky-1' style="vertical-align: middle;text-align: center;font-size: 20px;width: 400px;"></th>
     <th  class='tblhd sticky sticky-7' style="width:200px;" ><div style="width: 200px;">Zone</div></th>
<?php
// foreach ($admn as $zone => $dates) {
$lffdt=strtotime($fdt);
$lptdt=strtotime($tdt); 
while($lffdt<=$lptdt){
$yfmt=date("d-m-Y",$lffdt);
echo "<th colspan='5' class='text-right tblhd' style='text-align: center;'>$yfmt</th>";
$lffdt=    strtotime($yfmt." + 1 Day");
}
echo "<th colspan='5' class='tblhd' style='text-align: center;'>Total</th>";
echo "</tr>";

?>

</tr>
<tr>
<th colspan='6' rowspan=<?php echo count($admn);?> class='tblhd sticky sticky-1' style="vertical-align: middle;text-align: center;font-size: 20px;width: 400px;"><?php echo $mvname?></th>
<?php
foreach ($admn as $zone => $dates) {
    echo "<td class='tblhd sticky sticky-7'>$zone</td>";
$dthead="";
$dtcnt=0;
$lffdt=strtotime($fdt);
$lptdt=strtotime($tdt); 
while($lffdt<=$lptdt){
$yfmt=date("Y-m-d",$lffdt);
$cls=$dtcnt%2?"bgcell":"";
$dthead.="<th colspan='5' style='text-align: center;'  class='tblhd $cls'>".date("d-m-Y",$lffdt)."</th>";
        $dtcnt++;
        $values=round($admn[$zone][$yfmt],2)?:"--";
        $zonettl[$zone]+=round($admn[$zone][$yfmt],2);
        echo "<td colspan='5' class='text-right'>{$values}</td>";
$lffdt=    strtotime($yfmt." + 1 Day");
}
        echo "<td colspan='5' class='text-right '>$zonettl[$zone]</td>";

$dthead.="<th colspan='5' class='tblhd' style='text-align: center;'>Total</th>";
    echo "</tr>";
}
?>

<tr>

    <th rowspan="2" class='tblhd sticky' style="width:30px">Si NO</th>
    <th rowspan="2" class='tblhd sticky sticky-2' style="width:230px">Theatre</th>
    <th rowspan="2" class='tblhd sticky sticky-3'>Location</th>
    <th rowspan="2" class='tblhd sticky sticky-4'>Integrator</th>
    <th rowspan="2" class='tblhd sticky sticky-5'>Sub Circuit</th>
    <th rowspan="2" class='tblhd sticky sticky-5'>Version</th>
    <th rowspan="2" class='tblhd sticky sticky-6' style="width: 100px !important;">Shows Timing</th>

    <?php echo $dthead; ?>
              </tr>
              <tr>
                 <?php for ($i=0;$i<$dtcnt;$i++) {
                  $cls=$i%2?"bgcell":"";
        ?>
                <th class='tblhd <?php echo $cls?>'>Shows</th>
                <th class='tblhd <?php echo $cls?>'>Aud</th>
                <th class='tblhd <?php echo $cls?>' >Gross</th>
                <th class='tblhd <?php echo $cls?>'>Nett</th>
                <th class='tblhd <?php echo $cls?>'>Share</th>
<?php }?>
<th class='tblhd'>Total Shows</th>
                <th class='tblhd'>Total Aud</th>
                <th class='tblhd'>Total Gross</th>
                <th class='tblhd'>Total Nett</th>
                <th class='tblhd'>Total Share</th>
          </tr>
         


</thead>
<tbody>
<?php
$gshow=0;
$gaud=0;
$gnet=0;
$ggrs=0;
$gshr=0;
foreach($theatres as $id=>$th):
$counter++;?>
<tr>

      <td class="sticky sticky-1"><?php echo $counter ?></td>
      <td class="sticky sticky-2"><?php echo $th["name"]; ?></td>
      <td class="sticky sticky-3"><?php echo $th["town"]; ?></td>
      <td class="sticky sticky-4"><?php echo $th["digital"]; ?></td>
      <td class="sticky sticky-5"><?php echo $th["zone"]; ?></td>
      <td class="sticky sticky-5"><?php echo $th["version"]; ?></td>
      <td class="sticky sticky-6"><?php echo $th["shtime"]; ?></td>
<?php
$lptdt=strtotime($tdt); 
$rowtotnet=0; 
$rowtotgrs=0;   
$rowtotaud=0;   
$rowtotshw=0;   
$rowtotshr=0;
for ($i=0;$i<$dtcnt;$i++) {
    $cls=$i%2?"bgcell":"";
$resdt=date("Y-m-d",strtotime($fdt." + $i Day"));
$rownet=$thdtres[$id][$resdt]?round($thdtres[$id][$resdt]["net"],2):0;
$rowgrs=$thdtres[$id][$resdt]?round($thdtres[$id][$resdt]["gross"],2):0;
$rowshow=$thdtres[$id][$resdt]?round($thdtres[$id][$resdt]["showcnt"],2):0;
$rowaud=$thdtres[$id][$resdt]?round($thdtres[$id][$resdt]["aud"],2):0;
$rowshr=$thdtres[$id][$resdt]?round($thdtres[$id][$resdt]["share"],2):0;

$rowtotnet+=$rownet;
$rowtotgrs+=$rowgrs;
$rowtotaud+=$rowaud;
$rowtotshw+=$rowshow;
$rowtotshr+=$rowshr;
$dttotnet[$resdt]+=$rownet;
$dttotaud[$resdt]+=$rowaud;
$dttotshw[$resdt]+=$rowshow;
$dttotgrs[$resdt]+=$rowgrs;
$dttotshr[$resdt]+=$rowshr;
$gshow+=$rowshow;
$gaud+=$rowaud;
$gnet+=$rownet;
$ggrs+=$rowgrs;
$gshr+=$rowshr;

?>
    <td class='text-right <?php echo $cls?>'><?php echo $rowshow;?></td>
    <td class='text-right <?php echo $cls?>'><?php echo $rowaud?></td>
    <td class='text-right <?php echo $cls?>'><?php echo $rowgrs;?></td>
    <td class='text-right <?php echo $cls?>'><?php echo $rownet?></td>
    <td class='text-right <?php echo $cls?>'><?php echo $rowshr;?></td>
<?php }?>
    <th class='text-right'><?php echo $rowtotshw;?></th>
    <th class='text-right'><?php echo $rowtotaud?></th>
    <th class='text-right'><?php echo number_format($rowtotgrs,2);?></th>
    <th class='text-right'><?php echo number_format($rowtotnet,2);?></th>
    <th class='text-right'><?php echo number_format($rowtotshr,2);?></th>
</tr> 
<?php 
endforeach;?>

</tbody>
<tfoot>
    <tr>
        <th colspan="7" class="sticky">Total</th>
        <?php for ($i=0;$i<$dtcnt;$i++) {
    $cls=$i%2?"bgcell":"";
    $resdt=date("Y-m-d",strtotime($fdt." + $i Day"));
?>
<th class='text-right <?php echo $cls?>'><?php echo $dttotshw[$resdt]?></th>
<th class='text-right <?php echo $cls?>'><?php echo $dttotaud[$resdt]?></th>
<th class='text-right <?php echo $cls?>'><?php echo number_format($dttotgrs[$resdt],2);?></th>
<th class='text-right <?php echo $cls?>'><?php echo number_format($dttotnet[$resdt],2);?></th>
<th class='text-right <?php echo $cls?>'><?php echo number_format($dttotshr[$resdt],2);?></th>
<?php 
}?>
<th class='text-right'><?php echo $gshow?></th>
<th class='text-right'><?php echo $gaud?></th>
<th class='text-right'><?php echo number_format($ggrs,2);?></th>
<th class='text-right'><?php echo number_format($gnet,2);?></th>
<th class='text-right'><?php echo number_format($gshr,2);?></th>
    </tr>
</tfoot>
</table>
</div>
<?php 
} 
 else { 
$disbtn=true; 
?>
<div class="clearfix"></div>
<div class="callout callout-danger row">
<h4><i class="icon fa fa-warning"></i> Alert!</h4>
Oops No Report.
</div><br>
<?php } 
echo $disbtn?"":"<button type='button' id='btnExcel'  class='btn btn-success pull-right'>Export to Excel</button>";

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

<!-- IMAGE MODAL -->

<!-- IMAGE MODAL ENDS -->

</div>
    

<?php footer();?>
<script>
    $(document).on("click",".openModal",function(evt){
    evt.preventDefault();
    $("#mdlShowDetail").modal("show");
    
    });
</script>

