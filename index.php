<?php 
include("includes/config.php");?>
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

<title>Movie Clicks Distribution Management</title>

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
<div class="wrapper" style="background-image: url('images/bg1.jpg');
  background-repeat: no-repeat;
  background-attachment: fixed;
  background-size: cover;">
<div class="hed"><img width="175px;" src="<?php echo ROOT?>images/toplogo.png" alt="toplogo">



</div>
<div  class="container" >
<div class="row">


<div class="col-sm-12 text-center ">
    <input type="hidden" name="action" value="thlogin">
 <div class="form-group " style="padding-top: 50%;">
  
  <!-- <a class="btn-block btn btn-lg btn-danger mb-20 btn-big" href="<?php echo ROOT?>exhibitor">THEATRE LOGIN</a> -->
  <a class="btn-block btn btn-lg btn-primary mb-20 btn-big" href="<?php echo ROOT?>rep">REP. LOGIN</a>
  
</div>
</div>



</div>
</div>
<div class="footer"><img  width="175px;"  src="<?php echo ROOT?>images/redlogo.png" alt="logo"></div>

</body>
</html>
