<?php
    session_start();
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

    $id=$_GET['id'];

    $sql="DELETE FROM `product_table` WHERE Product_id='$id'";
    $result=mysqli_query($conn,$sql);
    if($result){
        $_SESSION['status']="Product Deleted Successfully";
        $_SESSION['status_code']="success";
        ?>
            <script>
                // alert("Product Deleted Successfully...");
                window.location.href="product.php";
            </script>
        <?php
    }
?>