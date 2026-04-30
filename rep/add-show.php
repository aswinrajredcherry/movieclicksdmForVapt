<?php
include("template.php");
head();
?>
<style type="text/css">
.cllbl{font-size: 10px;margin: 0px;position: absolute;top: 6px;background: #fff;padding: 0px 3px;margin: 0px 0px 0px 7px;}
  </style>
<link rel="stylesheet" href="<?php echo ROOT?>css/flatpickr.css"/>
  <div id="overlay" style="display: none;position: fixed;left: 0px;right: 0px;bottom: 0px;top:60px;z-index: 9;background:#fff;overflow-y: auto;">
<div style="">    
<div class="col-xs-12 pt10">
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
     <span class="fontw"> Show Time :  </span> <span id="shtime">  </span>
    </div>
    
  </div>
  
</div>
</div>
<div id="dispWrp"></div>


<hr>

</div>
  
<div class="wrapper" id="frmWrp">
 <div  class="container" >
<div class="row">

<form name="frmshwdet" id="frmshwdet" method="post" >
  <input type="hidden" name="action" value="inputData">
<div class="col-xs-12 text-left ">
<div class="form-group" style="padding-top: 0px;">
<div class="row">
  <div class="col-xs-12" >
  <select name="selTheatre" id="selTheatre" class="form-control inputsty fontw">
    <?php 
$thobj=new MysqliDb(HOST,USER,PWD,DB);
$thobj->join("mv_mmtheatre mt","th.th_id=mt.th_id");
$thobj->where("th.th_status",0);
$thobj->where("JSON_CONTAINS(mt.mt_rep,'$_SESSION[RPUSER]')");
$theares=$thobj->get("mv_theatre th",null,"DISTINCT(th.th_id),th.th_sname");
$qry=$thobj->getLastQuery();
echo $thobj->count>1?"<option value=''>Select Theatre</option>":"";
foreach($theares as $th){
echo "<option value='$th[th_id]'>$th[th_sname]</option>";
}
    ?>
  </select>
</div>
  <div class="col-xs-12 nopad">
<div class="col-xs-6 padr5" style="font-size: 14px;"><input type="text" name="txtdt" id="txtdt" class="inputsty form-control dp" placeholder="Show Date"></div>
<div class="col-xs-6 padl5" style="font-size: 14px;"><input type="text" name="txtStime" id="txtStime" class="inputsty form-control tpckr" placeholder="Showtime"></div>
</div>
</div>
<div class="row">
<div class="col-xs-12 nopad">
  
<div class="col-xs-6 padr5" >
<select name="selMovie" id="selMovie" class="form-control inputsty fontw">

</select>
</div>
<div class="col-xs-6 padl5" ><select name="selScreen" id="selScreen" class="form-control inputsty fontw"  placeholder="Screen an Screen">
</select></div>
</div>
</div>
</div>
<div style="clear: both;"></div>
<div id="clsWrpr"></div>




</div>

 

<div class="col-xs-12 text-center mt-10" style="margin-bottom: 10px;">
<button class="btn btn-lg btn-danger okbtn" id="btnSave" type="button">SUBMIT</button> </div>
<div class="clearfix"></div>
<div id="pageNot"></div>
</form>

</div>
</div>
</div>
<div class="hidden" id="locErrorWrap">
  <div class="alert alert-danger">Entry possible only if location permission is given</div>
</div>
<a class="float-btn" href="<?php echo ROOT?>rep/dashboard"><i class="fa fa-chevron-left"></i></a>
<?php footer();?>
<script src="<?php echo ROOT?>js/flatpickr.js"></script>
<script type="text/javascript">

/*function handlePermission() {
  navigator.permissions.query({ name: "geolocation" }).then((result) => {
    if (result.state === "granted") {
      report(result.state);
      geoBtn.style.display = "none";
    } else if (result.state === "prompt") {
      report(result.state);
      geoBtn.style.display = "none";
      navigator.geolocation.getCurrentPosition(
        revealPosition,
        positionDenied,
        geoSettings,
      );
    } else if (result.state === "denied") {
      report(result.state);
      geoBtn.style.display = "inline";
    }
    result.addEventListener("change", () => {
      report(result.state);
    });
  });
}

function report(state) {
  console.log(`Permission ${state}`);
}

handlePermission();
*/
/*const options = {
  enableHighAccuracy: true,
  timeout: 10000,
};


const successCallback = (position) => {
$("#locErrorWrap").addClass("hidden");
$("#frmWrp").removeClass("hidden");
};

const errorCallback = (error) => {
  $("#frmWrp").addClass("hidden");
  $("#locErrorWrap").removeClass("hidden");
};
navigator.geolocation.getCurrentPosition(
  successCallback,
  errorCallback,
  options
);*/

	$(".dp").flatpickr({dateFormat: "Y-m-d",minDate: new Date().fp_incr(-1),maxDate: "today"});
  $(".tpckr").flatpickr({enableTime: true,
    noCalendar: true,
    dateFormat: "h:i K",
    disableMobile:true});

  var jsclass={};
  drowClass();
  thUpdate();
  $(document).on("change","#selScreen",drowClass);
  $(document).on("change","#selTheatre",thUpdate);

  function thUpdate(){
$("#btnSave").hide();
$("#clsWrpr").html("");
$("#selScreen").html("");
$("#selMovie").html("");
myth=$("#selTheatre").val();
$.ajax({
  url: '<?php echo ROOT?>ajax/rep-ajax.php',
  type: 'POST',
  data: {"action": 'getScANDMv',"myth":myth},
})
.done(function(resposne) {
  try{
    jsn=$.parseJSON(resposne);
    if(jsn.status=='logout'){
      $("<div style='clear:both' class='alert alert-danger'>").html(jsn.msg).appendTo("#pageNot");
  return false;
    }
    jsclass=jsn.classes;
    if(jsn.movies.length>1){
      $("<option value=''>").html("Select Movie").appendTo("#selMovie");
    }
    $.each(jsn.movies,function(index,mv){
      $("<option value='"+mv.mv_id+"'>").html(mv.mv_title).appendTo("#selMovie");
    });
    if(Object.keys(jsn.screens).length>1){
      $("<option value=''>").html("Select Screen").appendTo("#selScreen");
    }
    console.log(jsn.screens.length);
    $.each(jsn.screens,function(index,scr){
      $("<option value='"+index+"'>").html(scr).appendTo("#selScreen");
    });
drowClass();
  }catch(exp){}
});
  }

function drowClass(){
$("#btnSave").hide();
$("#clsWrpr").html("");
curscren=$("#selScreen").val();
if(Object.keys(jsclass).length)
{
  loopclass=jsclass[curscren];
  $.each(loopclass,function(index,cl){
    /*console.log(cls)
  $.each(cls,function(key,cl){*/
wrpr=$("<div class='row classrow'>").appendTo("#clsWrpr");
$("<div class='fontw col-md-12 clsdisp'>").html(cl.name).appendTo(wrpr);

admwrp=$("<div class='col-md-6 col-xs-6 padr5'>").appendTo(wrpr);
$("<label class='cllbl'>").html("Ticket Charge").appendTo(admwrp);
if(cl.rate){
  try{
actrate=$.parseJSON(cl.rate)[0];
ratelen=actrate.length;
ratesel=$("<select name='clsadmin[]' class='form-control inputsty inptadmin' >").appendTo(admwrp);
if(ratelen>1){
  $("<option value=''>").html("Ticket Charge").appendTo(ratesel);

}
$(actrate).each(function(ind,itm){
  jsnrate=JSON.stringify(itm);
  cladmin=itm.adm?parseFloat(itm.adm):0;
  clgst=itm.gst?parseFloat(itm.gst):0;
  clent=itm.ent?parseFloat(itm.ent):0;
  cltot=cladmin+clgst+clent+5;
  $("<option value='"+jsnrate+"'>").html(cltot).appendTo(ratesel);
    
  });
  }catch(exp){
    console.log(exp)
  }
}else{
$("<input type='number' name='clsadmin[]' class='form-control inputsty numeric inptadmin' >").appendTo(admwrp);
}

fldwrp=$("<div class='col-md-6 col-xs-6 padl5 '>").appendTo(wrpr);
$("<label class='cllbl'>").html("No. of Tickets").appendTo(fldwrp);
$("<input type='hidden' name='clsid[]'>").val(index).appendTo(fldwrp);
$("<input type='number' name='clscnt[]' class='form-control inputsty numeric inptsold' >").appendTo(fldwrp);
/*capwrp=$("<div class='col-md-4 col-xs-4 padl5 '>").appendTo(wrpr);
$("<label class='cllbl'>").html("Actual Capacity").appendTo(capwrp);
$("<input type='number' name='clscap[]' class='form-control inputsty numeric inptsold'  >").val(cl.cnt).appendTo(capwrp);*/



  /*});*/
$("#btnSave").show();
});}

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
  url: '<?php echo ROOT?>ajax/rep-ajax.php',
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
  $("<div style='clear:both' class='alert alert-danger'>").html("Show already submited on "+$("#txtdt").val()+" "+$("#txtStime").val()).appendTo("#pageNot");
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
if(rate<=129.8 && rtclc>0){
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
row+="<div class='col-xs-12 pt10'> <div class='col-xs-12 pt10 padlr5 ' style='border: dashed 1px #a90707;padding-bottom: 10px;margin-top: 10px;' ><div  > <span class='colred'> <i class='fa fa-circle' aria-hidden='true'></i> </span>  <span class=''> "+(clsnm)+" (Ticket Rate - "+rate+" Rs) </span> </div><div class='col-xs-8 padlr5 '><div class='padbt5'><span class='fontw'> Tickets Sold  :  </span> <span class=''> "+sld+" </span></div></div><div class='col-xs-4 padlr5 '><div class='padbt5'><span class='fontw'> Gross  :  </span> <span class='colred'> "+grs.toFixed(3)+" </span></div></div><div  class='col-xs-12 nopad '><div class='col-xs-4 padlr5 '><div><span class='fontw'> Net   :  </span> <span class=''> "+totnet.toFixed(3)+" </span></div></div>  <div class='col-xs-4 padlr5 '><div><span class='fontw'> G.S.T  :  </span> <span class=''> "+totgst.toFixed(3)+" </span></div></div> "+entaxdiv+"  </div></div></div><hr>"

});
$("#dispWrp").html(row+"<div class='col-xs-12 text-center mt-10 '><button class='btn btn-lg btn-danger' id='btnCncel' type='button'>CANCEL</button> <button class='btn btn-lg btn-success' id='btnConfirm' type='button'>CONFIRM</button></div>");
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
      url: '<?php echo ROOT?>ajax/rep-ajax.php',
      type: 'post',
      data: $("#frmshwdet").serialize(),
    })
    .done(function(response) {
jsnresp=$.parseJSON(response);
if(jsnresp.status=='done'){
  $("<div style='clear:both' class='alert alert-success'>").html("Show details submitted succesfully").appendTo("#dispWrp");
  //location.reload();
  window.location.href='<?php echo ROOT?>rep/previous-records';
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