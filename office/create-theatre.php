<?php
include("template.php");
head("Movieclick Distributions - Theatre Manager");
main_nav();
$thid=$_GET['thid'];
$thobj=new MysqliDb(HOST,USER,PWD,DB);
if($thid){
$thobj->where("th_id",$thid);
$thobj->where("th_status",9,"!=");
$thobj->join("mv_zone mz","mz.zn_id=mv_theatre.th_zone");
$single=$thobj->getOne("mv_theatre",null,"th_email,th_mobile,th_gst,th_pan,th_sname,th_address,th_town,th_zone,th_district,mz.zn_name");  
}
?>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/select2/select2.min.css">
<script src="<?php echo ROOT?>plugins/select2/select2.min.js"></script>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<style type="text/css">
  .rate-group{display: flex;margin-top: 5px;}
  .rate-group input:first-child{border-radius: 5px 0px 0px 5px;}
  .rate-group input{width: 70px;}
  .rate-group .btn{border-radius: 0px 5px 5px 0px;}
</style>

<script>
$(document).ready(function () {
$("#rateCalc").draggable(); 
//btnCalcRate inpsiNo inpAdmin inpGst inpEnt rateTxt
$(document).on("input",".inpsiNo,.inpAdmin,.inpGst,.inpEnt ",function(){
    val=this.value.replace("+","").replace(/ /g,'');
   newval=val.replace(/\D/g,'');
        if(isNaN(val)||newval=="" || val<0)
        {
            this.value=newval;
        }
try{
  adm=parseFloat($(".inpAdmin").val()?$(".inpAdmin").val():0);
  gst=parseFloat($(".inpGst").val()?$(".inpGst").val():0);
  ent=parseFloat($(".inpEnt").val()?$(".inpEnt").val():0);
  totval=(adm+gst+ent+5).toFixed(2);
  $("#curTot").html("Total : "+totval);
}
catch(exp){}
    });
$(document).on("click","#btnCalcRate",function(){
try{
  si=parseFloat($(".inpsiNo").val()?$(".inpsiNo").val():0);
  adm=parseFloat($(".inpAdmin").val()?$(".inpAdmin").val():0);
  gst=parseFloat($(".inpGst").val()?$(".inpGst").val():0);
  ent=parseFloat($(".inpEnt").val()?$(".inpEnt").val():0);
  totval=(adm+gst+ent+5);
  ob={};
  ob[0]=[];
  ob[1]=[];
  
  curval=$("#rateTxt").val();
  if(curval){
    jsn=$.parseJSON(curval);
    $.each(jsn,function(index,out){
      $.each(out,function(itr,elm){
        
    ob[index][itr]=elm;
      });
    
    })
  //ob[1].push(jsn)
  }
  arr={adm,gst,ent};
  if(ob[si]){
    key=ob[si].length;
  }
  else
  {
    key=0;
  }  
    console.log(key);
  //ob[si]={}
  //ob[si].push(arr)
  ob[si][key]=arr;
  $("#rateTxt").val(JSON.stringify(ob));
}catch(exp){console.log(exp);}
});     
$('#tblProducts').DataTable({
"paging": true,
"lengthChange": false,
"searching": true,
"ordering": true,
"info": true,
"autoWidth": false
});
$(".selItem").select2({width:"100%"});
optChanged();
$(document).on("change","#selDistrict,#selZone",optChanged);
function optChanged(){
zoneid=$("#selZone option:selected").data("id");  
$("#selDistrict option").hide();
$("#selDistrict option").each(function(index,dst){
  if($(dst).data("zone")==zoneid||$(dst).data("id")==""){
    $(this).show();
  }
});
dstid=$("#selDistrict option:selected").data("id");  
if(zoneid!=$("#selDistrict option:selected").data("zone")){
$("#selDistrict").val("");  
}
$("#selTown option").hide();
$("#selTown option").each(function(index,twn){
  if($(twn).data("id")==dstid||$(twn).data("id")==""){
    $(this).show();
  }
});
if(dstid!=$("#selTown option:selected").data("id")){
$("#selTown").val("");  
}
}
/*ADD ITEMS*/
$(document).on("click",".btnAdd",function(){
var thistr=$(this).closest('tr');  
var nexttr=$(thistr).next('tr');  
tr=thistr.clone();
tr.find("input,select").val("");
tr.find(".btnDelt").removeAttr("disabled");
newtr=tr.insertAfter(nexttr);
cltr=nexttr.clone();
cltr.find("input,select").val("");
cltr.find(".btnDeCls").data("delid","");
cltr.insertAfter(newtr);
});
/*ADD ITEMS ENDS*/
/*ADD Class*/
$(document).on("click",".btnAddCls",function(){
var thistr=$(this).closest('tr');  
tr=thistr.clone();
tr.find("input,select").val("");
tr.find(".btnDeCls").removeAttr("disabled");
tr.insertAfter(thistr);
});
/*ADD Class ENDS*/
if($("#selCatgry").val()=='3'){
  $("#txtCombo").prop("checked","checked");
 } 
$(document).on("change","#selCatgry",function(){  

});

$(document).on("change",".selItem",function(){
clstr=$(this).closest('tr');
typ=clstr.find(".selItem option:selected").data('typ');
clstr.find(".selUnit option").hide();
if(!clstr.find(".selUnit").val()){clstr.find(".selUnit option").hide();}
var cat=$(this).val();
clstr.find(".selUnit option[data-typ="+typ+"]").show();
});
delim=$(".imgSelect").data("dlimg")?0:1;

function imgErr(obj){
$(this)[0].$preview.addClass('has-error');
}


/*DELETE ITEMS*/
var delid="";
var delcls="";
$(document).on("click",".btnDelt",function(){
delid=$(this).data("delid");
$(this).closest('tr').next("tr").remove();
$(this).closest('tr').remove();
$( "<input type='hidden' name='delscreen[]' value="+delid+">" ).appendTo( "#frmTheatre" );
$(this).closest('tr').remove();
});
$(document).on("click",".btnDeCls",function(){
delcls=$(this).data("delid");
$(this).closest('tr').remove();
$( "<input type='hidden' name='delcls[]' value="+delcls+">" ).appendTo( "#frmTheatre" );
$(this).closest('tr').remove();
});
/*DELETE ITEMS ENDS*/

/*ADD PRODUCTS */
$(document).on("submit","#frmTheatre",function(e){
e.preventDefault();
valid=true;
//scrnId txtScName txtScExp selResln selDgtl chkThac  clsId txtClsname txtClsCnt 
$(".scrnId").each(function(key,elm){
  mytr=$(this).closest('tr');
  cltr=$(mytr).next("tr");
  cltr.find("tr").each(function(it,clsrw){
  $(this).find(".clsId").attr("name","clsId["+key+"][]");
  $(this).find(".txtClsname").attr("name","txtClsname["+key+"][]");
  $(this).find(".txtClsCnt").attr("name","txtClsCnt["+key+"][]");
  $(this).find(".txtClsRt").attr("name","txtClsRt["+key+"][]");

  });
});
//return false;
$(".has-error").removeClass("has-error");
/*$('.required').each(function () {
       if(!$(this).val()){
        valid=false;
       }
        });*/
var formValue = $('#frmTheatre').serialize();
$("#thMsg").html("");
msg="";
if(valid){
var ImageURL="";

$("#btnSave").attr("disabled","disabled").html("Please wait..");

$.ajax({
type: 'post',
data: formValue,
url: '<?php echo ROOT?>ajax/theatre-ajax.php',
success: function(data){
try{
    $("#btnSave").removeAttr("disabled").html("Save");
jsn=$.parseJSON(data);
if(jsn.status=='done'){
    $("#thMsg").html("<div class='text-success'>"+data.msg+"</div>");
    location.reload();
}
}catch(exp){}
},error:function(asd,asdasd,err){console.log(err)}
});
}else{
$("#thMsg").html("<div class='text-danger'>Please check all required inputs</div>");
}


});

});
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<section class="content-header">
<h1>Theatre</h1>
<ol class="breadcrumb">
<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
<li class="active"><?php echo $thid?"Create":"Update"?> Theatres</li>
</ol>
</section>

