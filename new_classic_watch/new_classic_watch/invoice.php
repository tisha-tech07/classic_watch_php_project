<?php
session_start();
error_reporting(0);
// include_once('includes/dbconnection.php');
include("partials/conn.php");

if (strlen($_SESSION['user_id'] == 0)) {
  header('location:logout.php');
} else {



  ?>
  <script language="javascript" type="text/javascript">
    function f2() {
      window.close();
    }
    function f3() {
      window.print();
    }
  </script>
  <!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
  <html xmlns="http://www.w3.org/1999/xhtml">

  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <title>Classic Watch</title>
  </head>

  <body>

    <table border="1" cellpadding="10"
      style="border-collapse: collapse; border-spacing:0; width: 100%; text-align: center;">

      <tr>
        <th colspan="12">Invoice</th>
      </tr>
      <tr>
        <th>#</th>
        <th>Order Id</th>
        <th>Image</th>
        <th>Name</th>
        <th>Address</th>
        <th>City</th>
        <th>Pincode</th>
        <th>Mobile Number</th>
        <th>Email</th>
        <th>Quantity</th>
        <th>Total Price</th>
        <th>Payment Method</th>
      </tr>

      <tbody>
        <?php
        $id = $_GET['Order_id'];
        $query = "select * from ordersummary where Order_id='$id'";
        $result = mysqli_query($con, $query);
        // $row=mysqli_num_rows($result);
        $cnt = 1;
        if ($result) {
          while ($row = mysqli_fetch_array($result)) {
            echo "<tr>
                    <td>" . $row['Name'] . "</th>
                    <td>" . $row['Address'] . "</td>
                    <td>" . $row['City'] . "</td>
                    <td>" . $row['Pincode'] . "</td>
                    <td>" . $row['PhoneNumber'] . "</td>
                    <td>" . $row['Email'] . "</td>
                    <td>" . $row['qty'] . "</td>
                    <td>" . $row['Total'] . "</td>
                    <td>" . $row['Payment_method'] . "</td>
                  </tr>";
          }
        }
        ?>
      </tbody>
    </table>

  </body>

  </html>

<?php } ?>