<?php
include("template.php");
head("Movieclick Distribution System - Representative list");
main_nav();


?>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script>
$(function () {
$('#tblRep').DataTable({
"paging": true,
"lengthChange": false,
"searching": true,
"ordering": true,
"info": true,
"autoWidth": false,
"pageLength": 50
});
//btnEmploy 
//
$(document).on("submit","#frmRepPwd",function(frm){
	frm.preventDefault();
$.ajax({"url":"<?php echo ROOT?>ajax/common-ajax.php",type:'post',data:$("#frmRepPwd").serialize(),success:function(returnData){
console.log(returnData);	
try{
jsn=$.parseJSON(returnData);
if(jsn.status=="done")
{location.reload();}	
}catch(exp){}
}
});	

});
$(document).on("click","#btnEmploy",function(evt){
valid=true;
$("#emplMsg").html("");
$("#frmRep .has-error").removeClass("has-error");
if(!$("#txtRname").val())
{
$("#txtRname").parent().addClass("has-error")
valid=false;
}


if(!$("#txtMobile").val())
{
$("#txtMobile").parent().addClass("has-error")
valid=false;
}
if(!$("#txtEmail").val())
{
$("#txtEmail").parent().addClass("has-error")
valid=false;
}

if(!$("#txtAddr").val())
{
$("#txtAddr").parent().addClass("has-error")
valid=false;
}

if(valid)
{

$.ajax({"url":"<?php echo ROOT?>ajax/common-ajax.php",type:'post',data:$("#frmRep").serialize(),success:function(returnData){
try{
resparray=$.parseJSON(returnData);
if(resparray.status=="exists"){
dv=$("<div>").addClass("callout callout-danger").html("Specified Mobile no already in use");
$("#emplMsg").html(dv);	
}
if(resparray.status=="done")
{
dv=$("<div>").addClass("callout callout-success").html("Representative details updated successfully");
$("#emplMsg").html(dv);
location.reload();
}


}catch(err){}

}
});
}
else
{
dv=$("<div>").addClass("callout callout-danger").html("Please check all inputs");
$("#emplMsg").html(dv);

}
});
$('#pwdModal').on('show.bs.modal', function(e) {
$("#empIdPwd").val($(e.relatedTarget).data('id'));
$("#pwdTitle").html("Change Password of "+$(e.relatedTarget).data('title'));
});
/*EMPLOYEES MODAL*/

$('#emplModal').on('show.bs.modal', function(e) {
$("#emplMsg").html("");	
$("#rId").val($(e.relatedTarget).data('id'));
$("#txtRname").val($(e.relatedTarget).data('title'));
$("#txtCperson").val($(e.relatedTarget).data('person'));
$("#txtMobile").val($(e.relatedTarget).data('phone'));
$("#txtEmail").val($(e.relatedTarget).data('email'));
$("#txtAddr").val($(e.relatedTarget).data('addr'));
$("#selType").val($(e.relatedTarget).data('typ'));
$("#selDist").val($(e.relatedTarget).data('dist'));

$(".modal-title").html($(e.relatedTarget).data('id')?"Update Representatives":"Create Representatives")
// $('.debug-url').html('Delete URL: <strong>' + $(this).find('.btn-ok').attr('href') + '</strong>');
});
/*EMPLOYEES MODAL ENDS*/
});
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<section class="content-header">
<h1>Representatives      </h1>
<ol class="breadcrumb">
<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
<li class="active">Representatives</li>
</ol>
</section>

<!-- Main content -->
<section class="content">

<div class="row">
<div class="col-xs-12">
<div class="box">

<div class="box-body">

