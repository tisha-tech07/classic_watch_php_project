<?php
ob_start();
session_start();
include("partials/conn.php");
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
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">

        <!-- Favicon -->
        <link rel="shortcut icon" href="image/favicon.png" type="image/x-icon">
    <!-- Bootstarp File -->
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <!-- Bootstrap Icon -->
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="css/all.min.css">

    <link rel="stylesheet" href="css/fake_loader.css">
    <script src="js/jquery-3.4.1.min.js"></script>
    <script src="js/fake_loader.js"></script>

    <script type="text/javascript">
        $(document).ready(function () {
            var count = 1;
            $("#inc").click(function () {
                count++;
                $("#counter").attr("value", count);
            });
            $("#dec").click(function () {
                count--;
                if (count < 0) {
                    count = 0;
                }
                $("#counter").attr("value", count);
            });
        });
    </script>
</head>
        <style>
            .bg_name{
                background-color: #002848;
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
            $id = $_GET["id"];
            $sql = "SELECT * FROM `product_table` WHERE Product_id='$id'";
            $result = mysqli_query($con, $sql);
            if ($result) {
                $row = mysqli_fetch_array($result) ?>
                <div class="col-md-5 my-4 view_product mx-auto">
                    <img src="Admin/images/<?php echo $row['image']; ?>" class="mx-auto d-block" alt="Image" height="100">
                </div>
                <div class="col-md-6 my-4">

                    <!-- <h5>Details</h5> -->
                    <div class="row">
                        <div class="col-md-12 my-3">
                            <div class="card">
                                <div class="card-header text-center bg_name text-white">
                                    <i class="bi bi-watch watch fs-5"></i></i>&emsp;Watch Name
                                </div>
                                <li class="list-group-item text-center py-3">
                                    <h5>
                                        <?php echo $row['Product_name']; ?>
                                    </h5>
                                </li>
                            </div>
                        </div>
                        <div class="col-md-12 my-3">
                            <div class="card">
                                <div class="card-header text-center bg-primary text-white">
                                    <i class="bi bi-info-circle fs-5"></i>&emsp;Watch Description
                                </div>
                                <li class="list-group-item text-center py-3">
                                    <h5>
                                        <?php echo $row['Description']; ?>
                                    </h5>
                                </li>
                            </div>
                        </div>

                        <div class="col-md-6 my-3">
                            <div class="card">
                                <div class="card-header text-center bg-info text-white">
                                    <i class="fa-solid fa-sack-dollar"></i>&emsp;Price
                                </div>
                                <li class="list-group-item text-center py-3">
                                    <h5>
                                        <?php echo $row['Price']; ?>
                                    </h5>
                                </li>
                            </div>
                        </div>

                        <div class="col-md-6 my-3">
                            <div class="card">
                                <div class="card-header text-center bg-secondary text-white">
                                    <i class="fa-solid fa-at"></i>&emsp;Company Name
                                </div>
                                <li class="list-group-item text-center py-3">
                                    <h5>
                                        <?php echo $row['Company_name']; ?>
                                    </h5>
                                </li>
                            </div>
                        </div>

                        <div class="col-md-12 my-3">
                            <div class="card">
                                <div class="card-header text-center text-white">
                                    <form action="" method="POST" name="f1">
                                        <div class="row">

                                            <div class="col-md-4 my-2">

                                                <!-- <form action="cart.php" method="post"> -->
                                                <div class="input-group">
                                                    <button class="btn btn-outline-primary" id="dec"
                                                        type="button">&minus;</button>
                                                    <input type="text" class="form-control text-center" value="1"
                                                        id="counter" name="counter">
                                                    <button class="btn btn-outline-primary" id="inc"
                                                        type="button">&plus;</button>
                                                </div>
                                                <!-- </form> -->
                                            </div>
                                            <div class="col-md-4 my-2">
                                                <a href="#">
                                                    <button class="btn btn-outline-primary" name="cart">
                                                        <i class="fa-regular fa-square-plus"></i> Add to Cart
                                                    </button>
                                                </a>
                                            </div>

                                            <div class="col-md-4 my-2">

                                                <!-- <a href="login.php?b_id=<?php //echo $row['b_id']; ?>&qty=<?php //echo $qty; ?>"> -->
                                                <button type="submit" name="wl" class="btn btn-outline-primary">
                                                    <i class="fa-brands fa-opencart"></i> Wishlist
                                                </button>
                                                <!-- </a> -->
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>

    <!-- Footer -->
    <?php
    include('partials/footer.php');
    ?>
    <?php
    include("sweetalert.php");
    ?>

    <!-- Bootstrap JS File -->
    <!-- <script src="js/jquery-3.4.1.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Our ASO link -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({
            offset: 230,
            duration: 1000,
            once: true,
            easing: 'ease-out'
        });


        <?php

        if (isset($_POST['cart'])) {
            if (isset($_SESSION["user_id"])) {
                $p_name = $row['Product_name'];
                $p_price = $row['Price'];
                $p_img = $row['image'];
                $p_qty = $_POST['counter'];
                $uid = $_SESSION['user_id'];
                $total = $p_price * $p_qty;

                $cart_insert = "INSERT INTO `cart1`(`uid`,`p_img`, `p_name`, `qty`, `price`,`total`) VALUES ('$uid','$p_img','$p_name','$p_qty','$p_price','$total')";
                $cart_run = mysqli_query($con, $cart_insert);

                if ($cart_run) {
                    $_SESSION['status'] = "Product Added Successfully";
                    $_SESSION['status_code'] = "success";
                }
            }else{
                header("Location:user_login.php");
            }
        }

        if (isset($_POST['wl'])) {
            if (isset($_SESSION["user_id"])) {

            $u_id = $_SESSION['user_id'];
            $p_name = $row['Product_name'];
            $price = $row['Price'];
            $qty = $_POST['counter'];
            $img = $row['image'];
            $total = $price * $qty;

            $sql = "INSERT INTO `wishlist`(`u_id`, `p_name`, `price`, `qty`, `total`, `img`) VALUES ('$u_id','$p_name','$price','$qty','$total','$img')";
            $result = mysqli_query($con, $sql);

            if ($result) {
                $_SESSION['status'] = "Product Wishlist Successfully";
                $_SESSION['status_code'] = "success";
            }
        }else{
            header("Location:user_login.php");
        }
    }
        ?>
        <?php
        include("sweetalert.php");
        ?>
</body >
</html >