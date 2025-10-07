<?php
    session_start();
   include('partials/conn.php');

    $id=$_GET['id'];

    $sql="DELETE FROM `ordersummary` WHERE Order_id='$id'";
    $result=mysqli_query($con,$sql);
    if($result){
        $_SESSION['status'] = "Order Cancel Successfully!";
        $_SESSION['status_code'] = "success";
        ?>
            <script>
                // alert("Product Deleted Successfully...");
                window.location.href="myorder.php";
            </script>
        <?php
    }
?>