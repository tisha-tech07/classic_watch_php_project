<?php
    session_start();
    if(!isset($_SESSION["Admin_Login_id"]))
    {
        echo "<script>window.location='loginform.php';</script>";
    }
?>
<?php
    $servername="localhost";
    $username="root";
    $password="";
    $dbname="new_classic_watch";

    $conn=mysqli_connect($servername,$username,$password);
    if(!$conn)
    {
        die("Not Connected" . mysqli_connect_error());
    }

    $db=mysqli_select_db($conn,$dbname);
    if(!$conn)
    {
        die("Not Connected" . mysqli_connect_error());
    }

    $user_sql="SELECT count(*) as `tc`  FROM `user_master`";
    $user_result=mysqli_query($conn,$user_sql);
    $user_row = mysqli_fetch_assoc($user_result);

    $product_sql="SELECT count(*) as `tc`  FROM `product_table`";
    $product_result=mysqli_query($conn,$product_sql);
    $product_row = mysqli_fetch_assoc($product_result);

    $order_sql="SELECT count(*) as `tc`  FROM `ordersummary`";
    $order_result=mysqli_query($conn,$order_sql);
    $order_row = mysqli_fetch_assoc($order_result);

    $category_sql="SELECT count(*) as `tc`  FROM `categories_types`";
    $category_result=mysqli_query($conn,$category_sql);
    $category_row = mysqli_fetch_assoc($category_result);

    $category_sql="SELECT count(*) as `tc`  FROM `categories_types`";
    $category_result=mysqli_query($conn,$category_sql);
    $category_row = mysqli_fetch_assoc($category_result);

    $inquiry_sql="SELECT count(*) as `tc`  FROM `contact_table`";
    $inquiry_result=mysqli_query($conn,$inquiry_sql);
    $inquiry_row = mysqli_fetch_assoc($inquiry_result);

    $faq_sql="SELECT count(*) as `tc`  FROM `FAQ`";
    $faq_result=mysqli_query($conn,$faq_sql);
    $faq_row = mysqli_fetch_assoc($faq_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include('head.php');?>
    <style>
        #header_menu{
            padding-left: 0px;
        }

        .content{
            height: 70px;
            width: 230px
        }
    </style>
            <!-- Favicon -->
            <link rel="shortcut icon" href="../image/favicon.png" type="image/x-icon">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3" id="header_menu">
                <?php include('header.php');?>
            </div>
            <div class="col-md-9 my-5">
                <div class="row">

                    <div class="col-md-3 p-4 m-4 bg-warning text-center">
                        <h3 class="text-white"><b>Category</b></h3>
                        <h2 class="text-white"><b><?php echo $category_row['tc'];?></b></h2>
                    </div>

                    <div class="col-md-3 p-4 m-4 bg-primary text-center">
                        <h3 class="text-white"><b>Product</b></h3>
                        <h2 class="text-white"><b><?php echo $product_row['tc'];?></b></h2>
                    </div>

                    <div class="col-md-3 p-4 m-4 bg-secondary text-center">
                        <h3 class="text-white"><b>Order</b></h3>
                        <h2 class="text-white"><b><?php echo $order_row['tc'];?></b></h2>
                    </div>

                    <div class="col-md-3 p-4 m-4 bg-success text-center">
                        <h3 class="text-white"><b>User</b></h3>
                        <h2 class="text-white"><b><?php echo $user_row['tc'];?></b></h2>
                    </div>

                    <div class="col-md-3 p-4 m-4 bg-danger text-center">
                        <h3 class="text-white"><b>Inquiry</b></h3>
                        <h2 class="text-white"><b><?php echo $inquiry_row['tc'];?></b></h2>
                    </div>

                    <div class="col-md-3 p-4 m-4 bg-primary text-center">
                        <h3 class="text-white"><b>FAQ's</b></h3>
                        <h2 class="text-white"><b><?php echo $faq_row['tc'];?></b></h2>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>
</html>