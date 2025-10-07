<?php
    session_start();
    if(!isset($_SESSION["Admin_Login_id"]))
    {
      echo "<script>window.location='loginform.php';</script>";
    }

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
            <!-- Favicon -->
            <link rel="shortcut icon" href="../image/favicon.png" type="image/x-icon">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3" id="header_menu">
                <?php include('header.php');?>
            </div>
            <div class="col-md-9 ">
                <!-- <h1>About Us Page Contents</h1> -->
                <div class="container my-5">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal2">
                        Add FAQ's
                    </button>

                    <!-- Content Modal Start -->

                    <!-- FAQ's Model Start -->
                    <div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Add FAQ's</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="faq_add.php" class="form mx-auto" method="post">
                                        <div class="form-group">
                                            <label for="question">FAQ : </label>
                                            <input class="form-control" type="text" name="question" id="question">
                                        </div>
                                        <div class="form-group">
                                            <label for="answer">Answer : </label><br>
                                            <textarea name="answer" id="answer" cols="60" row="10"></textarea>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" name="upload_faq" class="btn btn-primary">Add</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- FAQ's Model End -->
                </div>

                <h1 class="mb-4">FAQ Section</h1>

                <table class="table my-5 text-center" id="myTable">
                <thead>
                    <th>Id</th>
                    <th>Question</th>
                    <th>Answer</th>
                    <th>Actions</th>
                </thead>
                <tbody>
                <?php
                    //print_r($cr);
                    $sql="SELECT * FROM `FAQ`";
                    $result=mysqli_query($conn,$sql);
                    if($result){
                        while($row=mysqli_fetch_assoc($result)){
                            echo "<tr>
                                    <td>".$row['id']."</td>
                                    <td>".$row['question']."</td>
                                    <td>".$row['answer']."</td>
                                    <td><a href='faq_update.php?id=".$row['id']."'><button type='button' class='btn btn-outline-primary'><i class='bi bi-pencil-square'></i></button>
                                    <a href='faq_delete.php?id=".$row['id']."'><button type='button' class='btn btn-outline-danger' onclick='return checkdelete()'><i class='bi bi-trash'></i></button></td>
                                </tr>";
                        }
                    }
                ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>

    <?php
        include("sweetalert.php");
    ?>
</body>
</html>

<script>
    function checkdelete() {
        return confirm("Are you sure you want to Delete this Category!")
    }
</script>
