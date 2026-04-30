<?php
include("template.php");
head("Movieclick - Daily Payment Report");
main_nav();
$date=$_GET["txtDate"]?$_GET["txtDate"]:date("Y-m-d");
$today=date("Y-m-d");
$version=$_GET["version"];
?>
<style type="text/css">

.dropleft{right: 100%!important;left: auto!important;top: -10px!important;}
</style>
<script src="<?php echo ROOT?>js/bootstrap-datepaginator.js"></script>
<script src="<?php echo ROOT?>js/flatpickr.js"></script>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<link rel="stylesheet" href="<?php echo ROOT?>css/flatpickr.css"/>

<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script>
var PayIds=[];
  $(function () {
$(".dp").flatpickr({dateFormat: "Y-m-d",maxDate:"today"});
});
$(document).on("change","#version",function(){
        vrval=$("#version").val();
        location.href="<?php echo ADMINROOT?>payment-report?version="+vrval;    
    });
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
                var ctx = { worksheet:'payment-report'|| 'Worksheet', table: document.getElementById("tblDcm").innerHTML }  
                window.location.href = uri + base64(format(template, ctx))  
            }  
        })();

$(document).ready(function(){
dtobj=$('#tblDcm').DataTable({
"paging": true,
"lengthChange": false,
"searching": true,
"ordering": true,
"info": true,
"autoWidth": false,
"pageLength": 100,
"aaSorting": []
});    

dtobj.on('order.dt search.dt', function () {
    dtobj.column(0, {search:'applied', order:'applied'}).nodes().each(function (cell, i) {
        cell.innerHTML = i + 1;
    });
}).draw();
/*selbox=$("<select class='form-control input-sm' name='version' id='version'>");
if(Object.keys(mvr).length>1){
$("<option value=''>").html("All Versions").appendTo(selbox);}
$(mvr).each(function(key,itm){
$("<option value='"+itm.id+"'>").html(itm.version).appendTo(selbox);
});
$("#tblDcm_filter").append(selbox);
$(selbox).val(<?php echo $version?>);
$("#pageHead").html($(selbox).find("option:selected").html());*/
});  
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<form id="frmDate" method="post" action="">
<input type="hidden" name="txtDate" id="txtDate" value="<?php echo $date;?>" >
</form>
<section class="content-header">
<h1>Payment Report</h1>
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
$mvsql=$version?"mv.mv_id='$version'":"mv.mv_id IN(".implode(",", $mvidar).")";
$collrptarr="SELECT mv.mv_title, SUM(cl.cl_count) AS occ, SUM(td_cnt) AS cnt,SUM(td_cnt*td_admin) AS admin,SUM(dm.dm_bata+dm.dm_kfc) as exp,
COUNT(sh.sh_id) as scnt,SUM(td_cnt*td_total) AS ttl,MAX(sh.sh_date)AS sh_date,th.th_sname,th.th_user,ds.dst_name as th_district,MAX(td_id) AS td_id,dm.dm_percent,dm.dm_bata,dm.dm_kfc,dm.dm_id,IF(dm.dist_id IS NULL,'$_SESSION[DIST]',dm.dist_id) AS dist_id,th.th_id,mv.mm_id,mv.mv_id,th.th_zone,dp.amount, mz.zn_name FROM mv_ticket td  JOIN mv_show sh ON sh.sh_id=td.sh_id JOIN mv_movie mv ON mv.mv_id=sh.mv_id JOIN mv_class cl ON cl.cl_id=td.cl_id JOIN   mv_theatre th ON th.th_id=td.th_id  LEFT JOIN mv_dcrmaster dm on dm.dist_id = td.dist_id AND td.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date AND sh.th_id=dm.th_id JOIN mv_zone mz ON mz.zn_id = th.th_zone JOIN  mv_district ds ON ds.dst_id = th.th_district LEFT JOIN (SELECT SUM(amount) as amount,th_id,mv_id FROM mv_dist_payment GROUP BY th_id) as dp ON dp.th_id = th.th_id AND dp.mv_id = mv.mm_id $joinqry   WHERE  $mvsql  GROUP BY dm.dm_date,dm.dm_percent,th.th_id,mv.mm_id ORDER BY mz.zn_id,ds.dst_id ASC";
//AND th.th_id=105
//ini_set("display_errors", 1);
$dcollrpt=$dcobj->rawQuery($collrptarr);
//echo $dcobj->getLastQuery();
// testing
  ?>
