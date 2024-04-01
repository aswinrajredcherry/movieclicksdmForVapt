<?php
function fn_resize($img_id,$width,$height,$name,$nw =100,
$nh =100) {
$target_layer=imagecreatetruecolor($nw,$nh);
imagecopyresampled($target_layer,$img_id,0,0,0,0,$nw,$nh, $width,$height);
imagejpeg($target_layer,$name);
}
function check_access($opt="",$text=""){
global $acess,$module;
$permitted=false;
if($opt){
if(array_key_exists($opt, $module)){
return $text?$text:true;
} 
else{
return false;    
}  
}else{
foreach ($acess as $key => $value) {
if(strpos($_SERVER["REQUEST_URI"],$key)){
$permitted=true;
break;
}
}
if($permitted)
return true;
else
header("location:".ROOT."no-permission");
} 
}
function check_accesss()
{}
function datediff($interval, $datefrom, $dateto, $using_timestamps = false) {
    /*
    $interval can be:
    yyyy - Number of full years
    q - Number of full quarters
    m - Number of full months
    y - Difference between day numbers
        (eg 1st Jan 2004 is "1", the first day. 2nd Feb 2003 is "33". The datediff is "-32".)
    d - Number of full days
    w - Number of full weekdays
    ww - Number of full weeks
    h - Number of full hours
    n - Number of full minutes
    s - Number of full seconds (default)
    */

    if (!$using_timestamps) {
        $datefrom = strtotime($datefrom, 0);
        $dateto = strtotime($dateto, 0);
    }
    $difference = $dateto - $datefrom; // Difference in seconds

    switch($interval) {

    case 'yyyy': // Number of full years

        $years_difference = floor($difference / 31536000);
        if (mktime(date("H", $datefrom), date("i", $datefrom), date("s", $datefrom), date("n", $datefrom), date("j", $datefrom), date("Y", $datefrom)+$years_difference) > $dateto) {
            $years_difference--;
        }
        if (mktime(date("H", $dateto), date("i", $dateto), date("s", $dateto), date("n", $dateto), date("j", $dateto), date("Y", $dateto)-($years_difference+1)) > $datefrom) {
            $years_difference++;
        }
        $datediff = $years_difference;
        break;

    case "q": // Number of full quarters

        $quarters_difference = floor($difference / 8035200);
        while (mktime(date("H", $datefrom), date("i", $datefrom), date("s", $datefrom), date("n", $datefrom)+($quarters_difference*3), date("j", $dateto), date("Y", $datefrom)) < $dateto) {
            $months_difference++;
        }
        $quarters_difference--;
        $datediff = $quarters_difference;
        break;

    case "m": // Number of full months

        $months_difference = floor($difference / 2678400);
        while (mktime(date("H", $datefrom), date("i", $datefrom), date("s", $datefrom), date("n", $datefrom)+($months_difference), date("j", $dateto), date("Y", $datefrom)) < $dateto) {
            $months_difference++;
        }
        $months_difference--;
        $datediff = $months_difference;
        break;

    case 'y': // Difference between day numbers

        $datediff = date("z", $dateto) - date("z", $datefrom);
        break;

    case "d": // Number of full days

        $datediff = floor($difference / 86400);
        break;

    case "w": // Number of full weekdays

        $days_difference = floor($difference / 86400);
        $weeks_difference = floor($days_difference / 7); // Complete weeks
        $first_day = date("w", $datefrom);
        $days_remainder = floor($days_difference % 7);
        $odd_days = $first_day + $days_remainder; // Do we have a Saturday or Sunday in the remainder?
        if ($odd_days > 7) { // Sunday
            $days_remainder--;
        }
        if ($odd_days > 6) { // Saturday
            $days_remainder--;
        }
        $datediff = ($weeks_difference * 5) + $days_remainder;
        break;

    case "ww": // Number of full weeks

        $datediff = floor($difference / 604800)+1;
        break;

    case "h": // Number of full hours

        $datediff = floor($difference / 3600);
        break;

    case "n": // Number of full minutes

        $datediff = floor($difference / 60);
        break;

    default: // Number of full seconds (default)

        $datediff = $difference;
        break;
    }

    return $datediff;

}
function curlInit($url,$data) //$data - var1=val1&var2=val2...
{
    try{
    $data=http_build_query($data);
    $ch = @curl_init();
curl_setopt($ch,CURLOPT_SSL_VERIFYPEER,false);
curl_setopt($ch,CURLOPT_CONNECTTIMEOUT, '30');
curl_setopt($ch,CURLOPT_TIMEOUT, '30');
curl_setopt($ch,CURLOPT_POSTFIELDS,$data);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch,CURLOPT_URL,$url); 
curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    $op=curl_exec($ch);
    if(curl_errno($ch)){
     $op["status"]="error";
        $op["msg"]=curl_errno($ch);
        $op=json_encode($op);   
    }
    curl_close($ch);
    }catch(Exception $e){
        $op["status"]="error";
        $op["msg"]="ERR!500";
        $op=json_encode($op);
    }
   return  $op;
    //return json_decode($op,true); 

}
function sendSMS($mobilenos,$msgtxt,$user,$senderid,$dlt)
{
$ch=curl_init("http://sms.redcherrysolutions.com/api/mt/SendSMS?APIKey=$user&senderid=$senderid&EntityId=1301159021639713516&dlttemplateid=$dlt&channel=2&DCS=0&flashsms=0&number=$mobilenos&text=".urlencode($msgtxt)."&route=1");
//&telemarketerid=1302157243747322354
//echo "$user,$senderid,$dlt";exit;
//echo $msgtxt;exit;
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch,CURLOPT_POST,1);
curl_setopt($ch,CURLOPT_POSTFIELDS,"");
curl_setopt($ch, CURLOPT_RETURNTRANSFER,2);
$data = curl_exec($ch);
    curl_close($ch);
//print_r($data);
}
function IND_money_format($number){     
            $decimal = (string)($number - floor($number));
            $money = floor($number);
            $length = strlen($money);
            $delimiter = '';
            $money = strrev($money);
 
            for($i=0;$i<$length;$i++){
                if(( $i==3 || ($i>3 && ($i-1)%2==0) )&& $i!=$length){
                    $delimiter .=',';
                }
                $delimiter .=$money[$i];
            }
 
            $result = strrev($delimiter);
            $decimal = preg_replace("/0\./i", ".", $decimal);
            $decimal = substr($decimal, 0, 3);
 
            if( $decimal != '0'){
                $result = $result.$decimal;
            }
 
            return $result;
        }
?>
