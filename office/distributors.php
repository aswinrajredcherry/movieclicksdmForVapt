<?php
include("template.php");
head("Movieclick Distribution - Film Distributors list");
main_nav();
$screen=$_GET["screen"];
?>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script>
$(function () {
$('#tblDist').DataTable({
"paging": true,
"lengthChange": false,
"searching": true,
"ordering": true,
"info": true,
"autoWidth": false
});
//btnDistUpdate 
//
$(document).on("submit","#frmDist",function(evt){
evt.preventDefault();	
valid=true;
$("#distMsg").html("");
$("#frmDist .has-error").removeClass("has-error");
$.each($(this).find(".required:not('.btn-group')"),function(index,elm){
if($(this).data("exp")){
exp=new RegExp($(this).data("exp"));
if(!exp.test($(this).val())){
valid=false;
$(this).closest(".form-group").addClass('has-error');
$("<small class='text-danger'>").html($(this).data("msg")).insertAfter(this);
}
}else{
if(!$(this).val()){
valid=false;
$("<small class='text-danger'>").html($(this).data("msg")).insertAfter(this);
$(this).closest(".form-group").addClass('has-error');
}
}
});
if(valid)
{

$.ajax({"url":"<?php echo ROOT?>ajax/common-ajax.php",type:'post',data:$("#frmDist").serialize(),success:function(returnData){
try{
console.log(returnData);
resparray=$.parseJSON(returnData)    
if(resparray.status=="done")
{
dv=$("<div>").addClass("callout callout-success").html("Distributor details updated successfully");
$("#distMsg").html(dv);
location.reload();
}



}catch(err){}

}
});
}
else
{
dv=$("<div>").addClass("callout callout-danger").html("Please check all inputs");
$("#distMsg").html(dv);

}
});
/*SHOW EVENT OF DISTRIBUTOR MODAL*/

$('#distModal').on('show.bs.modal', function(e) {
$("#distId").val($(e.relatedTarget).data('id'));
$("#txtDistname").val($(e.relatedTarget).data('title'));
$("#txtCperson").val($(e.relatedTarget).data('person'));
$("#txtDistphone").val($(e.relatedTarget).data('phone'));
$("#txtDistEmail").val($(e.relatedTarget).data('email'));
$("#txtDistpan").val($(e.relatedTarget).data('pan'));
$("#txtDistgst").val($(e.relatedTarget).data('gst'));
$("#txtDistAdd").val($(e.relatedTarget).data('addr'));
$("#txtDistDesc").val($(e.relatedTarget).data('desc'));

// $('.debug-url').html('Delete URL: <strong>' + $(this).find('.btn-ok').attr('href') + '</strong>');
});
/*SHOW EVENT OF DISTRIBUTOR MODAL ENDS*/
});
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<section class="content-header">
<h1>Distributors      </h1>
<ol class="breadcrumb">
<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
<li class="active">Seat layout</li>
</ol>
</section>

<!-- Main content -->
<section class="content">

<div class="row">
<div class="col-xs-12">
<div class="box">

