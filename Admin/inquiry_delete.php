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
    
    if(!$conn){
        die("Connection failed : ".mysqli_connect_error());
    }
    $db=mysqli_select_db($conn,$dbname);
    
    if(!$conn){
        die("Database failed : ".mysqli_connect_error());
    }
    $id=$_GET['id'];
    $query="DELETE FROM `contact_table` WHERE contact_id='$id'";
    $data=mysqli_query($conn,$query);
    if($data){
        $_SESSION['status']="Record Deleted Successfully";
        $_SESSION['status_code']="success";
        ?>
        <script>
            // alert("Data Deleted Successfully");
            window.location.href="inquiry.php";
        </script>
        <?php
    }
?>