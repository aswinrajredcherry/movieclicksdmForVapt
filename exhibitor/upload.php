<?php
ini_set('memory_limit', '64M');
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
if (isset($_FILES['userfile']['name']) && $_FILES['userfile']['name'] != "") {
    $tmp = $_FILES['userfile']['tmp_name'];
    $imgname=time()."1.jpg";
    $imgnewnm = "uploads/" . $imgname;
    if($_FILES['userfile']['size']>1048576 || $_FILES['userfile']['error']==1){
    compressImage($_FILES['userfile']['tmp_name'],$imgnewnm,70);
     }else{
    move_uploaded_file($tmp, $imgnewnm);
     }
    echo json_encode(array("result" => "success","imgname"=>$imgname, "imgs" => $imgnewnm));
    }

?>