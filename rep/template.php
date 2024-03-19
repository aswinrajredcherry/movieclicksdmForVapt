<?php include("../includes/config.php");
include("../includes/MysqliDb.php");
if(!$_SESSION["RPUSER"]){
  header("location:".ROOT);
}
function head(){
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


<link rel="stylesheet" href="<?php echo ROOT?>css/bootstrap.min1.css">
<link rel="stylesheet" href="<?php echo ROOT?>css/style.css?ver=1.0.3">
<link rel="stylesheet" href="<?php echo ROOT?>css/font-awesome.min.css">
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
.mt20{margin-top: 20px;}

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
<div class="">

<div style="margin-left: 10px;margin-top: 5px;"><a href="<?php  echo ROOT?>"><img width="175px;" src="<?php echo ROOT?>images/toplogo.png?ver=1.0" alt="toplogo"></a></div>
<div style="float: right;padding: 10px 10px 0 0;"> <?php if($_SESSION["RPUSER"]){?>
<a class="float-btn logout" data-toggle='modal' data-target="#logoutModal" href="#"><i class="fa fa-sign-out"></i></a>
<?php }?> </div>

</div>
<p style="text-align: center;
  padding: 11px;font-size: 18px;
  border: dashed 1px #a90707;
  margin: 30px 20px 10px 20px;
  border-radius: 4px;"><span class="fontw">Hello : </span> <span  class="colred" > <?php echo $_SESSION["RPNAME"]?> </span></p>
<?php } function footer(){?>
  <div id="loginNot"></div>
<div class="modal fade " id="logoutModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title pull-left" id="logoutModalLabel">Confirm Logout</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <h4 class='text-danger'>Are you really want to logout</h4>
<div class="clearfix"></div>

  </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <a class="btn btn-success"  href="<?php echo ROOT?>logout">Logout</a>
      </div>
    </div>
  </div>
</div>

<div class="footer"><img width="175px;" src="<?php echo ROOT?>images/redlogo.png?ver1.0" alt="logo"></div>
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
<?php }?>