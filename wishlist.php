<?php
    session_start();
    include('partials/conn.php');

    $grand_total = 0;
    $user_id=$_SESSION['user_id'];
    $sql="SELECT * FROM `wishlist` where u_id=$user_id";
    $result=mysqli_query($con,$sql);
    $count = mysqli_num_rows($result);
    // print($count); exit;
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
    <style>
        body{
            background-image: url('images/cr21.jpg');
        }

        .col-md-4 > img{
            border: 1px solid black;
            border-radius: 6px;
            height: 200px;
            width: 150px;
            cursor: pointer;
            object-fit: contain;
        }


    </style>
</head>

<body>
<?php 
        include('fake_loader.php');
    ?>
    <?php 
        include('fake_loader.php');
    ?>

    <!-- navbar start -->

    <!-- Navbar -->
    <?php
        include('partials/navbar.php');
    ?>

    <!-- navbar end -->

    <?php
        //  if(isset($_SESSION['id'])){
    ?>

    <div class="site-section my-5">
        <?php
            if($count == 0){
                ?>
                    <h1 class="text-center">Empty Wishlist <i class='fa-regular fa-face-sad-tear'></i></h1><br>
                    <div class="container d-flex justify-content-center">
                        <a href="watch_main.php"><button class="btn btn-outline-primary">Shop Now</button></a>
                    </div>
                <?php
            }
            else{
        ?>
        <div class="container">
            <div class="row mb-5">
                <form class="col-md-12" method="post">
                    <div class="site-blocks-table">
                        <div class="container">
                            <div class="row">
                                <?php
                                    $user_id=$_SESSION['user_id'];
                                    $sql="SELECT * FROM `wishlist` where u_id=$user_id";
                                    $result=mysqli_query($con,$sql);
                                    while($row = mysqli_fetch_array($result)){
                                ?>
                                    <div class="col-md-4">
                                        <a href="wishlist_delete.php?id=<?php echo $row['w_id']?>">
                                            <span class="d-flex mb-2"><i class="fa-solid fa-circle-xmark"></i></span>
                                        </a>
                                    
                                        <img src="Admin/images/<?php echo $row['img'];?>" ><br>
                                        
                                        <button class="btn btn-outline-primary mt-2" name="add">Add To Cart</button>
                                        
                                    </div>
                                <?php
                                    }
                                ?>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <?php
                }
            ?>
        </div>
    </div>

    

    <!-- Footer start-->

    <?php
     include('partials/footer.php');
    ?>

<?php
    include("sweetalert.php");
    ?>

    <!-- Footer end -->

    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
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
    </script>

</body>

</html>
<?php
        $user_id=$_SESSION['user_id'];
        $sql="SELECT * FROM `wishlist` where u_id=$user_id";
        $result=mysqli_query($con,$sql);
        $row = mysqli_fetch_array($result);

        if(isset($_POST['add'])){
            $p_name =  $row['p_name'];
            $p_price = $row['price'];
            $p_img = $row['img'];
            $p_qty = $row['qty'];
            $total = $p_price * $p_qty;

            $cart_insert = "INSERT INTO `cart1`(`uid`, `p_img`, `p_name`,`qty`, `price`,`total`) VALUES ('$user_id','$p_img','$p_name','$p_qty','$p_price','$total')";
            $cart_run = mysqli_query($con,$cart_insert);

            // print_r($cart_insert); exit;

            if($cart_run){
                $_SESSION['status'] = "Product Add to cart Successfully";
                $_SESSION['status_code'] = "success";
                $sql = "DELETE FROM `wishlist` WHERE u_id=$user_id";
                $result = mysqli_query($con,$sql);
                ?>
                    <script>
                        window.location="wishlist.php";
                    </script>
                <?php
            }

        }
    ?>
