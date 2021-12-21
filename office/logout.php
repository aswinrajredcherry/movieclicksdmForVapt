<?php
include("../includes/config.php");
include("../includes/MysqliDb.php");
session_destroy();
$logobj=new MysqliDb(HOST,USER,PWD,DB);
$outtime=date("Y-m-d H:i:s");
$logobj->where("log_id",$_SESSION['LOGID']);
$logobj->update("tbl_login",Array("logout_time"=>$outtime));
header("location:login"); 
?>