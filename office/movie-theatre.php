<?php
include("template.php");
$mmid=$_GET["mvid"];
$dist=$_GET["dist"];
if(!$mmid || !$dist){
  header("location:".ADMINROOT."notfound");
}
check_access();
head("Movieclick Distribution - Movie Distributions");
main_nav();
$movobj=new MysqliDb(HOST,USER,PWD,DB); 
$movobj->where("mm_id",$mmid);
$moviename=$movobj->getValue("mv_moviemaster","mm_title");

$movobj->where("dist_id",$_SESSION["DIST"]?$_SESSION["DIST"]:$dist);
$distname=$movobj->getValue("mv_distributor","dist_name");
$curdist=$_SESSION["DIST"]?$_SESSION["DIST"]:$dist;
?>

<link rel="stylesheet" href="<?php echo ROOT?>plugins/duallistbox/bootstrap-duallistbox.css">
<script src="<?php echo ROOT?>plugins/duallistbox/jquery.bootstrap-duallistbox.js"></script>
<script>
  $(function () {
    
$('#selTheatre').bootstrapDualListbox({ 
          nonSelectedListLabel: 'Non-selected',
          selectedListLabel: 'Selected',
          preserveSelectionOnMove: 'moved',
          selectorMinimalHeight:1000,
          moveOnSelect:false,
          "nonSelectedListLabel":"Theatres",
          "selectedListLabel":"Selected Theatres",
          "infoTextFiltered":'<span class="label label-danger">Filtered {0} from {1}</span>'
        });
//mvthNot btnMvThUpdate
$(document).on("submit","#frmTheatre",function(evt){
  evt.preventDefault();
$("#thlist").val(JSON.stringify($("#selTheatre").val()));
valid=true;
$("#mvthNot").html("");

  if(valid)
  {
$("#btnMvThUpdate").attr("disabled","disabled").html("Please wait..");
    $.ajax({"url":"<?php echo ROOT?>ajax/common-ajax.php",type:'post',data:$("#frmTheatre").serialize(),success:function(returnData){
$("#btnMvThUpdate").removeAttr("disabled").html("Save");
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
      <h1>Theatre list for <?php echo "<span class='text-danger'>".$moviename."</span> by <span class='text-success'>".$distname."</span>" ?>      </h1>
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
              $movobj->orderBy("th.th_sname","ASC");
              $movobj->where("th.th_status",9,"!=");
              //$movobj->where("mt.mm_id",$mmid);
              $movobj->join("mv_mmtheatre mt","th.th_id=mt.th_id AND mt.dist_id=$curdist AND mt.mm_id=$mmid","LEFT");
              $movobj->join("mv_zone zn","zn.zn_id=th.th_zone");
              $tharray=$movobj->get("mv_theatre th",null,"th.th_id,CONCAT(th.th_sname,' ',th.th_town,'-',zn.zn_name) AS th_sname,mt.mt_id");
              //echo $movobj->getLastQuery();
              if($movobj->count){?>
                <select id="selTheatre" name="selTheatre[]" multiple="multiple">
                  <?php foreach($tharray as $th){
                    $selected=$th['mt_id']?"selected='selected'":"";
                    echo "<option $selected value='$th[th_id]'>$th[th_sname]</option>";
                  }?>
                </select>
              <?php }  ?>
              <form name="frmTheatre" id="frmTheatre" method="post">
                <input type="hidden" name="action" value="copyTheatre">
                <input type="hidden" name="dist" value="<?php echo $curdist?>">
                <input type="hidden" name="mvid" value="<?php echo $mmid?>">
                <input type="hidden" name="thlist" id="thlist">
              <div class="row text-right" >
                <div class="modal-footer">
              <button type="submit" class="btn btn-primary" id="btnMvThUpdate">Save</button>
            </div>
            <div id="mvthNot"></div>
            </div>
            </form>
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