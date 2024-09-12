<?php
include("template.php");
head("Movieclick - Daily Producer Cash Tally");
main_nav();
$date=$_GET["txtDate"]?$_GET["txtDate"]:date("Y-m-d");
$today=date("Y-m-d");
$version=$_GET['version'];?>
<style type="text/css">

.dropleft{right: 100%!important;left: auto!important;top: -10px!important;}
</style>
<script src="<?php echo ROOT?>js/bootstrap-datepaginator.js"></script>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script>
 var mvr={};
  /*EXPORT TO EXCEL*/ 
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
                var ctx = { worksheet:'producer-report'|| 'Worksheet', table: document.getElementById("tblDcm").innerHTML }  
                window.location.href = uri + base64(format(template, ctx))  
            }  
        })();

/*EXPORT TO EXCEL ENDS*/
$(document).ready(function(){
  let rupee = new Intl.NumberFormat('en-IN');

$('#tblDcm').DataTable({
"paging": true,
"lengthChange": false,
"searching": true,
"ordering": true,
"info": true,
"autoWidth": false,
"pageLength": 100,
"aaSorting": [],
"footerCallback": function ( row, data, start, end, display ) {
            var api = this.api(), data;
            // Remove the formatting to get integer data for summation
            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
            shows = api
            .column( 5,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                  return (intVal(a) + intVal(b)).toFixed(0);
               
                }, 0 );
            aud = api
            .column( 6,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                  return (intVal(a) + intVal(b)).toFixed(0);

               
                }, 0 );
            net = api
            .column( 7,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                  return rupee.format(intVal(a) + intVal(b));

               
                }, 0 ); 
            grs = api
            .column( 8,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                  return rupee.format(intVal(a) + intVal(b));

               
                }, 0 );
            share = api
            .column( 10,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return rupee.format(intVal(a) + intVal(b));
               
                }, 0 );
            $( api.column( 5 ).footer()).html(shows);
            $( api.column( 6 ).footer()).html(aud);
            $( api.column( 7 ).footer()).html(net);
            $( api.column( 8 ).footer()).html(grs);
            $( api.column( 10 ).footer()).html(share);



        }
});
selbox=$("<select class='form-control input-sm' name='version' id='selVersion'>");
if(Object.keys(mvr).length>1){
$("<option value=''>").html("All Versions").appendTo(selbox);}
$(mvr).each(function(key,itm){
$("<option value='"+itm.id+"'>").html(itm.version).appendTo(selbox);
});
$("#tblDcm_filter").append(selbox);
$(selbox).val(<?php echo $version?>);

$("#vrsnTxt").html($("#selVersion").val()?" ["+$("#selVersion option:selected").html()+"]":"");     
var rptdt="<?php echo date("d-m-Y",strtotime($date));?>";
/*DATEPAGINATOR*/
var options = {
highlightToday: true,
selectedDate: '<?php echo $date;?>',
selectedDateFormat:  'YYYY-MM-DD',
"autoclose": true,
endDate:'<?php echo $today;?>',
onSelectedDateChanged: function(event, date) {
var curdate=moment(date).format("YYYY-MM-DD");
$("#txtDate").val(curdate);
//$("#frmDate").submit();
location.href='<?php echo ADMINROOT?>daily-producer?txtDate='+encodeURIComponent(curdate)+($("#selVersion").val()?"&version="+$("#selVersion").val():"");

}
}
$('#dtpage').datepaginator(options);
$(document).on("change","#selVersion",function () {
location.href='<?php echo ADMINROOT?>daily-producer?txtDate='+encodeURIComponent("<?php echo $date?>")+($(this).val()?"&version="+$(this).val():"");
 });
