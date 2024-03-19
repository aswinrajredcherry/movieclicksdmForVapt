<?php
ini_set('memory_limit', '64M');
include("../includes/config.php");
include("../includes/MysqliDb.php");
include("../includes/functions.php");


if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])){
//die("cheating");
}

$action=$_REQUEST['action'];
switch($action):
case "attachments":
//ini_set("display_errors",1);
$title = $_POST['txtDocName'];
$thid=$_POST["selTheatre"];
$mvid=$_POST["selMovie"];
//print_r($_FILES);exit;
$ismimage=$_POST["isImage"]=="true"?1:0;
$out["status"]="00";
$out["msg"]="Something went wrong";
if($ismimage)
// Decode base64 data
{list($type, $data) = explode(';', $_POST['file']);
list(, $data) = explode(',', $data);
$file_data = base64_decode($data);
// Get file mime type
/*$finfo = finfo_open(FILEINFO_MIME);
$file_mime_type = finfo_buffer($finfo, $file_data, FILEINFO_MIME_TYPE);
*/
$file_mime_type =$_FILES["userfile"]["type"];
// File extension from mime type
if($file_mime_type == 'image/jpeg' || $file_mime_type == 'image/jpg')
  $file_type = 'jpeg';
else if($file_mime_type == 'image/png')
  $file_type = 'png';
else if($file_mime_type == 'image/gif')
  $file_type = 'gif';
else 
  $file_type = 'other';
$imgname=$thid."-$mvid-".time().'.' . $file_type;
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
$imgname=$thid."-$mvid-".time().'.' . $ext;
$file_name = "../uploads/" . $imgname;
move_uploaded_file($upfile["tmp_name"],$file_name);
}
$attachobj=new MysqliDb(HOST,USER,PWD,DB);
$attachobj->where("th_id",$thid);
$attachobj->where("mv_id",$mvid);
$distid=$attachobj->getValue("mv_mvtheatre","dist_id");
$data = Array ("th_id" => $thid,"mf_file"=>$imgname,"mv_id" => $mvid,"mf_docname"=>$title,"mf_date"=>$attachobj->now(),"dist_id"=>$distid);
$dmid = $attachobj->insert ('mv_files', $data);  
$out["msg"]="Attachment Uploaded SuccessFully";
$out["status"]="01";


echo json_encode($out);
break;
  
case "removeimg":
$file=$_POST["img"];
$dir="../uploads/";
unlink($dir.$file);
break;


case "dcrimges":
$title = $_POST['title'];
$mvid=$_POST["selMovie"];
$ismimage=$_POST["isImage"]=="true"?1:0;
$thid=$_POST["selTheatre"];
$dcrdt=date("Y-m-d",strtotime($_POST["txtdt"]));
if($ismimage)
// Decode base64 data
{list($type, $data) = explode(';', $_POST['file']);
list(, $data) = explode(',', $data);
$file_data = base64_decode($data);
// Get file mime type
/*$finfo = finfo_open(FILEINFO_MIME);
$file_mime_type = finfo_buffer($finfo, $file_data, FILEINFO_MIME_TYPE);
*/
$file_mime_type =$_FILES["userfile"]["type"];
// File extension from mime type
if($file_mime_type == 'image/jpeg' || $file_mime_type == 'image/jpg')
  $file_type = 'jpeg';
else if($file_mime_type == 'image/png')
  $file_type = 'png';
else if($file_mime_type == 'image/gif')
  $file_type = 'gif';
else 
  $file_type = 'other';
$imgname="dcr$dcrdt$mvid".$thid. '.' . $file_type;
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
$imgname="dcr$dcrdt$mvid".$thid.'.' . $ext;
$file_name = "../uploads/" . $imgname;
move_uploaded_file($upfile["tmp_name"],$file_name);
}
$dcrobj=new MysqliDb(HOST,USER,PWD,DB);
$dcrobj->where("mv_id",$mvid);
$dcrobj->where("th_id",$thid);
$distid=$dcrobj->getValue("mv_mvtheatre","dist_id");
$dcrobj->where("mv_id",$mvid);
$dcrobj->where("th_id",$thid);
$dcrobj->where("dm_date",$dcrdt);
$dcrobj->where("dist_id",$distid);
$dcrcnt=$dcrobj->getValue("mv_dcrmaster","dm_id");
if($dcrobj->count>0){
  $dcrobj->where("mv_id",$mvid);
$dcrobj->where("dm_date",$dcrdt);
$dcrobj->where("dist_id",$distid);
$dcrobj->where("th_id",$thid);
$dcrobj->update("mv_dcrmaster",Array("dm_file"=>$imgname));


//$out["qry"]=$dcrobj->getLastQuery();
if(!$dcrobj->getLastError()){
$out["status"]="01";
$out["msg"]="DCR Added SuccessFully";
}
  }else{
 $percent=50; 
$data = Array ("th_id" => $thid,"mv_id" => $mvid,"dm_percent"=>$percent,"dm_date"=>$dcrdt,"dist_id"=>$distid,"updated_at" => $dcrobj->now());
$dmid = $dcrobj->insert ('mv_dcrmaster', $data);  
$out["msg"]="DCR Uploaded SuccessFully";
$out["status"]="01";
}

echo json_encode($out);
break;

endswitch;

?>