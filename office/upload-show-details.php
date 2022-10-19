<?php
include("template.php");
head("Movieclick - Upload Show Details");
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
<link rel="stylesheet" href="<?php echo ROOT?>css/flatpickr.css"/>
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script src="<?php echo ROOT?>js/flatpickr.js"></script>
<script>

$(document).ready(function(){
$("#inptStime").flatpickr({enableTime: true,
    noCalendar: true,
    dateFormat: "h:i K",
    allowInput: true,
    disableMobile:true});    
otable=$('#tblCollection').DataTable({
"paging": true,
"lengthChange": false,
"searching": true,
"ordering": true,
"info": true,
"autoWidth": false,
"pageLength": 100,
"aaSorting": [],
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
location.href='<?php echo ADMINROOT?>upload-show-details?txtDate='+encodeURIComponent(curdate);

}
}
$('#dtpage').datepaginator(options);
/*DATEPAGINATOR ENDS*/

clicked=false;
saleId="";
$(document).on("click","#btnDel",function(evt){
$(this).hide();
$("#canDel").fadeIn();
$("#cnfDel").html("Yes I understand the risk").removeAttr("disabled").fadeIn();    
});
$(document).on("click","#canDel",function(evt){
$("#cnfDel,#canDel").hide();
$("#btnDel").fadeIn();    
});
$(document).on("click","#cnfDel",function(evt){
$("#cnfDel").html("Processing..").attr("disabled","disabled");    
$.ajax({
    url: '<?php echo ROOT?>ajax/delete-ajax.php',
    type: 'POST',
     data: {"action": 'delTickSale',"delid":saleId},
})
.done(function(response) {
    jsnresp=$.parseJSON(response);
 if($(jsnresp.status=="done")){
    location.reload();
 }
});

});
$(document).on("click",".openModal",function(evt){
    evt.preventDefault();
    /*if(clicked){
      return false;
    }
    clicked=true;*/
    $("#pageNot,#shtime,#scname").html("");
    $("#delWrap,#cnfDel,#canDel").hide();
    isedit=false;
    $("#shdat").html(rptdt);
    saleId=$(this).data("id");
    thname=$(this).data("th");
    scname=$(this).data("screen");
    mvnm=$(".selCookMov option:selected").html();
    scid=$(this).data("scid");
    thid=$(this).data("thid");
    cnt=$(this).data("count");
    net=$(this).data("net");
    gross=$(this).data("gross");
    stime=$(this).data("time");
    //mangerShow saleId inptTh inptSc inptMv inptDt btnUpdateDetail
    var isedit=saleId?true:false;
    if(isedit){
    $("#delWrap,#btnDel").show();
    }
    //delWrap btnDel cnfDel
    $("#mdlShowDetailLabel").html("Show details at "+thname);
    $("#saleId").val(saleId);
    $("#inptTh").val(thid);
    $("#inptSc").val(scid);
    $("#inptStime").val(stime);
    $("#inptSold").val(cnt);
    $("#inptNet").val(net);
    $("#inptGross").val(gross);
    $("#scname").html(scname);
    $("#mvname").html(mvnm);
    $("#mdlShowDetail").modal("show");
  });

$(document).on("submit","#frmshowDetail",function(evt){
     //btnUpdateDetail  saleId
     evt.preventDefault();
     valid=true;
     $("#frmshowDetail .has-error").removeClass("has-error");
     frmdata=$(this).serialize();
     $("#frmshowDetail .form-control").each(function(index,itm){
        if(!$(itm).val()){
            valid=false;
            $(this).parent().addClass("has-error");
        }
     });
     if(valid)
     {
     $("#btnUpdateDetail").html("Please wait..").attr("disabled","disabled");
        $.ajax({
              url: '<?php echo ROOT?>ajax/manager-ajax.php',
              type: 'POST',
              data: frmdata,
          })
          .done(function(response) {
              jsnresp=$.parseJSON(response);
              if(jsnresp.status=="done"){
                 location.reload();
              }
              if(jsnresp.status=="logout"){
                 $("<div class='text-danger'>").html(jsnresp.msg).appendTo("#pageNot");
              }
          });}else{
        $("<div class='text-danger'>").html("Please check all inputs").appendTo("#pageNot");
          }
     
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
$dcobj->join("mv_theatre th","sc.th_id=th.th_id");
if($_SESSION['DIST']){
$dcobj->join("mv_usertheatre ut","th.th_id=ut.th_id");
$dcobj->where("ut.u_id",$_SESSION["LOGGED"]);
}

$dcobj->join("mv_mvtheatre mt","th.th_id=mt.th_id AND mt.dist_id='$_SESSION[DIST]' AND mt.mv_id='$_COOKIE[movieid]'");
$dcobj->join("mv_ticket_sale tk","tk.sc_id=sc.sc_id AND tk.mv_id='$_COOKIE[movieid]' AND tk.td_showtime LIKE '$date%'","LEFT");
$dcobj->orderBy("th.th_sname,tk.td_showtime","ASC");
$res=$dcobj->get("mv_screen sc",null,"sc.sc_id,sc.sc_name,th.th_sname,th.th_id,th.th_district,th.th_town,DATE_FORMAT(tk.td_showtime,'%h:%i %p') as shtime,tk.td_id,tk.td_cnt,tk.td_net,tk.td_gross");
//echo $dcobj->getLastQuery();
foreach($res as $data){
$screens[$data["sc_id"]]=Array("thid"=>$data["th_id"],"sc_name"=>$data["sc_name"],"th_sname"=>$data["th_sname"],"th_district"=>$data["th_district"],"th_town"=>$data["th_town"]);
if($data["td_id"])
{$shows[$data["sc_id"]][$data["td_id"]]=Array("time"=>$data["shtime"],"cnt"=>$data["td_cnt"],"net"=>$data["td_net"],"gross"=>$data["td_gross"]);
}}
//echo $dcobj->getLastQuery();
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
<th width="10%" >District</th>
<th width="10%" >Theatre</th>
<th width="10%" >Screen</th>
<th width="30%" >Shows</th>

</tr>

</thead>
<tbody>
<?php
$counter=0;$ongttl=0;
$grttl=0; $oftkt=0;$ttlnet=0;$ttlgst=0;
$onttl=0;$ontkt=0;
foreach($screens as $index=>$screen):
$counter++;
$oftkt+=$screen["cnt"];
$ttlnet+=$screen["net"];
$ttlgst+=$screen["gst"];
$grttl+=$screen["ttl"];
?>
<tr>
<td><?php echo $counter?></td>
<td><?php echo $screen["th_district"];?></td>
<td><?php echo $screen["th_sname"];?></td>
<td><?php echo $screen["sc_name"];?></td>
<td><button class="btn btn-danger btn-sm openModal" data-thid='<?php echo $screen["thid"]?>' data-scid='<?php echo $index?>' data-screen='<?php echo $screen["sc_name"]?>' data-id='' data-count='' data-net='' data-gross='' data-time='' data-th='<?php echo $screen["th_sname"];?>'><i class="fa fa-plus"></i></button> <?php foreach($shows[$index] as $key=>$show){ echo "<button class='btn btn-success btn-sm openModal' data-thid='$screen[thid]' data-scid='$index' data-screen='$screen[sc_name]' data-id='$key' data-count='$show[cnt]' data-net='$show[net]' data-gross='$show[gross]' data-time='$show[time]' data-th='$screen[th_sname]'>".$show["time"]."</button> ";}?></td>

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
        <input type="hidden" name="action" value="mangerShow">
        <input type="hidden" name="saleId" id="saleId" >
        <input type="hidden" name="inptTh" id="inptTh" >
        <input type="hidden" name="inptSc" id="inptSc" > 
        <input type="hidden" name="inptMv" id="inptMv" value="<?php echo $_COOKIE["movieid"]?>" >
        <input type="hidden" name="inptDt" id="inptDt" value="<?php echo $date?>" >
      <div class="modal-body">
        <div id="overlay" >
    
<div class="col-xs-12 ">
    <div class="col-xs-4 padlr5 ">

    <div>
     <span class="fontw"> Date : 
 </span> <span class="" id="shdat">  </span>
    </div>
    
  </div>
  <div class="col-xs-4 padlr5 ">

    <div>
     <span class="fontw"> Movie : </span> <span class="colred" id="mvname">  </span>
    </div>
    
  </div>
   <div class="col-xs-4 padlr5 ">

    <div>
     <span class="fontw"> Screen :
 </span> <span class="" id="scname">  </span>
    </div>
    
  </div>
</div>

<div id="dispWrp">
    <div class="col-xs-12 pt10 form-group"> <label for="inptNet" class="col-sm-2 col-md-2">Show Time</label> <div class="col-sm-4 col-md-4"> <input class="form-control inptStime" name="inptStime" id="inptStime" placeholder="Show time" >  </div>
    <label for="inptSold" class="col-sm-2 col-md-2">Sold</label> <div class="col-sm-4 col-md-4"> <input class="form-control numeric" id="inptSold" name="inptSold" placeholder="Tickets Sold" >  </div>  </div>
    
    <div class="col-xs-12 pt10 form-group"> <label for="inptNet" class="col-sm-2 col-md-2">Total Net.</label> <div class="col-sm-4 col-md-4"> <input class="form-control numeric" id="inptNet" name="inptNet" placeholder="Net. Amount" >  </div> <label for="inptGross" class="col-sm-2 col-md-2">Total Gross</label> <div class="col-sm-4 col-md-4"> <input class="form-control numeric inptGross" name="inptGross" id="inptGross" placeholder="Gross Amount" >  </div> </div>
</div>

<div class="col-md-12" id="delWrap">
      <button type="button" class="btn btn-danger" id='btnDel'><i class="fa fa-trash"></i></button>
<button type="button" id="canDel" class="btn btn-sm btn-secondary">Cancel</button>      
<button type="button" class="btn btn-sm btn-danger" id='cnfDel'><i class="fa fa-trash"></i> Yes confirm delete</button>
  </div>
<hr>
<div class="clearfix"></div>

  </div>
  
      </div>
      <div class="modal-footer">
        
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn bg-green" id='btnUpdateDetail'>Save</button>
        <div id="pageNot" class="pt10"></div>
      </div>
  </form>
    </div>
  </div>
</div>

<a id="exprtTag" class="hide"></a>

<?php footer();
