<?php
session_start();
include "connection.php";

 $pid = $_POST["i"];
$email = $_SESSION["u"]["email"];


$product_rs = Database::search("SELECT * FROM `product` WHERE `id` ='".$pid."'  AND `user_email` ='".$email."' ");
$product_num =  $product_rs->num_rows;

if($product_num ==1){
  $product_data = $product_rs->fetch_assoc();
  $_SESSION["p"] =$product_data;
  echo("success");
}else{
 echo("Something Went Wrong, Please Try Again!");
}







?>