<div class="box-body">
<button class="btn btn-primary" data-toggle="modal" data-backdrop="static" data-target="#distModal" id="modalLouncher">Create Distributor</button>
<?php
$distobj=new MysqliDb(HOST,USER,PWD,DB); 
$distobj->where("dist_status",0);
$distobj->orderBy("dist_id");
$distarray=$distobj->get("mv_distributor",null,"dist_id,dist_name,dist_person,dist_email,dist_pan,dist_gst,dist_contact,dist_addresss,dist_desc,dist_date");
if($distobj->count){
?>
<table id="tblDist" class="table table-bordered table-hover">
<thead>
<tr>
<th>Si NO</th>
<th>Name</th>
<th>Contact Person</th>
<th>Contact No</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php 
foreach ($distarray as $key => $dist) {

?>
<tr>
<td><?php echo $key+1;?></td>
<td><?php echo $dist["dist_name"]?></td>
<td><?php echo $dist["dist_person"]?></td>
<td><?php echo $dist["dist_contact"]?></td>
<td><a class="btn btn-info btn-sm" data-toggle="modal" data-target="#distModal" data-id="<?php echo $dist["dist_id"]?>" data-title="<?php echo $dist["dist_name"]?>" data-gst="<?php echo $dist["dist_gst"]?>"  data-pan="<?php echo $dist["dist_pan"]?>" data-phone="<?php echo $dist["dist_contact"]?>" data-person="<?php echo $dist["dist_person"]?>" data-email="<?php echo $dist["dist_email"]?>" data-addr="<?php echo $dist["dist_addresss"]?>" data-desc="<?php echo $dist["dist_desc"]?>" ><i class="fa fa-pencil-square-o" data-toggle="tooltip" title="Edit" data-placement = "top"></i></a>
<a class="btn bg-maroon btn-sm" data-type="distributor" data-title="distributor" data-toggle="modal" data-target="#delConDlg" data-delid="<?php echo $dist["dist_id"]?>" ><i class="fa fa-trash-o" data-toggle="tooltip" title="Remove" data-placement = "top"></i></a></td>
</tr>
<?php }?>

</tbody>

</table>
<?php }  else {  ?>
<div class="callout callout-danger row">
<h4><i class="icon fa fa-warning"></i> Alert!</h4>
Oops No distributors to display.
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
<div class="modal" id="distModal">
<div class="modal-dialog">
<div class="modal-content">
<form class="form-horizontal" id="frmDist">
<input type="hidden" name="action" value="distribute">
<input type="hidden" name="distId" id="distId">
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">×</span></button>
<h4 class="modal-title">Create Distributor</h4>
</div>
<div class="modal-body">
<div class="box-body">
<div class="form-group">
<label for="txtDistname" class="col-sm-4 control-label">Name</label>

<div class="col-sm-8">
<input class="form-control required" data-msg='Enter Distributor Name' id="txtDistname" name="txtDistname" placeholder="Distributor Name" type="text">
</div>
</div>
<div class="form-group">
<label for="txtCperson" class="col-sm-4 control-label">Contact Person</label>

<div class="col-sm-8">
<input class="form-control required" data-msg='Enter Contact person name' id="txtCperson" name="txtCperson" placeholder="Contact Person" type="text">
</div>
</div>
<div class="form-group">
<label for="txtDistphone" class="col-sm-4 control-label">Contact Number(s)</label>

<div class="col-sm-8">
<input class="form-control required" data-msg='Contact number cannot be empty' id="txtDistphone" name="txtDistphone" placeholder="Contact numbers seperated by comma" type="text">
</div>
</div>

<div class="form-group">
<label for="txtDistpan" class="col-sm-4 control-label">PAN Number</label>

<div class="col-sm-8">
<input class="form-control required" data-msg='PAN number cannot be empty' id="txtDistpan" name="txtDistpan" placeholder="PAN Number" type="text">
</div>
</div>

<div class="form-group">
<label for="txtDistgst" class="col-sm-4 control-label">GST Number</label>

<div class="col-sm-8">
<input class="form-control required" data-msg='GST number cannot be empty' id="txtDistgst" name="txtDistgst" placeholder="GST Number" type="text">
</div>
</div>

<div class="form-group">
<label for="txtDistEmail" class="col-sm-4 control-label">Email ID</label>

<div class="col-sm-8">
<input class="form-control required" data-exp='^([A-Za-z0-9_\\.])+\@([A-Za-z0-9_\\.])+\.([A-Za-z]{2,4})$' data-msg='Enter a valid email ID'  id="txtDistEmail" name="txtDistEmail" placeholder="Email ID" type="text">
</div>
</div>
<div class="form-group">
<label for="txtDistAdd" class="col-sm-4 control-label">Address</label>

<div class="col-sm-8">
<textarea class="form-control required" data-msg='Address cannot be empty' id="txtDistAdd" name="txtDistAdd" placeholder="Address" ></textarea> 
</div>
</div>

<div class="form-group">
<label for="txtDistDesc" class="col-sm-4 control-label">Description</label>

<div class="col-sm-8">
<textarea class="form-control required" data-msg='Description cannot be empty' id="txtDistDesc" name="txtDistDesc" placeholder="About Distributor" ></textarea> 
</div>
</div>

</div>

<div id="distMsg"></div>

</div>
<div class="modal-footer">
<button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
<button type="submit" class="btn btn-primary" id="btnDistUpdate">Save changes</button>
</div>
</form>
</div>
<!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>
<!-- Distributor modal ends -->
<?php footer();