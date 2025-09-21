<?php
include("template.php");
if(!$_SESSION["THUSER"]){
header("location:".ROOT);
}
head();
?>
<link rel="stylesheet" href="<?php echo ROOT?>css/flatpickr.css"/>
  <div id="overlay" style="display: none;position: fixed;left: 0px;right: 0px;bottom: 0px;top:60px;z-index: 9;background:#fff;overflow-y: auto;">
<div style="">    
<div class="col-xs-12 ">
  <div class="col-xs-6 padlr5 ">

    <div>
     <span class="fontw"> Movie : </span> <span class="colred" id="mvname">  </span>
    </div>
    
  </div>
   <div class="col-xs-6 padlr5 ">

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
     <span class="fontw"> Show Time :  </span> <span id="shtime">  </span>
    </div>
    
  </div>
  
</div>
</div>
<div id="dispWrp"></div>


<hr>

</div>
  
<div class="wrapper">


 <div  class="container" >
<div class="row">

<form name="frmshwdet" id="frmshwdet" method="post" >
  <input type="hidden" name="action" value="inputData">
<div class="col-xs-12 text-left ">
<div class="form-group" style="padding-top: 0px;">
<div class="row">
  <div class="col-xs-12 nopad">
<div class="col-xs-6 padr5" style="font-size: 14px;"><input type="text" name="txtdt" id="txtdt" class="inputsty form-control dp" placeholder="Show Date"></div>
<div class="col-xs-6 padl5" style="font-size: 14px;"><input type="text" name="txtStime" id="txtStime" class="inputsty form-control tpckr" placeholder="Showtime"></div>
</div>
</div>
<div class="row">
<div class="col-xs-12 nopad">
<div class="col-xs-6 padr5" >
  <select name="selMovie" id="selMovie" class="form-control inputsty fontw">

<?php $thobj=new MysqliDb(HOST,USER,PWD,DB);
$thobj->where("mv_date",date("Y-m-d"),"<=");
$thobj->where("mv.mv_status",9,"!=");
$thobj->where("mt.th_id",$_SESSION["THUSER"]);
$thobj->join("mv_mvtheatre mt","mt.mv_id=mv.mv_id");
$thobj->orderBy("mt.mt_id","DESC");
$movies=$thobj->get("mv_movie mv",null,"mv.mv_id,mv.mv_title,mt.dist_id");
echo $thobj->count>1?"<option value=''>Select Movie</option>":"";
foreach($movies as $mov){
echo "<option value='$mov[mv_id]'>$mov[mv_title]</option>";
}
   ?>
  </select>
</div>
<div class="col-xs-6 padl5" ><select name="selScreen" id="selScreen" class="form-control inputsty fontw"  placeholder="Screen an Screen">
<?php
$thobj->where("sc.th_id",$_SESSION["THUSER"]);
  $thobj->where("sc.sc_status",9,"!=");
  $thobj->where("cl.cl_status",9,"!=");
  $thobj->join("mv_class cl","cl.sc_id=sc.sc_id");
  $scres=$thobj->get("mv_screen sc",null,"sc.sc_id,cl.cl_id,sc.sc_name,cl.cl_count,cl.cl_name,cl.cl_rate");
  foreach($scres as $sc){
  $screens[$sc["sc_id"]]=$sc["sc_name"];
  $classes[$sc["sc_id"]][$sc["cl_id"]]=Array("name"=>$sc["cl_name"],"cnt"=>$sc["cl_count"],"rate"=>$sc["cl_rate"]);
  }
  foreach($screens as $scid=>$screen){
    echo "<option value='$scid'>$screen</option>";
  }
?></select></div>
</div>
</div>
</div>
<div style="clear: both;"></div>
<div id="clsWrpr"></div>




</div>

 

<div class="col-xs-12 text-center mt-10">
<button class="btn btn-lg btn-danger okbtn" id="btnSave" type="button">SUBMIT</button> </div>
<div class="clearfix"></div>
<div id="pageNot"></div>
</form>

