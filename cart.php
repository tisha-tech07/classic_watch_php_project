<?php
session_start();
include "partials/conn.php";
if(!isset($_SESSION["user_id"]))
{
    echo "<script>window.location='user_login.php';</script>";
}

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
        .delete_icon{
            color: red;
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
    <div class="site-section my-5">
        <div class="container">
            <?php
                $id = $_SESSION['user_id'];
                $sql = "SELECT * FROM cart1 where uid=".$id;
                $result = mysqli_query($con,$sql);
                $count = mysqli_num_rows($result);

                if($count == 0){
                    echo "<h1 class='text-center'>Empty Cart</h1>";
                    ?>
                    <div class="container">
                        <div class="shop d-flex justify-content-center my-4">
                        <a href="watch_main.php"><button class="btn btn-outline-primary">Shop Now</button></a>
                        </div>
                    </div>
                    <?php
                }else{
            ?>
            <div class="row mb-5">
                <form class="col-md-12" method="post">
                    <div class="site-blocks-table">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th class="product-thumbnail">Image</th>
                                    <th class="product-name">Product</th>
                                    <th class="product-price">Price</th>
                                    <th class="product-quantity">Quantity</th>
                                    <th class="product-total">Total</th>
                                    <th class="product-remove">Remove</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
									// $s = "SELECT * FROM cart AS a LEFT JOIN product_table AS b ON a.pid=b.Product_id WHERE a.uid=" . $_SESSION['user_id'];
                                    $id = $_SESSION['user_id'];
                                    $s = "SELECT * FROM cart1 WHERE uid = $id";
									$result = mysqli_query($con, $s);
									// $r = mysqli_num_rows($result);

									while ($data = mysqli_fetch_array($result)) {
									$d = $data['cid'];
                                ?>
                                    <tr>
                                        <td class="product-thumbnail">
                                            <img src="Admin/images/<?php echo $data['p_img']; ?>" class="mx-auto d-block" alt="Image" height="100">
                                        </td>
                                        <td class="product-name">
                                            <h2 class="h5 text-black">
                                                <?php echo $data['p_name']; ?>
                                            </h2>
                                        </td>
                                        <td>
                                            <?php echo $data['price']; ?>
                                        </td>
                                        <td>
                                            <?php echo $data['qty']; ?>
                                        </td>
                                        <td>
                                            <?php
                                             $total += $data['total'];
                                            echo $data['total'];
                                            ?>
                                        </td>
                                        <td>
                                            <a href='cart_delete.php?id=<?php echo $data['cid'];?>'onclick="return checkdelete()"
                                                class="btn height-auto btn-sm"><i class='bi bi-trash fs-5 delete_icon'></i></a>
                                        </td>
                                    </tr>
                            </tbody>
                            <?php
                                }
                            ?>

                        </table>
                    </div>
                </form>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="row mb-5">
                        <div class="col-md-6">
                            <a href="watch_main.php" style="text-decoration: none;"><button
                                    class="btn btn-outline-primary btn-md btn-block">Continue
                                    Shopping</button></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 pl-5">
                    <div class="row justify-content-end">
                        <div class="col-md-7">
                            <div class="row">
                                <div class="col-md-12 text-right border-bottom mb-5">
                                    <h3 class="text-black h4 text-uppercase">Cart Totals</h3>
                                </div>
                            </div>
                            <div class="row mb-5">
                                <div class="col-md-6">
                                    <span class="text-black">Total</span>
                                </div>
                                <div class="col-md-6 text-right">
                                    <strong class="text-black">
                                        <?php
                                            echo $total;
                                        ?>
                                    </strong>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <a href='checkout.php?id=<?php echo $id?>'>
                                        <button class="btn btn-primary btn-lg btn-block">Proceed To Checkout</button>
                                    </a>
                                </div>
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


        <!-- Js file -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="js/jquery-3.4.1.min.js"></script>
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
<script>
    function checkdelete() {
        return confirm("Are you sure you want to Remove this Product!")
    }
</script>