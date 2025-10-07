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
        .delete_icon{
            color: red;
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
                        <h1>User Details</h1><br><br>
                        <tr>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Mobile No.</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>DOB</th>
                            <th>Address</th>
                            <th>City</th>
                            <th>ZIP</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            // include "connection.php";
                            $sql="SELECT * FROM `user_master`";
                            $result=mysqli_query($conn,$sql);
                            if($result){
                                while($row=mysqli_fetch_assoc($result)){
                                    echo"<tr>
                                        <td>".$row['User_Id']."</th>
                                        <td>".$row['Name']."</th>
                                        <td>".$row['Mobile_Number']."</td>
                                        <td>".$row['Email_Id']."</td>
                                        <td>".$row['Password']."</td>
                                        <td>".$row['Birthdate']."</td>
                                        <td>".$row['Address']."</td>
                                        <td>".$row['City']."</td>
                                        <td>".$row['Pincode']."</td>
                                        <td><a href='user_delete.php?id=".$row['User_Id']."' onclick='return checkdelete()'><button class='btn btn-outline-danger'><i class='bi bi-trash'></i></button></td>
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