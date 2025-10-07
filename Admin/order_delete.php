<?php 
    session_start();
    $servername="localhost";
    $username="root";
    $password="";
    $dbname="new_classic_watch";
    
    $conn=mysqli_connect($servername,$username,$password);
    
    if(!$conn){
        die("Connection failed : ".mysqli_connect_error());
    }
    $db=mysqli_select_db($conn,$dbname);
    
    if(!$conn){
        die("Database failed : ".mysqli_connect_error());
    }
    $id=$_GET['Order_id'];
    $query="DELETE FROM `ordersummary` WHERE Order_id='$id'";
    $data=mysqli_query($conn,$query);
    if($data){
        $_SESSION['status']="Order Deleted Successfully";
        $_SESSION['status_code']="success";
        ?>
        <script>
            // alert("Order Deleted Successfully");
            window.location.href="order.php";
        </script>
        <?php
    }
?>
