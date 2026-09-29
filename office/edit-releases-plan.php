<?php
include("template.php");
$mmid=$_GET["mvid"];
$dist=$_GET["dist"];
$rpid=$_GET["rpid"];
if(!$rpid){
  header("location:".ADMINROOT."notfound");
}
check_access();

$movobj=new MysqliDb(HOST,USER,PWD,DB); 
$movobj->where("rp_id",$rpid);
$movobj->where("rp_status",9,"!=");
$single=$movobj->getOne("mv_release_plan","rp_name,mm_id,dist_id");
if($movobj->count<=0){
 header("location:".ADMINROOT."notfound"); 
}
$rpname=$single["rp_name"];
$mmid=$single["mm_id"];
$dist=$single["dist_id"];
head("Movieclick Distribution - Edit Release Plan");
main_nav();
$movobj=new MysqliDb(HOST,USER,PWD,DB); 
$movobj->where("mm_id",$mmid);
$moviename=$movobj->getValue("mv_moviemaster","mm_title");

$movobj->where("dist_id",$_SESSION["DIST"]?$_SESSION["DIST"]:$dist);
$distname=$movobj->getValue("mv_distributor","dist_name");
$curdist=$_SESSION["DIST"]?$_SESSION["DIST"]:$dist;

?>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<style type="text/css">
  .headInput .has-error{border-bottom: 2px solid #c30001!important;}
</style>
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
$(document).on("click",".chkAll",function(chk){
chk.stopPropagation();  
prop=$(this).prop("checked");
trg=$(this).data("trg");
$(trg).prop("checked",prop);
});
$(document).on("submit","#frmMov",function(evt){
  evt.preventDefault();
  valid=true;
  delIds=[];
  curth=[];
  
$("#mvMsg").html("");
$("#frmMov .has-error").removeClass("has-error");
if(!$("#txtRpName").val()){
 $("#txtRpName").addClass("has-error");
 dv=$("<div>").addClass("callout callout-danger").html("Plaease provide the title for the release plan");
 $("#mvMsg").html(dv);
 var body = $("html, body");
 body.stop().animate({scrollTop:0}, 1500, 'swing');
 return; 
}
  //chkThmV
  $(".unChk:not(:checked)").each(function(ky,chk){
    delIds.push($(this).data('id'));
  });
  $(".chkThmV:checked").each(function(ky,chk){
    curth.push($(this).val());
  });
  //console.log(delIds);
  //return false;
  if(valid)
  {
rpname=$("#txtRpName").val();
    $.ajax({"url":"<?php echo ROOT?>ajax/common-ajax.php",type:'post',data:{"mmId":$("#mmId").val(),"distId":$("#distId").val(),"rpid":$("#rpid").val(),"action":"releasePlan","rpname":rpname,"curth":curth.join(","),"delIds":delIds},success:function(returnData){
             try{ 
                //alert(returnData);
             resparray=$.parseJSON(returnData)    
             if(resparray.status=="done")
             {
              dv=$("<div>").addClass("callout callout-success").html("Release plan updated successfully");
    $("#mvMsg").html(dv);
    // window.location.href="<?php echo ADMINROOT."list-rp?mvid=$mmid&dist=$dist"?>";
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
       <input type="hidden" name="rpid" id="rpid" value="<?php echo $rpid?>">

        <div class="col-xs-12">
          <div class="box">
            
            <div class="box-body">
              <?php
              $movobj=new MysqliDb(HOST,USER,PWD,DB); 
              $movobj->where("mm_id",$mmid);
              $movobj->where("mv_status",9,"!=");
              $versions=$movobj->get("mv_movie",null,"mv_id,mv_lang,mv_3d");
             
              $movobj->where("rp_id",$rpid);
              $exist=$movobj->get("mv_release_plan_detail",null,"rpd_id,mv_id,th_id");
              $thmv=Array();
              foreach($exist as $ex){
               $thmv[$ex["th_id"]][$ex["mv_id"]]= $ex["rpd_id"];
              }
              /*echo $movobj->getLastQuery();
              print_r($exist);*/
              $movobj->orderBy("th.th_sname","ASC");
              $movobj->where("th.th_status",9,"!=");
              //$movobj->where("mt.mm_id",$mmid);
              $movobj->join("mv_mmtheatre mt","th.th_id=mt.th_id AND mt.dist_id=$curdist AND mt.mm_id=$mmid");
              $movobj->join("mv_zone zn","zn.zn_id=th.th_zone");
              $tharray=$movobj->get("mv_theatre th",null,"th.th_id,th.th_sname,th.th_town,zn.zn_name,mt.mt_id");

              if($movobj->count){
              ?>
              <div class="headInput">
  <input type="text" name="txtRpName" id="txtRpName" value="<?php echo $rpname?>" placeholder="Rlease Plan Title">
</div>
              <div class="table-responsive">
                <table id="tblMov" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th width="2%">Si NO</th>
                  <th width="10%">Zone</th>
                  <th width="10%">Town</th>
                  <th width="20%">Theatre</th>
                  <?php foreach($versions as $ver){?>
                  <th><?php echo $LANGAR[$ver["mv_lang"]]." ".$VERSIONAR[$ver["mv_3d"]]?><br>
                    <input type="checkbox" class="chkAll" data-trg=".chk<?php echo $ver["mv_lang"]."-".$ver["mv_id"]?>"></th>
                <?php }?>
                </tr>
                </thead>
                <tbody>
                <?php 
                foreach ($tharray as $key => $th) {

                ?>
                <tr>
                  <td><?php echo $key+1;?></td>
                  <td><?php echo $th["zn_name"]?></td>
                  <td><?php echo $th["th_town"]?></td>
                  <td><?php echo $th["th_sname"]?></td>
                   <?php foreach($versions as $vers){

                    ?>
                   <td>
                     <input type="checkbox" <?php echo  $thmv[$th["th_id"]][$vers["mv_id"]]?"data-id='".$thmv[$th["th_id"]][$vers["mv_id"]]."'":"";?> class="chkThmV chk<?php echo $vers["mv_lang"]."-".$vers["mv_id"].($thmv[$th["th_id"]][$vers["mv_id"]]?" unChk":"")?>" name="chkThmV[]" value="<?php echo $th["th_id"]."|".$vers["mv_id"]?>" <?php echo  $thmv[$th["th_id"]][$vers["mv_id"]]?"checked='checked'":"";?>>
                     
                   </td>
                   <?php }?> 
                </tr>
                <?php }?>
                
                </tbody>
                
              </table>
              </div>
              <div class="text-right">
                <button class="btn btn-success"  onclick="history.back()">Go Back</button>
              <button class="btn btn-primary"  >Update Release Plan</button>
              </div>
               
              <div id="mvMsg"></div>
              <?php }  else {  ?>
              <div class="callout callout-danger row">
                <h4><i class="icon fa fa-warning"></i> Alert!</h4>
                Oops No release plan to display.
              </div>

                <?php } ?>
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
  <?php footer();