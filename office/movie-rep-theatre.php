<?php
include("template.php");
$mvid=$_GET["mvid"];
$dist=$_GET["dist"];
if(!$mvid || !$dist){
  header("location:".ADMINROOT."notfound");
}
check_access();
head("Movieclick Distribution - Movie Distributions with Rep");
main_nav();
//ini_set("display_errors",1);
$movobj=new MysqliDb(HOST,USER,PWD,DB); 
$movobj->where("mv_id",$mvid);
$threpname=$movobj->getValue("mv_movie","mv_title");

$movobj->where("dist_id",$_SESSION["DIST"]?$_SESSION["DIST"]:$dist);
$distname=$movobj->getValue("mv_distributor","dist_name");
$curdist=$_SESSION["DIST"]?$_SESSION["DIST"]:$dist;
?>

<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/bootstrap-select/bootstrap-select.min.css">

<!-- Latest compiled and minified JavaScript -->
<script src="<?php echo ROOT?>plugins/bootstrap-select/bootstrap-select.min.js"></script>
<script>
  $(function () {
var saving=false;    
$('.selRep').selectpicker({"width":"200px","liveSearch":true});
$('#tblRep').DataTable({
"paging": true,
"lengthChange": false,
"searching": true,
"ordering": true,
"info": true,
"autoWidth": false,
"pageLength": 100
});
$(document).on("submit",".frmRepMap",function(evt){
btn=$(this).find(".btnSubmit");
evt.preventDefault();
if(saving){
  return false;
}
valid=true;
  if(valid)
  {
    frmdata=$(this).serialize();
$(btn).attr("disabled","disabled").html("Please wait..");
    $.ajax({"url":"<?php echo ROOT?>ajax/common-ajax.php",type:'post',data:frmdata,success:function(returnData){
$(btn).removeAttr("disabled").html("Update");
             try{
                //alert(returnData);
             resparray=$.parseJSON(returnData)    
             if(resparray.status=="done")
             {
              dv=$("<div>").addClass("callout callout-success").html("Theatre list updated successfully");
    $("#mvthNot").html(dv);
            location.reload();
             }
             
         }catch(err){}
             
          }
      });
  }
  else
  {
    dv=$("<div>").addClass("callout callout-danger").html("Please check all inputs");
    $("#mvthNot").html(dv);
                
  }
});

  });
</script>
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>Theatre list for <?php echo "<span class='text-danger'>".$threpname."</span> by <span class='text-success'>".$distname."</span>" ?>      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Theatre list</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            
            <div class="box-body">
              
              <?php
              $movobj->where("r_status",9,"!=");
              $reps=$movobj->get("mv_rep",null,"r_id,r_name");
              $movobj->orderBy("th.th_sname","ASC");
              $movobj->groupBy("mt.mt_id,th.th_id");
              $movobj->join("mv_mvtheatre mt","th.th_id=mt.th_id AND mt.dist_id=$curdist AND mt.mv_id=$mvid");
              ///$movobj->join("mv_rep r","JSON_CONTAINS(mt.mt_rep,r.r_id)","LEFT");
              $tharray=$movobj->get("mv_theatre th",null,"th.th_id,CONCAT(th.th_sname,' ',th.th_town) AS th_sname,mt.mt_id,mt.mt_rep");
              ///echo $movobj->getLastQuery();
              if($movobj->count){?>
                
              <table id="tblRep" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th>Si NO</th>
                  <th>Theatre</th>
                  <th>Rep</th>
                </tr>
                </thead>
                <tbody>
                <?php 
                foreach($tharray as $key=>$threp){
                  $curep=$threp["mt_rep"]?json_decode($threp["mt_rep"],true):Array();
                ?>
                <tr>
                  <td><?php echo $key+1;?></td>
                  <td><?php echo $threp["th_sname"];?></td>
                  <td><form class="frmRepMap">
<input type="hidden" name="action" value="mapRep">
<input type="hidden" name="mtId" value="<?php echo $threp["mt_id"]?>">

<div class="input-group">
      <select class="form-control selRep" name="selRep[]" multiple="multiple"><?php foreach($reps as $rep){$selected=in_array($rep["r_id"], $curep)?"selected='selected'":"";echo  "<option $selected value='$rep[r_id]'>$rep[r_name]</option>";}?></select>
      <span class="input-group-btn">
        <button class="btn btn-danger btnSubmit">Update</button>
      </span>
    </div><!-- /input-group -->
                    <div class="input-group">
 

</div></form>
                    <?php if($thperm){?>
                      <a class="btn bg-primary btn-sm" data-type="movie" data-title="movie" data-toggle="modal" href="<?php echo ADMINROOT."movie-theatre?mvid=".$threp["mv_id"]."&dist=".$threp["dist_id"]?>" ><i class="fa fa-list" data-toggle="tooltip" title="List of Theatres" data-placement = "top"></i></a>
                      <a class="btn bg-green btn-sm" data-type="movie" data-title="movie" data-toggle="modal" href="<?php echo ADMINROOT."movie-rep-theatre?mvid=".$threp["mv_id"]."&dist=".$threp["dist_id"]?>" ><i class="fa fa-users" data-toggle="tooltip" title="List of Theatres with Rep" data-placement = "top"></i></a><?php }
                    if($delperm){?>
                    <a class="btn bg-maroon btn-sm" data-type="movvmap" data-title="Mapping" data-toggle="modal" data-target="#delConDlg" data-delid="<?php echo $threp["md_id"]?>" ><i class="fa fa-trash-o" data-toggle="tooltip" title="Remove" data-placement = "top"></i></a><?php }?></td>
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
  
  <?php footer();