<?php
include('./include/connect.php');

function getproduct()
{
    if (!isset($_GET['cat'])) { 
        if (!isset($_GET['brands'])) {
            global $con;
            $query = "SELECT * FROM `products` ORDER BY rand() limit 0,9";
            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $product_id = $row['product_id'];
                $product_title = $row['product_title'];
                $product_desc = $row['product_desc'];
                $product_key = $row['product_key'];
                $product_price = $row['product_price'];
                $product_img1 = $row['product_img1'];
                $product_img2 = $row['product_img2'];
                $product_img3 = $row['product_img3'];
                $brand_id = $row['brand_id'];
                $cat_id = $row['cat_id'];
                /* echo $product_title;
                echo "<br>";
                 */
                echo " <div class='col-md-4 mb-2'>
        
    <div class='card'>
        <img src='./admin_section/product_img/$product_img1' class='card-img-top' alt='$product_title'>
        <div class='card-body'>
            <h5 class='card-title'>$product_title</h5>
            <p class='card-text'>$product_desc.</p>
            <p class='card-text'>RS.$product_price/-</p>
            <a href='index.php?add_to_cart=$product_id' class='btn btn-warning'>Add to cart</a>
            <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View more</a>
        </div>
        </div>
    </div>";
            }
        }
    }
}

///display all products in products page

function all_products()
{
    if (!isset($_GET['cat'])) {
        if (!isset($_GET['brands'])) {
            global $con;
            $query = "SELECT * FROM `products` ORDER BY rand()";
            $result = mysqli_query($con, $query);
            while ($row = mysqli_fetch_assoc($result)) {
                $product_id = $row['product_id'];
                $product_title = $row['product_title'];
                $product_desc = $row['product_desc'];
                $product_price = $row['product_price'];
                $product_key = $row['product_key'];
                $product_img1 = $row['product_img1'];
                $product_img2 = $row['product_img2'];
                $product_img3 = $row['product_img3'];
                $brand_id = $row['brand_id'];
                $cat_id = $row['cat_id'];
                /* echo $product_title;
                echo "<br>";
                 */
                echo " <div class='col-md-4 mb-2'>
        
    <div class='card'>
        <img src='./admin_section/product_img/$product_img1' class='card-img-top' alt='$product_title'>
        <div class='card-body'>
            <h5 class='card-title'>$product_title</h5>
            <p class='card-text'>$product_desc.</p>
            <p class='card-text'>RS.$product_price/-</p>
            <a href='index.php?add_to_cart=$product_id' class='btn btn-warning'>Add to cart</a>
            <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View more</a>
        </div>
        </div>
    </div>";
            }
        }
    }
}

///unique categories
function get_uniquecat(): void
{
    if (isset($_GET['cat'])) {

        $category_id = $_GET['cat'];
        global $con;
        $query = "SELECT * FROM `products` WHERE cat_id = $category_id";
        $result = mysqli_query($con, $query);
        if (mysqli_num_rows($result) == 0) {
            echo "<h2 class='text-center text-danger'>Category is not available</h2)";
        } else {
            while ($row = mysqli_fetch_assoc($result)) {
                $product_id = $row['product_id'];
                $product_title = $row['product_title'];
                $product_desc = $row['product_desc'];
                $product_price = $row['product_price'];
                $product_key = $row['product_key'];
                $product_img1 = $row['product_img1'];
                $product_img2 = $row['product_img2'];
                $product_img3 = $row['product_img3'];
                $brand_id = $row['brand_id'];
                $cat_id = $row['cat_id'];
                /* echo $product_title;
                echo "<br>";
                 */
                echo " <div class='col-md-4 mb-2'>
        
    <div class='card'>
        <img src='./admin_section/product_img/$product_img1' class='card-img-top' alt='$product_title'>
        <div class='card-body'>
            <h5 class='card-title'>$product_title</h5>
            <p class='card-text'>$product_desc.</p>
            <p class='card-text'>RS.$product_price/-</p>
            <a href='index.php?add_to_cart=$product_id' class='btn btn-warning'>Add to cart</a>
            <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View more</a>
        </div>
        </div>
    </div>";
            }
        }
    }
}
///unique brands

