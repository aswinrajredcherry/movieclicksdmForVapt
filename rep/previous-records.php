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
$collrptarr="SELECT th.th_sname,mv.mv_title,mv.mv_lang,mv.mv_3d, SUM(td_cnt) AS cnt,SUM(td_cnt*td_total) AS ttl,sc.sc_name,DATE_FORMAT(sh.sh_ftime,'%b %d,%Y %h:%i %p') as shtime,MAX(td_id) AS td_id,sh.sh_id FROM mv_ticket td JOIN mv_show sh ON sh.sh_id=td.sh_id JOIN mv_movie mv ON mv.mv_id=sh.mv_id JOIN  mv_theatre th ON th.th_id=sh.th_id JOIN mv_screen sc ON sc.sc_id=sh.sc_id   $distqry GROUP BY sh.sh_id ORDER BY td_id DESC LIMIT 10";
//WHERE  sh.sh_date IN('$todaty','$yestday')
$dcollrpt=$dcobj->rawQuery($collrptarr);
if($dcobj->count>0){
//echo $collrptarr;
?>
  <table class="table table-bordered table-hover table-striped">
  <thead class="thead-dark">
    <tr style="background-color: #c30001;color: white;">
      <th scope="col">#</th>
      <th scope="col">Theatre</th>
      <th scope="col">Screen</th>
      <th scope="col">Movie</th>
      <th scope="col">Showtime</th>
      <th scope="col">Audience</th>
      <th scope="col">Gross</th>
    </tr>
  </thead>
  <tbody>
<?php foreach($dcollrpt as $index=>$row){
$mvttl="[".$LANGAR[$row["mv_lang"]]." ".$VERSIONAR[$row["mv_3d"]]."] ".$row["mv_title"];
  ?>
  <tr>
<td><?php echo $index+1;?></td>
<td><?php echo $row["th_sname"]?></td>
<td><?php echo $row["sc_name"]?></td>
<td><?php echo $mvttl?></td>
<td><a href="#" style="color: #c30001;font-weight: 600;" class='openModal' data-movie="<?php echo $mvttl?>" data-screen="<?php echo $row["sc_name"]?>" data-shtm="<?php echo $row["shtime"]?>"  data-id="<?php echo $row["sh_id"]?>"> <?php echo $row["shtime"]?> </a></td>
<td><?php echo $row["cnt"]?></td>
<td><?php echo number_format($row["ttl"],2)?></td>
</tr>
<?php }?>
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
