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
  <style>
    .p_font{
      font-weight: 600;
    }
  </style>

  <body>

  <?php 
        include('fake_loader.php');
    ?>
  <!-- Navbar -->
  <?php
    include('partials/navbar.php');
    ?>
    <h1 class="text-center mt-3">All Items</h1>
    <table class="table mr-2 ml-2 mt-3 text-center">
        <thead class="thead-dark">
            <tr>
                <th>Image</th>
                <th>Item</th>
                <th>Quantity</th>
                <th>Status</th>
                <th>Invoice</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $id = $_GET['id'];
                $sql="SELECT * FROM `ordersummary` where Order_id=$id";
                $result=mysqli_query($con,$sql);
                if($result){
                    while($row=mysqli_fetch_assoc($result)){
                        echo"<tr>
                            <td><img src='Admin/images/".$row['image']."' width='130'></td>
                            <td class='p_font'>".$row['product']."</th>
                            <td class='p_font'>".$row['qty']."</td>
                            <td class='p_font'>".$row['status']."</td>
                            <td><a href='invoice1.php?id=".$row['Order_id']."'>Invoice</a></td>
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
