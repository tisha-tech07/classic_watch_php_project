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

            <table class="table mr-2 ml-2 mt-3 text-center">
                <h1>User's Order Details</h1><br><br>
                <thead class="thead-dark">
                    <tr>
                        <th>User Id</th>
                        <th>Item</th>
                        <th>Quantity</th>
                        <th>Order Date</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $id = $_GET['Order_id'];
                        $sql="SELECT * FROM `ordersummary` where Order_id=$id";
                        $result=mysqli_query($conn,$sql);
                        if($result){
                            while($row=mysqli_fetch_assoc($result)){
                                echo"<tr>
                                    <td>".$row['u_id']."</th>
                                    <td>".$row['product']."</th>
                                    <td>".$row['qty']."</td>
                                    <td>".date('d-m-Y',strtotime($row['order_date']))."</td>
                                    <td><img src='images/".$row['image']."' width='90'></td>
                                    <td><a href='order_delete.php?Order_id=".$row['Order_id']."' onclick='return checkdelete()'><button class='btn btn-outline-danger'><i class='bi bi-trash delete_icon'></i></button></a></td>
                                </tr>";
                            }
                        }
                    ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</body>
</html>
<script>
    function checkdelete() {
        return confirm("Are you sure you want to Delete this Order!")
    }
</script>
