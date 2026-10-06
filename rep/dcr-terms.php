<?php
include("template.php");
head();
$todaty=date("Y-m-d");
$yestday=date("Y-m-d",strtotime("- 1 Day"));
?>
 <div  class="container" >
<div class="row">
<div class="col-xs-12 text-left ">
<div class="form-group" style="padding-top: 20px;">
<div class="col-xs-12 nopad">
<div class="col-xs-12 padlr5 table-responsive" style="font-size: 14px;">
  <?php
$disbtn=false; 
$dcobj=new MysqliDb(HOST,USER,PWD,DB);
$dt=date("Y-m-d",strtotime("- 2 Day"));
$collrptarr="SELECT mv.mv_title,mv.mv_lang,mv.mv_3d, SUM(td_cnt) AS cnt,SUM(td_cnt*td_admin) AS net,SUM(td_cnt*td_total) AS ttl,SUM(td_gst*td_cnt) AS gst,MAX(sh.sh_date)AS sh_date,th.th_sname,th.th_district,MAX(td_id) AS td_id,dm.dm_percent,dm.dm_file,dm.dm_bata,dm.dm_kfc,dm.dm_id,th.th_id,mv.mv_id,mm.dist_id FROM mv_mmtheatre mm JOIN 
 mv_movie mv ON mm.mm_id=mv.mm_id  JOIN mv_theatre th ON mm.th_id=th.th_id JOIN mv_mvtheatre mt ON mt.mv_id=mv.mv_id AND th.th_id=mt.th_id JOIN mv_ticket td ON td.th_id=th.th_id AND td.mv_id=mv.mv_id JOIN mv_show sh ON sh.sh_id=td.sh_id AND sh.mv_id=mv.mv_id LEFT JOIN mv_dcrmaster dm on dm.th_id=th.th_id AND mv.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date WHERE JSON_CONTAINS(mm.mt_rep,'$_SESSION[RPUSER]') AND sh_date >='$dt' GROUP BY sh.th_id,sh.sh_date,th.th_sname,th.th_district,dm.dm_percent,dm.dm_bata,dm.dm_id,th.th_id,mv.mv_id,mm.dist_id ORDER BY td_id DESC LIMIT 20";
// echo $collrptarr;
$dcollrpt=$dcobj->rawQuery($collrptarr);
if($dcobj->count>0){
//echo $collrptarr;
?>
  <table class="table table-bordered table-hover table-striped">
  <thead class="thead-dark">
    <tr style="background-color: #c30001;color: white;">
<th width="8%" >Si NO</th>
<th width="5%" class='noprint'>Action</th>
<!-- <th width="10%" >District</th> -->
<th width="15%" >Theatre</th>
<th width="15%" >Movie</th>
<th width="5%" >Admin.</th>
<!-- <th width="10%" >Net</th> -->
<!-- <th width="10%" >GST</th> -->
<th width="5%" >Gross</th>
</tr>
  </thead>
  <?php

$counter=0;$ongttl=0;
$grttl=0; $oftkt=0;$ttlnet=0;$ttlgst=0;
$onttl=0;$ontkt=0;
foreach($dcollrpt as $colrpt):
$counter++;
$oftkt+=$colrpt["cnt"];
$ttlnet+=$colrpt["net"];
$ttlgst+=$colrpt["gst"];
$grttl+=$colrpt["ttl"];
$mvttl="[".$LANGAR[$colrpt["mv_lang"]]." ".$VERSIONAR[$colrpt["mv_3d"]]."] ".$colrpt["mv_title"];
?>
<tr>
<td><?php echo $dspdt=date("d-M,Y",strtotime($colrpt["sh_date"]))?></td>
<td class='noprint'>
    <?php //echo $colrpt["dm_id"]?"<a class='text-aqua goToDcr' data-thid='$colrpt[th_id]' data-mvid='$colrpt[mv_id]' data-id='".$colrpt["dm_id"]."' href='#' >View Details</a>":"";
    echo "<a class='btn btn-sm btn-success modlOpener' data-id='$colrpt[dm_id]' data-thid='$colrpt[th_id]' data-mvid='$colrpt[mv_id]' data-dist='$colrpt[dist_id]' data-dt='$colrpt[sh_date]' data-percent='$colrpt[dm_percent]' data-txt=' for $mvttl @ on $colrpt[th_sname] $dspdt' data-kfc='$colrpt[dm_kfc]' data-bata='$colrpt[dm_bata]' >".($colrpt["dm_id"]?"Update":"Create")." DCR</a> ";?>
<?php echo $colrpt["dm_percent"]?"<strong>$colrpt[dm_percent] %</strong>":"";?>
</td>
<!-- <td><?php echo $colrpt["th_district"];?></td> -->
<td><?php echo $colrpt["th_sname"];?></td>
<td><?php echo $mvttl;?></td>
<td><?php echo $colrpt["cnt"];?></td>
<!-- <td><?php echo number_format($colrpt["net"],2);?></td> -->
<!-- <td><?php echo number_format($colrpt["gst"],2);?></td> -->
<td><?php echo number_format($colrpt["ttl"],2);?></td> 

</tr>
<?php endforeach;?>
  </tbody>
</table>
<?php } else echo '<div style="margin-top:40%;" class="alert alert-danger">No previous records to show</div>';?>
<a class="float-btn" href="<?php echo ROOT?>rep/dashboard"><i class="fa fa-chevron-left"></i></a>


