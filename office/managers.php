<?php
include("template.php");
head("Movieclick Distribution System - Employee list");
main_nav();
?>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script>
$(function () {
$('#tblEmply').DataTable({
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
$(document).on("submit","#frmEmplyPwd",function(frm){
frm.preventDefault();
$.ajax({"url":"<?php echo ROOT?>ajax/common-ajax.php",type:'post',data:$("#frmEmplyPwd").serialize(),success:function(returnData){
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
$("#frmEmply .has-error").removeClass("has-error");
if(!$("#txtEmpnm").val())
{
$("#txtEmpnm").parent().addClass("has-error")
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

$.ajax({"url":"<?php echo ROOT?>ajax/common-ajax.php",type:'post',data:$("#frmEmply").serialize(),success:function(returnData){
try{
console.log(returnData);
resparray=$.parseJSON(returnData)    
if(resparray.status=="done")
{
dv=$("<div>").addClass("callout callout-success").html("Manager details updated successfully");
$("#emplMsg").html(dv);
location.reload();
}


}catch(err){}

}
});
}
else
{
dv=$("<div>").addClass("callout callout-warning").html("Please check all inputs");
$("#emplMsg").html(dv);

}
});
$('#pwdModal').on('show.bs.modal', function(e) {
$("#empIdPwd").val($(e.relatedTarget).data('id'));
$("#pwdTitle").html("Change Password of "+$(e.relatedTarget).data('title'));
});
/*EMPLOYEES MODAL*/

$('#emplModal').on('show.bs.modal', function(e) {
$("#uId").val($(e.relatedTarget).data('id'));
$("#txtEmpnm").val($(e.relatedTarget).data('title'));
$("#txtCperson").val($(e.relatedTarget).data('person'));
$("#txtMobile").val($(e.relatedTarget).data('phone'));
$("#txtEmail").val($(e.relatedTarget).data('email'));
$("#txtAddr").val($(e.relatedTarget).data('addr'));
$("#selType").val($(e.relatedTarget).data('typ'));
$("#selDist").val($(e.relatedTarget).data('dist'));

$(".modal-title").html($(e.relatedTarget).data('id')?"Update Manager":"Create Manager")
// $('.debug-url').html('Delete URL: <strong>' + $(this).find('.btn-ok').attr('href') + '</strong>');
});
/*EMPLOYEES MODAL ENDS*/
});
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<section class="content-header">
<h1>Managers      </h1>
<ol class="breadcrumb">
<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
<li class="active">Managers</li>
</ol>
</section>

<!-- Main content -->
<section class="content">

<div class="row">
<div class="col-xs-12">
<div class="box">

<div class="box-body">


<?php
echo check_access("create_manager",'<button class="btn btn-primary" data-toggle="modal" data-target="#emplModal" id="modalLouncher">Create Manager</button>');
$pwdperm=check_access("manager_pwd");
$editperm=check_access("edit_manager");
$delperm=check_access("delete_manager");
$thperm=check_access("manager_theatres");

$empobj=new MysqliDb(HOST,USER,PWD,DB); 
$displdeleted=$_GET["admin"];
if(!$displdeleted){
$empobj->where('u_status',9,"<>");}
if($_SESSION["UTYPE"]!=8){
$empobj->where("dist_id",$_SESSION["DIST"]);	
}
$empobj->orderBy('u_type',"ASC");
$empobj->join("mv_utype ut","ut.ut_id=u_type");
$empobj->join("mv_distributor ds","ds.dist_id=mu.dist_id","LEFT");
$emparr=$empobj->get("mv_user mu",null,"mu.u_id,mu.u_name,mu.u_type,mu.u_email,mu.u_phone,mu.u_address,mu.dist_id,ut.ut_name,ds.dist_name");
if($empobj->count){
?>
<table id="tblEmply" class="table table-bordered table-hover">
<thead>
<tr>
<th>Si NO</th>
<th>Name</th>
<th>Emp. Roll</th>
<th>Distributor</th>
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
<td><?php echo $empl["u_name"]?></td>
<td><?php echo $empl["ut_name"]?></td>
<td><?php echo $empl["dist_name"]?:"--"?></td>
<td><?php echo $empl["u_phone"]?></td>
<td><?php echo $empl["u_email"]?></td>
<td>
<?php if($pwdperm){?>
<a class="btn btn-info btn-sm" data-toggle="modal" data-target="#pwdModal" data-title="<?php echo $empl["u_name"]?>" data-id="<?php echo $empl["u_id"]?>" ><i class="fa fa-pencil-square-o" data-toggle="tooltip" title="Change Password" data-placement = "top"></i>Change Pwd</a> <?php }if($editperm){?>
<a class="btn btn-info btn-sm" data-toggle="modal" data-target="#emplModal" data-id="<?php echo $empl["u_id"]?>" data-title="<?php echo $empl["u_name"]?>" data-phone="<?php echo $empl["u_phone"]?>"  data-email="<?php echo $empl["u_email"]?>" data-dist="<?php echo $empl["dist_id"]?>" data-addr="<?php echo $empl["u_address"]?>" data-typ="<?php echo $empl["u_type"]?>"><i class="fa fa-pencil-square-o" data-toggle="tooltip" title="Edit" data-placement = "top"></i></a> <?php } if($thperm){?>
<a class="btn bg-primary btn-sm" data-toggle="tooltip" title="List of Theatres" data-placement = "top" href="<?php echo ADMINROOT."manager-theatres?manager=".$empl["u_id"]?>" ><i class="fa fa-list" ></i></a> <?php } if($delperm){?> <a class="btn bg-maroon btn-sm" data-type="employees" data-title="Manager" data-toggle="modal" data-target="#delConDlg" data-delid="<?php echo $empl["u_id"]?>" ><i class="fa fa-trash-o" data-toggle="tooltip" title="Remove" data-placement = "top"></i></a><?php }?></td>
</tr>
<?php }?>

</tbody>

</table>
<?php }  else {  ?>
<div class="callout callout-danger row">
<h4><i class="icon fa fa-warning"></i> Alert!</h4>
Oops No Managers to display.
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
<form class="form-horizontal" id="frmEmply">
<input type="hidden" name="action" value="employee">
<input type="hidden" name="uId" id="uId">
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">×</span></button>
<h4 class="modal-title">Create Manager</h4>
</div>
<div class="modal-body">
<div id="emplMsg"></div>
<div class="box-body">
<?php if($_SESSION['UTYPE']==8){?>
<div class="form-group">
<label for="selDist" class="col-sm-4 control-label">Distributor</label>
<div class="col-sm-8">
<select class="form-control" name="selDist" id="selDist">
<option value="">Select</option>
<?php 
$empobj->where("dist_status","9","!=");
$dstar=$empobj->get("mv_distributor",null,"dist_id,dist_name");
foreach ($dstar as $key => $dst) {
echo "<option value='$dst[dist_id]'>$dst[dist_name]</option>";
}
?>	
</select>
</div>
</div>
<?php }else {echo "<input type='hidden' name='selDist' value='".$_SESSION["DIST"]."'>"; }?>	
<div class="form-group">
<label for="txtEmpnm" class="col-sm-4 control-label">Name</label>

<div class="col-sm-8">
<input class="form-control" id="txtEmpnm" name="txtEmpnm" placeholder="Employee Name" type="text">
</div>
</div>

<div class="form-group">
<label for="txtEmpnm" class="col-sm-4 control-label">Employee Type</label>

<div class="col-sm-8">
<select class="form-control" name="selType" id="selType">
<option value="">Select</option>
<?php 
if($_SESSION['UTYPE']!=8){
$empobj->where("ut_id",8,"!=");
}
$usrtyarr=$empobj->get("mv_utype",null,"ut_id,ut_name");
foreach ($usrtyarr as $key => $usr) {
echo "<option value='$usr[ut_id]'>$usr[ut_name]</option>";
}
?>	
</select>

</div>
</div>

<div class="form-group">
<label for="txtMobile" class="col-sm-4 control-label">Contact Number</label>

<div class="col-sm-8">
<input class="form-control" id="txtMobile" name="txtMobile" placeholder="Contact number " type="text">
</div>
</div>
<div class="form-group">
<label for="txtEmail" class="col-sm-4 control-label">Email ID</label>

<div class="col-sm-8">
<input class="form-control" id="txtEmail" name="txtEmail" placeholder="Email ID" type="email" required="rquired">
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
<!-- Employees modal ends -->
<!-- CHANGE PASSWORD -->
<div class="modal" id="pwdModal">
<div class="modal-dialog">
<div class="modal-content">
<form class="form-horizontal" id="frmEmplyPwd">
<input type="hidden" name="action" value="changePwd">
<input type="hidden" name="empIdPwd" id="empIdPwd">
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">×</span></button>
<h4 class="modal-title" id="pwdTitle">Create Manager</h4>
</div>
<div class="modal-body">
<div id="emplPwdMsg"></div>
<div class="box-body">
<div class="form-group">
<label for="txtEmpnm" class="col-sm-4 control-label">Password</label>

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