<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- BOOTSTRAP css link -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- font awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- css file -->
     <link rel="stylesheet" href="./style.css">
</head>
<body>
    <!-- navbar -->
        <nav class="navbar navbar-expannd-lg navbar-light bg-warning px-3">
            <!-- first child -->
            <div class="container-fluide">
                <img src="../image/logo.jpg" alt="" class="logo1">
                <nav class="navbar navbar-expannd-lg">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a href="" class="nav link">Welcome guest</a>
                        </li>
                    </ul>


                </nav>
            </div>
        </nav>

        <!-- second child -->


        <div class="bg light">
            <h3 class="text-center p-2">Manage Details</h3>
        </div>
        <!-- third child -->

        <div class="row">
            <div class="col-md-12 bg-secondary p-1 d-flex align-items-center">
                <div class = "px-5">
                    <a href="#"><img src="../image/juice.jpg" alt="" class = "admin_image"></a>
                    <p class="text-light text-center">Admin Name</p>
                </div>
                <!-- button*10>a.nav-link.text-light.bg-info.my-1 -->
                <div class="button text-center">
                    <button><a href="insert_product.php" class="nav-link text-light bg-warning my-1">Insert Products</a></button>
                    <button><a href="" class="nav-link text-light bg-warning my-1">View Products</a></button>
                    <button><a href="index.php?insert_categories" class="nav-link text-light bg-warning my-1">Insrt Categories</a></button>
                    <button><a href="" class="nav-link text-light bg-warning my-1">View Categories</a></button>
                    <button><a href="index.php?insert_brands" class="nav-link text-light bg-warning my-1">Insert Brands</a></button>
                    <button><a href="" class="nav-link text-light bg-warning my-1">View Brands</a></button>
                    <button><a href="" class="nav-link text-light bg-warning my-1">All Order</a></button>
                    <button><a href="" class="nav-link text-light bg-warning my-1">All Payment</a></button>
                    <button><a href="" class="nav-link text-light bg-warning my-1">List User</a></button><br><br>
                    <button><a href="" class="nav-link text-light bg-warning my-1">Logout</a></button>
                </div>
            </div>

        </div>

        <!-- fourrth child -->

        <div class="container my-5">
            <?php
            if(isset($_GET['insert_categories'])){
                include('insert_categories.php');
            }
            if(isset($_GET['insert_brands'])){
                include('insert_brands.php');
            }

            ?>
        </div>



                <!-- last child -->
        <div class="bg-warning p-3 text-center footer">
    <p>All rights @-Design by Sayan 2025</p>
</div>
    </div>



    <!-- bootstrap js link -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>