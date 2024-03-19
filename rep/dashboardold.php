<?php include("includes/config.php");
include("includes/MysqliDb.php");
if(!$_SESSION["RPUSER"]){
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



</head>
<body>
  <div id="overlay" style="position: fixed;left: 0px;right: 0px;bottom: 0px;top:0px;background:#fff;z-index: 1000;">
    <h1>asdasda</h1>

  </div>
<div class="wrapper">
<div class="hed">

<div style="float: left; margin-left: 10px;"><img src="<?php echo ROOT?>images/toplogo.png" alt="toplogo"></div>

</div>

 <div  class="container" >
<div class="row">

<form name="frmshwdet" id="frmshwdet" method="post" >
<div class="col-xs-12 text-left ">
<div class="form-group" style="padding-top: 40px;">
<div class="col-xs-12 nopad">
<div class="col-xs-12" style="font-size: 14px;"><input type="text" name="txtdt" class="inputsty form-control dp" placeholder="Showtime"></div>
<div class="col-xs-12" >
  <select name="selMovie" id="selMovie" class="form-control inputsty">

<?php $thobj=new MysqliDb(HOST,USER,PWD,DB);
$thobj->where("mv_date",date("Y-m-d"),"<=");
$thobj->where("mv.mv_status",9,"!=");
$thobj->where("mt.th_id",$_SESSION["RPUSER"]);
$thobj->join("mv_mvtheatre mt","mt.mv_id=mv.mv_id");
$thobj->orderBy("mt.mt_id","DESC");
$movies=$thobj->get("mv_movie mv",null,"mv.mv_id,mv.mv_title,mt.dist_id");
foreach($movies as $mov){
echo "<option value='$mov[mv_id]'>$mov[mv_title]</option>";
}
   ?>
  </select>
</div>
<div class="col-xs-12" ><select name="selScreen" id="selScreen" class="form-control inputsty"  placeholder="Screen">
<?php
$thobj->where("sc.th_id",$_SESSION["RPUSER"]);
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
<div id="clsWrpr"></div>




</div>

  
</div>

</div>

<div class="col-xs-12 text-center mt-10">

  <button class="btn btn-lg btn-danger okbtn" id="btnSave" type="SUBMIT">SUBMIT</button> </div>
</form>

</div>
</div>




<div class="footer"><img src="<?php echo ROOT?>images/redlogo.png" alt="logo"></div>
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
$("<div class=''>").html(cl.name).appendTo("#clsWrpr");
wrpr=$("<div class='row'>").appendTo("#clsWrpr");
fldwrp=$("<div class='col-md-4 col-xs-4'>").appendTo(wrpr);
$("<input type='hidden' name='clsid[]'>").val(key).appendTo(fldwrp);
$("<input type='text' name='clsadmin[]' class='form-control inputsty numeric' placeholder='Admin.Charge'>").appendTo(fldwrp);
gstwrp=$("<div class='col-md-4 col-xs-4'>").appendTo(wrpr);
$("<input type='text' name='clsadmin[]' class='form-control inputsty numeric' placeholder='GST'>").appendTo(gstwrp);
admwrp=$("<div class='col-md-4 col-xs-4'>").appendTo(wrpr);
$("<input type='text' name='clscnt[]' class='form-control inputsty numeric' placeholder='Sold'>").appendTo(admwrp);
  });
$("#btnSave").show();

});

  }
  $(document).on("blur , keyup",".numeric",function(){
    val=this.value.replace("+","").replace(/ /g,'');
   newval=val.replace(/\D/g,'') 
        if(isNaN(val))
        {
            this.value=newval;
        }
        
    });
</script>
</body>
</html>
