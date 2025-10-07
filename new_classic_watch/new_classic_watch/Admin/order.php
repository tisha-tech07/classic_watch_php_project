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
                    
                        <h1>User's Order Details</h1><br><br>
                        <tr>
                            <th>Order Id</th>
                            <th>Name</th>
                            <th>Address</th>
                            <th>Mobile No</th>
                            <th>Payment Type</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Item Details</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        
                            $sql="SELECT * FROM `ordersummary`";
                            $result=mysqli_query($conn,$sql);
                            if($result){
                                while($row=mysqli_fetch_assoc($result)){
                                    echo"<tr>
                                        <td>".$row['Order_id']."</td>
                                        <td>".$row['Name']."</th>
                                        <td>".$row['Address']."</td>
                                        <td>".$row['PhoneNumber']."</td>
                                        <td>".$row['Payment_method']."</td>
                                        <td>".$row['Total']."</td>
                                        <td>".$row['status']."</td>
                                        <td><a href='order_detail.php?Order_id=".$row['Order_id']."'><button class='btn btn-outline-primary'><i class='fa-regular fa-eye'></i></button></a></td>
                                        <td><a href='status.php?Order_id=".$row['Order_id']."&status=".$row['status']."'><button class='btn btn-outline-secondary'>Status</button></a></td>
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
