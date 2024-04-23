<?php
include("template.php");

head("Movieclick - Daily Payment Report");
main_nav();
ini_set("display_errors",0);

$date=$_GET["txtDate"]?$_GET["txtDate"]:date("Y-m-d");
$today=date("Y-m-d");
?>
<style type="text/css">

.dropleft{right: 100%!important;left: auto!important;top: -10px!important;}
</style>
<script src="<?php echo ROOT?>js/bootstrap-datepaginator.js"></script>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script>
$(document).ready(function(){
$('#tblDcm').DataTable({
"paging": true,
"lengthChange": false,
"searching": true,
"ordering": true,
"info": true,
"autoWidth": false,
"pageLength": 100,
"aaSorting": []
});    
var rptdt="<?php echo date("d-m-Y",strtotime($date));?>";
/*DATEPAGINATOR*/
// var options = {
// highlightToday: true,
// selectedDate: '<?php echo $date;?>',
// selectedDateFormat:  'YYYY-MM-DD',
// "autoclose": true,
// endDate:'<?php echo $today;?>',
// onSelectedDateChanged: function(event, date) {
// var curdate=moment(date).format("YYYY-MM-DD");
// $("#txtDate").val(curdate);
// //$("#frmDate").submit();
// location.href='<?php echo ADMINROOT?>daily-collection/'+encodeURIComponent(curdate);

// }
// }
// $('#dtpage').datepaginator(options);
/*DATEPAGINATOR ENDS*/
$(document).on("click",".modalImage",function(atg){
    atg.preventDefault();
    myimg=$(this).data("image");
    $("#imgWrpr").html("");
    $("<img src='"+myimg+"'>").appendTo("#imgWrpr");
    $("#mdlDcrImg").modal("show");
});
$(document).on("click","#btnPrint",function(){
    var cnt=$("#tblWrpr").clone();
    
    var head="<!DOCTYPE html><html><head><style>.noprint{display:none;}.table{border-collapse:collapse;margin-top:10px; page-break-after:auto}thead { display:table-header-group }th{font-size:10px;}td{font-size:10px;}.table > tbody > tr > td, .table > tbody > tr > th, .table > thead > tr > td, .table > thead > tr > th { padding: 4px;border: solid 1px #d7d7d7;}</style></head><body><div style='text-align: center;'><div style='font-size:15px'>DAILY Collection Report</div></div><div style='' style='font-size:15px;font-weight:bold;'>DATE : "+rptdt+"</div>";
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
console.log(head+cnt.html()+foot);
//console.log(cnt.html());
ifrm.print(); 
});

$(document).on("click",".modlOpener",function(){
dmid=$(this).data("id");    
percent=$(this).data("percent");    
kfc=$(this).data("kfc");
bata=$(this).data("bata");
thid=$(this).data("thid");
mvid=$(this).data("mvid");
dist=$(this).data("dist");
thname=$(this).data("ttl");
$("#dmid").val(dmid);  
$("#txtPrcent").val(percent);  
$("#txtBata").val(bata);  
$("#txtKFC").val(kfc);  
$("#mvid").val(mvid);  
$("#distid").val(dist);  
$("#thid").val(thid);  
$("#btnDcr").html("Save").removeAttr("disabled");
$("#dcrMsg").html("");
$("#dcrMdlTitle").html((dmid?"Update DCR":"Create DCR")+ " @ "+thname);
$("#mdlDcr").modal("show");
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
        $("<div class='alert alert-success'>").html("DCR Saved successfully").appendTo("#dcrMsg");
    }
});

});
$(document).on("click",".goToDcr",function(e){
e.preventDefault();
dmid=$(this).data("id");
mvid=$(this).data("mvid");
thid=$(this).data("thid");
$("#godcrId").val(dmid);
$("#godcrmvid").val(mvid);
$("#godcrThid").val(thid);
$("#frmGoDCR").submit();
});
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

$collrptarr="SELECT mv.mv_title, SUM(cl.cl_count) AS occ, SUM(td_cnt) AS cnt,SUM(td_cnt*td_admin) AS admin,SUM(dm.dm_bata+dm.dm_kfc) as exp,
COUNT(sh.sh_id) as scnt,SUM(td_cnt*td_total) AS ttl,
SUM(td_gst*td_cnt) AS gst,MAX(sh.sh_date)AS sh_date,th.th_sname,th.th_user,th.th_district,MAX(td_id) AS td_id,dm.dm_percent,
dm.dm_bata,dm.dm_kfc,dm.dm_id,dm.dist_id,th.th_id,mv.mv_id,th.th_zone,dp.amount AS amount 
FROM mv_ticket td JOIN mv_show sh ON sh.sh_id=td.sh_id JOIN mv_movie mv ON mv.mv_id=sh.mv_id  
JOIN mv_class cl ON cl.cl_id=td.cl_id JOIN mv_theatre th ON th.th_id=td.th_id LEFT JOIN 
  mv_dcrmaster dm on dm.th_id=th.th_id AND mv.mv_id=dm.mv_id LEFT 
   JOIN mv_dist_payment dp ON dp.th_id = th.th_id AND dp.mv_id = mv.mv_id $joinqry 
WHERE  mv.mv_id='$_COOKIE[movieid]' GROUP BY th.th_zone,th.th_sname,th.th_district,th.th_id,mv.mv_id ORDER BY td_id DESC";
$dcollrpt=$dcobj->rawQuery($collrptarr);

 

// testing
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
<th width="8%" >Si NO</th>
<th width="10%" >Zone</th>
<th width="10%" >District</th>
<th width="15%" >Theatre</th>
<th width="15%" >Movie</th>
<th width="10%" >Audience</th>
<th width="10%" >Occupancy</th>
<th width="10%" >Net</th>
<th width="10%" >Gross</th>
<th width="10%" >Share</th>
<th width="10%" >Paid Amount</th>
<th width="10%" >Balance Amount</th>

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
$occpncy=$colrpt["occ"] ? (($colrpt["cnt"] / $colrpt["occ"]) * 100): 0 ;
$bg_color = ($occpncy < 20) ? '#ff4445' : (($occpncy < 25) ? 'orange' : 'white');
$net=$colrpt["admin"]-($colrpt["exp"]/$colrpt["scnt"]);
$share=$net*$colrpt["dm_percent"]/100;

?>
<tr>
<td><?php echo $counter?></td>
<td><?php echo $colrpt["th_zone"];?></td>
<td><?php echo $colrpt["th_district"];?></td>
<td><?php echo $colrpt["th_sname"];?></td>
<td><?php echo $colrpt["mv_title"];?></td>
<td><?php echo $colrpt["cnt"];?></td>
<td><?php echo $occpncy?number_format($occpncy,2) . " %":"Nill"; ?></td>
<td><?php echo number_format($net,2);?></td>
<td><?php echo number_format($colrpt["ttl"],2);?></td>
<!-- share -->
<td><?php echo $colrpt["dm_percent"]?IND_money_format(round($share,2)):"Nil";?></td>
<!-- share -->

<td><?php echo IND_money_format(round($colrpt["amount"],2));?></td>
<td><?php echo $colrpt["dm_percent"]?IND_money_format(round($share-$colrpt["amount"]),2):"";?></td> 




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

