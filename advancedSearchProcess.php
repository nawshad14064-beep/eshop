<?php
include "connection.php";

$search_txt = $_POST["t"];
$category = $_POST["c1"];
$brand = $_POST["b"];
$model = $_POST["m"];
$condition = $_POST["c2"];
$color = $_POST["c3"];
$price_from = $_POST["pf"];
$price_to = $_POST["pt"];
$sort = $_POST["s"];

// echo($search_txt."|".$category."|".$brand."|".$model."|".$condition."|".$color."|".$price_from."|".$price_to."|".$sort);


$query = "SELECT * FROM `product` ";
$status = 0;

//if ($sort == 0) {

if (!empty($search_txt)) {
    $query .= " WHERE `title` LIKE '%" . $search_txt . "%' ";
    $status = 1;
}
if ($category != 0 && $status == 0) {
    $query .= " WHERE `category_cat_id` = '" . $category . "' ";
    $status = 1;
} else if ($category != 0 && $status != 0) {
    $query .= " AND `category_cat_id` ='" . $category . "' ";
}

$pid = 0;

if ($brand != 0 && $model == 0) {
    $model_has_brand_rs = Database::search("SELECT  * FROM `model_has_brand` WHERE `brand_brand_id` ='" . $brand . "' ");

    for ($x = 0; $x < $model_has_brand_rs->num_rows; $x++) {
        $model_has_brand_rs_data = $model_has_brand_rs->fetch_assoc();
        $pid = $model_has_brand_rs_data["id"];
    }
    if ($status == 0) {
        $query .= " WHERE `model_has_brand_id` ='" . $pid . "' ";
        $status = 1;
    } else if ($status != 0) {
        $query .= " AND `model_has_brand_id` ='" . $pid . "' ";
    }
}


if ($brand == 0 && $model != 0) {
    $model_has_brand_rs = Database::search("SELECT  * FROM `model_has_brand` WHERE `model_model_id` ='" . $model . "' ");

    for ($x = 0; $x < $model_has_brand_rs->num_rows; $x++) {
        $model_has_brand_data = $model_has_brand_rs->fetch_assoc();
        $pid = $model_has_brand_data["id"];
    }
    if ($status == 0) {
        $query .= " WHERE `model_has_brand_id` ='" . $pid . "' ";
        $status = 1;
    } else if ($status != 0) {
        $query .= " AND `model_has_brand_id` ='" . $pid . "' ";
    }
}

