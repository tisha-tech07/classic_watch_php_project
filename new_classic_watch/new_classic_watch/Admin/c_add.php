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
    if(isset($_POST['upload'])){
        $name=$_POST['cname'];

        $target_dir = "category_images/";
        $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
        move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file);

        $image=basename($_FILES["fileToUpload"]["name"]);

        $sql="INSERT INTO `categories_types`(`Category_Name`,`image`) VALUES('$name','$image')";

        $result=mysqli_query($conn,$sql);

        if($result){
            $_SESSION['status']="Category Added Successfully";
            $_SESSION['status_code']="success";
            // unset($_SESSION['status']);
            ?>
                <script>
                    // alert("Category Added Successfully...");
                    window.location.href="category.php";
                </script>
            <?php
        }else{
            $_SESSION['status']="Category Not Added!";
            $_SESSION['status_code']="error";
            // unset($_SESSION['status']); 
        }
    }
?>