<div class="row">
<div class="col-xs-12">
<div class="box">
<div class="box-body">
<div class=" col-md-4" >
<div id="dtpage"></div>
<br>  
<h3 ><span id="pageHead"></span></h3>  
</div>
<?php if($dcobj->count){?>
<div id="tblWrpr" class="table-responsive col-md-12"> 
<table id="tblDcm" class="table table-bordered table-hover">
<thead>
<tr>
<th width="8%" >Si NO</th>
<th width="10%" >Zone</th>
<th width="10%" >District</th>
<th width="15%" >Theatre</th>
<th width="10%" >Audience</th>
<!-- <th width="10%" >Occupancy(%)</th> -->
<th width="10%" >Net</th>
<th width="10%" >Gross</th>
<th width="10%" >Share</th>
<th width="10%" >Paid Amount</th>
<th width="10%" >Balance Amount</th>
<th width="10%" >Action</th>
</tr>

</thead>
<tbody>
<?php
$counter=0;$ongttl=0;
$grttl=0; $oftkt=0;$ttlnet=0;$ttlgst=0;
$onttl=0;$ontkt=0;
foreach($dcollrpt as $colrpt):
$net=$colrpt["admin"]-($colrpt["exp"]/$colrpt["scnt"]);
$countar[$colrpt["th_id"]]+=$colrpt["cnt"];
$netar[$colrpt["th_id"]]+=$net;
$grsar[$colrpt["th_id"]]+=$colrpt["ttl"];
$share[$colrpt["th_id"]]+=$net*$colrpt["dm_percent"]/100;
$theatres[$colrpt["th_id"]]=Array("zone"=>$colrpt["zn_name"],"dist"=>$colrpt["th_district"],"name"=>$colrpt["th_sname"],"amount"=>$colrpt["amount"],"dist_id"=>$colrpt["dist_id"],"mvid"=>$colrpt["mm_id"]);
endforeach;
//print_r($theatres);exit;
foreach($theatres as $id=>$th):
$counter++;?>
<tr>
<td><?php echo $counter?></td>
<td><?php echo $th["zone"];?></td>
<td><?php echo $th["dist"];?></td>
<td><?php echo $th["name"];?></td>
<td><?php echo IND_money_format($countar[$id]);?></td>
<td><?php echo number_format($netar[$id],2);?></td>
<td><?php echo number_format($grsar[$id],2);?></td>
<td><?php echo IND_money_format(round($share[$id],2));?></td>
<td><?php echo "<a href='#' class='openModal' data-thid='$id' data-mvid='$th[mvid]'>".IND_money_format(round($th['amount']),2)."</a>"?></td> 
<td><?php echo number_format(round($share[$id]-$th["amount"]),2);?></td> 
 <td><?php echo "<a class='btn btn-sm btn-success modlOpener' data-thid='$id' data-mv_id='$th[mvid]' data-dist_id='$th[dist_id]' >Pay Now</a> ";?></td>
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
<!-- /.content -->
<?php }?>
</div>
<div id="mdlPay" class="modal fade">

    <div class="modal-dialog">

        <div class="modal-content">
            <form name="frmDcr" id="frmDcr">
                    <input type="hidden" value="distPayment" name="action">
                    <input type="hidden" value="" name="mvid" id="mvid">
                    <input type="hidden" value="" name="thid" id="thid">
                    <input type='hidden' value="" name='distid' id='distid' >
                    <input type="hidden" value="" name="dmdate" id="dmdate">
            <div class="modal-header">

                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="dcrMdlTitle">Make Payment</h4>
            </div>

            <div class="modal-body">
                
                    <div class="box-body">
                       
                    <div class="form-group row">
                    <label for="txtAmt" class="col-sm-4 control-label">Amount</label>
                    <div class="col-sm-8">
                    <input class="form-control numeric" placeholder="Enter the Amount" id="txtAmt" name="txtAmt" >
                    </div>
                    </div>
                    <div class="form-group row">
                    <label for="txtAmt" class="col-sm-4 control-label">Date</label>
                    <div class="col-sm-8">
                    <input type="text" name="txtdt" id="txtdt" class="inputsty form-control dp" placeholder="Payment Date">
                    </div>
                    </div>
                    <div class="form-group row">
                    <label for="txtNote" class="col-sm-4 control-label">Note</label>
                    <div class="col-sm-8">
                    <textarea class="form-control" id="txtNote" name="txtNote" placeholder="Note  (if any)" ></textarea> 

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
<!-- /.content-wrapper -->