<button class="btn btn-primary" data-toggle="modal" data-target="#emplModal" id="modalLouncher">Create Representative</button>
<?php
$robj=new MysqliDb(HOST,USER,PWD,DB); 
$displdeleted=$_GET["admin"];
if(!$displdeleted){
$robj->where('r_status',9,"!=");}
if($_SESSION["UTYPE"]!="8"){
$robj->where("JSON_CONTAINS(r_dist,$_SESSION[UTYPE])");	
}
$robj->join("mv_distributor d","JSON_CONTAINS(r.r_dist,CAST(d.dist_id AS CHAR))","LEFT");
$robj->groupBy('r.r_id');
$robj->orderBy('r_name',"ASC");
$emparr=$robj->get("mv_rep r",null,"r.r_id,r.r_name,r.r_email,r.r_mobile,r.r_address,r.r_dist,GROUP_CONCAT(d.dist_name) as dst");
//echo $_SESSION["UTYPE"].$robj->getLastQuery();
if($robj->count){
?>
<table id="tblRep" class="table table-bordered table-hover">
<thead>
<tr>
<th>Si NO</th>
<th>Distributor</th>
<th>Name</th>
<th>Contact No</th>
<th>Email Id</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php 
foreach ($emparr as $key => $empl) {
?>
<tr>
<td><?php echo $key+1;?></td>
<td><?php echo $empl["dst"]?></td>
<td><?php echo $empl["r_name"]?></td>
<td><?php echo $empl["r_mobile"]?></td>
<td><?php echo $empl["r_email"]?></td>
<td>
<a class="btn btn-info btn-sm" data-toggle="modal" data-target="#pwdModal" data-title="<?php echo $empl["r_name"]?>" data-id="<?php echo $empl["r_id"]?>" ><i class="fa fa-pencil-square-o" data-toggle="tooltip" title="Change Password" data-placement = "top"></i>Change Pwd</a>
	<a class="btn btn-info btn-sm" data-toggle="modal" data-target="#emplModal" data-id="<?php echo $empl["r_id"]?>" data-title="<?php echo $empl["r_name"]?>" data-phone="<?php echo $empl["r_mobile"]?>"  data-email="<?php echo $empl["r_email"]?>" data-dist="<?php echo $empl["r_dist"]?>" data-addr="<?php echo $empl["r_address"]?>" data-typ="<?php echo $empl["u_type"]?>"><i class="fa fa-pencil-square-o" data-toggle="tooltip" title="Edit" data-placement = "top"></i></a>
<a class="btn bg-maroon btn-sm" data-type="rep" data-title="Representatives" data-toggle="modal" data-target="#delConDlg" data-delid="<?php echo $empl["r_id"]?>" ><i class="fa fa-trash-o" data-toggle="tooltip" title="Remove" data-placement = "top"></i></a></td>
</tr>
<?php }?>

</tbody>

</table>
<?php }  else {  ?>
<div class="callout callout-danger row">
<h4><i class="icon fa fa-warning"></i> Alert!</h4>
Oops No Representatives to display.
</div>

<?php } ?>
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
<!-- Supplier modal -->
<div class="modal" id="emplModal">
<div class="modal-dialog">
<div class="modal-content">
<form class="form-horizontal" id="frmRep">
<input type="hidden" name="action" value="rep">
<input type="hidden" name="rId" id="rId">
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">×</span></button>
<h4 class="modal-title">Create Representative</h4>
</div>
<div class="modal-body">
<div id="emplMsg"></div>
<div class="box-body">
<?php if($_SESSION['UTYPE']==8){?>
<div class="form-group">
<label for="selDist" class="col-sm-4 control-label">Distributor</label>
<div class="col-sm-8">
<select class="form-control" name="selDist[]" id="selDist">
<option value="">Select</option>
<?php 
$dstar=$robj->get("mv_distributor",null,"dist_id,dist_name");
foreach ($dstar as $key => $dst) {
	echo "<option value='$dst[dist_id]'>$dst[dist_name]</option>";
}
?>	
</select>
</div>
</div>
<?php }else {echo "<input type='hidden' name='selDist[]' value='".$_SESSION["DIST"]."'>"; }?>	
<div class="form-group">
<label for="txtRname" class="col-sm-4 control-label">Name</label>

<div class="col-sm-8">
<input class="form-control" id="txtRname" name="txtRname" placeholder="Representative Name" type="text">
</div>
</div>

<div class="form-group">
<label for="txtMobile" class="col-sm-4 control-label">Username/Mobile Number</label>

<div class="col-sm-8">
<input class="form-control" id="txtMobile" name="txtMobile" placeholder="Contact number " type="text">
</div>
</div>
<div class="form-group">
<label for="txtEmail" class="col-sm-4 control-label">Email ID</label>

<div class="col-sm-8">
<input class="form-control" id="txtEmail" name="txtEmail" placeholder="Email ID" type="email" >
</div>
</div>
<div class="form-group">
<label for="txtAddr" class="col-sm-4 control-label">Address</label>

<div class="col-sm-8">
<textarea class="form-control" id="txtAddr" name="txtAddr" placeholder="Address" ></textarea> 
</div>
</div>



</div>


</div>
<div class="modal-footer">
<button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
<button type="button" class="btn btn-primary" id="btnEmploy">Save changes</button>
</div>
</form>
</div>
<!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>
<!-- Representatives modal ends -->
<!-- CHANGE PASSWORD -->
<div class="modal" id="pwdModal">
<div class="modal-dialog">
<div class="modal-content">
<form class="form-horizontal" id="frmRepPwd">
<input type="hidden" name="action" value="repPwd">
<input type="hidden" name="empIdPwd" id="empIdPwd">
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">×</span></button>
<h4 class="modal-title" id="pwdTitle">Create Representative</h4>
</div>
<div class="modal-body">
<div id="emplPwdMsg"></div>
<div class="box-body">
<div class="form-group">
<label for="txtRname" class="col-sm-4 control-label">Password</label>

<div class="col-sm-8">
<input class="form-control" id="txtEmpPwd" name="txtEmpPwd" placeholder="Password" type="password">
</div>
</div>

</div>


</div>
<div class="modal-footer">
<button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
<button class="btn btn-primary" id="btnEmployPwd">Update</button>
</div>
</form>
</div>
<!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>
<!-- CHANGE PASSWORD ENDS -->
<?php footer();