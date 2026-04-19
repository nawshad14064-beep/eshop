<?php

include "connection.php";
include "SMTP.php";
include "PHPMailer.php";
include "Exception.php";

use PHPMailer\PHPMailer\PHPMailer;

$email = $_GET["e"];

if (!empty($email)) {


    $rs = Database::search("SELECT * FROM `user` WHERE `email` ='" . $email . "'");
    $n = $rs->num_rows;



    if ($n == 1) {

        $code = uniqid();
        Database::iud("UPDATE `user` SET `verification_code` = '" . $code . "' WHERE `email` ='" . $email . "' ");

        // email code
        $mail = new PHPMailer;
        $mail->IsSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'chaminduhasaranga2005@gmail.com';
        $mail->Password = 'qybwupoqszgudxmw'; //app password
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;
        $mail->setFrom('chaminduhasaranga2005@gmail.com', 'Reset Password');
        $mail->addReplyTo('chaminduhasaranga2005@gmail.com', 'Reset Password');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Eshop Forgot Password Verification Code';
        $bodyContent = '<h1 style="color:green;">Your Verification Code is ' . $code . '</h1>';
        $mail->Body    = $bodyContent;


        if (!$mail->send()) {
            echo ("Verification Code Sending Failed");
        } else {
            echo ("success");
        }
    } else {
        echo ("Invalid Email Address");
    }
} else {
    echo ("Please Enter Your Registered Email Address");
}
