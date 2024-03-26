<?php 
include("../includes/config.php");
if($_SESSION["LOGGED"])
{
if ($_GET["act"] == "permit") {
$hidlogin=true;
}
else  
header("location:".ADMINROOT."dashboard");
}
$msg="";
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Movie Click Login</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.5 -->
  <link rel="stylesheet" href="<?php echo ROOT?>css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo ROOT?>css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="<?php echo ROOT?>css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo ROOT?>css/movie-min.css">
 
<script src="<?php echo ROOT?>js/jQuery-2.2.0.min.js"></script>
<!-- Bootstrap 3.3.5 -->
<script src="<?php echo ROOT?>js/bootstrap.min.js"></script>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <img src="<?php echo ROOT?>images/toplogo.png" style="width: 70%;">
  </div>
  <!-- /.login-logo -->
  <div class="login-box-body">
    <?php if($hidlogin){?>
<h3 class="text-danger">Alert!!!</h3>
<h4>Your access permissions has been removed<br>Please contact Administrator</h4>
    <?php }else{?>
      <p class="login-box-msg">Sign in to start your session</p>

    <form method="post" class="frmlogin" name="frmlogin">
      <input type="hidden" name="action" value="login">
      <div class="form-group has-feedback">
        <input type="text" class="form-control txtUname" placeholder="Email" name="txtUname">
        <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
      </div>
      <div class="form-group has-feedback">
        <input type="password" class="form-control txtPwd" placeholder="Password" name="txtPwd">
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
      </div>
      <span id="logNot" class="text-danger"></span>

      <div class="row">
        
        <div class="col-xs-4">
          <button type="submit" class="btn btn-primary btn-block btn-flat" name="btnLogin" id="btnLogin">Sign In</button>
        </div>
        </div>
    </form>
  <?php }?>
  </div>
  <!-- /.login-box-body -->
</div>
<!-- /.login-box -->
<footer class="nopaddd" style="background-color: #fff;bottom: 0px;left:0px;right:0px;position: absolute;">
<div class="">
<div style="padding: 20px 0;margin-bottom: 30px;">

<!-- <div class="sm-widful nopad" style="width: 30%;float: left;text-align: left; padding-left: 10px;">
<div class="font8" style="font-size: 14px;
font-weight: 500; color: #231f20;">Box-Office Solution</div><img class="wid90" src="<?php echo ROOT?>images/movie.jpg" alt=""> 

</div>
<div class="sm-widful nopad" style="width: 38%;float: left;text-align: center;padding-top: 15px;">
 <p class="font8" style="font-size: 14px;
font-weight: 500; color: #231f20;"><span>2024 © movieclicks.in</span> <a href="http://www.redcherrysolutions.com" target="_blank" style="color: #f8323f;">Web design by Red Cherry Solutions</a></p> 

</div> -->

<div class="sm-widful pad10" style="width: 100%;float: left;text-align: center;">
<!-- <div class="font8" style="font-size: 14px;
font-weight: 500; color: #231f20;">Developed By </div> --> <a href="https://redcherrysolutions.com/" target="_blank" > <img class="wid90" style="width: 200px;" src="<?php echo ROOT?>images/redlogo.png" alt="">   </a>

</div></div>
</div>
</footer>

</body>
</html>
<script type="text/javascript">
$(document).ready(function(){
$(".frmlogin").submit(function(e){
  
e.preventDefault();
$("#logNot").html("");
btn=$("#btnLogin");
valid=true;
$(".has-error").removeClass("has-error");

var mail=$(".txtUname").val();
var pwd=$(".txtPwd").val();
if(!pwd){
valid=false;
$(".txtPwd").parent().addClass("has-error"); 
}
if(!mail)
{
valid=false;
$(".txtUname").parent().attr("class","form-group has-error");
}
frmdata=$(this).serialize();
if(valid){
btn.attr("disabled","disabled").html("Processing..");
$.ajax({"url":"<?php echo ROOT?>ajax/login-ajax.php",type:'POST', data:frmdata,error:function(err,errs,ers){
  
},success:function(returnData){
console.log(returnData);
try{
jsn=$.parseJSON(returnData);
switch(jsn.status){
    case "case-error":
    case "wrong":
    $("#logNot").html("Please check your credentials");
    btn.removeAttr("disabled").html("Sign In");

    break;
    case "login":
    location.href="<?php echo $_SESSION["trg"]?>"?"<?php echo $_SESSION["trg"]?>":jsn.redirect;
    break;
   
    
    break;
    
}

}catch(exp){}

}
});


}
});
});

</script>