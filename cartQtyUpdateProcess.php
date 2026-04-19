<?php
include "connection.php";

if(isset($_GET["qty"]) & isset ($_GET["id"])) {

$qty =$_GET["qty"];
$cid =$_GET["id"];

Database::iud("UPDATE `cart` SET `qty` ='".$qty."' WHERE `cart_id`= '".$cid."' ");
echo("success");

}else{
echo ("Something Went Wrong");

}



?>