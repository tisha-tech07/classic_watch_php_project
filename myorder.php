<?php
include("partials/conn.php");

session_start();
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Classic Watch</title>

    <!-- AOS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <!-- Stylesheet -->
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/responsive.css" />
    <link rel="stylesheet" href="css/loader.css">

        <!-- Favicon -->
        <link rel="shortcut icon" href="image/favicon.png" type="image/x-icon">
    <!-- Bootstarp File -->
    <link rel="stylesheet" href="css/bootstrap.min.css" />

    <!-- Bootstrap Icon -->
    <link rel="stylesheet" href="css/bootstrap-icons.min.css" />

    <!-- Fontawesome -->
    <link rel="stylesheet" href="css/all.min.css" />

    <link rel="stylesheet" href="css/fake_loader.css">
    <script src="js/jquery-3.4.1.min.js"></script>
    <script src="js/fake_loader.js"></script>

  </head>

  <body>

  <style>
    .cancel a{
      color: red;
    }
  </style>
  <?php 
        include('fake_loader.php');
    ?>

  <!-- Navbar -->
  <?php
    include('partials/navbar.php');
    ?>
        <h1 class="text-center mt-3">My Orders</h1>
        <table class="table mr-2 ml-2 mt-3 text-center">
            <thead class="thead-dark">
                <tr>
                    <th>Order Id</th>
                    <th>Address</th>
                    <th>Email</th>
                    <th>Total</th>
                    <th>Payment Type</th>
                    <th>Order Date</th>
                    <th>Item</th>
                    <th>Cancel</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $id = $_SESSION['user_id'];
                    $sql="SELECT * FROM `ordersummary` where u_id=$id";
                    $result=mysqli_query($con,$sql);
                    if($result){
                        while($row=mysqli_fetch_assoc($result)){
                            echo"<tr>
                                <td>".$row['Order_id']."</th>
                                <td>".$row['Address']."</td>
                                <td>".$row['Email']."</td>
                                <td>".$row['Total']."</td>
                                <td>".$row['Payment_method']."</td>
                                <td>".date('d-m-Y',strtotime($row['order_date']))."</td>
                                <td><a href='view_item.php?id=".$row['Order_id']."'><button class='btn btn-outline-primary'><i class='fa-solid fa-eye'></i></button></a></td>
                                <td class='cancel'><a href='cancel_order.php?id=".$row['Order_id']."' onclick='return checkdelete()'>Cancel</td>
                            </tr>";
                        }
                    }
                ?>
            </tbody>
        </table>

    <!-- Footer -->
    <?php
      include('partials/footer.php');
    ?>

<?php
    include("sweetalert.php");
    ?>
    <!-- Bootstrap JS File -->
    <!-- <script src="js/jquery-3.4.1.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Our ASO link -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
      AOS.init({
        offset: 230,
        duration: 1000,
        once: true,
        easing: 'ease-out'
      });
    </script>
  </body>
</html>
<script>
    function checkdelete() {
        return confirm("Are you sure you want to Remove this Product!")
    }
</script>