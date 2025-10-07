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

    $sql="SELECT * FROM `categories_types` WHERE Category_id='$id'";
    $result=mysqli_query($conn,$sql);
    $row=mysqli_fetch_array($result);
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
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3" id="header_menu">
                <?php include('header.php');?>
            </div>
            <div class="col-md-9 my-5">
                <h1>Category Update</h1>

                <div class="my-5">
                    <div class="col-md-4">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="cname">Category Name</label>
                                <input type="text" value="<?php echo $row['Category_Name'];?>" class="form-control" name="cname" id="cname" placeholder="Enter category Name">
                            </div>
                            <div class="form-group">
                                <label for="fileToUpload">Image</label>
                                <input type="file" class="form-control-file"  name="fileToUpload" id="fileToUpload"><br>
                                <img src="category_images/<?php echo $row['image']; ?>" width="60">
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
   if(isset($_POST['upload'])){

        $name=$_POST['cname'];

        $target_dir = "category_images/";
        $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
        move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file);
        
        if($_FILES["fileToUpload"]['error'] != 0){
            $image= $row['image'];
        }
        else{
            $image=basename($_FILES["fileToUpload"]["name"]);
        }

        // $sql="UPDATE `teacher` SET name='".$name."', degree='".$degree."',college='".$college."',exp='".$exp."',course='".$course."',image='".$image."',subject='".$subject."' WHERE id=$id";
        $sql="UPDATE `categories_types` SET `Category_Name`='$name',`image`='$image' WHERE Category_id=$id";
        $result=mysqli_query($conn,$sql);

        if($result){
            $_SESSION['status']="Category Updated Successfully";
            $_SESSION['status_code']="success";
            // unset($_SESSION['status'])
            ?>
                <script>
                    // alert("Category Updated Successfully...");
                    window.location.href="category.php";
                </script>
            <?php
        }else{
            $_SESSION['status']="Category Not Updated Successfully";
            $_SESSION['status_code']="warning";
        }
   }
?>