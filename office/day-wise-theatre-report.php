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

?>
<style type="text/css">

.dropleft{right: 100%!important;left: auto!important;top: -10px!important;}
</style>
<script src="<?php echo ROOT?>js/bootstrap-datepaginator.js"></script>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<link rel="stylesheet" href="<?php echo ROOT?>css/flatpickr.min.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script src="<?php echo ROOT?>js/flatpickr.min.js"></script>

<script>
$(document).ready(function(){
// $('#tblDcm').DataTable({
// "paging": true,
// "lengthChange": false,
// "searching": true,
// "ordering": true,
// "info": true,
// "autoWidth": false,
// "pageLength": 100,
// "aaSorting": []
// });    


// $(document).on("click","#btnPrint",function(){
//     var cnt=$("#tblWrpr").clone();
    
//     var head="<!DOCTYPE html><html><head><style>.noprint{display:none;}.table{border-collapse:collapse;margin-top:10px; page-break-after:auto}thead { display:table-header-group }th{font-size:10px;}td{font-size:10px;}.table > tbody > tr > td, .table > tbody > tr > th, .table > thead > tr > td, .table > thead > tr > th { padding: 4px;border: solid 1px #d7d7d7;}</style></head><body><div style='text-align: center;'><div style='font-size:15px'>DAILY Collection Report</div></div><div style='' style='font-size:15px;font-weight:bold;'>DATE : "+rptdt+"</div>";
// var foot="</body></html>";
// var ifrm = document.createElement('iframe');
// ifrm.width = '0';ifrm.height = '0';
// ifrm.src = 'about:blank';
// document.body.appendChild(ifrm);
// //var ifrm = document.getElementById('prtFrame');
// ifrm = (ifrm.contentWindow) ? ifrm.contentWindow : (ifrm.contentDocument.document) ? ifrm.contentDocument.document : ifrm.contentDocument;
// ifrm.document.open();
// ifrm.document.write(head+cnt.html()+foot);
// ifrm.document.close();
// ifrm.focus();
// console.log(head+cnt.html()+foot);
// //console.log(cnt.html());
// ifrm.print(); 
// });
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

            location.href = '<?php echo ADMINROOT ?>day-wise-theatre-report?txtDate=' + encodeURIComponent(fdt + 'to' + tdt);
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
<h1>Day Wise Theatre Report</h1>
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

$fdt_cnvt = date('Y-m-d', strtotime($fdt));
$tdt_cnvt = date('Y-m-d', strtotime($tdt));

$collrptarr="SELECT COUNT(DISTINCT sh.sh_id) as shcnt,mv.mv_title,sh.sh_ftime,SUM(td_cnt) AS cnt,SUM(td_cnt*td_admin) AS net,SUM(td_cnt*td_total) AS ttl,SUM(td_gst*td_cnt) AS gst,SUM(td_entax*td_cnt) AS entax,sc.sc_name,sh.sh_date,th.th_sname,ds.dst_name as th_district,sc.sc_digital,th.th_town,th.th_zone,MAX(td_id) AS td_id,sh.sh_id,th.th_id,GROUP_CONCAT(DISTINCT TIME_FORMAT(sh.sh_ftime, '%H:%i') SEPARATOR ',') AS shtime,mz.zn_name,mz.zn_id FROM mv_ticket td JOIN mv_show sh ON sh.sh_id=td.sh_id JOIN mv_movie mv ON mv.mv_id=sh.mv_id JOIN mv_screen sc ON sc.sc_id=sh.sc_id JOIN mv_theatre th ON th.th_id=sc.th_id $joinqry JOIN mv_zone mz ON mz.zn_id = th.th_zone JOIN  mv_district ds ON ds.dst_id = th.th_district WHERE sh.sh_date  >= '$fdt_cnvt' AND sh.sh_date  <= '$tdt_cnvt' AND mv.mv_id='$_COOKIE[movieid]'  GROUP BY th.th_id,sh.sh_date ORDER BY mz.zn_id,th.th_district,sh.sh_date ASC";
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
<?php if($dcobj->count){?>
<div id="tblWrpr" class="table-responsive col-md-12"> 
<table id="tblDcm" class="table table-bordered table-hover">
<?php
$counter=0;$ongttl=0;
$grttl=0; $oftkt=0;$ttlnet=0;$ttlgst=0;
$onttl=0;$ontkt=0; 
foreach($dcollrpt as $colrpt):
$zonesar[$colrpt["zn_name"]]=Array("zone"=>$colrpt["zn_name"]);

$admn[$colrpt["zn_name"]][$colrpt["sh_date"]] += $colrpt["net"];

$net=$colrpt["net"];
$countar[$colrpt["th_id"]]+=$colrpt["cnt"];
$netar[$colrpt["th_id"]]+=$net;
$grsar[$colrpt["th_id"]]+=$colrpt["ttl"];
$theatres[$colrpt["th_id"]]=Array("zone"=>$colrpt["zn_name"],"dist"=>$colrpt["th_district"],"name"=>$colrpt["th_sname"],"shtime"=>$colrpt["shtime"],"digital"=>$colrpt["sc_digital"],"town"=>$colrpt["th_town"]);
$hdar[$colrpt["zn_name"]][$colrpt["sh_date"]]=Array("net"=>$net,"date"=>$colrpt["sh_date"]);

$thdtres[$colrpt["th_id"]][$colrpt["sh_date"]]=Array("net"=>$colrpt["net"],"aud"=>$colrpt["cnt"],"gross"=>$colrpt["ttl"],"showcnt"=>$colrpt["shcnt"]);
endforeach;
//print_r($th);
 $movobj=new MysqliDb(HOST,USER,PWD,DB); 
              $movobj->where("mv.mv_status",0);
              $movobj->where("mv.mv_id",$_COOKIE['movieid']);  
              $mvname=$movobj->getOne("mv_movie mv","mv.mv_title");
?>
<thead>
<tr>
<th colspan='5' rowspan=<?php echo count($admn);?> style="vertical-align: middle;text-align: center;font-size: 20px;"><?php echo$mvname['mv_title']?></th>
<?php

foreach ($admn as $zone => $dates) {
    echo "<td>$zone</td>";
$dthead="";
$dtcnt=0;
$lffdt=strtotime($fdt);
$lptdt=strtotime($tdt); 
while($lffdt<=$lptdt){
$yfmt=date("Y-m-d",$lffdt);
$dthead.="<th colspan='4' style='text-align: center;'>".date("d-m-Y",$lffdt)."</th>";
        $dtcnt++;
        $values=$admn[$zone][$yfmt]?:"--";
        echo "<td colspan='4'>{$values}</td>";

$lffdt=    strtotime($yfmt." + 1 Day");
}
$dthead.="<th colspan='4'></th>";
        echo "<td colspan='4'></td>";
    
    echo "</tr>";
}
?>

<tr>
<th width="8%" rowspan="2">Si NO</th>
<th width="10%" rowspan="2">Theatre</th>
<th width="10%" rowspan="2">Location</th>
<th width="10%" rowspan="2">Integrator</th>
<th width="10%" rowspan="2">Sub Circuit</th>
<th width="7%" rowspan="2">Shows Timing</th> 

    <?php echo $dthead; ?>
              </tr>
              <tr>
                 <?php for ($i=0;$i<$dtcnt;$i++) {
        ?>
                <th >Shows</th>
                <th >Aud</th>
                <th >Nett</th>
                <th >Gross</th>
<?php }?>
<th >Total Shows</th>
                <th >Total Aud</th>
                <th >Total Nett</th>
                <th >Total Gross</th>
          </tr>
         


</thead>
<tbody>
<?php
$gshow=0;
$gaud=0;
$gnet=0;
$ggrs=0;
foreach($theatres as $id=>$th):
$counter++;?>
<tr>
<td><?php echo $counter?></td>
<td><?php echo $th["name"];?></td>
<td><?php echo $th["town"];?></td>
<td><?php echo $th["digital"];?></td>
<td><?php echo $th["zone"];?></td>
<td><?php echo $th["shtime"];?></td>
<?php
$lptdt=strtotime($tdt); 
$rowtotnet=0; 
$rowtotgrs=0;   
$rowtotaud=0;   
$rowtotshw=0;   
for ($i=0;$i<$dtcnt;$i++) {
$resdt=date("Y-m-d",strtotime($fdt." + $i Day"));
$rownet=$thdtres[$id][$resdt]?round($thdtres[$id][$resdt]["net"],2):0;
$rowgrs=$thdtres[$id][$resdt]?round($thdtres[$id][$resdt]["gross"],2):0;
$rowshow=$thdtres[$id][$resdt]?round($thdtres[$id][$resdt]["showcnt"],2):0;
$rowaud=$thdtres[$id][$resdt]?round($thdtres[$id][$resdt]["aud"],2):0;
$rowtotnet+=$rownet;
$rowtotgrs+=$rowgrs;
$rowtotaud+=$rowaud;
$rowtotshw+=$rowshow;
$dttotnet[$resdt]+=$rownet;
$dttotaud[$resdt]+=$rowtotaud;
$dttotshw[$resdt]+=$rowtotshw;
$dttotgrs[$resdt]+=$rowtotgrs;

$gshow+=$rowtotshw;
$gaud+=$rowtotaud;
$gnet+=$rowtotnet;
$ggrs+=$rowtotgrs;
?>
    <td><?php echo $rowshow;?></td>
    <td><?php echo $rowaud?></td>
    <td><?php echo $rownet?></td>
    <td><?php echo $rowgrs;?></td>
<?php }?>
<th><?php echo $rowtotshw;?></th>
    <th><?php echo $rowtotaud?></th>
    <th><?php echo $rowtotnet?></th>
    <th><?php echo $rowtotgrs;?></th>
</tr> 
<?php 
endforeach;?>

</tbody>
<tfoot>
    <tr>
        <th colspan="6">Total</th>
        <?php for ($i=0;$i<$dtcnt;$i++) {
$resdt=date("Y-m-d",strtotime($fdt." + $i Day"));
?>
<th><?php echo $dttotshw[$resdt]?></th>
<th><?php echo $dttotaud[$resdt]?></th>
<th><?php echo $dttotnet[$resdt]?></th>
<th><?php echo $dttotgrs[$resdt]?></th>
<?php 
}?>
<th><?php echo $gshow?></th>
<th><?php echo $gaud?></th>
<th><?php echo $gnet?></th>
<th><?php echo $ggrs?></th>
    </tr>
</tfoot>
</table>
</div>
<?php }  else { 
$disbtn=true; 
?>
<div class="clearfix"></div>
<div class="callout callout-danger row">
<h4><i class="icon fa fa-warning"></i> Alert!</h4>
Oops No Report.
</div><br>
<?php } 
echo $disbtn?"":"<button type='button' id='btnPrint' class='btn btn-success pull-right'><i class='fa fa-print'></i>&nbsp;Print</button>";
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
<div id="mdlDcr" class="modal fade">

    <div class="modal-dialog">

        <div class="modal-content">
            <form name="frmDcr" id="frmDcr">
                    <input type="hidden" value="dcrPercent" name="action">
                    <input type="hidden" value="" name="dmid" id="dmid">
                    <input type="hidden" value="" name="mvid" id="mvid">
                    <input type="hidden" value="" name="thid" id="thid">
                    <input type="hidden" value="<?php echo $date?>" name="dmdate" id="dmdate">

            <div class="modal-header">

                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="dcrMdlTitle">Confirm Payments</h4>
            </div>

            <div class="modal-body">
                
                    <div class="box-body">
                        <?php if($_SESSION['UTYPE']==8){?>
<div class="form-group row">
<label for="distid" class="col-sm-4 control-label">Distributor</label>
<div class="col-sm-8">
<select class="form-control" name="distid" id="distid">
<option value="">Select</option>
<?php 
$dstar=$dcobj->get("mv_distributor",null,"dist_id,dist_name");
foreach ($dstar as $key => $dst) {
    echo "<option value='$dst[dist_id]'>$dst[dist_name]</option>";
}
?>  
</select>
</div>
</div>
<?php }else {echo "<input type='hidden' name='distid' value='".$_SESSION["DIST"]."'>"; }?> 
                    <div class="form-group row">
                    <label for="distid" class="col-sm-4 control-label">Percent</label>
                    <div class="col-sm-8">
                    <input class="form-control numeric" data-msg="Enter the percent" id="txtPrcent" name="txtPrcent" >
                    </div>
                    </div>
                    <div class="form-group row">
                    <label for="distid" class="col-sm-4 control-label">Rep. Bata</label>
                    <div class="col-sm-8">
                    <input class="form-control numeric" data-msg="Enter the Rep. Bata" id="txtBata" name="txtBata" >
                    </div>
                    </div>
                    <div class="form-group row">
                    <label for="txtKFC" class="col-sm-4 control-label">KFC.</label>
                    <div class="col-sm-8">
                    <input class="form-control numeric" data-msg="Enter the KFC" id="txtKFC" name="txtKFC" >
                    </div>
                    </div>
                    </div>
                    <div id="dcrMsg"></div>
                
            </div>

            <div class="modal-footer">
<button type="submit" id="btnDcr" class="btn btn-danger">Save</button>
<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                

            </div>
</form>
        </div>

    </div>

</div>
<!-- IMAGE MODAL -->
<div id="mdlDcrImg" class="modal fade">

<div class="modal-dialog" style="width:auto;">

<div class="modal-content">
<div class="modal-header">

<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
<h4 class="modal-title" >Uploaded DCR</h4>
</div>

<div class="modal-body">

<div class="box-body" id="imgWrpr">

</div>
</div>
</div>
</div>
</div>
<!-- IMAGE MODAL ENDS -->
<form name="frmGoDCR" id="frmGoDCR" target="_blank" method="post" action="<?php echo ADMINROOT?>dcr-detail" style="display:none;">
    <input type="hidden" name="godcrId" id="godcrId">
    <input type="hidden" name="godcrThid" id="godcrThid">
    <input type="hidden" name="godcrmvid" id="godcrmvid">
</form>



<div class="modal fade " id="mdlShowDetail" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="mdlShowDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title pull-left" id="mdlShowDetailLabel"> <b>Previous Collection </b></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
       
      <table class="table table-bordered table-hover table-striped">
  <thead class="thead-dark">
    <tr style="background-color: #428bca;color: white;">
      <th scope="col">#</th>
      <th scope="col">Date</th>
      <th scope="col">Audience</th>
      <th scope="col">Net</th>
      <th scope="col">Gross</th>
      <!-- <th scope="col">Share</th> -->

    </tr>
  </thead>
  <tbody>
<tr>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
</tr>
  </tbody>
</table>


<div class="clearfix"></div>

  </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


<?php footer();?>
<script>
    $(document).on("click",".openModal",function(evt){
    evt.preventDefault();
    $("#mdlShowDetail").modal("show");
    
    });
</script>

