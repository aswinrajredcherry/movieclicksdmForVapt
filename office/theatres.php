<?php
include("template.php");
check_access();
head("Movieclick Distribution - Theatres list");
main_nav();
$screen=$_GET["screen"];
//ini_set("display_errors",1);
?>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script>
  $(function () {
    $('#tblMov').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "pageLength":100
    });
//btnMovUpdate 
$('#pwdModal').on('show.bs.modal', function(e) {
$("#thPwdid").val($(e.relatedTarget).data('id'));
$("#pwdTitle").html("Change Password of "+$(e.relatedTarget).data('title'));
});
$(document).on("submit","#frmThtrpwd",function(frm){
  frm.preventDefault();
$.ajax({"url":"<?php echo ROOT?>ajax/theatre-ajax.php",type:'post',data:$("#frmThtrpwd").serialize(),success:function(returnData){
console.log(returnData);  
try{
jsn=$.parseJSON(returnData);
if(jsn.status=="done")
{
  location.reload();
}  
}catch(exp){}
}
}); 

});
  });
</script>
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>Theatres</h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Theatres</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            
            <div class="box-body">
              <?php
echo check_access("create_theatre",'<a class="btn btn-primary" href="'.ADMINROOT.'create-theatre">Add Theatre</a>');
              $editperm=check_access("edit_theatre");
              $delperm=check_access("delete_theatre");
              $thobj=new MysqliDb(HOST,USER,PWD,DB); 
              $thobj->where("th_status",0);
              $thobj->orderBy("th_zone","ASC");
              $thobj->join("mv_zone mz","mz.zn_id=th.th_zone");
              $thobj->join("mv_district ds ","ds.dst_id = th.th_district");
              $tharray=$thobj->get("mv_theatre th",null,"th.th_id,th.th_sname,th.th_zone,ds.dst_name as th_district,th_town,th_mobile,th_email,th_gst,th_pan,mz.zn_name");
              if($thobj->count){
              ?>
              <table id="tblMov" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th>Si NO</th>
                  <th>Name</th>
                  <th>Zone</th>
                  <th>District</th>
                  <th>Town</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php 
                foreach ($tharray as $key => $thtr) {
                ?>
                <tr>
                  <td><?php echo $key+1;?></td>
                  <td><?php echo $thtr["th_sname"]?></td>
                  <td><?php echo $thtr["zn_name"]?></td>
                  <td><?php echo $thtr["th_district"]?></td>
                  <td><?php echo $thtr["th_town"]?></td>
                  <td>
                    <!-- <a class="btn bg-info btn-sm"  href="<?php echo ROOT."movie-show.php?mov=". $thtr["th_id"]?>" ><i class="fa fa-eye" data-toggle="tooltip" title="View Details" data-placement = "top"></i></a> -->
                    <?php if($editperm){?>
                      <a class="btn btn-info btn-sm" data-toggle="modal" data-target="#pwdModal" data-title="<?php echo $thtr["th_sname"]." ".$thtr["th_zone"]?>" data-id="<?php echo $thtr["th_id"]?>" ><i class="fa fa-pencil-square-o" data-toggle="tooltip" title="Change Password" data-placement = "top"></i>Change Pwd</a>
                  <a class="btn btn-info btn-sm" href="<?php echo ADMINROOT.'update-theatre/'.$thtr["th_id"]?>"  ><i class="fa fa-pencil-square-o" data-toggle="tooltip" title="Edit" data-placement = "top"></i></a><?php }if($delperm){?>
                    <a class="btn bg-maroon btn-sm" data-type="theatre" data-title="Theatre" data-toggle="modal" data-target="#delConDlg" data-delid="<?php echo $thtr["th_id"]?>" ><i class="fa fa-trash-o" data-toggle="tooltip" title="Remove" data-placement = "top"></i></a><?php }?></td>
                </tr>
                <?php }?>
                
                </tbody>
                
              </table>
              <?php }  else {  ?>
              <div class="callout callout-danger row">
                <h4><i class="icon fa fa-warning"></i> Alert!</h4>
                Oops No Theatres to display.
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
  <!-- CHANGE PASSWORD -->
<div class="modal" id="pwdModal">
<div class="modal-dialog">
<div class="modal-content">
<form class="form-horizontal" id="frmThtrpwd">
<input type="hidden" name="action" value="changePwd">
<input type="hidden" name="thPwdid" id="thPwdid">
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">×</span></button>
<h4 class="modal-title" id="pwdTitle">Update Password</h4>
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
<button class="btn btn-primary" id="btnPwdThtr">Update</button>
</div>
</form>
</div>
<!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>
<!-- CHANGE PASSWORD ENDS -->
  <?php footer();