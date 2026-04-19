<?php
include "connection.php";
session_start();

$email = $_POST["e"];
$password = $_POST["p"];
$rememberMe = $_POST["r"];

if (empty($email)) {
    echo ("Please Enter Your Email");
} else if (empty($password)) {
    echo ("Please Enter Your Password");
} else {

    $rs=Database::search("SELECT * FROM `user` WHERE `email`='" . $email . "' AND `password` = '" . $password . "'");
    $n = $rs->num_rows;

    if ($n == 1) {
        echo ("success");
        $d = $rs->fetch_assoc();
        $_SESSION["u"] = $d;

        //check Remember me box
        if($rememberMe=="true"){
              setcookie("email",$email,time()+(60*60*24*365));
              setcookie("password",$password,time()+(60*60*24*365));
        }else{
            setcookie("email","",-1);
            setcookie("password","",-1);
        }
    } else {
        echo ("Invali Email or Password");
    }
}
