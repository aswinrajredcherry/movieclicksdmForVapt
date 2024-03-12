<?php
// include("includes/config.php");
include("template.php");
head("Movieclick Distribution System - User Types");
main_nav();
?>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script>
$(function () {
$('#tblUsers').DataTable({
"paging": true,
"lengthChange": false,
"searching": true,
"ordering": true,
"info": true,
"autoWidth": false
});
//btnUpdate 
//
$(document).on("click","#btnUpdate",function(evt){
valid=true;
$("#distMsg").html("");
$("#frmUsers .has-error").removeClass("has-error");
if(!$("#txtUser").val())
{
$("#txtUser").parent().addClass("has-error")
valid=false;
}

if(valid)
{
$.ajax({"url":"<?php echo ROOT?>ajax/common-ajax.php",type:'post',data:$("#frmUsers").serialize(),success:function(returnData){
try{
console.log(returnData);
resparray=$.parseJSON(returnData)    
if(resparray.status=="done")
{
dv=$("<div>").addClass("callout callout-success").html("User Type details updated successfully");
$("#distMsg").html(dv);
location.reload();
}


}catch(err){}

}
});
}
else
{
dv=$("<div>").addClass("callout callout-warning").html("Please check all inputs");
$("#distMsg").html(dv);

}
});
/*SHOW EVENT OF DISTRIBUTOR MODAL*/

$('#userModal').on('show.bs.modal', function(e) {
	$("#utId").val($(e.relatedTarget).data('id'));
	$("#txtUser").val($(e.relatedTarget).data('name'));
});
/*SHOW EVENT OF DISTRIBUTOR MODAL ENDS*/
});
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<section class="content-header">
<h1>User Types      </h1>
<ol class="breadcrumb">
<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
<li class="active">User Type</li>
</ol>
</section>

<!-- Main content -->
<section class="content">

<div class="row">
<div class="col-xs-12">
<div class="box">

<div class="box-body">
<button class="btn btn-primary" data-toggle="modal" data-target="#userModal" id="modalLouncher">Create User Type</button>
<?php
$usrobj=new MysqliDb(HOST,USER,PWD,DB); 
$usrobj->groupBy("ut.ut_id,ut.ut_name");
$usrobj->orderBy("ut.ut_id");
$usrobj->join("mv_user mu","mu.u_type=ut.ut_id","LEFT");
$usertparr=$usrobj->get("mv_utype ut",null,"ut.ut_id,ut.ut_name,MAX(mu.u_id)as u_id");
//echo $usrobj->getLastQuery();
if($usrobj->count){
?>
<table id="tblUsers" class="table table-bordered table-hover">
<thead>
<tr>
<th>Si NO</th>
<th>User Type</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php 
foreach ($usertparr as $key => $utyp) {

?>
<tr>
<td><?php echo $key+1;?></td>
<td><?php echo $utyp["ut_name"]?></td>
<td><a class="btn btn-info btn-sm" data-toggle="modal" data-target="#userModal" data-id="<?php echo $utyp["ut_id"]?>" data-name="<?php echo $utyp["ut_name"]?>"  ><i class="fa fa-pencil-square-o" data-toggle="tooltip" title="Edit" data-placement = "top"></i></a>
<a class="btn bg-maroon btn-sm <?php echo $utyp['u_id']>0?'disabled':''?>" data-title="user type" data-type="usertype" data-toggle="modal" data-target="#delConDlg" data-delid="<?php echo $utyp["ut_id"]?>" ><i class="fa fa-trash-o" data-toggle="tooltip" title="Remove" data-placement = "top"></i></a></td>
</tr>
<?php }?>

</tbody>

</table>
<?php }  else {  ?>
<div class="callout callout-danger row">
<h4><i class="icon fa fa-warning"></i> Alert!</h4>
Oops No User Type to display.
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
<!-- Distributor modal -->
<div class="modal" id="userModal">
<div class="modal-dialog">
<div class="modal-content">
<form class="form-horizontal" id="frmUsers">
<input type="hidden" name="action" value="userType">
<input type="hidden" name="utId" id="utId">
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">×</span></button>
<h4 class="modal-title">Create User Types</h4>
</div>
<div class="modal-body">
<div id="distMsg"></div>
<div class="box-body">
<div class="form-group">
<label for="txtUser" class="col-sm-2 ">Name</label>

<div class="col-sm-8">
<input class="form-control" id="txtUser" name="txtUser" placeholder="User Type" type="text">
</div>
</div>

</div>


</div>
<div class="modal-footer">
<button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
<button type="button" class="btn btn-primary" id="btnUpdate">Save changes</button>
</div>
</form>
</div>
<!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>
<!-- Distributor modal ends -->
<?php footer();