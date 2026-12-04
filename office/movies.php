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
<link rel="stylesheet" type="text/css" href="<?php echo ROOT?>plugins/cropit/cropit.css">
<script src="<?php echo ROOT?>plugins/cropit/jquery.cropit.js"></script>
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
var saving=false;
$(document).on("submit","#frmMov",function(evt){ 
  evt.preventDefault();
  valid=true;
  if(saving){
    return false;
  }
var formValue = new FormData($('#frmMov')[0]);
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
var ImageURL="";
$('.image-editor').each(function(index,imcrp){
ImageURL = $(this).cropit('export',{type: 'image/jpeg',quality: .9});
if(typeof ImageURL!="undefined"){
var block = ImageURL.split(";");
var contentType = block[0].split(":")[1];
var realData = block[1].split(",")[1];
blob = b64toBlob(realData, contentType);
name=$(this).find('.hidden-image-data').attr("name");
formValue.append(name, blob);
}
});
saving=true;
$("#btnMovUpdate").html("Please wait.");
    $.ajax({"url":"<?php echo ROOT?>ajax/common-ajax.php",type:'post',data: formValue,
contentType:false,
processData:false,
cache:false,success:function(returnData){
             try{
                //alert(returnData);
             resparray=$.parseJSON(returnData)    
             saving=false;
            $("#btnMovUpdate").html("Save Changes");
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
        mmid=$(e.relatedTarget).data('id');
        $("#mmId").val(mmid);
        mvnm=String($(e.relatedTarget).data('title')||"").replace(/\\/g, '');
        $("#txtMovName").val(mvnm);
        $("#txtMovDate").val($(e.relatedTarget).data('date'));
        $("#selDist").val($(e.relatedTarget).data('dist'));
        $(".hidmv").val(null);
        $(".chkVer").prop( "checked", false ); 
        try{
          versions=$(e.relatedTarget).data('versions');
          $.each(versions,function(key,item){
            lv=item.join("");
            $("#hidmv"+lv).val(key);
            $("#chkVer"+lv).prop( "checked", true );
            //console.log(hidmv)
            //chkVer
          })
         // console.log(versions);
crpit.cropit('imageSrc', "<?php echo ROOT?>uploads/mov"+mmid+".jpg");

        }catch(exp){}
        }    
           // $('.debug-url').html('Delete URL: <strong>' + $(this).find('.btn-ok').attr('href') + '</strong>');
        });
/*SHOW EVENT OF Movie MODAL ENDS*/
jQuery(document).on("click",".imgSelect",function(){
$(this).closest(".image-editor").find(".cropit-image-input").click();
});

mywdth=$('.image-editor').data("width");
myht=$('.image-editor').data("height");
zoom=$('.image-editor').data("zoom");
crpit=$('.image-editor').cropit({"width":mywdth,"height":myht,"exportZoom":zoom,"onImageError":imgErr,"onFileReaderError":function(obj){console.log(obj)}});

function imgErr(obj){
//console.log(obj);
$(this)[0].$preview.addClass('has-error');
//$(this)[0].$errmsg.html(msg);

}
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
              $movobj->orderBy("mm.mm_id");
              $movobj->join("mv_movie mv","mm.mm_id=mv.mm_id AND mv.mv_status=0","LEFT");
              $movobj->where("mm.mm_status",9,"!=");
              $mvarray=$movobj->get("mv_moviemaster mm",null,"mm.mm_id,mm.mm_title,mm.mm_date,mv.mv_id,mv.mv_lang,mv.mv_3d");
              foreach($mvarray as $mst){
               $master[$mst["mm_id"]]=Array("name"=>$mst["mm_title"],"date"=>$mst["mm_date"]); 
               $versions[$mst["mm_id"]][$mst["mv_id"]]=$LANGAR[$mst["mv_lang"]]." ".$VERSIONAR[$mst["mv_3d"]];
               $versionids[$mst["mm_id"]][$mst["mv_id"]]=Array($mst["mv_lang"],$mst["mv_3d"]);
              }
              if($movobj->count){
              ?>
              <table id="tblMov" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th>Si NO</th>
                  <th>Name</th>
                  <th>Versions</th>
                  <th>Released on</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php 
                $i=0;
                foreach ($master as $key => $movie) {
                  $dt=date("d-m-Y",strtotime($movie["date"]));
                  $i++;
                ?>
                <tr>
                  <td><?php echo $i;?></td>
                  <td><?php echo $movie["name"]?></td>
                  <td><?php echo implode(",", $versions[$key]);?></td>
                  <td><?php echo $dt?></td>
                  <td>
                  <?php if($editperm){?>
                  <a class="btn btn-info btn-sm" data-toggle="modal" data-target="#movModal" data-id="<?php echo $key?>" data-title="<?php echo addslashes($movie["name"])?>" data-versions='<?php echo json_encode($versionids[$key])?>' data-mvids='<?php echo json_encode(array_keys($versionids[$key]))?>' data-date="<?php echo $dt?>" data-desc="<?php echo $movie["mv_desc"]?>"  ><i class="fa fa-pencil-square-o" data-toggle="tooltip" title="Edit" data-placement = "top"></i></a><?php }if($delperm){?>
                    <a class="btn bg-maroon btn-sm" data-type="movie" data-title="movie" data-toggle="modal" data-target="#delConDlg" data-delid="<?php echo $key?>" ><i class="fa fa-trash-o" data-toggle="tooltip" title="Remove" data-placement = "top"></i></a><?php }?></td>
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
            <div class="modal-content modal-lg">
              <form class="" id="frmMov">
                <input type="hidden" name="action" value="moveMaster">
                <input type="hidden" name="mmId" id="mmId">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
                <h4 class="modal-title" id="modalHead">Create Movie</h4>
              </div>
              <div class="modal-body">
              <div class="box-body">
                <div class="form-group">
                  <label for="txtMovName" class="control-label">Movie Name</label>
                  <input class="form-control required" data-msg="Movie Name cannot be empty" id="txtMovName" name="txtMovName"  placeholder="Movie Name" type="text">
                </div>
                <div class="form-group">
                  <label for="txtMovDate" class="control-label">Release Date</label>
                  <input class="form-control datepicker required" data-msg="Release date cannot be empty" id="txtMovDate" name="txtMovDate"  type="text">
                  
                </div>
                
              <div class="form-group">
                <table class="table">
                  <thead>
                    <tr>
                      <th>Language</th>
                      <?php foreach($VERSIONAR as $vk=> $ver){?>
                      <th><?php echo $ver?></th>
                    <?php }?>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach($LANGAR as $lk=> $lang){?>
                      <tr>
                        <td><?php echo $lang?></td>
                        <?php foreach($VERSIONAR as $vk=> $ver){?>
                          <td>
                            <input type="hidden" class="hidmv" name="mvid[<?php echo $lk.$vk?>]" id="hidmv<?php echo $lk.$vk?>">
                            <input type="checkbox" class="chkVer" name="chkVer[<?php echo $lk.$vk?>]" value="<?php echo $lk."|".$vk?>" id="chkVer<?php echo $lk.$vk?>"></td>
                        <?php }?>
                      </tr>
                    <?php }?>
                  </tbody>
                </table>
              </div>
              <div class="image-editor col-md-6 text-center" data-img="<?php echo $movie["mv_poster"]?IMGDIR.$movie["mv_poster"]:"";?>" data-width="77" data-height="106" data-zoom="3">
<input type="hidden" name="postername" value="<?php echo $movie["mv_poster"]?>">
<input type="file" class="cropit-image-input hidden">
<div class="cropit-image-preview"><div class="error-msg">The image size should be greater than 231 X 320</div></div>

<input type="range" class="cropit-image-zoom-input exclude">
<input type="hidden" name="poster" class="hidden-image-data exclude" />
<div class="btn-group">
<button type="button" class="btn btn-sm btn-warning imgSelect">Upload Poster <i class="fa fa-image"></i></button>
</div>
</div>
                <!-- <div class="form-group">
                  <label for="txtMovCert" class="control-label">Certificate</label>
                  <input class="form-control" id="txtMovCert" name="txtMovCert" placeholder="Certificate" type="text" >
                  
                </div> 
                <div class="form-group">
                  <label for="txtMovDur" class="control-label">Duration in muinutes</label>
                  <input class="form-control numeric required" data-msg="Please enter the duration in minutes" id="txtMovDur" name="txtMovDur" placeholder="Duration" type="text" >
                  
                </div>
                
                <div class="form-group">
                  <label for="txtMovDesc" class="control-label">Description</label>
                  <textarea class="form-control" id="txtMovDesc" name="txtMovDesc" placeholder="About Movie" ></textarea>
                  
                </div> -->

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