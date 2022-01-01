<?php
ini_set('memory_limit', '64M');
include("../includes/config.php");
include("../includes/MysqliDb.php");
include("../includes/functions.php");


if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])){
//die("cheating");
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

case "uploadDcr":
ini_set("display_errors",1);
  // Set a unique name to the file and save
  //$file_name = uniqid() . '.' . $file_type;
$mvid=$_POST["selMovie"];
$dcrdt=date("Y-m-d",strtotime($_POST["txtdt"]));
$upfile=$_FILES['userfile'];
$ext=substr($upfile["name"], strrpos($upfile["name"], '.') + 1);
$imgname="dcr".time(). '.' . $ext;
$file_name = "../uploads/" . $imgname;
//echo $file_name;exit;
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
  $dcrobj->where("mv_id",$mvid);
$dcrobj->where("dm_date",$dcrdt);
$dcrobj->where("dist_id",$distid);
$dcrobj->where("th_id",$_SESSION['THUSER']);
$dcrobj->update("mv_dcrmaster",Array("dm_file"=>$imgname));


//$out["qry"]=$dcrobj->getLastQuery();
if(!$dcrobj->getLastError()){
$out["status"]="01";
$out["msg"]="DCR Added SuccessFully";
}
  }else{
 $percent=50; 
$data = Array ("th_id" => $_SESSION['THUSER'],"mv_id" => $mvid,"dm_percent"=>$percent,"dm_date"=>$dcrdt,"dist_id"=>$distid,"updated_at" => $dcrobj->now());
$dmid = $dcrobj->insert ('mv_dcrmaster', $data);  
$out["msg"]="DCR Uploaded SuccessFully";
$out["status"]="01";
}
move_uploaded_file($upfile["tmp_name"],$file_name);
if(!$dcrobj->getLastError()){
$out["status"]="01";
$out["msg"]="DCR Added SuccessFully";
}
echo json_encode($out);
break;
case "dcrimges":
$title = $_POST['title'];
$mvid=$_POST["selMovie"];
$ismimage=$_POST["isImage"]=="true"?1:0;
$dcrdt=date("Y-m-d",strtotime($_POST["txtdt"]));
if($ismimage)
// Decode base64 data
{list($type, $data) = explode(';', $_POST['file']);
list(, $data) = explode(',', $data);
$file_data = base64_decode($data);
// Get file mime type
$finfo = finfo_open();
$file_mime_type = finfo_buffer($finfo, $file_data, FILEINFO_MIME_TYPE);

// File extension from mime type
if($file_mime_type == 'image/jpeg' || $file_mime_type == 'image/jpg')
  $file_type = 'jpeg';
else if($file_mime_type == 'image/png')
  $file_type = 'png';
else if($file_mime_type == 'image/gif')
  $file_type = 'gif';
else 
  $file_type = 'other';
$imgname="dcr$dcrdt$mvid".$_SESSION['THUSER']. '.' . $file_type;
$file_name = "../uploads/" . $imgname;
// Validate type of file

if(in_array($file_type, [ 'jpeg', 'png', 'gif' ])) {
  file_put_contents($file_name, $file_data);
}
else {
$out["status"]="00";
$out["msg"]="Something went wrong";
}}else{
$upfile=$_FILES['userfile'];
$ext=substr($upfile["name"], strrpos($upfile["name"], '.') + 1);
$imgname="dcr$dcrdt$mvid".$_SESSION['THUSER'].'.' . $ext;
$file_name = "../uploads/" . $imgname;
move_uploaded_file($upfile["tmp_name"],$file_name);
}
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
  $dcrobj->where("mv_id",$mvid);
$dcrobj->where("dm_date",$dcrdt);
$dcrobj->where("dist_id",$distid);
$dcrobj->where("th_id",$_SESSION['THUSER']);
$dcrobj->update("mv_dcrmaster",Array("dm_file"=>$imgname));


//$out["qry"]=$dcrobj->getLastQuery();
if(!$dcrobj->getLastError()){
$out["status"]="01";
$out["msg"]="DCR Added SuccessFully";
}
  }else{
 $percent=50; 
$data = Array ("th_id" => $_SESSION['THUSER'],"mv_id" => $mvid,"dm_percent"=>$percent,"dm_date"=>$dcrdt,"dist_id"=>$distid,"updated_at" => $dcrobj->now());
$dmid = $dcrobj->insert ('mv_dcrmaster', $data);  
$out["msg"]="DCR Uploaded SuccessFully";
$out["status"]="01";
}

echo json_encode($out);
break;
case "dcrimgesss":
//ini_set("display_errors",1);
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

if($_FILES['userfile']['size']>48576 || $_FILES['userfile']['error']==1){
    compressImage($_FILES['userfile']['tmp_name'],$imgnewnm,60);
     }else{
    move_uploaded_file($_FILES['userfile']['tmp_name'], $imgnewnm);
     }
     
$dcrobj->where("mv_id",$mvid);
$dcrobj->where("dm_date",$dcrdt);
$dcrobj->where("dist_id",$distid);
$dcrobj->where("th_id",$_SESSION['THUSER']);
$dcrobj->update("mv_dcrmaster",Array("dm_file"=>$imgname));


//$out["qry"]=$dcrobj->getLastQuery();
if(!$dcrobj->getLastError()){
$out["status"]="01";
$out["msg"]="DCR Added SuccessFully";
}
else{
$out["status"]="00";
}
}else{
 $percent=50; 
$data = Array ("th_id" => $_SESSION['THUSER'],"mv_id" => $mvid,"dm_percent"=>$percent,"dm_date"=>$dcrdt,"dist_id"=>$distid,"updated_at" => $dcrobj->now());
$dmid = $dcrobj->insert ('mv_dcrmaster', $data);  
$out["msg"]="DCR Uploaded SuccessFully";
$out["status"]="01";
}

echo json_encode($out);
break;
endswitch;

?>