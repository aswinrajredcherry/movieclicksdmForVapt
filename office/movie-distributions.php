<?php
include("template.php");
check_access();
head("Movieclick Distribution - Movie Distributions");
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
      "pageLength":50
    });
//btnMovUpdate 

$(document).on("submit","#frmMov",function(evt){
  evt.preventDefault();
  valid=true;
$("#mvMsg").html("");
$("#frmMov .has-error").removeClass("has-error");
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

    $.ajax({"url":"<?php echo ROOT?>ajax/common-ajax.php",type:'post',data:$("#frmMov").serialize(),success:function(returnData){
             try{
                //alert(returnData);
             resparray=$.parseJSON(returnData)    
             if(resparray.status=="done")
             {
              dv=$("<div>").addClass("callout callout-success").html("Movie details updated successfully");
    $("#mvMsg").html(dv);
            location.reload();
             }
             
         }catch(err){}
             
          }
      });
  }
  else
  {
    dv=$("<div>").addClass("callout callout-danger").html("Please check all inputs");
    $("#mvMsg").html(dv);
                
  }
});

  });
</script>
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>Movies      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Movies</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            
            <div class="box-body">
              <?php
echo check_access("assaign_movie",'<button class="btn btn-primary" data-toggle="modal" data-target="#movModal" id="modalLouncher">Map Movie</button>');
              $delperm=check_access("unlink_movie");
              $thperm=check_access("movie_theatre");
              $prmrep=check_access("movie_th_rep");
              $rp=check_access("list_rp");
              $erp=check_access("export_rp");

              $movobj=new MysqliDb(HOST,USER,PWD,DB); 
              
              if($_SESSION['UTYPE']!=8){
              $movobj->where("md.dist_id",$_SESSION["DIST"]);
              }
              $movobj->where("mm.mm_status",0);
              $movobj->where("md.md_status",0);
              $movobj->orderBy("mm.mm_id");
              $movobj->join("mv_mmdistributor md","md.mm_id=mm.mm_id");
              $movobj->join("mv_distributor dst","dst.dist_id=md.dist_id");
              $mvarray=$movobj->get("mv_moviemaster mm",null,"md.md_id,mm.mm_id,mm.mm_title,mm.mm_date,dst.dist_name,dst.dist_id");
              if($movobj->count){
              ?>
              <table id="tblMov" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th>Si NO</th>
                  <th>Name</th>
                  <th>Distributor</th>
                  <th>Released on</th>
                </tr>
                </thead>
                <tbody>
                <?php 
                foreach ($mvarray as $key => $movie) {
                  $dt=date("d-m-Y",strtotime($movie["mm_date"]))
                ?>
                <tr>
                  <td><?php echo $key+1;?></td>
                  <td><?php echo $movie["mm_title"]?></td>
                  <td><?php echo $movie["dist_name"]?></td>
                  <td><?php echo $dt?>
                    <?php if($thperm){?>
                      <a class="btn bg-primary btn-sm" data-type="movie" data-title="movie" data-toggle="modal" href="<?php echo ADMINROOT."movie-theatre?mvid=".$movie["mm_id"]."&dist=".$movie["dist_id"]?>" ><i class="fa fa-list" data-toggle="tooltip" title="List of Theatres" data-placement = "top"></i></a>
                    <?php } if($prmrep){?>

                      <a class="btn bg-green btn-sm" data-type="movie" data-title="movie" data-toggle="modal" href="<?php echo ADMINROOT."movie-rep-theatre?mvid=".$movie["mm_id"]."&dist=".$movie["dist_id"]?>" ><i class="fa fa-users" data-toggle="tooltip" title="List of Theatres with Rep" data-placement = "top"></i></a><?php }
                    if($delperm){?>
                    <a class="btn bg-maroon btn-sm" data-type="movvmap" data-title="Mapping" data-toggle="modal" data-target="#delConDlg" data-delid="<?php echo $movie["md_id"]?>" ><i class="fa fa-trash-o" data-toggle="tooltip" title="Remove" data-placement = "top"></i></a><?php }if($rp){?>
                    <a class="btn bg-olive btn-sm" href="<?php echo ADMINROOT."list-rp?mvid=".$movie["mm_id"]."&dist=".$movie["dist_id"]?>" >Release Plans</a><?php }if($erp){?> 
                    <a class="btn bg-aqua btn-sm" href="<?php echo ADMINROOT."export-release-plan?mvid=".$movie["mm_id"]."&dist=".$movie["dist_id"]?>" >Running Theatres<?php }?></a>
                  </td>
                </tr>
                <?php }?>
                
                </tbody>
                
              </table>
              <?php }  else {  ?>
              <div class="callout callout-danger row">
                <h4><i class="icon fa fa-warning"></i> Alert!</h4>
                Oops No movies to display.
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
  <!-- Movie modal -->
  <div class="modal" id="movModal">
          <div class="modal-dialog">
            <div class="modal-content">
              <form class="form-horizontal" id="frmMov">
                <input type="hidden" name="action" value="mapMovie">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
                <h4 class="modal-title" id="modalHead">Map Movie</h4>
              </div>
              <div class="modal-body">
              <div class="box-body">
                
                
                <div class="form-group">
                  <label for="selDist" class="col-sm-4 control-label">Distributor</label>

                  <div class="col-sm-8">
                    <select class="form-control required" data-msg="Select the distributor" id="selDist" name="selDist" >
                      <option value="">Select Distributor</option>
                      <?php 
                      $distobj=new MysqliDb(HOST,USER,PWD,DB); 
                      $distobj->where("dist_status",0);
                      $distobj->orderBy("dist_id");
                      $distarray=$distobj->get("mv_distributor",null,"dist_id,dist_name");
                      if($distobj->count >0):
                        foreach($distarray as $dist):
                          echo "<option value='$dist[dist_id]'>$dist[dist_name]</option>";
                          endforeach;
                        endif;

                      ?>
                      </select>
                  </div>
                </div>
                
              <div class="form-group">
              <label for="selMovie" class="col-sm-4 control-label">Movie</label>

              <div class="col-sm-8">
              <select class="form-control" id="selMovie" name="selMovie" placeholder="Language of movie">
              <?php $distobj->where("mm_status",0);
                      $moviear=$distobj->get("mv_moviemaster",null,"mm_id,mm_title");
                      if($distobj->count >0):
                        foreach($moviear as $mov):
                          echo "<option value='$mov[mm_id]'>$mov[mm_title]</option>";
                          endforeach;
                        endif;?>
              </select>
              </div>

              </div>
                
                

              </div>
             
                <div id="mvMsg"></div>
            
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" id="btnMovUpdate">Save changes</button>
              </div>
              </form>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
        </div>
  <!-- Movie modal ends -->
  <?php footer();