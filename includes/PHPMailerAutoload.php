<?php

require 'Exception.php';
require 'PHPMailer.php';
require 'SMTP.php';

$EMAILOBJ = new PHPMailer(true);

    $EMAILOBJ->SMTPDebug = 0;
    $EMAILOBJ->isSMTP();
    $EMAILOBJ->Host = 'mail.movieclicks.in;smtp.movieclicks.in';
    $EMAILOBJ->SMTPAuth   = true;
    $EMAILOBJ->Username = "mail@movieclicks.in";
    $EMAILOBJ->Password = "emlWd@47!me";
    $EMAILOBJ->SMTPSecure = 'tls';
    $EMAILOBJ->Port       = 587;
    $EMAILOBJ->isHTML(true);
    $EMAILOBJ->setFrom('mail@movieclicks.in', 'Movieclicks');

    /*$EMAILOBJ->addAddress("shinithet@gmail.com");
    $EMAILOBJ->Subject = "test message";
$EMAILOBJ->msgHTML("<h1>sdaddsd</h1>");
$EMAILOBJ->send();
    exit;*/
    
