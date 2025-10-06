<?php
include("template.php");
head("Movieclick - Daily Show Report");
main_nav();
$date=$_GET["txtDate"]?$_GET["txtDate"]:date("Y-m-d");
$today=date("Y-m-d");
$version=$_GET['version'];?>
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
.blink-bg{
        animation: blinkingBackground 1s infinite;
        border-radius: 15px;
        color: #fff;padding: 5px;
        font-size: 8px;
        width: auto;
        display: inline-block;
    }
    @keyframes blinkingBackground{
        0%      { background-color: #800307;}
        25%     { background-color: #b83d41;}
        50%     { background-color: #632224;}
        75%     { background-color: #b83d41;}
        100%     { background-color: #800307;}
    }
</style>
<link rel="stylesheet" href="<?php echo ROOT?>css/flatpickr.css"/>
<script src="<?php echo ROOT?>js/bootstrap-datepaginator.js"></script>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script src="<?php echo ROOT?>js/flatpickr.js"></script>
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
                var ctx = { worksheet:'show-report'|| 'Worksheet', table: document.getElementById("tblCollection").innerHTML }  
                window.location.href = uri + base64(format(template, ctx))  
            }  
        })();
/*EXPORT TO EXCEL ENDS*/ 


$(document).ready(function(){
    sdp=$(".dp").flatpickr({defaultDate:"<?php echo date("Y-m-d")?>",dateFormat: "Y-m-d",maxDate:"today"});
  tp=$(".tpckr").flatpickr({enableTime: true, noCalendar: true,
    dateFormat: "h:i K",
    disableMobile:true});
    let rupee = new Intl.NumberFormat('en-IN');
otable=$('#tblCollection').DataTable({
"paging": true,
"lengthChange": false,
"searching": true,
"ordering": true,
"info": true,
"autoWidth": false,
"pageLength": 100,
"stateSave": true,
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
 
         
            pageCnt = api
                .column( 8,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                  return (intVal(a) + intVal(b)).toFixed(0);

                    // return rupee.format(intVal(a) + intVal(b));
                }, 0 );
            pagenet = api
                .column( 9 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return rupee.format(intVal(a) + intVal(b));
                }, 0 );
            
            pagegross = api
                .column( 10 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return rupee.format(intVal(a) + intVal(b));
                }, 0 );    

            // Total filtered rows on the selected column (code part added)
            var sumCol4Filtered = display.map(el => data[el][4]).reduce((a, b) => intVal(a) + intVal(b), 0 );
          
            // Update footer
            $( api.column( 8 ).footer()).html(pageCnt);
            $( api.column( 9 ).footer()).html(pagenet);
            $( api.column( 10 ).footer()).html(pagegross);
        }
}); 
selbox=$("<select class='form-control input-sm' name='version' id='selVersion'>");
if(Object.keys(mvr).length>1){
$("<option value=''>").html("All Versions").appendTo(selbox);}
$(mvr).each(function(key,itm){
$("<option value='"+itm.id+"'>").html(itm.version).appendTo(selbox);
});
$("#tblCollection_filter").append(selbox);
$(selbox).val(<?php echo $version?>);

$("#vrsnTxt").html($("#selVersion").val()?" ["+$("#selVersion option:selected").html()+"]":"");   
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
location.href='<?php echo ADMINROOT?>daily-revenue/'+encodeURIComponent(curdate)+($("#selVersion").val()?"&version="+$("#selVersion").val():"");

}
}
$('#dtpage').datepaginator(options);
/*DATEPAGINATOR ENDS*/
$(document).on("change","#selVersion",function () {
location.href='<?php echo ADMINROOT?>daily-revenue/'+encodeURIComponent("<?php echo $date?>")+($(this).val()?"&version="+$(this).val():"");
 });
 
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


