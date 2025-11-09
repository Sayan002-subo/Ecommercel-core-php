<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("../include/connect.php");

if (isset($_POST['insert_product'])) {
    $product_title = mysqli_real_escape_string($con, $_POST['product_title']);
    $product_description = mysqli_real_escape_string($con, $_POST['product_description']);
    $product_keywords = mysqli_real_escape_string($con, $_POST['product_keywords']);
    $product_category = (int)$_POST['product_category'];
    $product_brands = (int)$_POST['product_brands'];
    $product_price = mysqli_real_escape_string($con, $_POST['product_price']);
    $status = 'true';

    // Images
    $product_image1 = $_FILES['product_image1']['name'];
    $product_image2 = $_FILES['product_image2']['name'];
    $product_image3 = $_FILES['product_image3']['name'];

    $temp_image1 = $_FILES['product_image1']['tmp_name'];
    $temp_image2 = $_FILES['product_image2']['tmp_name'];
    $temp_image3 = $_FILES['product_image3']['tmp_name'];

    // Validate form fields
    if (empty($product_title) || empty($product_description) || empty($product_keywords) || empty($product_category) ||
        empty($product_brands) || empty($product_price) || empty($product_image1) || empty($product_image2) || empty($product_image3)) {
        echo "<script>alert('Please fill all the fields')</script>";
    } else {
        $upload1 = move_uploaded_file($temp_image1, "./product_img/$product_image1");
        $upload2 = move_uploaded_file($temp_image2, "./product_img/$product_image2");
        $upload3 = move_uploaded_file($temp_image3, "./product_img/$product_image3");

        if ($upload1 && $upload2 && $upload3) {
            $sql = "INSERT INTO `products`(`product_title`, `product_desc`, `product_key`, `cat_id`, 
            `brand_id`, `product_img1`, `product_img2`, `product_img3`, `product_price`, `date`, `status`) 
            VALUES ('$product_title', '$product_description', '$product_keywords', '$product_category', 
            '$product_brands', '$product_image1', '$product_image2', '$product_image3', '$product_price', NOW(), '$status')";

            if (mysqli_query($con, $sql)) {
                echo "<script>alert('Product inserted successfully');</script>";
            } else {
                echo "Error: " . mysqli_error($con);
            }
        } else {
            echo "<script>alert('Failed to upload images. Please try again.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Product</title>
    <!-- BOOTSTRAP css link -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- font awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- css file -->
     <link rel="stylesheet" href="./style.css">

</head>
<body class="bg-warning">
    <div class="container mt-3">
        <h1 class="text-center">Insert Product</h1>
        <!-- form -->
         <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3 w-50 m-auto">
                <label for="title" class="form-label">Product Title</label>
                <input type="text"name="product_title" class="form-control" id="product_title" placeholder="Enter product title">
            </div>
            <!-- description -->
            <div class="mb-3 w-50 m-auto">
                <label for="description" class="form-label">Product Description</label>
                <input type="text"name="product_description" class="form-control" id="product_description" placeholder="Enter product description">
            </div>
            <!-- keyword -->
            <div class="mb-3 w-50 m-auto">
                <label for="keywords" class="form-label">Product Keywords</label>
                <input type="text"name="product_keywords" class="form-control" id="product_keywords" placeholder="Enter product keywords">
            </div>
            <!-- category -->
             
            <div class="mb-3 w-50 m-auto">
                <select class="form-select" name="product_category" aria-label="Default select example">
                    <option value="">Select a Category</option>
                    <?php

                    $sql = "SELECT * FROM `categories`";
                    $result = mysqli_query($con, $sql);
                    while ($row = mysqli_fetch_assoc($result)) {
                        $cat_id = $row['cat_id'];
                        $cat_title = $row['cat_title'];
                        echo "<option value='$cat_id'>$cat_title</option>";
                    }
                    ?>
                    
                    <!-- <option value="">Fruits</option>
                    <option value="">Vegetable</option>
                    <option value="">Ice Cream</option>
                    <option value="">Chips</option> -->
                    
                </select>
            </div>

            <!-- Brands -->
            <div class="mb-3 w-50 m-auto">
                <select class="form-select" name="product_brands" aria-label="Default select example">
                    <option selected>Select Brands</option>

                    <?php

                    $sql = "SELECT * FROM `brands`";
                    $result = mysqli_query($con, $sql);
                    while ($row = mysqli_fetch_assoc($result)) {
                        $brand_id = $row['brand_id'];
                        $brand_title = $row['brand_title'];
                        echo "<option value='$brand_id'>$brand_title</option>";
                    }
                    ?>


                    <!-- <option value="">Select a Category</option>
                    <option value="">Fruits</option>
                    <option value="">Vegetable</option>
                    <option value="">Ice Cream</option>
                    <option value="">Chips</option>
                     -->
                </select>
            </div>
            <!-- image 1 -->

            <div class="mb-3 w-50 m-auto">
                <label for="image1" class="form-label">Product Image1</label>
                <input type="file"name="product_image1" class="form-control" id="product_image1" required = "required">
            </div>

            <!-- image 2 -->

            <div class="mb-3 w-50 m-auto">
                <label for="image2" class="form-label">Product Image2</label>
                <input type="file"name="product_image2" class="form-control" id="product_image2" required = "required">
            </div>

            <!-- image 3 -->

            <div class="mb-3 w-50 m-auto">
                <label for="image3" class="form-label">Product Image3</label>
                <input type="file"name="product_image3" class="form-control" id="product_image3" required = "required">
            </div>

            <!-- keyword -->
            <div class="mb-3 w-50 m-auto">
                <label for="product_price" class="form-label">Product Price</label>
                <input type="text"name="product_price" class="form-control" id="product_price" placeholder="Enter product price">
            </div>

             <!-- button -->
            <div class="mb-3 w-50 m-auto">
               <input type="submit" name="insert_product" class="btn btn-info mb-3 px-3"value="Insert Product">
            </div>

            
         </form>
    </div>

</body>
</html>