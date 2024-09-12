<?php 
include("../includes/config.php");
include("../includes/MysqliDb.php");
include("../includes/functions.php");
include_once("../includes/PHPMailerAutoload.php");
ini_set("display_errors",0);
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])){
die("cheating");
}
$action=$_REQUEST['action'];
switch($action):
case "login":
//ini_set("display_errors",1);
$user=$_POST["txtUname"];
$pwd=$_POST["txtPwd"];
$encpwd=md5($pwd);
$loginobj=new MysqliDb(HOST,USER,PWD,DB);
$loginobj->where("u_pwd",$encpwd);
$loginobj->where("u_email",$user);
$loginobj->where("u_status",9,"!=");
$loginarray=$loginobj->getOne('mv_user','u_id,dist_id,u_name,u_type,u_email,u_phone,u_address,u_pwd');

if($loginobj->count >0)
{
if($loginarray["u_pwd"]==$encpwd)
{
$_SESSION["LOGGED"]=  $loginarray["u_id"];
$_SESSION["UTYPE"]=$loginarray["u_type"];
$_SESSION["USER"]= $loginarray["u_name"];
$_SESSION["DIST"]= $loginarray["dist_id"];
$_SESSION["CTUEMAIL"]=  $loginarray["u_email"];

$logobj=new MysqliDb(HOST,USER,PWD,DB);
$logobj->insert("tbl_login",Array('u_id'=>$loginarray["u_id"]));
if(!$logobj->getLastError()){
$logid=$logobj->getInsertId();
$_SESSION["LOGID"]=$logid;	
echo json_encode(array("status"=>"login",'redirect'=>ADMINROOT."dashboard"));
}

}
else
{
echo json_encode(array("status"=>"case-error"));
}
}
else
{
echo json_encode(array("status"=>"wrong"));
}
break;
case "thlogin":
//ini_set("display_errors",1);
$user=$_POST["txtUser"];
$pwd=$_POST["txtPwd"];
$encpwd=md5($pwd);
$loginobj=new MysqliDb(HOST,USER,PWD,DB);
$loginobj->where("th_pwd",$encpwd);
$loginobj->where("th_user",$user);
$loginarray=$loginobj->getOne('mv_theatre','th_id,th_email,th_user,th_status,th_sname');

if($loginobj->count >0)
{
if($loginarray["th_status"]==0)
{
$_SESSION["THUSER"]=  $loginarray["th_id"];
$_SESSION["THNAME"]=  $loginarray["th_sname"];
$_SESSION["USER"]= $loginarray["th_user"];
$_SESSION["CTUEMAIL"]=  $loginarray["th_email"];

echo json_encode(array("status"=>"done","msg"=>"Logged in successfully"));
}
else
{
echo json_encode(array("status"=>"error","msg"=>"Account is inactive please contact administartor"));
}
}
else
{
echo json_encode(array("status"=>"error","msg"=>"Incorrect username or password"));
}
break;
case "rplogin":
//ini_set("display_errors",1);
$user=$_POST["txtUser"];
$pwd=$_POST["txtPwd"];
$encpwd=md5($pwd);
$loginobj=new MysqliDb(HOST,USER,PWD,DB);
$loginobj->where("r_status",9,"!=");
$loginobj->where("r_pwd",$encpwd);
$loginobj->where("r_mobile",$user);
$loginarray=$loginobj->getOne('mv_rep','r_id,r_email,r_name,r_status');

if($loginobj->count >0)
{
if($loginarray["r_status"]==0)
{
$_SESSION["RPUSER"]=  $loginarray["r_id"];
$_SESSION["RPNAME"]=  $loginarray["r_name"];
$_SESSION["RPEMAIL"]=  $loginarray["r_email"];

echo json_encode(array("status"=>"done","msg"=>"Logged in successfully"));
}
else
{
echo json_encode(array("status"=>"error","msg"=>"Account is inactive please contact administartor"));
}
}
else
{
echo json_encode(array("status"=>"error","msg"=>"Incorrect username or password"));
}
break;
endswitch;

?>