</div>



</div>
<div style="clear: both;"></div>
<div id="pageNot"></div>


</div>

  
</div>

</div>


</div>

</div>
<div id="mdlDcr" class="modal fade">

    <div class="modal-dialog">

        <div class="modal-content">
            <form name="frmDcr" id="frmDcr">
                    <input type="hidden" value="dcrPercent" name="action">
                    <input type="hidden" value="" name="dmid" id="dmid">
                    <input type="hidden" value="" name="mvid" id="mvid">
                    <input type="hidden" value="" name="thid" id="thid">
                    <input type='hidden' name='distid' id='distid' value=''>
                    <input type="hidden" value="" name="dmdate" id="dmdate">

            <div class="modal-header">

                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="dcrMdlTitle">Confirm Payments</h4>
            </div>

            <div class="modal-body">
                
                    <div class="box-body">
                       
                    <div class="form-group row">
                    <label for="txtPrcent" class="col-sm-4 control-label">Percent</label>
                    <div class="col-sm-8">
                    <input type="number" class="form-control numeric" data-msg="Enter the percent" id="txtPrcent" name="txtPrcent" >
                    </div>
                    </div>
                    <div class="form-group row">
                    <label for="txtBata" class="col-sm-4 control-label">Rep. Bata</label>
                    <div class="col-sm-8">
                    <input type="number" class="form-control numeric" data-msg="Enter the Rep. Bata" id="txtBata" name="txtBata" >
                    </div>
                    </div>
                    <div class="form-group row">
                    
                    <label for="txtKFC" class="col-sm-4 control-label">KFC.</label>
                    <div class="col-sm-8">
                    <input type="number" class="form-control numeric" data-msg="Enter the KFC" id="txtKFC" name="txtKFC" step=".01" >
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
<form name="frmGoDCR" id="frmGoDCR" target="_blank" method="post" action="<?php echo ROOT?>rep/dcr-detail" style="display:none;">
    <input type="hidden" name="godcrId" id="godcrId">
    <input type="hidden" name="godcrThid" id="godcrThid">
    <input type="hidden" name="godcrmvid" id="godcrmvid">
</form>
<?php footer();?>
<script type="text/javascript">
	//openModal data-target='#mdlShowDetail'
  var clicked=false;
  $(document).on("input",".numeric",function(){
    val=this.value.replace("+","").replace(/ /g,'');
   newval=val.replace(/\D/g,'');
        if(isNaN(val)||newval=="" || val<0)
        {
            this.value=newval;
        }
    
    });
$(document).on("click",".modlOpener",function(){
dmid=$(this).data("id");    
percent=$(this).data("percent");    
bata=$(this).data("bata");
thid=$(this).data("thid");
mvid=$(this).data("mvid");
distid=$(this).data("dist");
dmdate=$(this).data("dt");
kfc=$(this).data("kfc");
$("#dmid").val(dmid);  
$("#txtPrcent").val(percent);  
$("#txtBata").val(bata);  
$("#txtKFC").val(kfc);  
$("#mvid").val(mvid);  
$("#thid").val(thid);  
$("#distid").val(distid);  
$("#dmdate").val(dmdate);  

$("#btnDcr").html("Save").removeAttr("disabled");
$("#dcrMsg").html("");
headtxt=$(this).data("txt");
$("#dcrMdlTitle").html(dmid?"Update DCR":"Create DCR"+headtxt);
$("#mdlDcr").modal("show");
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
        $("<div class='alert alert-success'>").html("DCR Saved successfully").appendTo("#dcrMsg");
    }
});

});
$(document).on("click",".goToDcr",function(e){
e.preventDefault();
dmid=$(this).data("id");
mvid=$(this).data("mvid");
thid=$(this).data("thid");
$("#godcrId").val(dmid);
$("#godcrmvid").val(mvid);
$("#godcrThid").val(thid);
$("#frmGoDCR").submit();
});
</script>
</body>
</html>