<!-- Main content -->
<section class="content">
<div id="rateCalc">

<div class="box box-danger box-solid">
<div class="box-header with-border" style="cursor:move;">
<h3 class="box-title">Rate Calculator</h3>

<div class="box-tools pull-right">

<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
</button>
</div>
</div>
<!-- /.box-header -->
<div class="box-body">
<div id="shWrapper">
  <h3 id="curTot">Total : </h3>
<div class="rate-group">
  <input type="text" class="form-control inpsiNo" placeholder="Series" >
  <input type="text" class="form-control inpAdmin" placeholder="Admin" >
  <input type="text" class="form-control inpGst" placeholder="GST" >
  <input type="text" class="form-control inpEnt" placeholder="Ent.">
<button class="btn btn-danger" id="btnCalcRate" >+</button></div>

</div>
<div>
  <textarea class="form-control" id="rateTxt"></textarea>
</div>

</div>

<!-- /.box-body -->
</div>
<!-- /.box -->
</div>
<div class="row">
<div class="col-xs-12">
<div class="box">

<div class="box-body">
<div class='col-md-12'>
<form class="form-horizontal" id="frmTheatre">
<input type="hidden" name="action" value="manageTheatre">
<input type="hidden" name="thid" value="<?php echo $single['th_id'] ?>">

