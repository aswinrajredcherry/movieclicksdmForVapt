<?php
include("template.php");
head("Movieclick - Share Report");
main_nav();
$version=$_GET["version"];
?>
<style type="text/css">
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
mvr={}
$(document).ready(function(){
    $(document).on("change","#version",function(){
        vrval=$("#version").val();
        location.href="<?php echo ADMINROOT?>share-report?version="+vrval;    
    });
maxcnt=parseInt($("#maxcnt").val());
 //alert(maxcnt);
 shcnt=[];    
 excelhead='';
let rupee = new Intl.NumberFormat('en-IN');
otable=$('#tblCollection').DataTable({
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
 
 
            audience = api
                .column( 2,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return rupee.format(intVal(a) + intVal(b));
                }, 0 );
            theatres = api
                .column( 2 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return (intVal(a) + intVal(b)).toFixed(0);
                }, 0 );
            screens = api
                .column( 3 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return (intVal(a) + intVal(b)).toFixed(0);
                }, 0 );
            shows = api
                .column( 4 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return (intVal(a) + intVal(b)).toFixed(0);
                }, 0 ); 
            net = api
                .column( 5 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return  rupee.format(intVal(a?a.replace("L",""):0) + intVal(b?b.replace("L",""):0));//+" L";
                }, 0 ); 
            gross = api
                .column( 6 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return  rupee.format(intVal(a?a.replace("L",""):0) + intVal(b?b.replace("L",""):0));//+" L";
                }, 0 ); 
            shar = api
                .column( 7 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return rupee.format(intVal(a?a.replace("L",""):0) + intVal(b?b.replace("L",""):0));//+" L";
                }, 0 );   
            aud = api
                .column( 4 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return (intVal(a) + intVal(b)).toFixed(0);

                }, 0 );         

            
            
            
            $( api.column( 2 ).footer()).html(theatres);
            $( api.column( 3 ).footer()).html(screens);
            $( api.column( 4 ).footer()).html(aud);

            // $( api.column( 4 ).footer()).html(shows);
            $( api.column( 5 ).footer()).html(net);
            $( api.column( 6 ).footer()).html(gross);
            $( api.column( 7 ).footer()).html(shar);

        }
});    


clicked=false;
selbox=$("<select class='form-control input-sm' name='version' id='version'>");
if(Object.keys(mvr).length>1){
$("<option value=''>").html("All Versions").appendTo(selbox);}
$(mvr).each(function(key,itm){
$("<option value='"+itm.id+"'>").html(itm.version).appendTo(selbox);
});
$("#tblCollection_filter").append(selbox);
$(selbox).val(<?php echo $version?>);
$("#pageHead").html($(selbox).find("option:selected").html());
}); 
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
                var ctx = { worksheet:'share-report'|| 'Worksheet', table: document.getElementById("tblCollection").innerHTML }  
                window.location.href = uri + base64(format(template, ctx))  
            }  
        })();

