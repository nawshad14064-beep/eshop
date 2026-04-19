<?php
include "connection.php";

require "SMTP.php";
require "PHPMailer.php";
require "Exception.php";

use PHPMailer\PHPMailer\PHPMailer;

if (empty($_POST["e"])) {
   echo ("Please Enter Your Admin Email");
} else {

    $email = $_POST["e"];
    
   $admin_rs = Database::search("SELECT * FROM `admin` WHERE `email` = '".$email."' ") ;
   $admin_num = $admin_rs->num_rows;

   if ($admin_num >0) {
          
    $code = uniqid();
    Database::iud("UPDATE `admin` SET `vcode` ='".$code."' WHERE `email` ='".$email."' ");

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
        $bodyContent = '<h1 style="color:blue;">Your  Admin Verification Code is :-' . $code . '</h1>';
        $mail->Body    = $bodyContent;


        if (!$mail->send()) {
            echo ("Verification Code Sending Failed");
        } else {
            echo ("success");
        }
    
   } else {


    echo ("Invalid Admin Email Address");
   }
   

   
}




?>