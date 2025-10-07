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
        .delete_icon{
            color: red; 
            margin-left: 5px;
        }
    </style>
        <!-- Favicon -->
        <link rel="shortcut icon" href="../image/favicon.png" type="image/x-icon">
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3" id="header_menu">
                <?php include('header.php'); ?>
            </div>
            <div class="col-md-9 my-5">
                <h1>Categories</h1>
                <div class="container my-5">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary" data-toggle="modal"
                        data-target="#exampleModal">
                        Add Category
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Add Category</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="c_add.php" method="POST" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label for="cname">Category Name</label>
                                            <input type="text" class="form-control" name="cname" id="cname"
                                                placeholder="Enter Category Name">
                                        </div><br>
                                        <div class="form-group">
                                            <label for="fileToUpload">Image</label><br>
                                            <input type="file" class="form-control-file" name="fileToUpload"
                                                id="fileToUpload">
                                        </div>

                                        <div class="modal-footer">
                                            <button type="submit" name="upload" class="btn btn-primary">Add</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <table class="table my-5 text-center" id="myTable">
                    <thead>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM `categories_types`";
                        $result = mysqli_query($conn, $sql);
                        if ($result) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>
                                    <td>" . $row['Category_id'] . "</td>
                                    <td>" . $row['Category_Name'] . "</td>
                                    <td> <img src='category_images/" . $row['image'] . "' height='60'></td>
                                    <td><a href='c_update.php?id=" . $row['Category_id'] . "'><button class='btn btn-outline-primary'><i class='bi bi-pencil-square'></i></button>
                                    <a href='c_delete.php?id=" . $row['Category_id'] . "' onclick='return checkdelete()'><button class='btn btn-outline-danger'><i class='bi bi-trash'></i></button></td>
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