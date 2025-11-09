<?php
include("../include/connect.php");

if (isset($_POST['cat_brands'])) {
  $brands = $_POST['cat_brands'];

  $select_query = "SELECT * FROM `brands` WHERE brand_title = '$brands'";
  $result = mysqli_query($con, $select_query);

  if (mysqli_num_rows($result) > 0) {
    echo "<script>alert('Alredy present in the data base')</script>";
  } else {

    $sql = "INSERT INTO `brands` (brand_title) VALUES ('$brands')";
    if (mysqli_query($con, $sql)) {
      echo "<script>alert('Brands inserted successfully')</script>";
    }
  }
}
?>

<h2 class="text-center">Insert Brandas</h2>

<form action="" method="post">
  <div class="input-group w-90 mb-2">
    <span class="input-group-text bg-warning" id="basic-addon1"><i class="fa-solid fa-receive"></i></span>
    <input type="text" class="form-control" name="cat_brands" placeholder="Insert Brands" aria-label="Brands"
      aria-describedby="basic-addon1">
  </div>



  <div class="input-group w-10 mb-2 m-auto">

    <input type="submit" class="form-control bg-warning" name="insert_brands" value="Insert Brands">

    <!--   <button class="bg-info p-2 my-3 border-0">Insert Brands</button>
 -->
  </div>


</form>