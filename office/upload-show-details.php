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
var jsclass={};
var jsrate={}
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
$(".tpckr").flatpickr({enableTime: true,
    noCalendar: true,
    dateFormat: "h:i K",
    disableMobile:true});
clicked=false;
shid="";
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
     data: {"action": 'delTick',"delid":shid},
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
    shid=$(this).data("id");
    thname=$(this).data("th");
    scname=$(this).data("screen");
    mvnm=$(".selCookMov option:selected").html();
    scid=$(this).data("scid");
    thid=$(this).data("thid");
    stime=$(this).data("time");
    //mangerShow shid selTheatre selScreen selMovie txtdt btnUpdateDetail
    var isedit=shid?true:false;
    if(isedit){
    $("#delWrap,#btnDel").show();
    }
    //delWrap btnDel cnfDel
    $("#mdlShowDetailLabel").html("Show details at "+thname);
    $("#shid").val(shid);
    $("#selTheatre").val(thid);
    $("#selScreen").val(scid);
    $("#txtStime").val(stime);
    /*$("#inptStime").val(stime);
    $("#inptSold").val(cnt);
    $("#inptNet").val(net);
    $("#inptGross").val(gross);*/

    $("#scname").html(scname);
    $("#mvname").html(mvnm);
    $.ajax({
  url: '<?php echo ROOT?>ajax/rep-ajax.php',
  type: 'POST',
  data: {"action": 'getSoldCls',"scid":scid,"shid":shid},
})
.done(function(resposne) {
  try{
    jsn=$.parseJSON(resposne);
    if(jsn.status=='logout'){
      $("<div style='clear:both' class='alert alert-danger'>").html(jsn.msg).appendTo("#pageNot");
  return false;
    }
    jsclass=jsn.classes;
    jsrate=jsn.tickets;
    if(jsn.status=="done"){
    drowClass();    
    $("#mdlShowDetail").modal("show");
}
}catch(exp){console.log(exp)}})
  });
function drowClass(){
$("#btnConfirm").hide();
$("#clsWrpr").html("");
if(Object.keys(jsclass).length)
{
  loopclass=jsclass;
  $.each(loopclass,function(index,cl){
    /*console.log(cls)
  $.each(cls,function(key,cl){*/
wrpr=$("<div class='row classrow'>").appendTo("#clsWrpr");
//$("<div class='fontw col-md-12 clsdisp'>").html(cl.name).appendTo(wrpr);
admwrp=$("<div class='col-md-6 col-xs-6 padr5'>").appendTo(wrpr);
$('<label></label>').html("Rate : "+cl.name).appendTo(admwrp);
curate=jsrate?jsrate[index]["rate"]:"";
cucnt=jsrate?jsrate[index]["cnt"]:"";
if(cl.rate){
  try{
actrate=$.parseJSON(cl.rate)[0];
ratelen=actrate.length;
ratesel=$("<select name='clsadmin[]' class='form-control inputsty inptadmin' >").appendTo(admwrp);
if(ratelen>1){
  $("<option value=''>").html("Ticket Charge").appendTo(ratesel);

}
$(actrate).each(function(ind,itm){
  jsnrate=JSON.stringify(itm);
  cladmin=itm.adm?parseFloat(itm.adm):0;
  clgst=itm.gst?parseFloat(itm.gst):0;
  clent=itm.ent?parseFloat(itm.ent):0;
  cltot=cladmin+clgst+clent+5;
  $("<option value='"+jsnrate+"'>").html(cltot).appendTo(ratesel);
    
  });
  }catch(exp){
    console.log(exp)
  }
 ratesel.find("option").each(function(key,itm){
    if(curate==$(this).html()){
      $(this).attr("selected","selected");
    }
 });
}else{
   
$("<input type='number' name='clsadmin[]' class='form-control inputsty numeric inptadmin' placeholder='Ticket Charge'>").val(curate).appendTo(admwrp);
}

fldwrp=$("<div class='col-md-6 col-xs-6 padl5 '>").appendTo(wrpr);
$('<label></label>').html("Sold : "+cl.name).appendTo(fldwrp);
$("<input type='hidden' name='clsid[]'>").val(index).appendTo(fldwrp);
$("<input type='number' name='clscnt[]' class='form-control inputsty numeric inptsold' placeholder='No. of Tickets'>").val(cucnt).appendTo(fldwrp);
  /*});*/
$("#btnConfirm").show();
});}

  }
