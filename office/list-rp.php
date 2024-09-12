<?php
include("template.php");
$mmid=$_GET["mvid"];
$dist=$_GET["dist"];
if(!$mmid || !$dist){
  header("location:".ADMINROOT."notfound");
}
check_access();
head("Movieclick Distribution - View Release Plans");
main_nav();
$movobj=new MysqliDb(HOST,USER,PWD,DB); 
$movobj->where("mm_id",$mmid);
$moviename=$movobj->getValue("mv_moviemaster","mm_title");

$movobj->where("dist_id",$_SESSION["DIST"]?$_SESSION["DIST"]:$dist);
$distname=$movobj->getValue("mv_distributor","dist_name");
$curdist=$_SESSION["DIST"]?$_SESSION["DIST"]:$dist;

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
      "ordering": false,
      "info": true,
      "autoWidth": false,
      pageLength:100
    });
//btnMovUpdate 
    var myid;
    $(document).on("click",".btnAcitvate",function(evt){
      evt.preventDefault();
      myid=$(this).data("id");
      $("#actModal").modal("show");
    });
    $(document).on("click","#btnActivate",()=>{
      $("#btnActivate").html("Please Wait..").attr("disabled","disabled");
$.ajax({"url":"<?php echo ROOT?>ajax/common-ajax.php",type:'post',data:{"action":"activateRp","rpid":myid},success:function(returnData){
  jsn=$.parseJSON(returnData);
  if(jsn.status=="done"){
    location.reload();
  }
}})
    })
});
</script>
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>Release Plan for <?php echo "$moviename By $distname"?></h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Release Plan</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <div class="row">
        <form class="form-horizontal" id="frmMov">
       <input type="hidden" name="mmId" id="mmId" value="<?php echo $mmid?>">
       <input type="hidden" name="distId" id="distId" value="<?php echo $dist?>">
        <div class="col-xs-12">
          <div class="box">
            
            <div class="box-body">
              <?php
              $delperm=check_access("delete_rp");
              $crprm=check_access("create_rp");
              $edprm=check_access("edit_rp");
              $erp=check_access("export_rp");
              $arp=check_access("activate_rp");

              $movobj=new MysqliDb(HOST,USER,PWD,DB); 
              $movobj->where("mm_id",$mmid);
              $movobj->where("rp_status",9,"!=");
              $movobj->where("dist_id",$curdist);
              $movobj->where("rp_status",9,"!=");
              $rpres=$movobj->get("mv_release_plan",null,"rp_id,rp_name,DATE_FORMAT(rp_date,'%Y-%m-%d %h:%i:%p') AS rp_date,rp_status");
              
              if($movobj->count){
              ?>
              <table id="tblMov" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th width="2%">Si NO</th>
                  <th width="10%">Release Plan</th>
                  <th width="10%">Updated At</th>
                  <th width="20%">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php 
                foreach ($rpres as $key => $rp) {
                ?>
                <tr style="background-color:<?php echo $rp["rp_status"]?"#6cec9e":"#fff";?>">
                  <td><?php echo $key+1;?></td>
                  <td><?php echo $rp["rp_name"]?></td>
                  <td><?php echo $rp["rp_date"]?></td>
                  <td><?php if($erp){?> 
                    <a class="btn bg-aqua btn-sm" href="<?php echo ADMINROOT."export-release-plan?rpid=".$rp["rp_id"]?>" >View Theatres</a> <?php } if($edprm){?> 
                    <a class="btn bg-green btn-sm" href="<?php echo ADMINROOT."edit-releases-plan?rpid=".$rp["rp_id"]?>" >Edit</a> <?php } if($arp && $rp["rp_status"]!=1){?> 
                    <a class="btn btn-sm bg-black btnAcitvate" data-id="<?php echo $rp["rp_id"]?>" href="#" >Activate Now</a> <?php }if($delperm && $rp["rp_status"]!=1){?> 
                    <a class="btn bg-maroon btn-sm" data-type="rlsplan" data-title="Release Plan" data-toggle="modal" data-target="#delConDlg" data-delid="<?php echo $rp["rp_id"]?>" ><i class="fa fa-trash-o" data-toggle="tooltip" title="Remove" data-placement = "top"></i></a><?php }?></td>
                </tr>
                <?php }?>
                </tbody>
              </table>
              
              <?php }  else {  ?>
              <div class="callout callout-danger row">
                <h4><i class="icon fa fa-warning"></i> Alert!</h4>
                Oops No release plan to display.
              </div>
          <?php } if($crprm){?>
            <div class="col-md-12 no-padding text-right">
                <button class="btn btn-success"  onclick="history.back()">Go Back</button>
          <a  class="btn btn-primary" href="<?php echo ADMINROOT."create-releases-plan?mvid=".$mmid."&dist=".$curdist?>">Create Release Plan</a></div> 
        <?php }?>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->

    </div>
  </form>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <!-- RELEASE PLAN ACTIVATION STARTS -->
<div id="actModal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Confirm Activation</h4>
            </div>
            <div class="modal-body">
                <div class="form-group row">
                   <p id="delErr" class="col-md-12 text-danger"></p>
                   <div class="clearfix"></div>
                        <div class="col-xs-12">
                            Theatres associated with other release plans will be overwritten, Do you realy want to continue
                           </div>
                    </div>
            </div>
            <div class="modal-footer">
<button type="button" id="btnActivate" class="btn btn-danger">Yes Proceed</button>
<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>
<!-- RELEASE PLAN ACTIVATION ENDS -->
  <?php footer();