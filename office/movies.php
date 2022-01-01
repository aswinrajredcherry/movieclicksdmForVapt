<?php
include("template.php");
check_access();
head("Movieclick Distribution - Film Movies list");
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
      "autoWidth": false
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
/*SHOW EVENT OF Movie MODAL*/

$('#movModal').on('show.bs.modal', function(e) {
  if(e.namespace=="bs.modal"){
        $("#modalHead").html($(e.relatedTarget).data('id')?"Update "+$(e.relatedTarget).data('title')+" Details":"Create Movie");
        $("#movId").val($(e.relatedTarget).data('id'));

        $("#txtMovName").val($(e.relatedTarget).data('title'));
        $("#txtMovDir").val($(e.relatedTarget).data('dir'));
        $("#txtMovProd").val($(e.relatedTarget).data('prod'));
        $("#txtMovStar").val($(e.relatedTarget).data('cast'));
        $("#txtMovCert").val($(e.relatedTarget).data('cert'));
        $("#txtMovDur").val($(e.relatedTarget).data('dur'));
        $("#txtMovDesc").val($(e.relatedTarget).data('desc'));
        $("#txtMovDate").val($(e.relatedTarget).data('date'));
        $("#chk3D").prop("checked",$(e.relatedTarget).data('3d')?true:false);
        $("#selDist").val($(e.relatedTarget).data('dist'));

        }    
           // $('.debug-url').html('Delete URL: <strong>' + $(this).find('.btn-ok').attr('href') + '</strong>');
        });
