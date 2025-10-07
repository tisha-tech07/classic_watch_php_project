<?php
ob_start();
session_start();
include("partials/conn.php");

if (isset($_GET['Product_name'])) {
    $Product_name = $_GET['Product_name'];
    $sql = "SELECT * FROM `product_table` WHERE  Product_name LIKE '%$Product_name%'";
} else {
    $sql = "SELECT * FROM `product_table`";
}
$result = mysqli_query($con, $sql);

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classic Watch</title>

    <!-- AOS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <!-- Stylesheet -->
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/responsive.css" />

        <!-- Favicon -->
        <link rel="shortcut icon" href="image/favicon.png" type="image/x-icon">
    <!-- Bootstarp File -->
    <link rel="stylesheet" href="css/bootstrap.min.css" />

    <!-- Bootstrap Icon -->
    <link rel="stylesheet" href="css/bootstrap-icons.min.css" />

    <!-- Fontawesome -->
    <link rel="stylesheet" href="css/all.min.css" />

    <link rel="stylesheet" href="css/fake_loader.css">
    <script src="js/jquery-3.4.1.min.js"></script>
    <script src="js/fake_loader.js"></script>
</head>

<style>
    /* .show_all button:hover a{
        color: white !important;
    } */
    .show_all button a{
        color: white;
    }
    .show_all button{
        padding: 12px 20px;
    }
</style>

<body>
<?php 
        include('fake_loader.php');
    ?>
    <!-- Navbar -->
    <?php
    include('partials/navbar.php');
    ?>

    <div class="container my-5">
        <div class="row">
            <?php
            
            if (isset($_GET['Product_name'])) {
                $Product_name = $_GET['Product_name'];
                $sql = "SELECT * FROM `product_table` WHERE  Product_name LIKE '%$Product_name%'";
            } else {
                $sql = "SELECT * FROM `product_table`";
            }
            $result = mysqli_query($con, $sql);
            
            // print_r($result);exit;
            
            if ($result) {
                while ($row = mysqli_fetch_array($result)) { ?>
                    <div class="col-sm-4 col-lg-3 my-4" data-aos="zoom-in">
                        <div class="main_product">
                            <div class="product_image">

                                <a href="viewproduct.php?id=<?php echo $row['Product_id'] ?>">
                                    <img src="Admin/images/<?php echo $row['image']; ?>" class="mx-auto d-block" alt="Image"
                                        width="200">
                                </a>
                            </div>
                            <h6 class="text-center">
                                <?php echo $row['Product_name']; ?>
                            </h6>
                            <p class="product_price text-center text-muted">
                                <?php echo "₹" . $row['Price']; ?>
                            </p>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
            <div class="show_all my-4 d-flex justify-content-center">
                <button class="btn btn-primary"><a href="watch_main.php">Show All Watch</a></button>
            </div>
        </div>
    </div>


    <!-- Footer -->
    <?php
    include('partials/footer.php');
    ?>

    <!-- Bootstrap JS File -->
    <!-- <script src="js/bootstrap.bundle.min.js"></script> -->
    <!-- <script src="js/jquery-3.4.1.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>


    <!-- Our ASO link -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({
            offset: 230,
            duration: 1000,
            once: true,
            easing: 'ease-out'
        });
    </script>
</body>

</html>