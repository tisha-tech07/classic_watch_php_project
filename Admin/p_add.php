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
        $name=$_POST['pname'];
        $cname = $_POST['cname'];
        $price = $_POST['pprice'];
        $qty = $_POST['wqty'];
        $des = $_POST['des'];
        $cmpname = $_POST['cmpname'];

        $target_dir = "images/";
        $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
        move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file);

        $image=basename($_FILES["fileToUpload"]["name"]);

        // $sql="INSERT INTO `categories_types`(`Category_Name`,`image`) VALUES('$name','$image')";

        $sql = "INSERT INTO `product_table`(`Product_name`,`c_name`,`image`, `Price`, `Quantity`, `Description`, `Company_name`) VALUES ('$name','$cname','$image','$price','$qty','$des','$cmpname')";
        $result = mysqli_query($conn,$sql);
        if($result){
            $_SESSION['status']="Product Added Successfully";
            $_SESSION['status_code']="success";
            ?>
                <script>
                    // alert("Product Added Successfully...");
                    window.location.href="product.php";
                </script>
            <?php
        }
    }
?>