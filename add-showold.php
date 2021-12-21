<?php include("includes/config.php");
include("includes/MysqliDb.php");
if(!$_SESSION["THUSER"]){
  header("location:".ROOT);
}
?><!DOCTYPE html>
<html lang="en" oncontextmenu="return false">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="TIGRIS">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="TIGRIS">
<meta name="keywords" content="TIGRIS">
<meta name="author" content="TIGRIS">

<title>Movie Clicks Distribution Management</title>

<!-- Favicon -->


<link rel="stylesheet" href="<?php echo ROOT?>css/bootstrap.min1.css">
<link rel="stylesheet" href="<?php echo ROOT?>css/style.css">
<link rel="stylesheet" href="<?php echo ROOT?>css/font-awesome.min.css">
<link rel="stylesheet" href="<?php echo ROOT?>css/flatpickr.css"/>
<link href='http://fonts.googleapis.com/css?family=Buenard:700' rel='stylesheet' type='text/css'>
<style type="text/css" media="screen">

html,body{
  height:100%;
}
.wrapper {
    min-height: 100%;
    position: relative;
  padding-bottom:90px; /* footer's height */
}


</style>

<script async src="https://www.googletagmanager.com/gtag/js?id=G-D6PR1X71HM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-D6PR1X71HM');
</script>

</head>
<body>
  <div id="overlay" style="display: none;position: fixed;left: 0px;right: 0px;bottom: 0px;top:60px;background:#fff;z-index: 1000;">
    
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
<div id="dispWrp"></div>


<hr>


  </div>
<div class="wrapper">
<div class="hed">

<div style="float: left; margin-left: 10px;"><img src="<?php echo ROOT?>images/toplogo.png" alt="toplogo"></div>
<div style="float: right;padding: 10px 10px 0 0;"> <span class="fontw"> Complex Name : </span> <span  class="colred" > <?php echo $_SESSION["THNAME"]?> </span> </div>

</div>

 <div  class="container" >
<div class="row">

<form name="frmshwdet" id="frmshwdet" method="post" >
  <input type="hidden" name="action" value="inputData">
<div class="col-xs-12 text-left ">
<div class="form-group" style="padding-top: 55px;">
<div class="col-xs-12 nopad">
<div class="col-xs-12 nopad" style="font-size: 14px;"><input type="text" name="txtdt" id="txtdt" class="inputsty form-control dp" placeholder="Showtime"></div>


<div class="col-xs-12 nopad">


<div class="col-xs-6 nopad" >
  <select name="selMovie" id="selMovie" class="form-control inputsty fontw">

<?php $thobj=new MysqliDb(HOST,USER,PWD,DB);
$thobj->where("mv_date",date("Y-m-d"),"<=");
$thobj->where("mv.mv_status",9,"!=");
$thobj->where("mt.th_id",$_SESSION["THUSER"]);
$thobj->join("mv_mvtheatre mt","mt.mv_id=mv.mv_id");
$thobj->orderBy("mt.mt_id","DESC");
$movies=$thobj->get("mv_movie mv",null,"mv.mv_id,mv.mv_title,mt.dist_id");
foreach($movies as $mov){
echo "<option value='$mov[mv_id]'>$mov[mv_title]</option>";
}
   ?>
  </select>
</div>
<div class="col-xs-6 nopad" ><select name="selScreen" id="selScreen" class="form-control inputsty fontw"  placeholder="Screen an Screen">
<?php
$thobj->where("sc.th_id",$_SESSION["THUSER"]);
  $thobj->where("sc.sc_status",9,"!=");
  $thobj->where("cl.cl_status",9,"!=");
  $thobj->join("mv_class cl","cl.sc_id=sc.sc_id");
  $scres=$thobj->get("mv_screen sc",null,"sc.sc_id,cl.cl_id,sc.sc_name,cl.cl_count,cl.cl_name");
  foreach($scres as $sc){
  $screens[$sc["sc_id"]]=$sc["sc_name"];
  $classes[$sc["sc_id"]][$sc["cl_id"]]=Array("name"=>$sc["cl_name"],"cnt"=>$sc["cl_count"]);
  }
  foreach($screens as $scid=>$screen){
    echo "<option value='$scid'>$screen</option>";
  }
?></select></div>
</div>

</div>
<div style="clear: both;"></div>
<div id="clsWrpr"></div>




</div>

  
</div>

</div>

<div class="col-xs-12 text-center mt-10">
<p class="colred pull-left">* Net - Net amount of a single ticket</p>
<p class="colred pull-left">* GST - GST amount of a single ticket</p>
<button class="btn btn-lg btn-danger okbtn" id="btnSave" type="button">SUBMIT</button> </div>
<div id="pageNot"></div>
</form>

</div>
</div>