/*SHOW EVENT OF Movie MODAL ENDS*/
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
echo check_access("add_movie",'<button class="btn btn-primary" data-toggle="modal" data-target="#movModal" id="modalLouncher">Add Movie</button>');
              $editperm=check_access("edit_movie");
              $delperm=check_access("delete_movie");
              $movobj=new MysqliDb(HOST,USER,PWD,DB); 
              $movobj->where("mv.mv_status",0);
              $movobj->orderBy("mv.mv_id");
              $movobj->join("mv_distributor dst","dst.dist_id=mv.dist_id");

              $mvarray=$movobj->get("mv_movie mv",null,"mv.mv_id,mv.mv_title,mv.mv_dir,mv.mv_dur,mv.mv_date,mv.dist_id,mv.mv_certificate,mv.mv_desc,mv.mv_3d,dst.dist_name");
              if($movobj->count){
              ?>
              <table id="tblMov" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th>Si NO</th>
                  <th>Name</th>
                  <th>Distributor</th>
                  <!-- <th>Duration</th> -->
                  <th>Released on</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php 
                foreach ($mvarray as $key => $movie) {
                  $dt=date("d-m-Y",strtotime($movie["mv_date"]))
                ?>
                <tr>
                  <td><?php echo $key+1;?></td>
                  <td><?php echo $movie["mv_title"]?></td>
                  <td><?php echo $movie["dist_name"]?></td>
                  <!-- <td><?php echo $movie["mv_dur"]." Minutes"?></td> -->
                  <td><?php echo $dt?></td>
                  <td>
                    <!-- <a class="btn bg-info btn-sm"  href="<?php echo ROOT."movie-show.php?mov=". $movie["mv_id"]?>" ><i class="fa fa-eye" data-toggle="tooltip" title="View Details" data-placement = "top"></i></a> -->
                    <?php if($editperm){?>
                  <a class="btn btn-info btn-sm" data-toggle="modal" data-target="#movModal" data-id="<?php echo $movie["mv_id"]?>" data-title="<?php echo $movie["mv_title"]?>" data-cast="<?php echo $movie["mv_cast"]?>" data-dir="<?php echo $movie["mv_dir"]?>" data-prod="<?php echo $movie["mv_prod"]?>" data-date="<?php echo $dt?>" data-desc="<?php echo $movie["mv_desc"]?>" data-cert="<?php echo $movie["mv_certificate"]?>" data-dist="<?php echo $movie["dist_id"]?>" data-dur="<?php echo $movie["mv_dur"]?>" data-3d="<?php echo $movie["mv_3d"]?>" ><i class="fa fa-pencil-square-o" data-toggle="tooltip" title="Edit" data-placement = "top"></i></a><?php }if($delperm){?>
                    <a class="btn bg-maroon btn-sm" data-type="movie" data-title="movie" data-toggle="modal" data-target="#delConDlg" data-delid="<?php echo $movie["mv_id"]?>" ><i class="fa fa-trash-o" data-toggle="tooltip" title="Remove" data-placement = "top"></i></a><?php }?></td>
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
                <input type="hidden" name="action" value="movManage">
                <input type="hidden" name="movId" id="movId">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
                <h4 class="modal-title" id="modalHead">Create Movie</h4>
              </div>
              <div class="modal-body">
              <div class="box-body">
                <div class="form-group">
                  <label for="txtMovName" class="col-sm-4 control-label">Movie Name</label>

                  <div class="col-sm-8">
                    <input class="form-control required" data-msg="Movie Name cannot be empty" id="txtMovName" name="txtMovName"  placeholder="Movie Name" type="text">
                  </div>
                </div>
                <!-- <div class="form-group">
                  <label for="txtMovDir" class="col-sm-4 control-label">Director</label>

                  <div class="col-sm-8">
                    <input class="form-control" id="txtMovDir" name="txtMovDir" placeholder="Director" type="text">
                  </div>
                </div>
                <div class="form-group">
                  <label for="txtMovProd" class="col-sm-4 control-label">Producer</label>

                  <div class="col-sm-8">
                    <input class="form-control" id="txtMovProd" name="txtMovProd" placeholder="Producer" type="text">
                  </div>
                </div> -->
                <div class="form-group">
                  <label for="txtMovDate" class="col-sm-4 control-label">Released On</label>

                  <div class="col-sm-8">
                    <input class="form-control datepicker required" data-msg="Release date cannot be empty" id="txtMovDate" name="txtMovDate"  type="text">
                  </div>
                </div>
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
                
                <!-- <div class="form-group">
                  <label for="txtMovStar" class="col-sm-4 control-label">Starring</label>

                  <div class="col-sm-8">
                    <textarea class="form-control" id="txtMovStar" name="txtMovStar" placeholder="Artist's names seperated by comma" ></textarea> 
                  </div>
                </div> -->
              <div class="form-group">
              <label for="selMvLang" class="col-sm-4 control-label">Language</label>

              <div class="col-sm-8">
              <select class="form-control" id="selMvLang" name="selMvLang" placeholder="Language of movie">
              <?php foreach($LANGAR as $index=>$lang){
              echo "<option ".($index==$movie["mv_lang"]?"selected='selected'":"")." value='$index'>$lang</option>";  
              }?>
              </select>
              </div>

              </div>
                <div class="form-group">
                  <label for="txtMovCert" class="col-sm-4 control-label">Certificate</label>

                  <div class="col-sm-8">
                    <input class="form-control" id="txtMovCert" name="txtMovCert" placeholder="Certificate" type="text" required="rquired">
                  </div>
                </div> 
                <div class="form-group">
                  <label for="txtMovDur" class="col-sm-4 control-label">Duration in muinutes</label>

                  <div class="col-sm-8">
                    <input class="form-control numeric required" data-msg="Please enter the duration in minutes" id="txtMovDur" name="txtMovDur" placeholder="Duration" type="text" >
                  </div>
                </div>
                <div class="form-group">
                  <label for="chk3D" class="col-sm-4 control-label">Is 3D ?</label>

                  <div class="col-sm-8">
                    <input type="checkbox" value="1"  id="chk3D" name="chk3D" > 
                  </div>
                </div>
                <div class="form-group">
                  <label for="txtMovDesc" class="col-sm-4 control-label">Description</label>

                  <div class="col-sm-8">
                    <textarea class="form-control" id="txtMovDesc" name="txtMovDesc" placeholder="About Movie" ></textarea> 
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