<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "new_classic_watch";

$conn = mysqli_connect($servername, $username, $password);
if (!$conn) {
    die("Not Connected" . mysqli_connect_error());
}

$db = mysqli_select_db($conn, $dbname);
if (!$conn) {
    die("Not Connected" . mysqli_connect_error());
}

$id = $_GET['id'];

$sql = "SELECT * FROM `product_table` WHERE Product_id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php include('head.php'); ?>
    <style>
        #header_menu {
            padding-left: 0px;
        }

        .content {
            height: 70px;
            width: 230px
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3" id="header_menu">
                <?php include('header.php'); ?>
            </div>
            <div class="col-md-9 my-5">
                <h1>Product Update</h1>

                <div class="my-5">
                    <div class="col-md-4">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="form-group my-2">
                                <label for="fileToUpload">Image</label>
                                <input type="file" class="form-control-file" name="fileToUpload" id="fileToUpload"><br>
                                <img src="images/<?php echo $row['image']; ?>" width="60">
                            </div>

                            <div class="form-group my-2">
                                <label for="cname">Product Name</label>
                                <input type="text" value="<?php echo $row['Product_name']; ?>" class="form-control"
                                    name="pname" id="pname" placeholder="Enter category Name" required>
                            </div>
                            <div class="form-group my-2">
                                <label for="cname">Product Price</label>
                                <input type="text" value="<?php echo $row['Price']; ?>" class="form-control"
                                    name="pprice" id="pprice" placeholder="Enter Product Price" required>
                            </div>
                            <div class="form-group my-2">
                                <label for="cname">Product Quantity</label>
                                <input type="text" value="<?php echo $row['Quantity']; ?>" class="form-control"
                                    name="pqty" id="pqty" placeholder="Enter Product Quantity" required>
                            </div>
                            <div class="form-group my-2">
                                <label for="cname">Product Description</label>
                                <input type="text" value="<?php echo $row['Description']; ?>" class="form-control"
                                    name="des" id="des" placeholder="Enter Product Description" required>
                            </div>
                            <div class="form-group my-2">
                                <label for="cname">Company Name</label>
                                <input type="text" value="<?php echo $row['Company_name']; ?>" class="form-control"
                                    name="cmpname" id="cmpname" placeholder="Enter Company Name" required>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" name="upload" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

<?php
if (isset($_POST['upload'])) {

    $name = $_POST['pname'];
    $pprice = $_POST['pprice'];
    $pqty = $_POST['pqty'];
    $des = $_POST['des'];
    $cname = $_POST['cmpname'];

    $target_dir = "images/";
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file);

    if ($_FILES["fileToUpload"]['error'] != 0) {
        $image = $row['image'];
    } else {
        $image = basename($_FILES["fileToUpload"]["name"]);
    }

    // $sql="UPDATE `teacher` SET name='".$name."', degree='".$degree."',college='".$college."',exp='".$exp."',course='".$course."',image='".$image."',subject='".$subject."' WHERE id=$id";
    $sql = "UPDATE `product_table` SET `Product_name`='$name',`image`='$image',`Price`='$pprice',`Quantity`='$pqty',`Description`='$des',`Company_name`='$cname' WHERE Product_id=$id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $_SESSION['status']="Product Updated Successfully";
        $_SESSION['status_code']="success";
        ?>
        <script>
            // alert("Product Updated Successfully...");
            window.location.href = "product.php";
        </script>
        <?php
    }else{
        $_SESSION['status']="Product Not Updated Successfully";
        $_SESSION['status_code']="warning";
    }
}
?>