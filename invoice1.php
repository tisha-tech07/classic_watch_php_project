<?php
session_start();
error_reporting(0);

include("partials/conn.php");

if (strlen($_SESSION['user_id']==0)) {
  header('location:logout.php');
  } else{ 

 

    ?>
<script language="javascript" type="text/javascript">
function f2()
{
window.close();
}
function f3()
{
window.print(); 
}
</script>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Classic Watch</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="image/favicon.png" type="image/x-icon">
</head>
<body>

<div style="margin-left:50px;">

<?php  
// $invid=$_GET['Order_id'];
$id=$_GET['id'];
$query="select * from ordersummary where Order_id='$id'";
$result=mysqli_query($con,$query);
$num=mysqli_num_rows($result);
// print_r($num);exit;
$cnt=1;
?>

<table border="1"  cellpadding="10" style="border-collapse: collapse; border-spacing:0; width: 100%; text-align: center;">
  <tr align="center">
   <th colspan="12" >Invoice</th> 
  </tr>
  <?php  
while ($row=mysqli_fetch_array($result)) {
  ?>
  <tr>
    <th colspan="3">Order Date :</th>
<td colspan="12">  </b> <?php echo $row['order_date'];?></td>
  </tr>
  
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

<tr>
<td><?php echo $cnt;?></td>
<td><?php echo $row['Order_id'];?></td>
<td>
<img class="b-goods-f__img img-scale" src="admin/images/<?php echo $row['image'];?>" alt="<?php echo $row['Image'];?>" width='100' height='100'></td>
<td><?php echo $row['Name'];?></td>
<td><?php echo $row['Address'];?></td>
<td><?php echo $row['City'];?></td>
<td><?php echo $row['Pincode'];?></td>
<td><?php echo $row['PhoneNumber'];?></td> 
<td><?php echo $row['Email'];?></td> 
<td><?php echo $row['qty'];?>  </td> 
<td><?php echo $row['Total'];?>  </td> 
<td><?php echo $row['Payment_method'];?>  </td> 
 <?php 

$cnt=$cnt+1; 
   }        
 ?> 
</td>
    
</tr>

</table>
     
     <p >
      <!-- <input name="Submit2" type="submit" class="txtbox4" value="Close" onClick="return f2();" style="cursor: pointer;"  />   <input name="Submit2" type="submit" class="txtbox4" value="Print" onClick="return f3();" style="cursor: pointer;"  /></p> -->
      <p >
      <input name="Submit2" type="submit" class="txtbox4" value="Close" onClick="return f2();" style="cursor: pointer;"  />   <input name="Submit2" type="submit" class="txtbox4" value="Print" onClick="return f3();" style="cursor: pointer;"  /></p>
</div>

</body>
</html>

  <?php } ?>   