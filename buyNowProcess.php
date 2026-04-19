<?Php
session_start();
include "connection.php";

//check login user
if (isset($_SESSION["u"])) {
    //user logged
    $id = $_GET["id"];
    $qty = $_GET["qty"];
    $umail = $_SESSION["u"]["email"];

    $array;

    $order_id = uniqid();

    $product_rs = Database::search("SELECT * FROM `product` WHERE `id` ='" . $id . "'");
    $product_data = $product_rs->fetch_assoc();

    $city_rs = Database::search("SELECT * FROM `user_has_address` WHERE `user_email` ='" . $umail . "' ");
    $city_num = $city_rs->num_rows;

    //check user address
    if ($city_num == 1) {
        //user completely add address

        $city_data =  $city_rs->fetch_assoc();

        $city_id =  $city_data["city_city_id"];
        $address = $city_data["line_01"] . "," .$city_data["line_02"];

        $district_rs =   Database::search("SELECT * FROM `city` WHERE `city_id` ='" . $city_id . "' ");
        $district_data = $district_rs->fetch_assoc();

        $district_id = $district_data["district_district_id"];
        $delivery = 0;

        if ($district_id == "1") {
            $delivery = $product_data["dilivery_fee_colombo"];
        } else {
            $delivery = $product_data["dilivery_fee_other"];
        }

        $item = $product_data["title"];
        $amount = ((int)$product_data["price"] * (int)$qty) + (int)$delivery;


        $fname =  $_SESSION["u"]["fname"];
        $lname = $_SESSION["u"]["lname"];
        $mobile = $_SESSION["u"]["mobile"];
        $uaddress = $address;
        $city = $district_data["city_name"];

        $merchant_id = "1230891";
        $merchant_secret = "NTk4MTgwNDg1MjM4ODEwMzAxODIzMjYzMjgxMDIzNDUzMDMyNjA1";
        $currency = "LKR";

        $hash = strtoupper(
            md5(
                $merchant_id .
                    $order_id .
                    number_format($amount, 2, '.', '') .
                    $currency .
                    strtoupper(md5($merchant_secret))
            )
        );
           
        $array["id"] = $order_id;
        $array["item"] = $item;
        $array["amount"] = $amount;
        $array["fname"] = $fname;
        $array["lname"] = $lname;
        $array["mobile"] = $mobile;
        $array["address"] = $uaddress;
        $array["city"] = $city;
        $array["umail"] = $umail;
        $array["mid"] = $merchant_id;
        $array["msecret"] = $merchant_secret;
        $array["currency"] = $currency;
        $array["hash"] = $hash;

        echo json_encode($array);


    } else {
        //user not add address
        echo ("2");
    }
} else {
    //user not logged in
    echo ("1");
}
