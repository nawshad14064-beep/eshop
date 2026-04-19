<?php
session_start();
include "connection.php";

if (empty($_POST["v"])) {
    echo ("Please Enter Your Verification code  Here");
} else {

    $vcode =  $_POST["v"];

    $admin_rs = Database::search("SELECT * FROM `admin` WHERE `vcode` ='" . $vcode . "'");
    $admin_num = $admin_rs->num_rows;

    if ($admin_num == 1) {
        $admin_data = $admin_rs->fetch_assoc();
        $_SESSION["au"] = $admin_data;
        echo ("success");
    } else {
        echo ("Invalid Verification Code");
    }
}
