<?php
include "connection.php";


$email = $_POST["e"];
$nwpassword = $_POST["n"];
$rtpassword = $_POST["r"];
$verification = $_POST["v"];

if($nwpassword !=$rtpassword){
    echo("Password does not match!");
}else{
    $rs = Database::search("SELECT * FROM `user` WHERE `email` = '".$email."' AND `verification_code` = '".$verification."' ");
    $num = $rs->num_rows;

    if($num == 1){
          Database::iud("UPDATE `user` SET `password` = '".$nwpassword."' WHERE `email` = '".$email."'");
          echo("success");
    }else{
       echo("Invalid Email Or Verification Code!!");
    }
}

?>