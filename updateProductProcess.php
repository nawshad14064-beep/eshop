<?php
session_start();
include "connection.php";

if (isset($_SESSION["p"])) {

    $pid = $_SESSION["p"]["id"];

    $title = $_POST["t"];
    $qty = $_POST["q"];
    $dwc = $_POST["dwc"];
    $doc = $_POST["doc"];
    $description = $_POST["d"];


    Database::iud("UPDATE `product` SET 
                                       `title`= '" . $title . "',
                                       `qty` = '" . $qty . "',
                                       `dilivery_fee_colombo` ='" . $dwc . "',
                                       `dilivery_fee_other`='" . $doc . "',
                                        `description`  ='" . $description . "'  WHERE `id` = '" . $pid . "' ");
    echo ("success");


    $length = sizeof($_FILES);

    if ($length <= 3 && $length > 0) {

        $allowd_image_extension = array("image/jpeg", "image/png", "image/svg+xml");

        $img_rs = Database::search("SELECT * FROM `product_img` WHERE `product_id` = '" . $pid . "'");
        $img_num = $img_rs->num_rows;

        //remove old images

        for ($y = 0; $y < $img_num; $y++) {

            $img_data =   $img_rs->fetch_assoc();

            unlink($img_data["img_path"]);

            Database::iud("DELETE FROM `product_img` WHERE `product_id` ='" . $pid . "' ");
        }
        //add new images

        for ($x = 0; $x < $length; $x++) {

            if (isset($_FILES["i" . $x])) {
                $image_file =  $_FILES["i" . $x];
                $file_extension = $image_file["type"];

                if (in_array($file_extension, $allowd_image_extension)) {

                    $new_img_extension;

                    if ($file_extension== "image/jpeg") {
                        $new_image_extension = ".jpeg";
                    } else if ($file_extension == "image/png") {
                        $new_image_extension = ".png";
                    } else if ($file_extension == "image/svg+xml") {
                        $new_image_extension = ".svg";
                    }
                      $file_name =  "resource//product_images//".$title."_".$x."_".uniqid().$new_image_extension;
                      move_uploaded_file($image_file["tmp_name"],$file_name);

                      Database::iud("INSERT INTO `product_img` (`img_path` , `product_id`)
                      VALUES ('".$file_name."' , '".$pid."' )");

                        

                } else {
                    echo ("Invalid Image Format");
                }
            }
        }
    } else {
        echo ("Invalid Image Count!");
    }
}
