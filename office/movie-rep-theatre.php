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
$movobj->where("mm_id",$mvid);
$threpname=$movobj->getValue("mv_moviemaster","mm_title");

$movobj->where("dist_id",$_SESSION["DIST"]?$_SESSION["DIST"]:$dist);
$distname=$movobj->getValue("mv_distributor","dist_name");
$curdist=$_SESSION["DIST"]?$_SESSION["DIST"]:$dist;
?>
<link rel="stylesheet" href="<?php echo ROOT?>css/flatpickr.css"/>

<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>js/flatpickr.js"></script>

<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/bootstrap-select/bootstrap-select.min.css">

<!-- Latest compiled and minified JavaScript -->
<script src="<?php echo ROOT?>plugins/bootstrap-select/bootstrap-select.min.js"></script>
<script>
var PayIds=[];
  $(function () {
var saving=false;    
$(".dp").flatpickr({dateFormat: "Y-m-d",maxDate:"today"});
$(document).on("click",".btnRep",function(){
$(this).closest(".reptd").hide();
ids=$(this).data("id");
mtid=$(this).data("mt");
curtd=$(this).closest("td");
rpfrm=$("#repWrap").clone();
rpfrm.removeAttr("id");
rpfrm.removeClass("hidden");
rpfrm.find(".mtId").val(mtid);
rpfrm.appendTo(curtd);
if(ids){
$.each(ids,function(index,id){
rpfrm.find(".selRep option[value='"+id+"']").attr("selected","selected");
});
}
rpfrm.find('.selRep').selectpicker({"width":"280px","liveSearch":true});
});
$(document).on("click",".btnRepCancel",function(){
  td=$(this).closest("td");
  td.find(".repWrap").remove();
  td.find(".reptd").show();
});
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
              $reps=$movobj->get("mv_rep",null,"r_id,r_name,r_mobile");
              $movobj->orderBy("th.th_sname","ASC");
              $movobj->groupBy("mt.mt_id,th.th_id");
              $movobj->join("mv_mmtheatre mt","th.th_id=mt.th_id AND mt.dist_id=$curdist AND mt.mm_id=$mvid");
              $movobj->join("mv_zone zn","zn.zn_id=th.th_zone","LEFT");
              $movobj->join("mv_dist_payment dp","dp.mv_id=$mvid AND dp.th_id=th.th_id","LEFT");
              $movobj->join("mv_rep rp","JSON_CONTAINS(mt.mt_rep,rp.r_id)","LEFT");
              $tharray=$movobj->get("mv_theatre th",null,"th.th_id,CONCAT(th.th_sname,' ',th.th_town) AS th_sname,mt.mt_id,mt.mt_rep,dp.dp_id,GROUP_CONCAT(CONCAT(rp.r_name,'-',rp.r_mobile)) AS rep,zn.zn_name");
              if($movobj->count){?>
                
              <table id="tblRep" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th>Si NO</th>
                  <th>Theatre</th>
                  <th>Zone</th>
                  <th>Rep</th>
                  <th>Payment</th>
                </tr>
                </thead>
                <tbody>
                <?php 
                foreach($tharray as $key=>$threp){
                  $viewbtn=!$threp["dp_id"]?"style='display: none;'":"";
                ?>
                <tr>
                  <td><?php echo $key+1;?></td>
                  <td><?php echo $threp["th_sname"];?></td>
                  <td><?php echo $threp["zn_name"];?></td>
                  <td>
                    <div class="reptd">
                    <button class="btn btn-sm bg-aqua btnRep" data-mt="<?php echo $threp["mt_id"];?>" data-id="<?php echo $threp["mt_rep"];?>"><i class="fa fa-pencil-square-o"></i></button>
                    <?php echo $threp["rep"];?>
                    
                                   <?php if($delperm){?>
                                    <a class="btn bg-maroon btn-sm" data-type="movvmap" data-title="Mapping" data-toggle="modal" data-target="#delConDlg" data-delid="<?php echo $threp["md_id"]?>" ><i class="fa fa-trash-o" data-toggle="tooltip" title="Remove" data-placement = "top"></i></a><?php }?></div></td>
                <td class='noprint'>
            <?php echo "<a class='btn btn-sm btn-success modlOpener' data-thid='$threp[th_id]' >Pay Now</a> ";?>
            <?php echo "<a class='btn btn-sm btn-info openModal' data-thid='$threp[th_id]' data-mvid='$mvid' $viewbtn>View Detalis</a>";?>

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
  <div class="hidden repWrap" id="repWrap">
   <form class="frmRepMap">
                      <input type="hidden" name="action" value="mapRep">
                      <input type="hidden" name="mtId" class="mtId" >

                  <div class="input-group">
                      <select class="form-control selRep" name="selRep[]" multiple="multiple">
                        <?php foreach($reps as $rep){
                          echo "<option value='$rep[r_id]'>$rep[r_name] - $rep[r_mobile]</option>";
                          ?>
                        <?php }?>
                      </select>
                      <span class="input-group-btn">
                        <button class="btn btn-danger btnRepCancel" type="button">Cancel</button>
                        <button class="btn btn-success btnSubmit">Update</button>
                      </span>
                    </div>
                    </form> 
  </div>
  <div class="modal fade " id="mdlPayDetail" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="mdlPayDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title pull-left" id="mdlPayDetailLabel"> <b>Payment Details </b></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
       
      <table class="table table-bordered table-hover table-striped">
  <thead class="thead-dark">
    <tr>
      <th scope="col">#</th>
      <th scope="col">Date</th>
      <th scope="col">Amount</th>
      <th scope="col">Note</th>
      <th></th>
    </tr>
  </thead>
  <tbody id="dispWrp">
  </tbody>

</table>


<div class="clearfix"></div>
<div id="pageNot"></div>


  </div>
  <div class="modal-footer">
     <button type="button" class="btn btn-warning" id="paysave">Confirm</button>
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>
      </div>
      
    </div>
  </div>
</div>
  <div id="mdlPay" class="modal fade">

    <div class="modal-dialog">

        <div class="modal-content">
            <form name="frmDcr" id="frmDcr">
                    <input type="hidden" value="distPayment" name="action">
                    <input type="hidden" value="<?php echo $mvid?>" name="mvid" id="mvid">
                    <input type="hidden" value="" name="thid" id="thid">
                    <input type='hidden' name='distid' id='distid' value='<?php echo $dist?>'>
                    <input type="hidden" value="" name="dmdate" id="dmdate">

            <div class="modal-header">

                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="dcrMdlTitle">Make Payment</h4>
            </div>

            <div class="modal-body">
                
                    <div class="box-body">
                       
                    <div class="form-group row">
                    <label for="txtAmt" class="col-sm-4 control-label">Amount</label>
                    <div class="col-sm-8">
                    <input class="form-control numeric" placeholder="Enter the Amount" id="txtAmt" name="txtAmt" >
                    </div>
                    </div>
                    <div class="form-group row">
                    <label for="txtAmt" class="col-sm-4 control-label">Date</label>
                    <div class="col-sm-8">
                    <input type="text" name="txtdt" id="txtdt" class="inputsty form-control dp" placeholder="Payment Date">
                    </div>
                    </div>
                    <div class="form-group row">
                    <label for="txtNote" class="col-sm-4 control-label">Note</label>
                    <div class="col-sm-8">
                    <textarea class="form-control" id="txtNote" name="txtNote" placeholder="Note  (if any)" ></textarea> 

                    </div>
                    </div>

                    
                    </div>
                    <div id="dcrMsg"></div>
                
            </div>

            <div class="modal-footer">
              <button type="submit" id="btnDcr" class="btn btn-danger">Save</button>
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
            </div>
</form>
        </div>

    </div>

</div>
  
  <?php footer();?>
<script>

  // make payment

$(document).on("click",".modlOpener",function(){
thid=$(this).data("thid");
$("#thid").val(thid);   
$("#btnDcr").html("Save").removeAttr("disabled");
$("#dcrMsg").html("");
$("#mdlPay").modal("show");
});
$(document).on("submit","#frmDcr",function(evt){
evt.preventDefault();
frmdata=$(this).serialize();
$("#btnDcr").html("Please wait..").attr("disabled","disabled");
$.ajax({
    url: '<?php echo ROOT?>ajax/theatre-ajax.php',
    type: 'POST',
    data: frmdata,
})
.done(function(response) {
    jsn=$.parseJSON(response);
    if(jsn.status=="done"){
        location.reload();
        $("<div class='alert alert-success'>").html("Payment added successfully").appendTo("#dcrMsg");
    }
});

});

// end make payment

// payment details
$(document).on("click",".openModal",function(evt){
PayIds=[];
    evt.preventDefault();
$("#dispWrp").html("");  
    thid=$(this).data("thid");
    mvid=$(this).data("mvid");
    $.ajax({
      url: '<?php echo ROOT?>ajax/theatre-ajax.php',
      type: 'POST',
      data: {"action": 'getPaydetail',"thid":thid,"mvid":mvid},
    })
    .done(function(response) {
          try{
          jsnresp=$.parseJSON(response);
          if(jsnresp.status=="done"){
          $.each(jsnresp.data,function(index,elm){
            amt=new Intl.NumberFormat('en-IN', { maximumSignificantDigits: 3 }).format(elm.amount,);
            note=elm.note;
            pdate=elm.payment_date;
            tr=$("<tr>").appendTo("#dispWrp");
            $("<td>").html(index+1).appendTo(tr);
            $("<td>").html(pdate).appendTo(tr);
            $("<td>").html(amt).appendTo(tr);
            $("<td>").html(note).appendTo(tr);
            $("<td>").html("<button type='submit' id='paydelete' class='btn btn-danger' data-pt="+elm.dp_id+">Delete</button>").appendTo(tr);
});
if(jsnresp.data.length){
$("#mdlPayDetail").modal("show");}
        }else{
$("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
}   
}catch(exp){
$("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
}
    });
    });
$(document).on("click","#paydelete",function(evt){
evt.preventDefault();
var dp_id = $(this).data("pt");
$(this).closest("tr").fadeOut();
PayIds.push(dp_id);
});
$(document).on("click","#paysave",function(evt){
evt.preventDefault();
$.ajax({
url: '<?php echo ROOT?>ajax/theatre-ajax.php',
type: 'POST',
data: {"action": 'editPaydetail',"payIds":PayIds},
  })
  .done(function(response) {
    try{
    jsnresp=$.parseJSON(response);
    if(jsnresp.status=="done"){
PayIds=[];     
$("#mdlPayDetail").modal("hide");
location.reload();
    }
}
catch(exp){
$("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
}
});
  });


  </script>