<div class="modal fade " id="mdlPayDetail" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="mdlPayDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title pull-left" id="mdlPayDetailLabel"> <b>Payment Details </b></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
       
      <table class="table table-bordered table-hover table-striped">
  <thead class="thead-dark">
    <tr>
      <th scope="col">#</th>
      <th scope="col">Date</th>
      <th scope="col">Amount</th>
      <th scope="col">Note</th>
      <th></th>
    </tr>
  </thead>
  <tbody id="dispWrp">
  </tbody>

</table>


<div class="clearfix"></div>
<div id="pageNot"></div>


  </div>
  <div class="modal-footer">
     <button type="button" class="btn btn-success" id="paysave">Confirm</button>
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

    $(document).on("click",".modlOpener",function(){
thid=$(this).data("thid");
mvid=$(this).data("mv_id");
distid=$(this).data("dist_id");
$("#mvid").val(mvid);   
$("#distid").val(distid);   
$("#thid").val(thid);   
$("#btnDcr").html("Save").removeAttr("disabled");
$("#dcrMsg").html("");
$("#mdlPay").modal("show");
});
    $(document).on("submit","#frmDcr",function(evt){
evt.preventDefault();
frmdata=$(this).serialize();
$("#btnDcr").html("Please wait..").attr("disabled","disabled");
$.ajax({
    url: '<?php echo ROOT?>ajax/theatre-ajax.php',
    type: 'POST',
    data: frmdata,
})
.done(function(response) {
    jsn=$.parseJSON(response);
    if(jsn.status=="done"){
        location.reload();
        $("<div class='alert alert-success'>").html("Payment added successfully").appendTo("#dcrMsg");
    }
});

});
$(document).on("click",".openModal",function(evt){
        PayIds=[];
    evt.preventDefault();
$("#dispWrp").html("");  
    thid=$(this).data("thid");
    mvid=$(this).data("mvid");
    $.ajax({
      url: '<?php echo ROOT?>ajax/theatre-ajax.php',
      type: 'POST',
      data: {"action": 'getPaydetail',"thid":thid,"mvid":mvid},
    })
    .done(function(response) {
          try{
          jsnresp=$.parseJSON(response);
          if(jsnresp.status=="done"){
          $.each(jsnresp.data,function(index,elm){
            amt=elm.amount;
            note=elm.note;
            pdate=elm.payment_date;
            tr=$("<tr>").appendTo("#dispWrp");
            $("<td>").html(index+1).appendTo(tr);
            $("<td>").html(pdate).appendTo(tr);
            $("<td>").html(amt).appendTo(tr);
            $("<td>").html(note).appendTo(tr);
            $("<td>").html("<button type='submit' id='paydelete' class='btn btn-danger' data-pt="+elm.dp_id+"><i class='fa fa-trash'></i></button>").appendTo(tr);
});
if(jsnresp.data.length){
$("#mdlPayDetail").modal("show");}
        }else{
$("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
}   
}catch(exp){
$("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
}
    });
    });
$(document).on("click","#paydelete",function(evt){
evt.preventDefault();
var dp_id = $(this).data("pt");
$(this).closest("tr").fadeOut();
PayIds.push(dp_id);
});
$(document).on("click","#paysave",function(evt){
evt.preventDefault();
$.ajax({
url: '<?php echo ROOT?>ajax/theatre-ajax.php',
type: 'POST',
data: {"action": 'editPaydetail',"payIds":PayIds},
  })
  .done(function(response) {
    try{
    jsnresp=$.parseJSON(response);
    if(jsnresp.status=="done"){
PayIds=[];  
        location.reload();
   
$("#mdlPayDetail").modal("hide");
    }
}
catch(exp){
$("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
}
});
  });

</script>

