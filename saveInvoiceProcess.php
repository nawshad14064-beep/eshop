<?php
session_start();
include "connection.php";

if (isset($_SESSION)) {

    $order_id=$_POST["o"];
    $pid=$_POST["i"];
    $mail=$_POST["m"];
    $amount=$_POST["a"];
    $qty=$_POST["q"];


    $product_rs =Database::search("SELECT * FROM `product` WHERE  `id` ='".$pid."' ");
    $product_data = $product_rs->fetch_assoc();

    //change db product qty

    $current_qty = $product_data["qty"];
    $new_qty=$current_qty-$qty;

    //then update product table
    Database::iud("UPDATE `product` SET `qty` = '".$new_qty."' WHERE `id` = '".$pid."'");

    $d =new DateTime;
    $tz =new DateTimeZone("Asia/Colombo");
    $d =$d->setTimezone($tz);
    $date= $d->format("Y-m-d H:i:s");

    //insert invoice table

    Database::iud("INSERT INTO `invoice`(`order_id`,`date`,`total`,`qty`,`status`,`user_email`,`product_id`)
    VALUES('".$order_id."','".$date."','".$amount."','".$qty."','0','".$mail."','".$pid."')");

    echo("success");
   
} else {
  echo("Please Login First");

}



?>