$(document).on("click","#btnConfirm",function(e){
    e.preventDefault();
    $("#pageNot").html("");
    btn=$(this);
    btn.attr("disabled","disabled").html("Please wait..");
    $.ajax({
      url: '<?php echo ROOT?>ajax/rep-ajax.php',
      type: 'post',
      data: $("#frmshwdet").serialize(),
    })
    .done(function(response) {
    btn.removeAttr("disabled").html("Save");
jsnresp=$.parseJSON(response);
if(jsnresp.status=='done'){
  $("<div style='clear:both' class='alert alert-success'>").html("Show details submitted succesfully").appendTo("#pageNot");
  location.reload();
  //window.location.href='<?php echo ROOT?>rep/previous-records';
}

if(jsnresp.status=='exist'){
  $("<div style='clear:both' class='alert alert-danger'>").html(jsnresp.msg).appendTo("#pageNot");
setTimeout(function(){$("#pageNot").html("");},3000);
}

if(jsnresp.status=='logout'){
  $("<div style='clear:both' class='alert alert-danger'>").html(jsnresp.msg).appendTo("#pageNot");
setTimeout(function(){location.reload()},3000);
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
        <?php  $movobj=new MysqliDb(HOST,USER,PWD,DB); 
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
$distqry=$_SESSION['DIST']?" AND td.dist_id =$_SESSION[DIST]":"";
$dcobj->join("mv_theatre th","sc.th_id=th.th_id");
if($_SESSION['DIST']){
$dcobj->join("mv_usertheatre ut","th.th_id=ut.th_id");
$dcobj->where("ut.u_id",$_SESSION["LOGGED"]);
}

$dcobj->join("mv_mvtheatre mt","th.th_id=mt.th_id AND mt.dist_id='$_SESSION[DIST]' AND mt.mm_id='$_COOKIE[movieid]'");
$dcobj->join("mv_show sh","sh.mv_id=mt.mv_id AND sh.sc_id=sc.sc_id AND sh.sh_date LIKE '$date%'","LEFT");
$dcobj->join("mv_district ds","ds.dst_id=th.th_district","LEFT");
$dcobj->orderBy("ds.dst_id,th.th_sname,sh.sh_ftime","ASC");
$res=$dcobj->get("mv_screen sc",null,"sc.sc_id,sc.sc_name,th.th_sname,th.th_id,ds.dst_name as th_district,th.th_town,DATE_FORMAT(sh.sh_ftime,'%h:%i %p') as shtime,sh.sh_id");
//echo $dcobj->getLastQuery();
foreach($res as $data){
$screens[$data["sc_id"]]=Array("thid"=>$data["th_id"],"sc_name"=>$data["sc_name"],"th_sname"=>$data["th_sname"],"th_district"=>$data["th_district"],"th_town"=>$data["th_town"]);
if($data["sh_id"])
{$shows[$data["sc_id"]][$data["sh_id"]]=Array("time"=>$data["shtime"]);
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
<th width="10%" >Town</th>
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
<td><?php echo $screen["th_town"];?></td>
<td><?php echo $screen["th_sname"];?></td>
<td><?php echo $screen["sc_name"];?></td>
<td><button class="btn btn-danger btn-sm openModal" data-thid='<?php echo $screen["thid"]?>' data-scid='<?php echo $index?>' data-screen='<?php echo $screen["sc_name"]?>' data-id='' data-th='<?php echo $screen["th_sname"];?>'><i class="fa fa-plus"></i></button>
 <?php foreach($shows[$index] as $key=>$show){ echo "<button class='btn btn-success btn-sm openModal' data-thid='$screen[thid]' data-scid='$index' data-screen='$screen[sc_name]' data-id='$key' data-count='$show[cnt]' data-time='".$show["time"]."' data-th='$screen[th_sname]'>".$show["time"]."</button> ";}?></td>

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
      
      <form name="frmshwdet" id="frmshwdet" method="post" >
  <input type="hidden" name="action" value="inputData">
        <input type="hidden" name="shid" id="shid" >
        <input type="hidden" name="selTheatre" id="selTheatre" >
        <input type="hidden" name="selScreen" id="selScreen" > 
        
        <input type="hidden" name="txtdt" id="txtdt" value="<?php echo $date?>" >
      <div class="modal-body">
        

<div class="col-xs-12 text-left ">

 <div class="row">
  <div class="col-md-6">
  <div class="form-group">
    <label for="shdat">Date</label>
    <span class="form-control" id="shdat">  </span>
  </div>
  </div> 
  <div class="col-md-6">
  <div class="form-group">
    <label for="shdat">Time</label>
    <input type="text" name="txtStime" id="txtStime" class="form-control tpckr" placeholder="Showtime">
  </div>
  </div>

</div> 
<div class="row">
  <div class="col-md-6">
  <div class="form-group">
    <label for="selMovie">Movie</label>
    <select class="form-control" name="selMovie" id="selMovie">
      <?php 
$dcobj->where("mv.mm_id",$_COOKIE['movieid']);
$movies=$dcobj->get("mv_movie mv",null,"mv.mv_id,mv_title,mv_lang,mv_3d"); 
foreach($movies as $mv){
echo "<option value='".$mv["mv_id"]."'>"."[".$LANGAR[$mv["mv_lang"]]." ".$VERSIONAR[$mv["mv_3d"]]."] $mv[mv_title]"."</option>";
}

      ?>
      
    </select>
  </div>
  </div> 
  <div class="col-md-6">
  <div class="form-group">
    <label for="shdat">Screen</label>
    <span class="form-control" id="scname">  </span>
  </div>
  </div>
</div> 

<div style="clear: both;"></div>
<div id="clsWrpr"></div>




</div>
<div class="clearfix"></div>
        <div class="col-md-12" id="delWrap">
      <button type="button" class="btn btn-danger" id='btnDel'><i class="fa fa-trash"></i></button>
<button type="button" id="canDel" class="btn btn-sm btn-secondary">Cancel</button>      
<button type="button" class="btn btn-sm btn-danger" id='cnfDel'><i class="fa fa-trash"></i> Yes confirm delete</button>
  </div>
<hr>
  
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn bg-green" id='btnConfirm'>Save</button>
        <div id="pageNot" class="pt10"></div>
      </div>
  </form>
    </div>
  </div>
</div>

<a id="exprtTag" class="hide"></a>

<?php footer();
