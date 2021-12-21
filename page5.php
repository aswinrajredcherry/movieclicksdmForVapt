<?php
ini_set('display_errors', 0);
if(isset($_POST['txtTkt'])){
$tot=0;	$tkt=0;
$shdt=date("d-m-Y",strtotime($_POST['txtdt']));
$expdt= date("d/m/Y",strtotime($shdt."+10 day"));
$shtm=date("h:i a",strtotime($_POST['txtdt']));
foreach ($_POST['txtTkt'] as $key => $tkt) {
$tot+=$tkt*$_POST['txtNet'][$key];
$tkt+=$tkt;
	}	
}else{
header("location:page4.html");
}
?>
<!DOCTYPE html>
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


<link rel="stylesheet" href="css/bootstrap.min1.css">
<link rel="stylesheet" href="css/style.css">
<link href='http://fonts.googleapis.com/css?family=Buenard:700' rel='stylesheet' type='text/css'>

</head>
<body>

<div class="hed">

<div style="float: left; margin-left: 10px;"><img src="images/toplogo.png" alt="toplogo"></div>
<div style="float: right;

margin-right: 10px;

font-weight: 808;

margin-top: 5px;

color: #4d4d4d;font-style: italic;">Link Exp:<?php echo $expdt?></div>
</div>

 <div  class="container" >
<div class="row">


<div class="col-xs-12 text-left ">
 <div class="form-group" style="padding-top: 50%;">





<div class="col-xs-12 nopad ">
<div class="col-xs-7 text-right nopad" style="font-size: 15px;

font-weight: 808;

padding-bottom: 10px; padding-left: 0px;">Date:-</div>
<div class="col-xs-5" style="font-size: 15px;padding-bottom: 10px;

font-weight: 608;"><?php echo $shdt?></div>

<div class="col-xs-7 text-right nopad" style="font-size: 15px;

font-weight: 808;

padding-bottom: 10px;padding-left: 0px;">Show Time:-</div>
<div class="col-xs-5" style="font-size: 15px;padding-bottom: 10px;

font-weight: 608;"><?php echo $shtm ?></div>
<div class="col-xs-7 text-right nopad" style="font-size: 15px;

font-weight: 808;

padding-bottom: 10px;padding-left: 0px;">Ticket Sold:-</div>
<div class="col-xs-5" style="font-size: 15px;padding-bottom: 10px;

font-weight: 608;"><?php echo $tkt ?></div>
<div class="col-xs-7 text-right nopad" style="font-size: 15px;

font-weight: 808;

padding-bottom: 10px;padding-left: 0px;">Total Net Amount:-</div>
<div class="col-xs-5" style="font-size: 15px;padding-bottom: 10px;

font-weight: 608;"><?php echo $tot?></div>
</div>




  
</div>

</div>

<div class="col-xs-12 text-center" style="margin-top: 15px;">
<a href="page1.html">
  <button class="btn btn-lg btn-danger okbtn" type="button">SUBMIT</button></a> </div>


</div>
</div>




<div class="footer"><img src="images/redlogo.png" alt="logo"></div>

<!--== jQuery ==-->
<script src="js/jquery-2.1.4.min.js"></script>
<script src="js/bootstrap.min1.js"></script>
<!--== plugins js ==-->
</body>
</html>
