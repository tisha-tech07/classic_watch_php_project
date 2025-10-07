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
    <?php include('head.php'); ?>
    <style>
        #header_menu {
            padding-left: 0px;
        }

        .content {
            height: 70px;
            width: 230px
        }
        .font{
            font-family: var();
        }
        .delete_icon{
            color: red; 
            margin-left: 5px;
        }
    </style>
            <!-- Favicon -->
            <link rel="shortcut icon" href="../image/favicon.png" type="image/x-icon">
</head>

<body>
    <div class="container-fluid font">
        <div class="row">
            <div class="col-md-3" id="header_menu">
                <?php include('header.php'); ?>
            </div>
            <div class="col-md-9 my-5">
                <h1>Product</h1>
                <div class="container my-5">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary mb-4" data-toggle="modal" data-target="#exampleModal">
                        Add Product
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Add Product</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form action="p_add.php" method="POST" enctype="multipart/form-data">
                                    <div class="form-group mb-3">
                                        <label for="fileToUpload">Image</label>
                                        <input type="file" class="form-control-file" name="fileToUpload"
                                            id="fileToUpload" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="cname">Category Name</label>
                                        <!-- <input type="text" class="form-control" name="cname" id="cname"
                                            placeholder="Enter Category Name" required> -->
                                            <?php
                                            $sql = "SELECT * FROM `categories_types`";
                                            $result = mysqli_query($conn, $sql);
                                            ?>
                                            <select class="form-control" name="cname" id="cname">
                                                <option value="">Select Category</option>
                                                <?php
                                                while ($row = mysqli_fetch_array($result)) {
                                                    $cr[$row['Category_id']] = $row['Category_Name'];
                                                    ?>
                                                    <option value="<?php echo $row['Category_Name'] ?>">
                                                        <?php echo $row['Category_Name'] ?>
                                                    </option>
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="pname">Product Name</label>
                                        <input type="text" class="form-control" name="pname" id="pname"
                                            placeholder="Enter Product Name" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="bprice">Watch Price</label>
                                        <input type="number" class="form-control" name="pprice" id="pprice"
                                            placeholder="Enter Price" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="bprice">Watch Quantity</label>
                                        <input type="text" class="form-control" name="wqty" id="wqty"
                                            placeholder="Enter Quantity" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="bprice">Description</label>
                                        <input type="text" class="form-control" name="des" id="des"
                                            placeholder="Description" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="bprice">Company Name</label>
                                        <input type="text" class="form-control" name="cmpname" id="cmpname"
                                            placeholder="Enter Company Name" required>
                                    </div>
                                    
                                    <div class="modal-footer">
                                        <button type="submit" name="upload" class="btn btn-primary">Add</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <?php
                ?>

                <table class="table my-5 text-center" id="myTable">
                    <thead>
                        <th>Id</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Category Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Description</th>
                        <th>Company Name</th>
                        <th>Action</th>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM `product_table`";
                        $result = mysqli_query($conn, $sql);
                        if ($result) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>
                                    <td>" . $row['Product_id'] . "</td>
                                    <td> <img src='images/" . $row['image'] . "' height='60'></td>
                                    <td>" . $row['Product_name'] . "</td>
                                    <td>" . $row['c_name'] . "</td>
                                    <td>" . $row['Price'] . "</td>
                                    <td>" . $row['Quantity'] . "</td>
                                    <td>" . $row['Description'] . "</td>
                                    <td>" . $row['Company_name'] . "</td>
                                    <td><a href='p_update.php?id=" . $row['Product_id'] . "'><button class='btn btn-outline-primary'><i class='bi bi-pencil-square'></i></button>
                                    <a href='p_delete.php?id=" . $row['Product_id'] . "' onclick='return checkdelete()'><button class='btn btn-outline-danger'><i class='bi bi-trash'></i></button></td>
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
        return confirm("Are you sure you want to Delete this Product!")
    }
</script>

