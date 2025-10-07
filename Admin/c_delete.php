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

    $id=$_GET['id'];

    $sql="DELETE FROM `categories_types` WHERE 	Category_id='$id'";
    $result=mysqli_query($conn,$sql);
    if($result){
        $_SESSION['status']="Category Deleted Successfully";
        $_SESSION['status_code']="success";
        ?>
            <script>
                // alert("Category Deleted Successfully...");
                window.location.href="category.php";
            </script>
        <?php
    }
?>