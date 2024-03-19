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
$distqry=$_SESSION['RPUSER']?" WHERE td.r_id =$_SESSION[RPUSER]":"";
$collrptarr="SELECT mv.mv_title, SUM(td_cnt) AS cnt,SUM(td_cnt*td_admin) AS net,SUM(td_cnt*td_total) AS ttl,SUM(td_gst*td_cnt) AS gst,MAX(sh.sh_date)AS sh_date,th.th_sname,th.th_district,MAX(td_id) AS td_id,dm.dm_percent,dm.dm_file,dm.dm_bata,dm.dm_id,th.th_id,mv.mv_id FROM 
mv_mvtheatre mm JOIN mv_movie mv ON mm.mv_id=mv.mv_id JOIN mv_theatre th ON mm.th_id=th.th_id JOIN mv_ticket td ON td.th_id=mm.th_id AND td.mv_id=mm.mv_id JOIN mv_show sh ON sh.sh_id=td.sh_id LEFT JOIN mv_dcrmaster dm on dm.th_id=th.th_id AND mv.mv_id=dm.mv_id  WHERE JSON_CONTAINS(mm.mt_rep,'$_SESSION[RPUSER]') GROUP BY sh.th_id,th.th_sname,th.th_district,dm.dm_percent,dm.dm_bata,dm.dm_id,th.th_id,mv.mv_id ORDER BY td_id DESC LIMIT 20";
echo $collrptarr;
$dcollrpt=$dcobj->rawQuery($collrptarr);
if($dcobj->count>0){
//echo $collrptarr;
?>
  <table class="table table-bordered table-hover table-striped">
  <thead class="thead-dark">
    <tr style="background-color: #c30001;color: white;">
<th width="8%" >Si NO</th>
<th width="10%" >District</th>
<th width="15%" >Theatre</th>
<th width="15%" >Movie</th>
<th width="10%" >Audience</th>
<th width="10%" >Net</th>
<th width="10%" >GST</th>
<th width="10%" >Gross</th>
<th width="20%" class='noprint'>Action</th>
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
?>
<tr>
<td><?php echo $counter?></td>
<td><?php echo $colrpt["th_district"];?></td>
<td><?php echo $colrpt["th_sname"];?></td>
<td><?php echo $colrpt["mv_title"];?></td>
<td><?php echo $colrpt["cnt"];?></td>
<td><?php echo number_format($colrpt["net"],2);?></td>
<td><?php echo number_format($colrpt["gst"],2);?></td>
<td><?php echo number_format($colrpt["ttl"],2);?></td> 
<td class='noprint'>
    <?php echo "<a class='btn btn-sm btn-success modlOpener' data-id='$colrpt[dm_id]' data-thid='$colrpt[th_id]' data-mvid='$colrpt[mv_id]' data-percent='$colrpt[dm_percent]' data-bata='$colrpt[dm_bata]' >".($colrpt["dm_id"]?"Update":"Create")." DCR</a> ";?>
<?php echo $colrpt["dm_percent"]?"<strong>$colrpt[dm_percent] %</strong>":"";?>
</td>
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
<div class="modal fade " id="mdlShowDetail" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="mdlShowDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title pull-left" id="mdlShowDetailLabel"> <b>Show details  </b></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="overlay" >
    
<div class="col-xs-12 ">
  <div class="col-xs-12 padlr5 ">

    <div>
     <span class="fontw"> Movie : </span> <span class="colred" id="mvname">  </span>
    </div>
    
  </div>
 
</div>

    
<div class="col-xs-12 pt10">
  
   <div class="col-xs-12 padlr5 ">

    <div>
     <span class="fontw"> Screen :
 </span> <span class="" id="scname">  </span>
    </div>
    
  </div>
</div>



<div class="col-xs-12 pt10">
 <div class="col-xs-6 padlr5 ">

    <div>
     <span class="fontw"> Date : 
 </span> <span class="" id="shdat">  </span>
    </div>
    
  </div><div class="col-xs-6 padlr5 ">

    <div>
     <span class="fontw">  Show Time :  </span> <span id="shtime">  </span>
    </div>
    
  </div>
  
</div>
<div id="dispWrp"></div>


<hr>
<div class="clearfix"></div>

  </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<?php footer();?>
<script type="text/javascript">
	//openModal data-target='#mdlShowDetail'
  var clicked=false;
  $(document).on("click",".openModal",function(evt){
    evt.preventDefault();
    if(clicked){
      return false;
    }
    clicked=true;
    $("#dispWrp,#pageNot,#shdat,#shtime,#scname").html("");
    row="";
    shid=$(this).data("id");
    scname=$(this).data("screen");
    mvnm=$(this).data("movie");
    shtm=$(this).data("shtm");
    tmar=shtm.split(" ");
    toentax=0;
    $("#scname").html(scname);
    $("#shdat").html(tmar[0]+" "+tmar[1]);
    $("#shtime").html(tmar[2]+" "+tmar[3]);
    $("#mvname").html(mvnm);
    $.ajax({
      url: '<?php echo ROOT?>ajax/theatre-ajax.php',
      type: 'POST',
      data: {"action": 'getShowdetail',"shid":shid},
    })
    .done(function(response) {
          clicked=false;
          try{
          jsnresp=$.parseJSON(response);
          if(jsnresp.status=="done"){
           $("#mdlShowDetail").modal("show");
          $.each(jsnresp.data,function(index,elm){
clsnm=elm.cl_name;
adm=elm.td_admin;
adm=adm?parseFloat(adm):0;
gst=elm.td_gst;
gst=gst?parseFloat(gst):0;
entax=elm.td_entax;
entax=entax?parseFloat(entax):0;
sld=elm.td_cnt;
sld=sld?parseFloat(sld):0;
tmccess=5;
sglert=elm.td_total;
net=adm*sld;
totgst=sld*gst;
grs=sglert*sld;
toentax=entax*sld;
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
</body>
</html>