function get_uniquebrands(): void
{
    if (isset($_GET['brands'])) {

        $brands_id = $_GET['brands'];
        global $con;
        $query = "SELECT * FROM `products` WHERE brand_id = $brands_id";
        $result = mysqli_query($con, $query);
        if (mysqli_num_rows($result) == 0) {
            echo "<h2 class='text-center text-danger'>Brands is not available</h2)";
        } else {
            while ($row = mysqli_fetch_assoc($result)) {
                $product_id = $row['product_id'];
                $product_title = $row['product_title'];
                $product_desc = $row['product_desc'];
                $product_price = $row['product_price'];
                $product_key = $row['product_key'];
                $product_img1 = $row['product_img1'];
                $product_img2 = $row['product_img2'];
                $product_img3 = $row['product_img3'];
                $brand_id = $row['brand_id'];
                $cat_id = $row['cat_id'];
                /* echo $product_title;
                echo "<br>";
                 */
                echo " <div class='col-md-4 mb-2'>
        
    <div class='card'>
        <img src='./admin_section/product_img/$product_img1' class='card-img-top' alt='$product_title'>
        <div class='card-body'>
            <h5 class='card-title'>$product_title</h5>
            <p class='card-text'>$product_desc.</p>
            <p class='card-text'>RS.$product_price/-</p>
            <a href='index.php?add_to_cart=$product_id' class='btn btn-warning'>Add to cart</a>
            <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View more</a>
        </div>
        </div>
    </div>";
            }
        }
    }
}

///searching product function

function search_data()
{
    if (isset($_GET['search_data'])) {

        $user_search = $_GET['search_pro'];
        global $con;
        $query = "SELECT * FROM `products` WHERE product_key like '%$user_search%'";
        $result = mysqli_query($con, $query);
        if (mysqli_num_rows($result) == 0) {
            echo "<h2 class='text-center text-danger'>No products found on this category</h2)";
        }

        while ($row = mysqli_fetch_assoc($result)) {
            $product_id = $row['product_id'];
            $product_title = $row['product_title'];
            $product_desc = $row['product_desc'];
            $product_price = $row['product_price'];
            $product_key = $row['product_key'];
            $product_img1 = $row['product_img1'];
            $product_img2 = $row['product_img2'];
            $product_img3 = $row['product_img3'];
            $brand_id = $row['brand_id'];
            $cat_id = $row['cat_id'];
            /* echo $product_title;
            echo "<br>";
             */
            echo " <div class='col-md-4 mb-2'>
        
    <div class='card'>
        <img src='./admin_section/product_img/$product_img1' class='card-img-top' alt='$product_title'>
        <div class='card-body'>
            <h5 class='card-title'>$product_title</h5>
            <p class='card-text'>$product_desc.</p>
            <p class='card-text'>RS.$product_price/-</p>
            <a href='index.php?add_to_cart=$product_id' class='btn btn-warning'>Add to cart</a>
            <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View more</a>
        </div>
        </div>
    </div>";
        }
    }
}



////Displaying brands in side bar
function getbrands()
{
    global $con;
    $select_query = "SELECT * FROM `brands`";
    $result = mysqli_query($con, $select_query);
    while ($row = mysqli_fetch_assoc($result)) {
        $brand_id = $row['brand_id'];
        $brand_title = $row['brand_title'];
        echo "<li class='nav-item'>
                <a href='index.php?brands=$brand_id' class='nav-link text-light'>$brand_title</a>
            </li>";
    }

}

////Displaying catrgories in side bar
function categories()
{
    global $con;
    $select_query = "SELECT * FROM `categories`";
    $result = mysqli_query($con, $select_query);
    while ($row = mysqli_fetch_assoc($result)) {
        $cat_id = $row['cat_id'];
        $cat_title = $row['cat_title'];
        echo "<li class='nav-item'>
                <a href='index.php?cat=$cat_id' class='nav-link text-light'>$cat_title</a>
            </li>";
    }
}


///view details function

