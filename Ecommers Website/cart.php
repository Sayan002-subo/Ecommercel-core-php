<?php
include('./include/connect.php');
include('functions/common_function.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-commerce Website Using PHP and MySQL</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- Custom CSS -->
  <link rel="stylesheet" href="./style.css">

  <style>
    .cart_img {
      width: 80px;
      height: 80px;
      object-fit: contain;
    }
  </style>
</head>

<body>
  <div class="container-fluid p-0">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-warning">
      <div class="container-fluid">
        <img src="./image/logo.jpg" alt="" class="logo">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
            <li class="nav-item"><a class="nav-link" href="">Register</a></li>
            <li class="nav-item"><a class="nav-link" href="">Contact</a></li>
            <li class="nav-item">
              <a class="nav-link" href="cart.php">
                <i class="fa-solid fa-cart-shopping"></i>
                <sup><?php cart_item_num(); ?></sup>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Handle cart functions -->
    <?php cart_item(); ?>

    <!-- Second Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="">Welcome Guest</a></li>
        <li class="nav-item"><a class="nav-link" href="">Login</a></li>
      </ul>
    </nav>

    <!-- Title -->
    <div class="bg-light py-2">
      <h3 class="text-center">Hidden Store</h3>
      <p class="text-center">Communication is at the heart of e-commerce and community</p>
    </div>

    <!-- Cart Table -->
    <div class="container">
      <div class="row">
        <form action="" method="post">
          <table class="table table-bordered text-center">

            <?php
            $get_ip_address = getUserIP();
            $total = 0;
            $cart_query = "SELECT * FROM `cart_details` WHERE ip_address = '$get_ip_address'";
            $result = mysqli_query($con, $cart_query);
            $result_count = mysqli_num_rows($result);

            if ($result_count > 0) {

              echo "    <thead>
              <tr>
                <th>Product Title</th>
                <th>Product Image</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Remove</th>
                <th colspan='2'>Operations</th>
              </tr>
            </thead>
            <tbody>";

              if (!$result) {
                die("Cart query failed: " . mysqli_error($con));
              }

              while ($row = mysqli_fetch_assoc($result)) {
                $product_id = $row['product_id'];
                $quantity = $row['quentity'];

                $select_products = "SELECT * FROM `products` WHERE product_id = '$product_id'";
                $result_products = mysqli_query($con, $select_products);

                if (!$result_products) {
                  die("Product query failed: " . mysqli_error($con));
                }

                while ($row_product = mysqli_fetch_assoc($result_products)) {
                  $product_title = $row_product['product_title'];
                  $product_image1 = $row_product['product_img1'];
                  $product_price = $row_product['product_price'];
                  $product_total = $product_price * $quantity;
                  $total += $product_total;
                  ?>
                  <tr>
                    <td><?php echo $product_title; ?></td>
                    <td><img src="./admin_section/product_img/<?php echo $product_image1; ?>" class="cart_img" alt=""></td>
                    <td>
                      <input type="number" name="quantities[<?php echo $product_id; ?>]" value="<?php echo $quantity; ?>"
                        class="form-input w-50">
                    </td>
                    <td><?php echo $product_total; ?>/-</td>
                    <td>
                      <input type="checkbox" name="remove_items[]" value="<?php echo $product_id; ?>">
                    </td>
                    <td colspan="2">
                      <input type="submit" name="update_cart" class="bg-warning px-3 py-2 border-0 mx-2" value="Update">
                      <input type="submit" name="remove_cart" class="bg-danger px-3 py-2 border-0 mx-2 text-white"
                        value="Remove">
                    </td>
                  </tr>
                  <?php
                }
              }
            } else {
              echo "<h2 class='text-center text-danger'>Cart is Empty</h2>";
            }
            ?>
            </tbody>
          </table>

          <!-- Subtotal & Buttons -->
          <div class="d-flex mb-5">
            <?php
            $get_ip_address = getUserIP();
            $cart_query = "SELECT * FROM `cart_details` WHERE ip_address = '$get_ip_address'";
            $result = mysqli_query($con, $cart_query);
            $result_count = mysqli_num_rows($result);

            if ($result_count > 0) {
              echo "<h4 class='px-3'>Subtotal: <strong class='text-info'>$total</strong>/-</h4>
            
            <a href='' class='btn btn-secondary text-light'>Checkout</a>";
            }else{
              echo "<a href='index.php' class='btn btn-info mx-2'>Continue Shopping</a>";
            }

            ?>

          </div>
        </form>
      </div>
    </div>

    <?php
    // UPDATE CART
    if (isset($_POST['update_cart']) && isset($_POST['quantities'])) {
      foreach ($_POST['quantities'] as $product_id => $qty) {
        $qty = intval($qty);
        if ($qty > 0) {
          $update_qty_query = "UPDATE `cart_details` SET quentity='$qty' WHERE product_id='$product_id' AND ip_address='$get_ip_address'";
          mysqli_query($con, $update_qty_query);
        }
      }
      echo "<script>window.location.href='cart.php';</script>";
    }

    // REMOVE CART
    if (isset($_POST['remove_cart']) && isset($_POST['remove_items'])) {
      foreach ($_POST['remove_items'] as $product_id) {
        $delete_query = "DELETE FROM `cart_details` WHERE product_id='$product_id' AND ip_address='$get_ip_address'";
        mysqli_query($con, $delete_query);
      }
      echo "<script>window.location.href='cart.php';</script>";
    }
    ?>

    <!-- Footer -->
    <?php include("./include/footer.php"); ?>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
</body>

</html>