$(document).on("click",".openModal",function(evt){
    evt.preventDefault();
    if(clicked){
      return false;
    }
    clicked=true;
    $("#dispWrp,#pageNot,#shdat,#shtime,#scname").html("");
    $("#btnUpdateDetail").hide();
    isedit=false;
    row="";
    shid=$(this).data("id");
    thname=$(this).data("th");
    scname=$(this).data("screen");
    mvnm=$(this).data("movie");
    shtm=$(this).data("shtm");
    dt=$(this).data("dt");
    tm=$(this).data("tm");
    tmar=shtm.split(" ");
    var isedit=$(this).data("edit")?true:false;
    if(isedit){
    $("#btnUpdateDetail").show().removeAttr("disabled").html("Save");
    }
    $("#mdlShowDetailLabel").html("Show details at "+thname);
    $("#shDetailId").val(shid);
    $("#scname").html(scname);
    $("#txtdt").val(dt);
    sdp.setDate(dt);
    $("#txtStime").val(tm);
    tp.setDate(tm);
    $("#mvname").html(mvnm);
    $.ajax({
      url: '<?php echo ROOT?>ajax/theatre-ajax.php',
      type: 'POST',
      data: {"action": 'getShowdetail',"shid":shid},
    })
    .done(function(response) {
          clicked=false;
          try{
          jsnresp=$.parseJSON(response);
          if(jsnresp.status=="done"){
           $("#mdlShowDetail").modal("show");
          $.each(jsnresp.data,function(index,elm){
clsnm=elm.cl_name;
adm=elm.td_admin;
adm=adm?parseFloat(adm):0;
gst=elm.td_gst;
gst=gst?parseFloat(gst):0;
entax=elm.td_entax;
entax=entax?parseFloat(entax):0;
sld=elm.td_cnt;
sld=sld?parseFloat(sld):0;
tmccess=5;
sglert=elm.td_total;
net=adm*sld;
totgst=sld*gst;
grs=sglert*sld;
toentax=entax*sld;
if(isedit){
row+="<div class='col-xs-12 pt10 classrow'> <div class='col-xs-12 pt10 padlr5 '><div> <span class='colred'> <i class='fa fa-circle' aria-hidden='true'></i> </span>  <span class=''> "+(clsnm)+" <span class='classrate'>(Ticket Rate - "+sglert+" Rs)</span> </span> </div><div class='form-group row'> <label for='inptSold' class='col-sm-2 col-md-2'>Sold</label> <div class='col-sm-4 col-md-4'> <input class='inptCls' type='hidden' name='inptCls[]' value='"+elm.cl_id+"'> <input class='form-control numeric' id='inptSold' name='inptSold[]'  placeholder='Tickets Sold' value='"+sld+"'>  </div> <label for='inptNet' class='col-sm-2 col-md-2'>Net. Charge</label> <div class='col-sm-4 col-md-4'> <input class='form-control numeric inptNet'  name='inptNet[]'  placeholder='Net. Charge' value='"+adm.toFixed(2)+"'>  </div> </div><div class='form-group row'>  <label for='inptGst' class='col-sm-2 col-md-2'>GST</label> <div class='col-sm-4 col-md-4'> <input class='form-control numeric inptGst'  name='inptGst[]' placeholder='GST' value='"+gst.toFixed(2)+"'></div> <label for='inptEnt' class='col-sm-2 col-md-2'>Ent. Tax</label> <div class='col-sm-4 col-md-4'> <input class='form-control numeric inptEnt' name='inptEnt[]' placeholder='Ent. Tax' value='"+entax.toFixed(2)+"'></div> </div></div></div>";
}else{

row+="<div class='col-xs-12 pt10'> <div class='col-xs-12 pt10 padlr5 '><div> <span class='colred'> <i class='fa fa-circle' aria-hidden='true'></i> </span>  <span class=''> "+(clsnm)+" <span class='classrate'>(Ticket Rate - "+sglert+" Rs)</span> </span> </div><div class='padbt5 col-xs-6 padlr5'><span class='fontw'> Sold  :  </span> <span class=''> "+sld+" </span></div><div class='col-xs-6 padlr5 '><div><span class='fontw'> Gross  :  </span> <span class='colred'> "+grs.toFixed(2)+" </span></div></div><div  class='col-xs-12 nopad '><div class='col-xs-4 padlr5 '><div><span class='fontw'> Net   :  </span> <span class=''> "+net.toFixed(2)+" </span></div></div>  <div class='col-xs-4 padlr5 '><div><span class='fontw'> G.S.T  :  </span> <span class=''> "+totgst.toFixed(2)+" </span></div></div> <div class='col-xs-4 padlr5 '><div><span class='fontw'> Ent. Tax  :  </span> <span class=''> "+toentax.toFixed(2)+" </span></div></div></div></div></div><hr>";
}

});
$("#dispWrp").html(row);  
        }else{
$("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
}
          
}catch(exp){
$("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
}
          

    });
    
  });
$(document).on("input",".inptNet,.inptGst,.inptEnt",function(){
row=$(this).closest(".classrow");
curnet=parseFloat(row.find(".inptNet").val());
curgst=parseFloat(row.find(".inptGst").val());
curent=parseFloat(row.find(".inptEnt").val());
curtot=(curnet+curgst+curent+5).toFixed(2);
row.find(".classrate").html("(Ticket Rate - "+curtot+" Rs)")
});
$(document).on("submit","#frmshowDetail",function(evt){
     //btnUpdateDetail  shDetailId
     evt.preventDefault();
     frmdata=$(this).serialize();
     $("#btnUpdateDetail").html("Please wait..").attr("disabled","disabled");
     $.ajax({
         url: '<?php echo ROOT?>ajax/theatre-ajax.php',
         type: 'POST',
         data: frmdata,
     })
     .done(function(response) {
         jsnresp=$.parseJSON(response);
         if(jsnresp.status=="done"){
            location.reload();
         }
     });
     
});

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
$single=$dcobj->getOne("mv_moviemaster","mv_id,mm_title");?>
<section class="content-header">
<h1>Daily Show Report  for <?php echo $single["mm_title"]?><span id="vrsnTxt"></span> On <?php echo date("d-m-Y",strtotime($date));?></h1>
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
$joinqry="";
//ini_set("display_errors",1);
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
$collrptarr="SELECT mv.mv_title,mv.mv_lang,mv.mv_3d,sh.sh_ftime,th.th_town, SUM(td_cnt) AS cnt,SUM(td_cnt*td_admin) AS net,SUM(td_cnt*td_total) AS ttl,SUM(td_gst*td_cnt) AS gst,SUM(td_entax*td_cnt) AS entax,sc.sc_name,sh.sh_date,th.th_sname,ds.dst_name as th_district,th.th_town,th.th_zone,MAX(td_id) AS td_id,sh.sh_id,DATE_FORMAT(sh.sh_ftime,'%b %d,%Y %h:%i %p') as shtime,TIMESTAMPDIFF(HOUR, sh_ftime, td.td_time) AS hours,DATE_FORMAT(td.td_time,'%b %d,%Y %h:%i %p') as uptime,mz.zn_name FROM mv_ticket td JOIN mv_show sh ON sh.sh_id=td.sh_id JOIN mv_movie mv ON mv.mv_id=sh.mv_id JOIN mv_screen sc ON sc.sc_id=sh.sc_id JOIN mv_theatre th ON th.th_id=sc.th_id $joinqry JOIN mv_zone mz ON mz.zn_id = th.th_zone JOIN  mv_district ds ON ds.dst_id = th.th_district WHERE  sh.sh_ftime LIKE '$date%' $versql  GROUP BY sh.sh_id ORDER BY mz.zn_id,th.th_district ASC";
//echo $collrptarr;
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
<th width="10%" >Town</th>

<th width="15%" >Theatre</th>
<th width="10%" >Screen</th>
<th width="15%" >Movie</th>
<th width="10%" >Show</th>
<th width="10%" >Audience</th>
<th width="10%" >Net</th>
<!-- <th width="10%" >GST</th> -->
<!-- <th width="10%" >Ent. Tax</th> -->
<th width="10%" >Gross</th>
<th width="5%" class="no-print" >Action</th>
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
<td><?php echo $colrpt["zn_name"];?></td>
<td><?php echo $colrpt["th_district"];?></td>
<td><?php echo $colrpt["th_town"];?></td>
<td><?php echo $colrpt["th_sname"];?></td>
<td><?php echo $colrpt["sc_name"];?></td>
<td><?php echo $LANGAR[$colrpt["mv_lang"]]." ".$VERSIONAR[$colrpt["mv_3d"]];?></td>
<td><?php echo $colrpt["hours"]>9 || $colrpt["hours"]<-1?"<div class='blink-bg'>$colrpt[uptime]</div><br>":"";
 echo  date("h:i a",strtotime($colrpt["sh_ftime"]));
?></td>
<!-- <td><?php echo $colrpt["mv_title"];?></td> -->
<td><?php echo $colrpt["cnt"];?></td>
<td><?php echo number_format($colrpt["net"],2);?></td>
<!-- <td><?php echo number_format($colrpt["gst"],2);?></td> -->
<!-- <td><?php echo number_format($colrpt["entax"],2);?></td> -->
<td><?php echo number_format($colrpt["ttl"],2);?></td>
<td class="no-print">
 <div class="btn-group">
  <a class="dropdown-toggle" href="#"  type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-size:1.5em;padding:10px;"><i class="fa fa-ellipsis-v" aria-hidden="true"></i></a>
  <ul role="menu" class="dropdown-menu dropleft">
      <li><a href="#"  class='text-green openModal'  data-th="<?php echo $colrpt["th_sname"]." ".$colrpt["th_town"]?>" data-movie="<?php echo $colrpt["mv_title"]."(".$LANGAR[$colrpt["mv_lang"]]." ".$VERSIONAR[0].")";?>" data-screen="<?php echo $colrpt["sc_name"]?>"  data-shtm="<?php echo $colrpt["shtime"]?>"  data-id="<?php echo $colrpt["sh_id"]?>">Details</a></li>
      <?php echo $editperm?"<li><a href='#'  class='text-aqua openModal' data-th='".$colrpt['th_sname'].' '.$colrpt['th_town']."' data-edit='edit' data-movie='".$colrpt['mv_title']."' data-screen='".$colrpt['sc_name']."' data-shtm='".$colrpt['shtime']."' data-dt='".date("Y-m-d",strtotime($colrpt["sh_ftime"]))."' data-tm='". date("h:i a",strtotime($colrpt["sh_ftime"]))."' data-id='".$colrpt['sh_id']."' >Edit</a></li>":"";
      echo $delperm?"<li><a data-type='Tick' href='#' class='text-red' data-title='Show details' data-toggle='modal' data-target='#delConDlg' data-delid='".$colrpt['sh_id']."'>Delete</a></li>":""; ?>

    </ul>
</div>   

</td>
</tr>
<?php endforeach;?>
</tbody>
<tfoot>
<tr style="font-weight: bold;font-size: 15px;">
    <td colspan="7" style="text-align: right;">Total</td>
    <td></td>
    <td></td>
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
<div class="col-xs-12 nopad">
<div class="col-xs-6 padr5" style="font-size: 14px;"><input type="text" name="txtdt" id="txtdt" class="inputsty form-control dp" placeholder="Show Date"></div>
<div class="col-xs-6 padl5" style="font-size: 14px;"><input type="text" name="txtStime" id="txtStime" class="inputsty form-control tpckr" placeholder="Showtime"></div>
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
