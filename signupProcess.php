<?php
include "connection.php";


$fname = $_POST["f"];
$lname = $_POST["l"];
$email = $_POST["e"];
$password = $_POST["p"];
$mobile = $_POST["m"];
$gender = $_POST["g"];

if (empty($fname)) {
    echo ("Please Enter Your First Name");
} else if (strlen($fname) > 10) {
    echo ("First Name Must Contain Lower Than 10 Characters");
} else if (empty($lname)) {
    echo ("Please Enter Your Last Name");
} else if (strlen($lname) > 10) {
    echo ("Lastt Name Must Contain Lower Than 10 Characters");
} else if (empty($email)) {
    echo ("Please Enter Your Email");
} else if (strlen($email) > 100) {
    echo ("Email Must Contain LOwer Than 100 Characters");
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo ("Invalid Email Format");
} else if (empty($password)) {
    echo ("Please Enter Your Password");
} else if (strlen($password) < 5 || strlen($password) > 15) {
    echo ("Password Must Contain 5-15 Characters");
} else if (empty($mobile)) {
    echo ("Please Enter Your Mobile");
} else if (strlen($mobile) != 10) {
    echo ("Mobile Number Must Contain 10 Digits");
} else if (!preg_match("/07[0,1,2,4,5,6,7,8]{1}[0-9]{7}/", $mobile)) {
    echo ("Invalid Mobile Number Format");
} else {
    //DB PART
    $rs = Database::search("SELECT * FROM `user` WHERE `email`= '" . $email . "'");
    $n = $rs->num_rows;

    if ($n > 0) {
        echo ("User Already Exists, Use another Email");
    } else {
        //Time & Date
        $d = new DateTime();
        $tz = new DateTimeZone("Asia/Colombo");
        $d->setTimezone($tz);
        $date = $d->format("Y-m-d H:i:s");

        Database::iud("INSERT INTO `user`
    (`email` , `fname` ,`lname`,`password`,`mobile`,`joined_date`,`gender_gender_id`,`status_status_id`)
    VALUES('" . $email . "','" . $fname . "','" . $lname . "','" . $password . "','" . $mobile . "','" . $date . "','" . $gender . "','1' )");

        echo ("success");
    }
}
