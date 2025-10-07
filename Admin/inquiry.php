<?php
    session_start();
    if(!isset($_SESSION["Admin_Login_id"]))
    {
        echo "<script>window.location='loginform.php';</script>";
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
            <div class="col-md-9 my-5">
                <table class="table my-5 text-center" id="myTable">
                    <thead>
                        <h1>Inquiry Details</h1><br><br>
                        <tr>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            // include "connection.php";
                            $sql="SELECT * FROM `contact_table`";
                            $result=mysqli_query($conn,$sql);
                            if($result){
                                while($row=mysqli_fetch_assoc($result)){
                                    echo"<tr>
                                        <td>".$row['contact_id']."</th>
                                        <td>".$row['Name']."</th>
                                        <td>".$row['Email']."</td>
                                        <td>".$row['Subject']."</td>
                                        <td>".$row['Message']."</td>
                                        <td><a href='inquiry_delete.php?id=".$row['contact_id']."' onclick='return checkdelete()'><button class='btn btn-outline-danger contact_delete'><i class='bi bi-trash'></i></button></a></td>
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
        return confirm("Are you sure you want to Delete this Data!")
    }
</script>