</div>
</div>
</div>
<a class="float-btn" href="<?php echo ROOT?>dashboard"><i class="fa fa-chevron-left"></i></a>
<?php footer();?>
<script src="<?php echo ROOT?>js/flatpickr.js"></script>
<script type="text/javascript">
	$(".dp").flatpickr({defaultDate:"<?php echo date("Y-m-d")?>",dateFormat: "Y-m-d",maxDate:"today"});
  $(".tpckr").flatpickr({enableTime: true,
    noCalendar: true,
    dateFormat: "h:i K",
    disableMobile:true});
  var jsclass=<?php echo json_encode($classes);?>;
  drowClass();
  $(document).on("change","#selScreen",drowClass);
  function drowClass(){
$("#btnSave").hide();
$("#clsWrpr").html("");
curscren=$("#selScreen").val();

$(jsclass[curscren]).each(function(index,cls){
  $.each(cls,function(key,cl){
wrpr=$("<div class='row classrow'>").appendTo("#clsWrpr");
$("<div class='fontw col-md-12 clsdisp'>").html(cl.name).appendTo(wrpr);

admwrp=$("<div class='col-md-6 col-xs-6 padr5'>").appendTo(wrpr);
if(cl.rate){
  try{
actrate=$.parseJSON(cl.rate)[0];
ratelen=actrate.length;
ratesel=$("<select name='clsadmin[]' class='form-control inputsty inptadmin' >").appendTo(admwrp);
if(ratelen>1){
  $("<option value=''>").html("Ticket Charge").appendTo(ratesel);

}
$(actrate).each(function(index,itm){
  jsnrate=JSON.stringify(itm);
  cladmin=itm.adm?parseFloat(itm.adm):0;
  clgst=itm.gst?parseFloat(itm.gst):0;
  clent=itm.ent?parseFloat(itm.ent):0;
  cltot=cladmin+clgst+clent+5;
  $("<option value='"+jsnrate+"'>").html(cltot).appendTo(ratesel);
    
  });
  }catch(exp){}
}else{
$("<input type='number' name='clsadmin[]' class='form-control inputsty numeric inptadmin' placeholder='Ticket Charge'>").appendTo(admwrp);
}

fldwrp=$("<div class='col-md-6 col-xs-6 padl5 '>").appendTo(wrpr);
$("<input type='hidden' name='clsid[]'>").val(key).appendTo(fldwrp);
$("<input type='number' name='clscnt[]' class='form-control inputsty numeric inptsold' placeholder='No. of Tickets'>").appendTo(fldwrp);
  });
$("#btnSave").show();

});

  }
  $(document).on("click","#btnSave",function(){
    $("#pageNot").html("");
    if(!$("#selMovie").val()){
      $("<div class='alert alert-danger'>").html("Please select the movie").appendTo("#pageNot");
    return false;
    }
    if(!$("#txtdt").val()){
      $("<div class='alert alert-danger'>").html("Please select the show date").appendTo("#pageNot");
    return false;
    }
    if($("#txtStime").val()==" " || $("#txtStime").val()==""){
      $("<div class='alert alert-danger'>").html("Please select the show time").appendTo("#pageNot");
   return false;
    }
   
    emptylen=$(".inptadmin").filter(function () {
    return $.trim($(this).val()).length == 0
}).length
    if(emptylen > 0){
      $("<div class='alert alert-danger'>").html("Please select the rate").appendTo("#pageNot");
   return false;
    }
    
    $("#btnSave").html("Please wait..").attr("disabled","disabled");
$.ajax({
  url: '<?php echo ROOT?>ajax/theatre-ajax.php',
  type: 'POST',
  data: {"action": 'validateShotime',"txtdt":$("#txtdt").val(),"txtTime":$("#txtStime").val(),"selScreen":$("#selScreen").val()},
})
.done(function(resposne) {
  jsnresp=$.parseJSON(resposne);
    $("#btnSave").html("SUBMIT").removeAttr("disabled");
 if(jsnresp.status=='logout'){
  $("<div style='clear:both' class='alert alert-danger'>").html(jsnresp.msg).appendTo("#pageNot");
setTimeout(function(){location.reload()},3000);
return false;
} 
if(jsnresp.status=='done'){
if(jsnresp.exist>0){
  $("<div style='clear:both' class='alert alert-danger'>").html("Show already submited on "+$("#txtdt").val()).appendTo("#pageNot");
  return false;
}
}



$("#overlay").show();
$(document).scrollTop(0);
$("body").addClass("modal-open");
$("#mvname").html($("#selMovie option:selected").html());
$("#scname").html($("#selScreen option:selected").html());
shdt=$("#txtdt").val();
shtm=$("#txtStime").val();
$("#shdat").html(shdt);
$("#shtime").html(shtm);
//classrow inptadmin gstinpt clsdisp inptsold
$("#dispWrp").html("");
row="";
applyentax=false;
if(shdt>="2022-01-01"){
applyentax=true;
}
entax=0;

$(".classrow").each(function(index,elm){
gst=0;net=0;entax=0;  
clsnm=$(this).find(".clsdisp").html();
sld=$(this).find(".inptsold").val();
sld=sld?parseFloat(sld):0;
rate=$(this).find(".inptadmin").val();
try{
ratejsn=JSON.parse(rate);
if(typeof(ratejsn)=="object")
{net=parseFloat(ratejsn.adm);
gst=parseFloat(ratejsn.gst);
entax=parseFloat(ratejsn.ent);
rate=net+gst+entax+5;}
else{
gstper=shdt>="2025-09-22"?1.05:1.12;
rate=rate?parseFloat(rate):0;
if(rate<=105 && rate>0){
rtclc=rate/gstper;
}else{
rtclc=rate/1.18;
}
gst=rate-rtclc;
net=rtclc-5;
if(applyentax){
if(net<=105 && rtclc>0){
ennet=(net/1.05);
}else{
ennet=(net/1.085);
}
entax=net-ennet;
net=ennet;
}  
}
}catch(exp){

}
entax=entax*sld;
entaxdiv=entax>=0?"<div class='col-xs-4 padlr5 '><div><span class='fontw'> Ent. Tax  :  </span> <span class=''> "+entax.toFixed(3)+" </span></div></div>":"";

totnet=net*sld;
totgst=sld*gst;
grs=rate*sld;
row+="<div class='col-xs-12 pt10'> <div class='col-xs-12 pt10 padlr5 '><div> <span class='colred'> <i class='fa fa-circle' aria-hidden='true'></i> </span>  <span class=''> "+(clsnm)+" (Ticket Rate - "+rate+" Rs) </span> </div></div><div class='col-xs-8 padlr5 '><div class='padbt5'><span class='fontw'> Tickets Sold  :  </span> <span class=''> "+sld+" </span></div></div><div class='col-xs-4 padlr5 '><div class='padbt5'><span class='fontw'> Gross  :  </span> <span class='colred'> "+grs.toFixed(3)+" </span></div></div><div  class='col-xs-12 nopad '><div class='col-xs-4 padlr5 '><div><span class='fontw'> Net   :  </span> <span class=''> "+totnet.toFixed(3)+" </span></div></div>  <div class='col-xs-4 padlr5 '><div><span class='fontw'> G.S.T  :  </span> <span class=''> "+totgst.toFixed(3)+" </span></div></div> "+entaxdiv+"  </div></div><hr>"

});
$("#dispWrp").html(row+"<div class='col-xs-12 text-center mt-10'><button class='btn btn-lg btn-danger' id='btnCncel' type='button'>CANCEL</button> <button class='btn btn-lg btn-success' id='btnConfirm' type='button'>CONFIRM</button></div>");
});
  });
  $(document).on("click","#btnCncel",function(e){
$("#overlay").hide();
$("body").removeClass("modal-open");
  });
  $(document).on("click","#btnConfirm",function(e){
    e.preventDefault();
    $(this).attr("disabled","disabled");
    $.ajax({
      url: '<?php echo ROOT?>ajax/theatre-ajax.php',
      type: 'post',
      data: $("#frmshwdet").serialize(),
    })
    .done(function(response) {
jsnresp=$.parseJSON(response);
if(jsnresp.status=='done'){
  $("<div style='clear:both' class='alert alert-success'>").html("Show details submitted succesfully").appendTo("#dispWrp");
  //location.reload();
  window.location.href='<?php echo ROOT?>previous-records';
}
if(jsnresp.status=='logout'){
  $("<div style='clear:both' class='alert alert-danger'>").html(jsnresp.msg).appendTo("#dispWrp");
setTimeout(function(){location.reload()},3000);
}
    });
    
  });
  $(document).on("input",".numeric",function(){
    val=this.value.replace("+","").replace(/ /g,'');
   newval=val.replace(/\D/g,'');
        if(isNaN(val)||newval=="" || val<0)
        {
            this.value=newval;
        }
    
    });
</script>

</body>
</html>