<div id="thMsg"></div>
<div class="box-body">
<span id="crtWraper">
<div class="form-group">
<label for="txtpdtnm" class="col-sm-2 col-md-1">Name</label>

<div class="col-sm-4 col-md-3">
<input class="form-control" id="txtThName" name="txtThName" value="<?php echo $single['th_sname']?>" placeholder="Theatre Name"> 
</div>

<label for="txtPdtno" class="col-sm-2 col-md-1 col-md-offset-1">Contact No</label>
<div class="col-sm-4 col-md-2">
<input class="form-control" id="txtThMob" name="txtThMob" value="<?php echo $single['th_mobile']?>" Place Holder='Contact number'> 
</div>
<label for="txType" class="col-sm-1 col-md-1 col-md-offset-1">Email ID</label>

<div class="col-sm-2 col-md-2">
<input type="text" id="txtThEmail" name="txtThEmail" class="form-control" placeholder="Email ID" value="<?php echo $single['th_email']?>"/>
</div>

</div>

<div class="form-group">
  <label for="selZone" class="col-sm-2 col-md-1">Zone<span class="text-danger">*</span></label>

<div class="col-sm-4 col-md-3">
<select class="form-control required" id="selZone" name="selZone">
<option  value='' data-id="">Select zone</option>  
<?php 
$thobj->where("zn_status",0);
$zons=$thobj->get("mv_zone",null,"zn_name,zn_id");
foreach($zons as $zone){
$selected=$single["zn_name"]==$zone["zn_name"]?"selected='selected'":"";
echo "<option data-id='$zone[zn_id]' $selected value='$zone[zn_id]'>$zone[zn_name]</option>"; 
}
?>
</select> 

</div>


<label for="selDistrict" class="col-sm-2 col-md-1 col-md-offset-1">District</label>
<div class="col-sm-4 col-md-2">
<select class="form-control required" id="selDistrict" name="selDistrict">
<option  value='' data-id="">Select District</option>  
<?php 
$thobj->where("dst_status",0);
$districts=$thobj->get("mv_district",null,"zn_id,dst_name,dst_id");
foreach($districts as $dst){
$selected=$single["th_district"]==$dst["dst_name"]?"selected='selected'":"";
echo "<option data-zone='$dst[zn_id]' data-id='$dst[dst_id]' $selected value='$dst[dst_name]'>$dst[dst_name]</option>"; 
}
?></select> 
</div>
<label for="selTown" class="col-sm-1 col-md-1 col-md-offset-1">Town</label>

