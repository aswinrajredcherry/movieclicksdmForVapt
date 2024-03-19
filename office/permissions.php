<?php
include("template.php");
head("Movieclick Distribution System - Employee list");
main_nav();
ini_set('display_errors', 0);
$typ=$_GET["uid"]?$_GET["uid"]:"";
?>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<style type="text/css">
	.irwrp li{list-style: none;clear: both;}
	.irwrp li div{float: left;}
</style>
<script>
$(document).ready(function () {

$(document).on("change","#selType",function(evt){
qs=$(this).val();
qs=encodeURIComponent(qs);
changeUrl("<?php echo ADMINROOT?>user-permissions/"+qs);

	$("#frmSeltyp").submit();
});


   $(document).on("click",".chkRep",function(){ 
   	sts=$(this).is(":checked"); 
   	if(sts){ 
   		$(this).parentsUntil(".irwrp").each(function(index,prt){ 
   			if(prt.tagName.toLowerCase()=="li"){ 
   				$(this).find(".ircchk:first .chkRep").attr("checked",true).prop("checked",true); } }); 
   	}else
   	{ li=$(this).closest('li'); 
   	$(li).find(".chkRep").each(function(index,chk){ 
   		$(chk).removeAttr("checked"); 
   		if($(chk).val()){ 
   				
   			$("<input type='hidden' name='delids[]' value='"+$(chk).val()+"'>").appendTo("#frmemPrmsn"); } 
   		}); }});
$(document).on("submit","#frmemPrmsn",function(event) {
	event.preventDefault();
	$("<input type='hidden' name='etype' value='"+$("#selType").val()+"'>").appendTo("#frmemPrmsn");
$.ajax({
	url: '<?php echo ROOT?>ajax/common-ajax.php',
	type: 'POST',
	data: $("#frmemPrmsn").serialize(),
})
.done(function(response) {
	console.log(response);
	jsnres=$.parseJSON(response);
	if(jsnres.status=='done'){
	//	location.reload();
		$("#frmSeltyp").submit();
	}

})
.fail(function() {
	console.log("error");
})
.always(function() {
	console.log("complete");
});

});
});
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<section class="content-header">
<h1>Employees      </h1>
<ol class="breadcrumb">
<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
<li class="active">Employees</li>
</ol>
</section>

<!-- Main content -->
<section class="content">
<?php
$empobj=new MysqliDb(HOST,USER,PWD,DB); 
//$empobj->where('ut_id',1,">");
$emparr=$empobj->get("mv_utype",null,"ut_id,ut_name");
//if($empobj->count){
?>
<div class="row">
<div class="col-xs-12">
<div class="box">

<div class="box-body">
<form class="frmSeltyp" id="frmSeltyp" method="POST">
<div class="col-md-2">
<select class="form-control" id="selType" name="selType" >
<option value="">Select</option>	
<?php foreach ($emparr as $key => $etyp) {
	if($typ==$etyp["ut_id"]){echo "<option value='$etyp[ut_id]' selected='selected' >$etyp[ut_name]</option>";}
	else{
	echo "<option value='$etyp[ut_id]'>$etyp[ut_name]</option>";}
} ?>
</select>
</div></form>	


<!-- /.box-body -->
<form id="frmemPrmsn" method="POST">
	<input type="hidden" name="action" value="accPrmsn">
<div class="irwrp">
<?php 
//ini_set('display_errors', 1);
$mnubj=new MysqliDb(HOST,USER,PWD,DB);

$mtypstr=$typ?"AND up.u_type=$typ":"";

$mnubj->groupBy("mm.mm_id,md.md_id");
$mnubj->orderBy("mm.mm_id","ASC");
$mnubj->join("mv_menudetail md","md.mm_id=mm.mm_id","LEFT");
$menuar=$mnubj->get("mv_menumaster mm",null,"mm.mm_id,mm.mm_title,md_titile,md.md_id");
$mnubj->where("u_type",$typ);
$prmar=$mnubj->get("mv_upermit",null,"mm_id,up_id,md_id");
foreach ($prmar as $key => $prm) {
if($prm["md_id"])	
$permdt[$prm["md_id"]]=$prm["up_id"];
else
$permst[$prm["mm_id"]]=$prm["up_id"];
	}
foreach ($menuar as $key => $menu) {
$maimarr[$menu['mm_id']]=Array("mmttl"=>$menu['mm_title']);
$sbmenarr[$menu['mm_id']][$menu['md_id']]=Array("mdttl"=>$menu['md_titile']);
}
//print_r($sbmenarr);
foreach ($maimarr as $mindex => $mentt) {
$chkmm=$permst[$mindex]?"checked='checked'":"";
?>
<ul>

	<li><div class='ircchk'>
	
	<input type='checkbox' <?php echo $chkmm;?> class='chkRep chkPrnt' name='chkPrnt[<?php echo $mindex?>]' value='<?php echo $permst[$mindex]?$permst[$mindex]:'NULL'?>'>
</div>
<div class='irname'> &nbsp;<?php echo $mentt['mmttl']?></div>

<ul>
	<?php 
	//print_r($sbmenarr[$upid]);
	foreach ($sbmenarr[$mindex] as $key => $sbmenu) {
		if($key){
$chksb=$permdt[$key]?"checked='checked'":"";
	?>
	<li>
		<div class='ircchk'>
			<input type='checkbox' <?php echo $chksb?> class='chkRep chkchld' name='chkchld[<?php echo $mindex?>][<?php echo $key;?>]' data-id='' value='<?php echo $permdt[$key]?$permdt[$key]:'NULL'?>'>
		</div>
			
			<div class='irname'> &nbsp;<?php echo $sbmenu['mdttl']?>
			</div>
		</li>
		<?php 
}  }?>
	</ul>
</li>
</ul>







<?php }?>

</div>
<button class="btn btn-primary pull-right">Save</button>
</form>
</div>
<!-- /.box -->
</div>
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
<h4 class="modal-title">Create Employee</h4>
</div>
<div class="modal-body">
<div id="emplMsg"></div>
<div class="box-body">
<div class="form-group">
<label for="txtEmpnm" class="col-sm-4 control-label">Name</label>

<div class="col-sm-8">
<input class="form-control" id="txtEmpnm" name="txtEmpnm" placeholder="Employee Name" type="text">
</div>
</div>

<div class="form-group">
<label for="txtEmpnm" class="col-sm-4 control-label">Employee Type</label>

<div class="col-sm-8">
<select class="form-control">
  <option value="">Select</option>
  <option value="0">Administator</option>
  <option value="1">Store Manager</option>
  <option value="2">Canteen</option>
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
<button type="submit" class="btn btn-primary" id="btnEmploy">Save changes</button>
</div>
</form>
</div>
<!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>
<!-- Employees modal ends -->
<?php footer();