/*DATEPAGINATOR ENDS*/

});  
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<form id="frmDate" method="post" action="">
<input type="hidden" name="txtDate" id="txtDate" value="<?php echo $date;?>" >
</form>
<?php 
$dcobj=new MysqliDb(HOST,USER,PWD,DB);
$dcobj->where("mm_id",$_COOKIE["movieid"]);
$single=$dcobj->getOne("mv_moviemaster","mv_id,mm_title");
?>
<section class="content-header">
<h1>Daily Producer Cash Tally  for <?php echo $single["mm_title"]?><span id="vrsnTxt"></span> On <?php echo date("d-m-Y",strtotime($date));?></h1>
<ol class="breadcrumb">
<li><a href="<?php echo ROOT?>"><i class="fa fa-dashboard"></i> Home</a></li>
<li><a href="#">Daily Producer Cash Tally</a></li>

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
$dcobj->where("mm_id",$_COOKIE["movieid"]);
$mvidar=$dcobj->getValue("mv_movie","mv_id",null);
$dcobj->where("mv_id",$mvidar,"IN");
$versions=$dcobj->get("mv_movie",null,"mv_id,mv_lang,mv_3d");
foreach($versions as $ver){
$vrar[]=Array("id"=>$ver["mv_id"],"version"=>$LANGAR[$ver["mv_lang"]]." ".$VERSIONAR[$ver["mv_3d"]]);    
}
echo "<script>mvr=".json_encode($vrar).";</script>";
if($_SESSION['UTYPE']!=8){
    $joinqry=" JOIN mv_usertheatre ut ON ut.th_id=th.th_id AND ut.u_id='$_SESSION[LOGGED]'";
}
if($version){
$versql="AND mv.mv_id IN($version)";
}else{
$versql="AND mv.mv_id IN(".implode(",", $mvidar).")";
}
$collrptarr="SELECT mv.mv_title,mv.mv_lang,mv.mv_3d, COUNT(DISTINCT sh.sh_id) as shcnt, SUM(td_cnt) AS cnt,SUM(td_cnt*td_admin) AS admn,SUM(dm.dm_bata+dm.dm_kfc) as exp,
COUNT(DISTINCT sh.sh_id) as scnt,SUM(td_cnt*td_total) AS ttl,SUM(td_gst*td_cnt) AS gst,MAX(sh.sh_date)AS sh_date,th.th_sname,th.th_user,ds.dst_name as th_district,MAX(td_id) AS td_id,dm.dm_percent,dm.dm_file,dm.dm_bata,dm.dm_kfc,dm.dm_id,dm.dist_id,th.th_id,mv.mv_id,th.th_zone,mz.zn_name FROM mv_ticket td JOIN mv_show sh ON sh.sh_id=td.sh_id JOIN mv_movie mv ON mv.mv_id=sh.mv_id  JOIN mv_class cl ON cl.cl_id=td.cl_id JOIN mv_theatre th ON th.th_id=td.th_id LEFT JOIN  mv_dcrmaster dm on dm.th_id=th.th_id AND mv.mv_id=dm.mv_id AND dm.dm_date LIKE '$date%' $joinqry JOIN mv_zone mz ON mz.zn_id = th.th_zone JOIN  mv_district ds ON ds.dst_id = th.th_district WHERE  sh.sh_ftime LIKE '$date%'  $versql GROUP BY sh.th_id,th.th_zone,th.th_sname,th.th_district,th.th_id,dm.dm_percent,dm.dm_bata,dm.dm_id,mv.mv_id ORDER BY  mz.zn_id,th.th_district ASC";
//
$dcollrpt=$dcobj->rawQuery($collrptarr);

// echo $collrptarr;
?>
<div class="row">
<div class="col-xs-12">
<div class="box">
<div class="box-body">
<div class=" col-md-4" >
<div id="dtpage"></div>
<br>    
</div>
<?php if($dcobj->count){?>
<div id="tblWrpr" class="table-responsive col-md-12"> 
<table id="tblDcm" class="table table-bordered table-hover">
<thead>
<tr>
<th width="5%" >Si NO</th>
<th width="10%" >Zone</th>
<th width="10%" >District</th>
<th width="15%" >Theatre</th>
<th width="15%" >Movie</th>
<th width="10%" >No. of Shows</th>
<th width="10%" >Audience</th>
<th width="10%" >Net</th>
<th width="10%" >Gross</th>
<th width="10%" >Term</th>
<th width="10%" >Share</th>
</tr>

</thead>
<tbody>
<?php

$editperm=check_access("dcr_edit");
$delperm=check_access("dcr_delete");
$counter=0;$ongttl=0;
$grttl=0; $oftkt=0;$ttlnet=0;$ttlgst=0;
$onttl=0;$ontkt=0;
foreach($dcollrpt as $colrpt):
$counter++;
$oftkt+=$colrpt["cnt"];
$ttlnet+=$colrpt["net"];
$ttlgst+=$colrpt["gst"];
$grttl+=$colrpt["ttl"];
$net=$colrpt["admn"]-($colrpt["exp"]/$colrpt["scnt"]);
$share=$net*$colrpt["dm_percent"]/100;
?>
<tr>
<td><?php echo $counter?></td>
<td><?php echo $colrpt["zn_name"];?></td>
<td><?php echo $colrpt["th_district"];?></td>
<!-- <td><?php echo $colrpt["th_user"];?></td> -->
<td><?php echo $colrpt["th_sname"];?></td>
<td><?php echo $colrpt["mv_title"]." [".$LANGAR[$colrpt["mv_lang"]]." ".$VERSIONAR[$colrpt["mv_3d"]]."]";?></td>
<td><?php echo $colrpt["shcnt"];?></td>
<td><?php echo $colrpt["cnt"];?></td>
<td><?php echo number_format($net,2);?></td>

<td><?php echo number_format($colrpt["ttl"],2);?></td>
<td><?php echo $colrpt["dm_percent"];?></td>
<td><?php echo $colrpt["dm_percent"]?IND_money_format(round($share,2)):"Nil";?></td>

</tr>
<?php endforeach;?>

</tbody>
<tfoot>
    <th colspan="5" style="text-align: right;">Total</th>
<th></th>
<th></th>
<th></th>
<th></th>
<th></th>
<th></th>
</tfoot>

</table>
</div>
<?php }  else { 
$disbtn=true; 
?>
<div class="clearfix"></div>
<div class="callout callout-danger row">
<h4><i class="icon fa fa-warning"></i> Alert!</h4>
Oops No Report on <?php echo date("d-m-Y",strtotime($date))?>.
</div><br>
<?php } 
// echo $disbtn?"":"<button type='button' id='btnExcel' class='btn btn-success pull-right'>Export to excel</button>";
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


