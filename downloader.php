<?php
$file = "uploads/".$_GET["file"];
$fname=urldecode($_GET['name']);
$slug=preg_replace('/[^A-Za-z0-9-]+/', '-', strtolower(trim($fname))).".jpg";
if(file_exists($file)){
$type = filetype ($file);
$content = file_get_contents($file);
$size = strlen($content);    
header('Content-Type: image/jpeg');
header("Content-Disposition: attachment; filename=$slug");
header("Content-Length:$size");
header("Content-type:$type");
echo $content;}else{
    echo "Specified file doesnot exists";
}