function view_details()
{
    global $con;
    if (isset($_GET['product_id'])) {
        if (!isset($_GET['cat'])) {
            if (!isset($_GET['brands'])) {
                $products_id = $_GET['product_id'];
                $query = "SELECT * FROM `products` WHERE product_id = $products_id";
                $result = mysqli_query($con, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    $product_id = $row['product_id'];
                    $product_title = $row['product_title'];
                    $product_desc = $row['product_desc'];
                    $product_price = $row['product_price'];
                    $product_key = $row['product_key'];
                    $product_img1 = $row['product_img1'];
                    $product_img2 = $row['product_img2'];
                    $product_img3 = $row['product_img3'];
                    $brand_id = $row['brand_id'];
                    $cat_id = $row['cat_id'];
                    /* echo $product_title;
                    echo "<br>";
                     */
                    echo " <div class='col-md-4 mb-2'>
        
    <div class='card'>
        <img src='./admin_section/product_img/$product_img1' class='card-img-top' alt='$product_title'>
        <div class='card-body'>
            <h5 class='card-title'>$product_title</h5>
            <p class='card-text'>$product_desc.</p>
            <p class='card-text'>RS.$product_price/-</p>
            <a href='index.php?add_to_cart=$product_id' class='btn btn-warning'>Add to cart</a>
            <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View more</a>
        </div>
        </div>
    </div>
    <div class='col-md-8'>
                       
                        <div class='row'>
                            <div class='col-md-12'>
                                <h4 class='text-center text-info mb-5'>Related Products</h4>
                            </div>
                            <div class='class col-md-6'>
                                <img src='./admin_section/product_img/$product_img2' class='card-img-top' alt='$product_title'>
                            </div>
                            <div class='class col-md-6'>
                                <img src='./admin_section/product_img/$product_img3' class='card-img-top' alt='$product_title'>
                            </div>
                        </div>

                    </div>
    
    ";
                }
            }
        }
    }
}

///get ip addresss
function getUserIP()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        // IP from shared internet
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        // IP passed from proxy
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        // IP address from remote address
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

//cart function

function cart_item()
{
    if (isset($_GET['add_to_cart'])) {
        global $con;

        $get_ip_address = getUserIP();
        $get_cart_id = $_GET['add_to_cart'];

        $select_query = "SELECT * FROM `cart_details` WHERE product_id = '$get_cart_id' AND ip_address = '$get_ip_address'";
        $result_select = mysqli_query($con, $select_query);
        if ($row = mysqli_num_rows($result_select) > 0) {
            echo "<script>alert('Product is Alredy present in the cart')</script>";
            echo "<script>window.open('index.php','_self')</script>";

        } else {
            $insert_query = "INSERT INTO `cart_details` (product_id,ip_address,quentity) VALUES ('$get_cart_id','$get_ip_address',0)";
            $result = mysqli_query($con, $insert_query);
            echo "<script>alert('Item is added in cart successfully')</script>";
            echo "<script>window.open('index.php','_self')</script>";
        }
    }
}

///cart item numbers

function cart_item_num()
{
    if (isset($_GET['add_to_cart'])) {
        global $con;

        $get_ip_address = getUserIP();
        //$get_cart_id = $_GET['add_to_cart'];

        $select_query = "SELECT * FROM `cart_details` WHERE ip_address = '$get_ip_address'";
        $result_select = mysqli_query($con, $select_query);
        $num_rows = mysqli_num_rows($result_select);

    } else {
        global $con;

        $get_ip_address = getUserIP();
        //$get_cart_id = $_GET['add_to_cart'];

        $select_query = "SELECT * FROM `cart_details` WHERE ip_address = '$get_ip_address'";
        $result_select = mysqli_query($con, $select_query);
        $num_rows_count = mysqli_num_rows($result_select);
    }
    echo "$num_rows_count";
}


//Total Price

function cart_price(){
    global $con;
    $get_ip_address = getUserIP();
    $total = 0;
    $cart_query = "SELECT * FROM `cart_details` WHERE ip_address = '$get_ip_address'";
    $result = mysqli_query($con , $cart_query);
    while($row = mysqli_fetch_assoc($result)){
        $product_id = $row['product_id'];
        $select_products = "SELECT * FROM `products` WHERE product_id = '$product_id'";
        $result_products = mysqli_query($con , $select_products);
        while($row_product_price = mysqli_fetch_assoc($result_products)){
            $product_price = [($row_product_price['product_price'])];
            $prduct_value = array_sum(array: $product_price);
            $total+=$prduct_value;

    }
}
echo "$total";
}


?>