<?php include("../includes/config.php");
if($_SESSION["RPUSER"]){
  header("location:dashboard");
}
?>
<!DOCTYPE html>
<html lang="en" oncontextmenu="return false">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="TIGRIS">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Movieclicks Distribution">
<meta name="keywords" content="Movieclicks Distribution">
<meta name="author" content="Movieclicks Distribution">

<title>Movie Clicks Distribution Management|Representative Area</title>

<!-- Favicon -->


<link rel="stylesheet" href="<?php echo ROOT?>css/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo ROOT?>css/style.css">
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

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-120286748-4"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-120286748-4');
</script>

</head>
<body>
<div class="wrapper">
<div class="hed"><img  width="175px;"  src="<?php echo ROOT?>images/toplogo.png" alt="toplogo">



</div>

 <div  class="container" >
<div class="row">


<div class="col-sm-12 text-center ">
  <form name="frmLogin" id="frmLogin">
<input type="hidden" name="action" value="rplogin">
<div class="form-group" style="padding-top: 50%;">
  <input type="text" class="form-control inputsty" id="txtUser" name="txtUser" placeholder="Enter user name" inputmode="numeric">
  <input type="password" class="form-control inputsty" id="txtPwd" name="txtPwd" placeholder="Password">
  <!-- <div class="tex">Enter Exibitor Password</div> -->
  <button class="btn btn-lg btn-danger okbtn">LOGIN</button>
  <div id="loginNot"></div>
</div>
</form>
</div>



</div>
</div>




<div class="footer"><img  width="175px;"  src="<?php echo ROOT?>images/redlogo.png" alt="logo"></div>
</div>
<!--== jQuery ==-->
<script src="<?php echo ROOT?>js/jquery-2.1.4.min.js"></script>
<script src="<?php echo ROOT?>js/bootstrap.min.js"></script>
<!--== plugins js ==-->
<script type="text/javascript">


  $(document).on("submit","#frmLogin",function(evt){
    evt.preventDefault();
    $("#loginNot").html("");
    if($("#txtUser").val()&& $("#txtPwd").val()){
      $.ajax({
        url: '<?php echo ROOT?>ajax/login-ajax.php',
        type: 'POST',
        data: $("#frmLogin").serialize(),
      })
      .done(function(respone) {
        console.log("success");
        try{
          jsnresp=jQuery.parseJSON(respone);
          if(jsnresp.status=="done"){
      $("<p class='mt-10 alert alert-success'>").html(jsnresp.msg).appendTo("#loginNot");
            window.location.href="<?php echo ROOT?>rep/dashboard";
          }else{
      $("<p class='mt-10 alert alert-danger'>").html(jsnresp.msg).appendTo("#loginNot");

          }
        }catch(exp){}
      });
      
    }else{
      $("<p class='mt-10 alert alert-danger'>").html("Please fill the credentials").appendTo("#loginNot");
    }
  });
</script>
</body>
</html>