/*EXPORT TO EXCEL ENDS*/ 
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<form id="frmDate" method="post" action="">
<input type="hidden" name="txtDate" id="txtDate" value="<?php echo $date;?>" >
</form>
<section class="content-header">
<h1>Share Report</h1>
<ol class="breadcrumb">
<li><a href="<?php echo ROOT?>"><i class="fa fa-dashboard"></i> Home</a></li>
<li><a href="#">Share Report</a></li>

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
$chartobj=new MysqliDb(HOST,USER,PWD,DB);
$chartobj->where("mm_id",$_COOKIE["movieid"]);
$mvidar=$chartobj->getValue("mv_movie","mv_id",null);
$chartobj->where("mv_id",$mvidar,"IN");
$versions=$chartobj->get("mv_movie",null,"mv_id,mv_lang,mv_3d");
foreach($versions as $ver){
$vrar[]=Array("id"=>$ver["mv_id"],"version"=>$LANGAR[$ver["mv_lang"]]." ".$VERSIONAR[$ver["mv_3d"]]);    
}
echo "<script>mvr=".json_encode($vrar).";</script>";
$chartobj->where("td.mv_id",$mvidar,"IN");
if($_POST["today"]){
$chartobj->where("sh.sh_date",date("Y-m-d"),"LIKE");
}
if($_SESSION['UTYPE']!=8){
$chartobj->join("mv_usertheatre ut","ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'");
}
if($version){
$chartobj->where("td.mv_id",$version);
}
$chartobj->orderBy("sh.sh_date","ASC");
$chartobj->groupBy("dm_date,sh_date,td.th_id,td.mv_id,dm_percent");
$chartobj->join("mv_show sh","sh.sh_id = td.sh_id");
$chartobj->join("mv_class cl","cl.cl_id = td.cl_id AND cl.sc_id=sh.sc_id");
//$chartobj->where("td.th_id",Array(381,382,383,384,385),"IN");
$chartobj->join("mv_dcrmaster dm","dm.dist_id = td.dist_id AND td.mv_id=dm.mv_id AND sh.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date AND sh.th_id=dm.th_id","LEFT");
$shreslt=$chartobj->get("mv_ticket td",null,"td.th_id,COUNT(sh.sh_id) as scnt,COUNT(DISTINCT sh.sc_id) as sccnt,SUM(cl.cl_count) as cnt,COUNT(DISTINCT sh.th_id) as thcnt,SUM(td.td_cnt) AS aud,ROUND(SUM(td.td_total*td.td_cnt),2) AS gross,ROUND(SUM((td.td_admin*td.td_cnt)),2) AS net,SUM(IF(dm.dm_id IS NULL,0,dm.dm_bata+dm.dm_kfc)) AS da,IF(dm.dm_percent IS NULL,0,dm.dm_percent) AS dm_percent,IF(dm.dm_date IS NULL,sh.sh_date,dm.dm_date) AS dm_date");
//echo $chartobj->getLastQuery();
foreach($shreslt as $shr){

$net=$shr["net"];
$scnt=$shr["scnt"];
$otamt=$shr["scnt"]?$shr["totot"]/$shr["scnt"]:$shr["totot"];
$prc=$shr["dm_percent"];
$dtsc[$shr["dm_date"]]+=($shr["sccnt"]);
$dtth[$shr["dm_date"]]+=($shr["thcnt"]);
$dtshow[$shr["dm_date"]]+=($shr["scnt"]);
$dtcnt[$shr["dm_date"]]+=($shr["cnt"]);
$dtaud[$shr["dm_date"]]+=($shr["aud"]);
$dtnet[$shr["dm_date"]]+=($net-$otamt);
$dtgrs[$shr["dm_date"]]+=($shr["gross"]);
$share[$shr["dm_date"]]+=(($net-$otamt)*($prc/100));
if($shr["cnt"]<=0){
 $showocc[$shr["dm_date"]]++;   
}
}

//$share=$share?$share/100000:0;
//$out["share"]=IND_money_format(round($share,2))." L";
?>
<div class="row">
<div class="col-xs-12">
<div class="box">
<div class="box-body">
<div class=" col-md-4" >
<div id="dtpage" style="font-weight:bold;font-style: italic;color: #c30001;">Data of Theatres that entered the terms only shown below. </div>
<br> 
<h3 id="pageHead"></h3>   
</div>
<?php if($chartobj->count>0){
    ?>
<div id="tblWrpr" class="table-responsive col-md-12"> 

<table id="tblCollection" class="table table-bordered table-hover">
<thead>
<tr>
<th width="2%" >Si NO</th>
<th width="10%" >Date</th>
<th width="8%" >Theatres</th>
<th width="8%" >Screens</th>
<th width="10%">Audience</th>
<th width="10%" >Net</th>
<th width="10%" >Gross</th>
<th width="10%">Share</th>
<th width="10%">Occupancy</th>
</tr>

</thead>
<tbody>
<?php
foreach($share as $index=>$sh):
$counter++;
$net=$dtnet[$index];///100000;
$shr=$sh;///100000;
?>
<tr>
<td><?php echo $counter?></td>
<td><?php echo date("d-M, Y",strtotime($index))?></td>
<td><?php echo $dtth[$index]?></td>
<td><?php echo $dtsc[$index]?></td>
<td><?php echo $dtaud[$index]?></td>
<td><?php echo IND_money_format(round($net,2));//." L";?></td>
<td><?php echo IND_money_format(round($dtgrs[$index],2));//." L";?></td>
<td><?php echo IND_money_format(round($shr,2));//." L";?></td>
<td><?php echo  !$showocc[$index] ?  number_format(($dtaud[$index]/$dtcnt[$index])*100) . " %":"<div style='color:red;font-weight:bolder;text-align:center;'>Nil</div>"; ?></td>
</tr>
<?php endforeach;?>
</tbody>
<tfoot>
    <th colspan="2">Total</th>
<th></th>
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
<?php }?>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->


<?php footer();
