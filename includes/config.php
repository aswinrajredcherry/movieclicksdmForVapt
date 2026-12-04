<?php
session_start();
ob_start();
ini_set("display_errors", 0);
ini_set("precision", 14);
ini_set("serialize_precision", -1);
define("ROOT", $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['SERVER_NAME'] . '/movieclicksdm/');
define("ADMINROOT", $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['SERVER_NAME'] . '/movieclicksdm/office/');
define("HOST", "127.0.0.1");
define("USER", "root");
define("DB", "movieclicksdm");
define("PWD", "");
define("DGURL", $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['SERVER_NAME'] . '/movieclicksdm/');
define("DGHOST", "localhost");
define("RHOST", $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['SERVER_NAME'] . '/movieclicksdm/');
define("FILESIZE", "2048000");
define("SALT", "GWZEbzroGU");
define("GSTIN", "32ACZFS8240B1ZY");
define("CLOSE", "+45 Minutes");
define("SMSUSER", "a1MnzGmN10G7i9k0a7I53A");
define("SENDEID", "RDCHRY");
define("EMAIL", "spabacc1@gmail.com");
define("TELE", "04884225555");
define("PAN", "ACZFS8240B");

$CHRGTYP = array("0" => "Admin. Charge", "1" => "Cess", "2" => "SC", "3" => "Tax Percent.", "4" => "GST", "5" => "GST Cess", "6" => "GST SC", "7" => "3D Charge", "8" => "Online Res. Charge", "9" => "Res. Charge", "10" => "Telephone Res. Charge", "11" => "KFC-A", "12" => "Ent.Tax");

$LANGAR = array("1" => "Malayalam", "2" => "Tamil", "3" => "Hindi", "4" => "English", "5" => "Telugu", "6" => "Kannada", "7" => "Tulu");
$VERSIONAR=Array("0"=>"2D","1"=>"3D","2"=>"Epiq 3D","3"=>"IMAX 3D","4"=>"P[XL]","5"=>"4DX","6"=>"Premium","7"=>"Epiq 2D","8"=>"IMAX 2D","9"=>"Dolby Cinema 2D","10"=>"Dolby Cinema 3D","11"=>"Atmos 3D");

$RSRVBTN = array("00" => "bg-maroon", "03" => "bg-yellow", "13" => "bg-orange", "10" => "bg-red", "04" => "bg-blue", "14" => "bg-red", "05" => "bg-green", "15" => "bg-green", "12" => "bg-fuchsia", "06" => "bg-aqua");
$RPCHARGE = array("0" => "Adm. Charge", "1" => "GST", "2" => "3D Charge", "3" => "Reservation Charge", "4" => "Online Reservation Charge", "5" => "Telephone Reservation Charge", "6" => "Cess", "7" => "GST Cess", "8" => "SC", "9" => "GST SC");
//0=>"btn-default",1=>"bg-orange",2=>"bg-navy",

$TICKETOPT = array("0" => "Normal Ticket", "2" => "Reservation");
//,"5"=>"Free Ticket","4"=>"Telephone Reservation"
ini_set('date.timezone', 'Asia/Kolkata');
//date_default_timezone_set('Asia/Calcutta'));