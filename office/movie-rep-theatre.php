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
                  <th>Payment</th>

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
                                   <?php if($delperm){?>
                                    <a class="btn bg-maroon btn-sm" data-type="movvmap" data-title="Mapping" data-toggle="modal" data-target="#delConDlg" data-delid="<?php echo $threp["md_id"]?>" ><i class="fa fa-trash-o" data-toggle="tooltip" title="Remove" data-placement = "top"></i></a><?php }?></td>
                <td class='noprint'>
            <?php echo "<a class='btn btn-sm btn-success modlOpener' data-thid='$threp[th_id]' >Pay Now</a> ";?>
            <?php echo "<a class='btn btn-sm btn-info openModal' data-thid='$threp[th_id]' data-mvid='$mvid' >view detalis</a> ";?>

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
    <tr style="background-color: #428bca;color: white;">
      <th scope="col">#</th>
      <th scope="col">Date</th>
      <th scope="col">Amount</th>

    </tr>
  </thead>
  <tbody id="dispWrp">
  </tbody>
</table>


<div class="clearfix"></div>

  </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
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
                    <input class="form-control numeric" data-msg="Enter the percent" id="txtAmt" name="txtAmt" >
                    </div>
                    </div>
                    <div class="form-group row">
                    <label for="txtNote" class="col-sm-4 control-label">Note</label>
                    <div class="col-sm-8">
                    <textarea class="form-control" id="txtNote" name="txtNote" placeholder="" ></textarea> 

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
$(document).on("click",".modlOpener",function(){
// dmid=$(this).data("id");    

thid=$(this).data("thid");
// mvid=$(this).data("mvid");
// distid=$(this).data("dist");
// amt=$(this).data("amt");


$("#mvid").val();  
$("#thid").val(thid);  
$("#distid").val();  
// $("#txtAmt").val(amt);  

$("#btnDcr").html("Save").removeAttr("disabled");
$("#dcrMsg").html("");
// headtxt=$(this).data("txt");
// $("#dcrMdlTitle").html(dmid?"Update DCR":"ate DCR"+headtxt);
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
$(document).on("click",".openModal",function(evt){
    evt.preventDefault();
    
    row="";
    thid=$(this).data("thid");
    mvid=$(this).data("mvid");

    
    $.ajax({
      url: '<?php echo ROOT?>ajax/theatre-ajax.php',
      type: 'POST',
      data: {"action": 'getPaydetail',"thid":thid,"mvid":mvid},
    })
    .done(function(response) {
          // clicked=false;
          try{
          jsnresp=$.parseJSON(response);
          if(jsnresp.status=="done"){
            $("#mdlPayDetail").modal("show");
           
          $.each(jsnresp.data,function(index,elm){

// clsnm=elm.cl_name;
// adm=elm.td_admin;
// adm=adm?parseFloat(adm):0;
// gst=elm.td_gst;
// gst=gst?parseFloat(gst):0;
// entax=elm.td_entax;
// entax=entax?parseFloat(entax):0;
// sld=elm.td_cnt;
// sld=sld?parseFloat(sld):0;
// tmccess=5;
// sglert=elm.td_total;
// net=adm*sld;
// totgst=sld*gst;
// grs=sglert*sld;
// toentax=entax*sld;
row+="<tr></tr>";
row+="<div class='col-xs-12 pt10'> <div class='col-xs-12 pt10 padlr5 ' style='border: dashed 1px #a90707;padding-bottom: 10px;margin-top: 10px;'><div style='padding-bottom: 10px;'> <span class='colred'> <i class='fa fa-circle' aria-hidden='true'></i> </span>  <span class=''> "+(clsnm)+" (Ticket Rate - "+sglert+" Rs) </span> </div><div class='padbt5 col-xs-6 padlr5'><span class='fontw'> Sold  :  </span> <span class=''> "+sld+" </span></div><div class='col-xs-6 padlr5 '><div><span class='fontw'> Gross  :  </span> <span class='colred'> "+grs.toFixed(2)+" </span></div></div><div  class='col-xs-12 nopad '><div class='col-xs-4 padlr5 '><div><span class='fontw'> Net   :  </span> <span class=''> "+net.toFixed(2)+" </span></div></div>  <div class='col-xs-4 padlr5 '><div><span class='fontw'> G.S.T  :  </span> <span class=''> "+totgst.toFixed(2)+" </span></div></div> <div class='col-xs-4 padlr5 '><div><span class='fontw'> Ent. Tax  :  </span> <span class=''> "+toentax.toFixed(2)+" </span></div></div></div></div></div><hr>"

});
$("#dispWrp").html(row);  
        }else{
$("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
}
          
}catch(exp){
$("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
}
          

    });
    
    
    });
  </script>