<div class="col-sm-2 col-md-2">
<select class="form-control required" id="selTown" name="selTown">
<option  value='' data-id="">Select Town</option>  
<?php 
$thobj->where("tn_status",0);
$towns=$thobj->get("mv_town",null,"dst_id,tn_name");
foreach($towns as $town){
$selected=$single["th_town"]==$town["tn_name"]?"selected='selected'":"";
echo "<option data-id='$town[dst_id]' $selected value='$town[tn_name]'>$town[tn_name]</option>"; 
}
?></select></div>

</div>

<div class="form-group">
<label for="txtThAddr" class="col-sm-2 col-md-1">Address<span class="text-danger">*</span></label>

<div class="col-sm-4 col-md-3">
<textarea class="form-control" id="txtThAddr" name="txtThAddr" placeholder="Address of the theatre"><?php echo $single['th_address']?></textarea>
</div>
<label for="txtThPan" class="col-sm-1 col-md-1 col-md-offset-1">PAN NO</label>

<div class="col-sm-2 col-md-2">
<input class="form-control" id="txtThPan" name="txtThPan" value="<?php echo $single['th_pan'] ?>" autocomplete="off" placeholder='PAN number of theatre'/>
</div>

<label for="txtThgst" class="col-sm-1 col-md-1 col-md-offset-1 ">GST NO</label>

<div class="col-sm-2 col-md-2">
<input class="form-control required" id="txtThgst" name="txtThgst" value="<?php echo $single["th_gst"];?>" autocomplete="off" placeholder="GST number">
</div>


</div>


</span>

<div class="table-responsive col-md-12 no-padding">
<table class="table table-stripped table-bordered tblinpt">
<thead>
<tr>
<th class='col-md-3'>Screen Name</th>
<th class='col-md-2'>Experience</th>
<th class='col-md-1'>Resolution</th>
<th class='col-md-1'>Provider</th>
<th class='col-md-1'>AC/Non AC</th>
<th class='col-md-1'>Tools</th>
</tr>
</thead>
<tbody id="tbdy">
<?php 
$thobj->where("rs_status",0);
$rslns=$thobj->get("mv_resolution",null,"rs_name");

$thobj->where("ex_status",0);
$exps=$thobj->get("mv_experience",null,"ex_name");

$thobj->where("dg_status",0);
$dgtls=$thobj->get("mv_digital",null,"dg_name");