if ($brand != 0 && $model != 0) {
    $model_has_brand_rs =  Database::search("SELECT * FROM `model_has_brand` WHERE `brand_brand_id` = '" . $brand . "' 
                     AND `model_model_id` ='" . $model . "' ");

    for ($x = 0; $x < $model_has_brand_rs->num_rows; $x++) {
        $model_has_brand_data = $model_has_brand_rs->fetch_assoc();
        $pid = $model_has_brand_data["id"];
    }
    if ($status == 0) {
        $query .= " WHERE `model_has_brand_id` ='" . $pid . "' ";
        $status = 1;
    } else if ($status != 0) {
        $query .= " AND `model_has_brand_id` ='" . $pid . "' ";
    }
}


if ($condition != 0 && $status == 0) {
    $query .= " WHERE `condition_condition_id`  ='" . $condition . "' ";
    $status = 1;
} else if ($condition != 0 && $status != 0) {
    $query .= " AND  `condition_condition_id`  ='" . $condition . "' ";
}

$cid = 0;

if ($color != 0) {
    $clr_rs = Database::search("SELECT  * FROM `product_has_color` WHERE `color_cl_id` ='" . $color . "' ");

    for ($x = 0; $x < $clr_rs->num_rows; $x++) {
        $clr_data = $clr_rs->fetch_assoc();
        $cid = $clr_data["product_id"];
    }
    if ($status == 0) {
        $query .= " WHERE `id` ='" . $cid . "' ";
        $status = 1;
    } else if ($status != 0) {
        $query .= " AND `id` ='" . $cid . "' ";
    }
}

if (!empty($price_from) && empty($price_to)) {

    if ($status == 0) {
        $query .= " WHERE `price` >= '" . $price_from . "' ";
        $status = 1;
    } else if ($status  != 0) {
        $query .= " AND `price` >= '" . $price_from . "' ";
    }
}
if (empty($price_from) && !empty($price_to)) {

    if ($status == 0) {
        $query .= " WHERE `price` <= '" . $price_to . "' ";
        $status = 1;
    } else if ($status  != 0) {
        $query .= " AND `price` <= '" . $price_to . "' ";
    }
}


if (!empty($price_from) && !empty($price_to)) {

    if ($status == 0) {
        $query .= " WHERE `price` BETWEEN '" . $price_from . "' AND '" . $price_to . "' ";
        $status = 1;
    } else if ($status != 0) {
        $query .= " AND `price` BETWEEN '" . $price_from . "' AND '" . $price_to . "' ";
    }
}



if ($sort != 0) {

    if ($sort == 1) {
        $query .= " ORDER BY `price` ASC ";
    } elseif ($sort == 2) {
        $query .= "ORDER BY `price` DESC";
    } elseif ($sort == 3) {
        $query .= "ORDER BY `qty` ASC";
    } elseif ($sort == 4) {
        $query .= "ORDER BY `qty` DESC";
    }
}
//} else if ($sort == 1) {


//     if (!empty($search_txt)) {
//         $query .= " WHERE `title` LIKE '%" . $search_txt . "%' ORDER BY `price` ASC ";
//         $status = 1;
//     }
//     if ($category != 0 && $status == 0) {
//         $query .= " WHERE `category_cat_id` = '" . $category . "' ORDER BY `price` ASC ";
//         $status = 1;
//     } else if ($category != 0 && $status != 0) {
//         $query .= " AND `category_cat_id` ='" . $category . "' ORDER BY `price` ASC ";
//     }

//     $pid = 0;

//     if ($brand != 0 && $model == 0) {
//         $model_has_brand_rs = Database::search("SELECT  * FROM `model_has_brand` WHERE `brand_brand_id` ='" . $brand . "' ");

//         for ($x = 0; $x < $model_has_brand_rs->num_rows; $x++) {
//             $model_has_brand_data = $model_has_brand_rs->fetch_assoc();
//             $pid = $model_has_brand_data["id"];
//         }
//         if ($status == 0) {
//             $query .= " WHERE `model_has_brand_id` ='" . $pid . "' ORDER BY `price` ASC  ";
//             $status = 1;
//         } else if ($status != 0) {
//             $query .= " AND `model_has_brand_id` ='" . $pid . "' ORDER BY `price` ASC  ";
//         }
//     }

//     if ($brand == 0 && $model != 0) {
//         $model_has_brand_rs = Database::search("SELECT  * FROM `model_has_brand` WHERE `model_model_id` ='" . $model . "' ");

//         for ($x = 0; $x < $model_has_brand_rs->num_rows; $x++) {
//             $model_has_brand_data = $model_has_brand_rs->fetch_assoc();
//             $pid = $model_has_brand_data["id"];
//         }
//         if ($status == 0) {
//             $query .= " WHERE `model_has_brand_id` ='" . $pid . "' ORDER BY `price` ASC  ";
//             $status = 1;
//         } else if ($status != 0) {
//             $query .= " AND `model_has_brand_id` ='" . $pid . "'  ORDER BY `price` ASC ";
//         }
//     }


//     if ($brand != 0 && $model != 0) {
//         $model_has_brand_rs =  Database::search("SELECT * FROM `model_has_brand` WHERE `brand_brand_id` = '" . $brand . "' 
//                      AND `model_model_id` ='" . $model . "' ");

//         for ($x = 0; $x < $model_has_brand_rs->num_rows; $x++) {
//             $model_has_brand_data = $model_has_brand_rs->fetch_assoc();
//             $pid = $model_has_brand_data["id"];
//         }
//         if ($status == 0) {
//             $query .= " WHERE `model_has_brand_id` ='" . $pid . "'ORDER BY `price` ASC  ";
//             $status = 1;
//         } else if ($status != 0) {
//             $query .= " AND `model_has_brand_id` ='" . $pid . "' ORDER BY `price` ASC  ";
//         }
//     }
//     if ($condition != 0 && $status == 0) {
//         $query .= " WHERE `condition_condition_id`  ='" . $condition . "' ORDER BY `price` ASC ";
//         $status = 1;
//     } else if ($condition != 0 && $status != 0) {
//         $query .= " AND  `condition_condition_id`  ='" . $condition . "' ORDER BY `price` ASC ";
//     }

//     $cid = 0;

//     if ($color != 0) {
//         $clr_rs = Database::search("SELECT  * FROM `product_has_color` WHERE `color_cl_id` ='" . $color . "' ");

//         for ($x = 0; $x < $clr_rs->num_rows; $x++) {
//             $clr_data = $clr_rs->fetch_assoc();
//             $cid = $clr_data["product_id"];
//         }
//         if ($status == 0) {
//             $query .= " WHERE `id` ='" . $cid . "'ORDER BY `price` ASC  ";
//             $status = 1;
//         } else if ($status != 0) {
//             $query .= " AND `id` ='" . $cid . "'ORDER BY `price` ASC  ";
//         }
//     }
//     if (!empty($price_from) && empty($price_to)) {

//         if ($status == 0) {
//             $query .= " WHERE `price` >= '" . $price_from . "' ORDER BY `price` ASC  ";
//             $status = 1;
//         } else if ($status  != 0) {
//             $query .= " AND `price` >= '" . $price_from . "' ORDER BY `price` ASC ";
//         }
//     }
//     if (empty($price_from) && !empty($price_to)) {

//         if ($status == 0) {
//             $query .= " WHERE `price` <= '" . $price_to . "' ORDER BY `price` ASC  ";
//             $status = 1;
//         } else if ($status  != 0) {
//             $query .= " AND `price` <= '" . $price_to . "'  ORDER BY `price` ASC ";
//         }
//     }
// }



?>



<?php
//Pagination backend code

if ("0" != ($_POST["page"])) {
    $pageno = $_POST["page"];
} else {
    $pageno = 1;
}
$product_rs = Database::search($query);
$product_num = $product_rs->num_rows;

$result_per_page = 4;
$number_of_pages = ceil($product_num / $result_per_page);

$page_result = ($pageno - 1) * $result_per_page;
$selected_rs = Database::search($query . " LIMIT " . $result_per_page . " OFFSET " . $page_result . " ");

$selected_num = $selected_rs->num_rows;

if ($selected_num != 0) {

    //Pagination backend code

    for ($x = 0; $x < $selected_num; $x++) {
        $selected_data = $selected_rs->fetch_assoc();
?>

        <div class="offset-lg-1 col-10 col-lg-3">
            <div class="row">

                <div class="card col-6 col-lg-4 mt-2 mb-2" style="width: 18rem;">

                    <?php
                    $img_rs = Database::search("SELECT * FROM   `product_img` WHERE `product_id`='" . $selected_data["id"] . "' ");
                    $img_data = $img_rs->fetch_assoc();

                    ?>

                    <img src="<?php echo ($img_data["img_path"]); ?>" class="card-img-top img-thumbnail mt-2" style="height: 180px;" />
                    <div class="card-body ms-0 m-0 text-center">
                        <h5 class="card-title fw-bold fs-6"><?php echo ($selected_data["title"]); ?></h5>
                        <span class="badge rounded-pill text-bg-info">New</span><br />
                        <span class="card-text text-primary">Rs. <?php echo ($selected_data["price"]); ?>.00</span><br />

                        <?php
                        if ($selected_data["qty"] > 0) {
                        ?>
                            <span class="card-text text-warning fw-bold">In Stock</span><br />
                            <span class="card-text text-success fw-bold"><?php echo ($selected_data["qty"]); ?> Items Available</span><br /><br />
                            <a href='#' class="col-12 btn btn-success">Buy Now</a>

                            <button class="col-12 btn btn-dark mt-2">
                                <i class="bi bi-cart-plus-fill text-white fs-5"></i>
                            </button>


                        <?Php
                        } else {
                        ?>

                            <span class="card-text text-secondary fw-bold">Out Of Stock</span><br />
                            <span class="card-text text-danger fw-bold">00 Items Available</span><br /><br />
                            <a href='#' class="col-12 btn btn-danger disabled">
                                Buy Now
                            </a>

                            <button class="col-12 btn btn-dark mt-2 disabled">
                                <i class="bi bi-cart-plus-fill text-white fs-5"></i>
                            </button>
                        <?php
                        }

                        ?>

                    </div>
                </div>

            </div>
        </div>


    <?php

    }
    ?>
    <!--Pagination Design-->
    <div class="offset-2 offset-lg-3 col-8 col-lg-6 text-center mb-3">
        <nav aria-label="Page navigation example">
            <ul class="pagination pagination-lg justify-content-center">
                <!--Previous-->
                <li class="page-item">
                    <a class="page-link" <?php if ($pageno <= 1) {
                                                echo ("#");
                                            } else {
                                            ?>
                        onclick="advancedSearch(<?php echo ($pageno - 1); ?>)" ;
                        <?php
                                            }
                        ?> aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                <!--Previous-->

                <!--Page Count-->
                <?php
                for ($x = 1; $x <= $number_of_pages; $x++) {
                    if ($x == $pageno) {


                ?>
                        <li class="page-item active">
                            <a class="page-link" onclick="advancedSearch(<?php echo ($x); ?>);">
                                <?php echo $x; ?>
                            </a>
                        </li>
                    <?php
                    } else {
                    ?>
                        <li class="page-item">
                            <a class="page-link" onclick="advancedSearch(<?php echo ($x); ?>);">
                                <?php echo $x; ?>
                            </a>
                        </li>
                <?php
                    }
                }
                ?>
                <!--Page Count-->

                <!--Next-->
                <li class="page-item">
                    <a class="page-link" <?php if ($pageno >= $number_of_pages) {
                                                echo ("#");
                                            } else {
                                            ?>
                        onclick="advancedSearch(<?php echo ($pageno + 1); ?>)" ;
                        <?php
                                            }
                        ?> aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
                <!--Next-->
            </ul>
        </nav>
    </div>
    <!--Pagination Design-->

<?php
} else {
?>

    <div class="offset-lg-2 col-12 col-lg-8 bg-body rounded mb-3">
        <div class="row">
            <div class="offset-lg-1 col-12 col-lg-10 text-center">
                <div class="row" id="view_area">
                    <div class="offset-5 col-2 mt-5">
                        <span class="fw-bold text-black-50"><i class="bi bi-search h1" style="font-size: 100px;"></i></span>
                    </div>
                    <div class="offset-3 col-6 mt-3 mb-5">
                        <span class="h1 text-black-50 fw-bold">No Product For Your Selection </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
}


?>