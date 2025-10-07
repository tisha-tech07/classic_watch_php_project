<?php
    session_start();
   include('partials/conn.php');

    $id=$_GET['id'];

    $sql="DELETE FROM `cart1` WHERE cid='$id'";
    $result=mysqli_query($con,$sql);
    if($result){
        $_SESSION['status'] = "Product Removed Successfully!";
        $_SESSION['status_code'] = "success";
        ?>
            <script>
                // alert("Product Deleted Successfully...");
                window.location.href="cart.php";
            </script>
        <?php
    }
?>