<!-- <div class="footer"><img src="<?php echo ROOT?>images/redlogo.png" alt="logo"></div> -->
</div>
<!--== jQuery ==-->
<script src="<?php echo ROOT?>js/jquery-2.1.4.min.js"></script>
<script src="<?php echo ROOT?>js/bootstrap.min.js"></script>
<script src="<?php echo ROOT?>js/flatpickr.js"></script>
<!--== plugins js ==-->
<script type="text/javascript">
	$(".dp").flatpickr({ enableTime: true,defaultDate:"<?php echo date("Y-m-d H:i:s")?>",dateFormat: "Y-m-d h:i K",time_24hr:false});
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

admwrp=$("<div class='col-md-4 col-xs-4 padr5'>").appendTo(wrpr);
$("<input type='number' name='clsadmin[]' class='form-control inputsty numeric inptadmin' placeholder='Net per ticker'>").appendTo(admwrp);
gstwrp=$("<div class='col-md-4 col-xs-4 padlr5 '>").appendTo(wrpr);
$("<input type='number' name='gstinpt[]' class='form-control inputsty numeric gstinpt' placeholder='GST Amount'>").appendTo(gstwrp);
fldwrp=$("<div class='col-md-4 col-xs-4 padl5 '>").appendTo(wrpr);
$("<input type='hidden' name='clsid[]'>").val(key).appendTo(fldwrp);
$("<input type='number' name='clscnt[]' class='form-control inputsty numeric inptsold' placeholder='Sold'>").appendTo(fldwrp);
  });
$("#btnSave").show();

});

  }
  $(document).on("click","#btnSave",function(){
    $("#pageNot").html("");
    $("#btnSave").html("Please wait..").attr("disabled","disabled");
$.ajax({
  url: '<?php echo ROOT?>ajax/theatre-ajax.php',
  type: 'POST',
  data: {"action": 'validateShotime',"txtdt":$("#txtdt").val(),"selScreen":$("#selScreen").val()},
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
$("#mvname").html($("#selMovie option:selected").html());
$("#scname").html($("#selScreen option:selected").html());
shtm=$("#txtdt").val();
tmar=shtm.split(" ");
$("#shdat").html(tmar[0]);
$("#shtime").html(tmar[1]+tmar[2]);
//classrow inptadmin gstinpt clsdisp inptsold
$("#dispWrp").html("");
row="";
$(".classrow").each(function(index,elm){
clsnm=$(this).find(".clsdisp").html();
adm=$(this).find(".inptadmin").val();
adm=adm?parseFloat(adm):0;
gst=$(this).find(".gstinpt").val();
gst=gst?parseFloat(gst):0;
sld=$(this).find(".inptsold").val();
sld=sld?parseFloat(sld):0;
tmccess=5;
sglert=adm+gst+tmccess;
net=adm*sld;
totgst=sld*gst;
grs=sglert*sld;
row+="<div class='col-xs-12 pt10'> <div class='col-xs-12 pt10 padlr5 '><div> <span class='colred'> <i class='fa fa-circle' aria-hidden='true'></i> </span>  <span class=''> "+(clsnm)+" (Ticket Rate - "+sglert+" Rs) </span> </div></div><div class='col-xs-12 padlr5 '><div class='padbt5'><span class='fontw'> Sold  :  </span> <span class=''> "+sld+" </span></div></div><div  class='col-xs-12 nopad '><div class='col-xs-4 padlr5 '><div><span class='fontw'> Net   :  </span> <span class=''> "+net.toFixed(2)+" </span></div></div>  <div class='col-xs-4 padlr5 '><div><span class='fontw'> G.S.T  :  </span> <span class=''> "+totgst.toFixed(2)+" </span></div></div>  <div class='col-xs-4 padlr5 '><div><span class='fontw'> Gross  :  </span> <span class='colred'> "+grs.toFixed(2)+" </span></div></div> </div></div><hr>"

});
$("#dispWrp").html(row+"<div class='col-xs-12 text-center mt-10'><button class='btn btn-lg btn-danger' id='btnCncel' type='button'>CANCEL</button> <button class='btn btn-lg btn-success' id='btnConfirm' type='button'>CONFIRM</button></div>");
});
  });
  $(document).on("click","#btnCncel",function(e){
$("#overlay").hide();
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
        if(isNaN(val)||newval=="")
        {
            this.value=newval;
        }
    wrpr=$(this).closest(".classrow");  
    wrpr.find(".perclsrt").remove(); 
    clwrp=$(wrpr).find(".clsdisp"); 
    adm=$(wrpr).find(".inptadmin").val();  
    adm=adm?parseFloat(adm):0;
    gst=$(wrpr).find(".gstinpt").val();  
    gst=gst?parseFloat(gst):0;
    tmccess=5;
    tot=(adm+gst+tmccess);
    if(tot>5){
      $("<span class='perclsrt colred'>").html("Ticket rate : Rs "+tot).appendTo(clwrp);
    }
    });
</script>
</body>
</html>
