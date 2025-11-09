<?php
include("../include/connect.php");

if (isset($_POST['cat_title'])) {
  $cat = $_POST['cat_title'];

  $select_query = "SELECT * FROM `categories` WHERE cat_title = '$cat'";
  $result = mysqli_query($con, $select_query);

  if (mysqli_num_rows($result) > 0) {
    echo "<script>alert('Alredy present in the data base')</script>";
  } else {

    $sql = "INSERT INTO `categories` (cat_title) VALUES ('$cat')";
    if (mysqli_query($con, $sql)) {
      echo "<script>alert('Category inserted successfully')</script>";
    }
  }
}
?>

<h2 class="text-center">Insert Categories</h2>

<form action="" method="post" class="mb-2">
  <div class="input-group w-90 mb-2">
    <span class="input-group-text bg-warning" id="basic-addon1"><i class="fa-solid fa-receive"></i></span>
    <input type="text" class="form-control" name="cat_title" placeholder="Insert Categories" aria-label="Username"
      aria-describedby="basic-addon1">
  </div>



  <div class="input-group w-10 mb-2 m-auto">

    <input type="submit" class="form-control bg-warning border-0 p-2 my-3" name="insert_cat">

    <!-- <button class="bg-info p-2 my-3 border-0">Insert Categories</button> -->
  </div>


</form>