<?php
include("../includes/config.php");
include("../includes/MysqliDb.php");
include("../includes/functions.php");


if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])){
//die("cheating");
}
$action=$_REQUEST['action'];
switch($action):
case "addFiles":
//print_r($_POST);
$mov=$_POST["movid"];
$imgarr=$_POST["imgarr"];
$mvobj=new MysqliDb(HOST,USER,PWD,DB);
foreach ($imgarr as $key => $img) {
	$imgs[]=Array($mov,$img);
}
$mvobj->insertMulti("mv_files",$imgs,Array("mv_id","mv_img"));
if(!$mvobj->getLastError()){
$out["status"]="01";
}
else{
$out["status"]="00";
}
echo json_encode($out);
break;	
case "removeimg":
$file=$_POST["img"];
$dir="../uploads/";
unlink($dir.$file);
break;
case "dcrimges":
$mvid=$_POST["selMovie"];
$dcrdt=date("Y-m-d",strtotime($_POST["txtdt"]));
$tmp = $_FILES['userfile']['tmp_name'];
$imgname="dcr".time()."1.jpg";
$imgnewnm = "../uploads/" . $imgname;
$dcrobj=new MysqliDb(HOST,USER,PWD,DB);
$dcrobj->where("mv_id",$mvid);
$dcrobj->where("th_id",$_SESSION['THUSER']);
$distid=$dcrobj->getValue("mv_mvtheatre","dist_id");
$dcrobj->where("mv_id",$mvid);
$dcrobj->where("th_id",$_SESSION['THUSER']);
$dcrobj->where("dm_date",$dcrdt);
$dcrobj->where("dist_id",$distid);
$dcrcnt=$dcrobj->getValue("mv_dcrmaster","dm_id");
if($dcrobj->count>0){

if($_FILES['userfile']['size']>1048576){
    compressImage($_FILES['userfile']['tmp_name'],$imgnewnm,70);
     }else{
    move_uploaded_file($tmp, $imgnewnm);
     }
     
$dcrobj->where("mv_id",$mvid);
$dcrobj->where("dm_date",$dcrdt);
$dcrobj->where("dist_id",$distid);
$dcrobj->where("th_id",$_SESSION['THUSER']);
$dcrobj->update("mv_dcrmaster",Array("dm_file"=>$imgname));



if(!$dcrobj->getLastError()){
$out["status"]="01";
$out["msg"]="DCR Added SuccessFully";
}
else{
$out["status"]="00";
}
}else{
$out["msg"]="DCR not Generated on $dcrdt";
$out["status"]="00";
}
function compressImage($source, $destination, $quality) {
  $info = getimagesize($source);
  if ($info['mime'] == 'image/jpeg') 
    $image = imagecreatefromjpeg($source);
  elseif ($info['mime'] == 'image/jpg') 
    $image = imagecreatefromjpg($source);
  elseif ($info['mime'] == 'image/png') 
    $image = imagecreatefrompng($source);
  imagejpeg($image, $destination, $quality);

}
echo json_encode($out);
break;
endswitch;

?>