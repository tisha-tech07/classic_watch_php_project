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

    $sql="SELECT * FROM `FAQ` WHERE id='$id'";
    $result=mysqli_query($conn,$sql);;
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
                <h1>FAQ Update</h1>

                <div class="my-5">
                    <div class="col-md-4">
                        <form action="" class="form mx-auto" method="post">
                            <div class="form-group">
                                <label for="question">FAQ : </label>
                                <input class="form-control" value="<?php echo $row['question'];?>" type="text" name="question" id="question">
                            </div>
                            <div class="form-group">
                                <label for="answer">Answer : </label><br>
                                <textarea name="answer" id="answer" cols="60" row="10"><?php echo $row['answer'];?></textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" name="upload_faq" class="btn btn-primary">Update</button>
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
   if(isset($_POST['upload_faq'])){

        $question=$_POST["question"];
        $answer=$_POST["answer"];


        $sql="UPDATE `FAQ` SET question='".$question."', answer='".$answer."' WHERE id=$id";
        $result=mysqli_query($conn,$sql);

        if($result){
            $_SESSION['status']="FAQ Updated Successfully";
            $_SESSION['status_code']="success";
            ?>
                <script>
                    window.location.href="faq.php";
                </script>
            <?php
        }
   }
?>