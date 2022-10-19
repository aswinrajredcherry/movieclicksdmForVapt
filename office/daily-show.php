<?php
include("template.php");
head("Movieclick - Daily Revenue Report");
main_nav();
$date=$_GET["txtDate"]?$_GET["txtDate"]:date("Y-m-d");
$today=date("Y-m-d");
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
.nopad{padding: 0px;}
.dropleft{right: 100%!important;left: auto!important;top: -10px!important;}
</style>
<script src="<?php echo ROOT?>js/bootstrap-datepaginator.js"></script>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script>

$(document).ready(function(){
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
 
            // Total over all pages
            /*total = api
                .column( 4 )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );*/
           //, { page: 'current'} 
            pageCnt = api
                .column( 7,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
            pagenet = api
                .column( 8 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return (intVal(a) + intVal(b)).toFixed(2);
                }, 0 );
            
            pagegross = api
                .column( 9 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return (intVal(a) + intVal(b)).toFixed(2);
                }, 0 );    

            // Total filtered rows on the selected column (code part added)
            var sumCol4Filtered = display.map(el => data[el][4]).reduce((a, b) => intVal(a) + intVal(b), 0 );
          
            // Update footer
            $( api.column( 7 ).footer()).html(pageCnt);
            $( api.column( 8 ).footer()).html(pagenet);
            $( api.column( 9 ).footer()).html(pagegross);
        }
});    
var rptdt="<?php echo date("d-m-Y",strtotime($date));?>";
/*DATEPAGINATOR*/
//endDate:'<?php echo $today;?>',
var options = {
highlightToday: true,
selectedDate: '<?php echo $date;?>',
selectedDateFormat:  'YYYY-MM-DD',
"autoclose": true,
onSelectedDateChanged: function(event, date) {
var curdate=moment(date).format("YYYY-MM-DD");
$("#txtDate").val(curdate);
//$("#frmDate").submit();
location.href='<?php echo ADMINROOT?>daily-show?txtDate='+encodeURIComponent(curdate);

}
}
$('#dtpage').datepaginator(options);
/*DATEPAGINATOR ENDS*/

