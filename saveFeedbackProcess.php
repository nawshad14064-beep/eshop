<?php

session_start();
include "connection.php";

$pid = $_POST["pid"];
$type = $_POST["t"];
$feed = $_POST["f"];




if (isset($_SESSION["u"])) {

    $mail = $_SESSION["u"]["email"];
    $pid = $_POST["pid"];
    $type = $_POST["t"];
    $feed = $_POST["f"];

    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d->setTimezone($tz);
    $date = $d->format("Y-m-d H:i:s");

    Database::iud("INSERT INTO `feedback` (`type`,`date`,`feedback`,`user_email`,`product_id`)
    VALUES('" . $type . "','".$date."','" . $feed . "','" . $mail . "','" . $pid . "') "); 
    

    echo ("success");
}