if($thid){
  $thobj->where("sc.th_id",$thid);
  $thobj->where("sc.sc_status",9,"!=");
  $thobj->join("mv_class cl","cl.sc_id=sc.sc_id AND cl.cl_status!=9","LEFT");
  $scres=$thobj->get("mv_screen sc",null,"sc.sc_id,cl.cl_id,sc.sc_name,sc.sc_digital,sc.sc_ac,sc.sc_exp,sc.sc_resolution,cl.cl_count,cl.cl_name,cl.cl_rate");
if($thobj->count){
  foreach($scres as $sc){
    $screens[$sc["sc_id"]]=Array("sc_id"=>$sc["sc_id"],"sc_name"=>$sc["sc_name"],"sc_digital"=>$sc["sc_digital"],"sc_ac"=>$sc["sc_ac"],"sc_exp"=>$sc["sc_exp"],"sc_resolution"=>$sc["sc_resolution"]);
    $classes[$sc["sc_id"]][]=Array("cl_id"=>$sc["cl_id"],"cl_name"=>$sc["cl_name"],"cl_count"=>$sc["cl_count"],"rate"=>$sc["cl_rate"]);
  }}else{
  $screens[]=Array("0"); 
  $classes[0][0]=Array(0);
  }
}
else{
 $screens[]=Array("0"); 
 $classes[0][0]=Array(0); 
}	
foreach($screens as $sindex=>$screen){
$disbl=$key==0?"disabled='disabled'":"";
?>
<tr>
<td ><input type="hidden" name="scrnId[]" value="<?php echo $screen["sc_id"]?>" class="scrnId">
	<input type="text" name="txtScName[]" class="form-control txtScName" value="<?php echo $screen["sc_name"]?>">
  </td>
<td ><select name='txtScExp[]' class="form-control required txtScExp" >
<option value=''>Select Experience</option>
<?php 

foreach($exps as $exp){
$selected=$screen["sc_exp"]==$exp["ex_name"]?"selected='selected'":"";
echo "<option  $selected value='$exp[ex_name]'>$exp[ex_name]</option>"; 
}
?>

</select></td>

<td>
<select name='selResln[]' class="form-control selResln required" >
<option value='' >Select Resolution</option>
<?php 


foreach($rslns as $rsl){
$selected=$screen["sc_resolution"]==$rsl["rs_name"]?"selected='selected'":"";
echo "<option $selected value='$rsl[rs_name]'>$rsl[rs_name]</option>"; 
}
?>

</select></td>
<td><select name='selDgtl[]' class="form-control selDgtl required" >
<option value='' >Digital cinema provider</option>
<?php 
foreach($dgtls as $dgt){
$selected=$screen["sc_digital"]==$dgt["dg_name"]?"selected='selected'":"";
echo "<option $selected value='$dgt[dg_name]'>$dgt[dg_name]</option>"; 
}
?>

</select></td>
<td><input type="checkbox" name="chkThac[]" class="checkbox chkThac" value="1" <?php echo $screen["sc_ac"]==1?"checked='checked'":""?> ></td>
<td><button type="button" class='btn btn-sm btn-danger btnDelt'  data-delid="<?php echo $screen['sc_id'] ?>"  <?php echo $disbl ?>><i class="fa fa-trash-o"></i></button> 
<button type="button" class='btn btn-sm btn-primary btnAdd' ><i class="fa fa-plus"></i></button></td>
</tr>

<tr>
  <td colspan="5">
    <table class="table table-stripped table-bordered tblinpt">
      <tr><th>Class</th><th>Capacity</th><th>Rates</th><th>Action</th></tr>

 <?php 
  $cldsble="disabled='disabled'";
  foreach($classes[$sindex] as $class){
    ?>
      <tr> 
<td ><input type="hidden" name="clsId[][]" value="<?php echo $class['cl_id']?>" class="clsId">
  <input type="text" name="txtClsname[][]" value="<?php echo $class['cl_name']?>" class="form-control txtClsname">
  </td>
  <td><input type="text" name="txtClsCnt[][]" class="form-control numeric txtClsCnt" value="<?php echo $class['cl_count']?>"></td>
<td>
  <textarea name="txtClsRt[][]" class="form-control txtClsRt" ><?php echo $class['rate']?></textarea>
</td>
  <td><button type="button" class='btn btn-sm btn-danger btnDeCls'  data-delid="<?php echo $class['cl_id'] ?>"  <?php echo $cldsble ?>><i class="fa fa-trash-o"></i></button> 
<button type="button" class='btn btn-sm btn-primary btnAddCls' ><i class="fa fa-plus"></i></button></td>
</tr>
<?php $cldsble="";  } ?>
</table>

  </td>
  <td></td>
</tr>  
<?php $key++; }?>
</tbody>
</table>
</div>
<div class="col-md-2 no-padding">

</div>

</div><?php echo check_access("create_theatre",'<button  class="btn btn-primary pull-right " id="btnSave"><i class="fa fa-save"></i> Save</button>');?>
</form>
</div>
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
</div>
<!-- /.content-wrapper -->
<?php footer();