$(document).on("click","#btnPrint",function(){
    var cnt=$("#tblWrpr").clone();
    
    var head="<!DOCTYPE html><html><head><style>.no-print{display:none;}.table{border-collapse:collapse;margin-top:10px; page-break-after:auto}thead { display:table-header-group }th{font-size:10px;}td{font-size:10px;}.table > tbody > tr > td, .table > tbody > tr > th, .table > thead > tr > td, .table > thead > tr > th { padding: 4px;border: solid 1px #d7d7d7;}</style></head><body><div style='text-align: center;'><div style='font-size:15px'>DAILY REVENUE REPORT</div></div><div style='' style='font-size:15px;font-weight:bold;'>DATE : "+rptdt+"</div>";
var foot="</body></html>";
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
//console.log(cnt.html());
ifrm.print(); 
});
clicked=false;
}); 
/*EXPORT TO EXCEL*/
$(document).on("click","#btnExcel",function(){

exsinum=0;ttlamnt=0;sbttl=0;taxttl=0;grttl=0;pdttl=0;
totsgst=0;totcgst=0;totcess=0;
dtrw=otable.rows();
grttl=sbttl+taxttl;

tmpColDelim = String.fromCharCode(11), 
tmpRowDelim = String.fromCharCode(0),
colDelim = '","',
rowDelim = '"\r\n"';
exrow="";
exrow='"Si.No","Zone","District","Theatre","Screen","Showtime","Movie","Audience","Net","Gross"\r\n';
dtrw.every( function ( rowIdx, tableLoop, rowLoop ) {
var data = this.data();
/*expdttl=parseFloat(data.sd_qty)*parseFloat(data.kpm_uprice);
extaxable=expdttl-(data.sgst+data.cgst+data.cess);*/
exsinum++;
thname=data[3].replace(/(&amp;|<([^>]+)>)/ig, " ");

exrow+='"'+exsinum+'","'+data[1]+'","'+data[2]+'","'+thname+'","'+data[4]+'","'+data[5]+'","'+data[6]+'","'+data[7]+'","'+data[8]+'","'+data[9]+'"\r\n';
});
csvData = 'data:application/vnd.ms-excel;charset=utf-8,' + encodeURIComponent(exrow);
var a=$("#exprtTag").attr({"href":csvData,"download":('daily-show-details-on-<?php echo date("d-m-Y",strtotime($date));?>').replace(/ /g, '-') + '.csv'});
$("#exprtTag").get(0).click();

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
<h1>Daily Show Report  On <?php echo date("d-m-Y",strtotime($date));?></h1>
<ol class="breadcrumb">
<li><a href="<?php echo ROOT?>"><i class="fa fa-dashboard"></i> Home</a></li>
<li><a href="#">Daily Show Report</a></li>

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
$distqry=$_SESSION['DIST']?" AND td.dist_id =$_SESSION[DIST]":"";
$collrptarr="SELECT mv.mv_title,td.td_cnt AS cnt,td.td_net AS net,td.td_gross AS ttl,sc.sc_name,th.th_sname,th.th_district,th.th_town,th.th_zone,DATE_FORMAT(td.td_showtime,'%d-%m-%Y %h:%i %p') as shtime FROM mv_ticket_sale td  JOIN mv_movie mv ON mv.mv_id=td.mv_id JOIN mv_screen sc ON sc.sc_id=td.sc_id JOIN mv_theatre th ON th.th_id=td.th_id WHERE  td.td_showtime LIKE '$date%' AND mv.mv_id='$_COOKIE[movieid]' $distqry ORDER BY td.td_showtime ASC";
$dcollrpt=$dcobj->rawQuery($collrptarr);

$editperm=check_access("edit_show_detail");
$delperm=check_access("delete_show_detail");
//echo $collrptarr;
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
<table id="tblCollection" class="table table-bordered table-hover">
<thead>
<tr>
<th width="2%" >Si NO</th>
<th width="10%" >Zone</th>
<th width="10%" >District</th>
<th width="15%" >Theatre</th>
<th width="10%" >Screen</th>
<th width="10%" >Show</th>
<th width="15%" >Movie</th>
<th width="10%" >Audience</th>
<th width="10%" >Net</th>
<th width="10%" >Gross</th>
</tr>

</thead>
<tbody>
<?php
$counter=0;$ongttl=0;
$grttl=0; $oftkt=0;$ttlnet=0;$ttlgst=0;
$onttl=0;$ontkt=0;
foreach($dcollrpt as $colrpt):
$counter++;
$oftkt+=$colrpt["cnt"];
$ttlnet+=$colrpt["net"];
$ttlgst+=$colrpt["gst"];
$grttl+=$colrpt["ttl"];
?>
<tr>
<td><?php echo $counter?></td>
<td><?php echo $colrpt["th_zone"];?></td>
<td><?php echo $colrpt["th_district"];?></td>
<td><?php echo $colrpt["th_sname"];?></td>
<td><?php echo $colrpt["sc_name"];?></td>
<td><?php echo  $colrpt["shtime"];?></td>
<td><?php echo $colrpt["mv_title"];?></td>
<td><?php echo $colrpt["cnt"];?></td>
<td><?php echo number_format($colrpt["net"],2);?></td>
<!-- <td><?php echo number_format($colrpt["gst"],2);?></td>
<td><?php echo number_format($colrpt["entax"],2);?></td> -->
<td><?php echo number_format($colrpt["ttl"],2);?></td>

</tr>
<?php endforeach;?>
</tbody>
<tfoot>
<tr style="font-weight: bold;font-size: 15px;">
    <td colspan="7" style="text-align: right;">Total</td>
    <td></td>
    <td></td>
    <td></td>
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
Oops No Report on <?php echo date("d-m-Y",strtotime($date))?>.
</div><br>
<?php } 
echo $disbtn?"":"<button type='button' id='btnExcel' class='btn btn-success pull-right'>Export to excel</button>";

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
<?php } ?>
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
