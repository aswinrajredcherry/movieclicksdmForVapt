<?php
include("template.php");
$uid=$_GET["manager"];
if(!$uid){
  header("location:".ADMINROOT."notfound");
}
check_access();
head("Movieclick Distribution - Manager Theatres");
main_nav();
$movobj=new MysqliDb(HOST,USER,PWD,DB); 
$movobj->where("u_id",$uid);
$user=$movobj->getValue("mv_user","u_name");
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
      <h1>Theatre list for <?php echo "<span class='text-danger'>".$user."</span> " ?>      </h1>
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
              $movobj->orderBy("mz.zn_id,th.th_sname","ASC");
              $movobj->where("th_status",0);

              $movobj->join("mv_usertheatre ut","th.th_id=ut.th_id AND ut.u_id=$uid","LEFT");
              $movobj->join("mv_zone mz","mz.zn_id=th.th_zone");
              $tharray=$movobj->get("mv_theatre th",null,"th.th_id,CONCAT(th.th_sname,' ',th.th_town,' - ',mz.zn_name) AS th_sname,ut.ut_id");
              //echo $movobj->getLastQuery();
              if($movobj->count){?>
                <select id="selTheatre" name="selTheatre[]" multiple="multiple">
                  <?php foreach($tharray as $th){
                    $selected=$th['ut_id']?"selected='selected'":"";
                    echo "<option $selected value='$th[th_id]'>$th[th_sname]</option>";
                  }?>
                </select>
              <?php }  ?>
              <form name="frmTheatre" id="frmTheatre" method="post">
                <input type="hidden" name="action" value="userTheatre">
                <input type="hidden" name="user" value="<?php echo $uid?>">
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