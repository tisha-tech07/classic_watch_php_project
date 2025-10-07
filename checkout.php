<?php
session_start();
include("partials/conn.php");

?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Classic Watch</title>

	<!-- AOS -->
	<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
	<!-- Stylesheet -->
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/responsive.css">

	    <!-- Favicon -->
		<link rel="shortcut icon" href="image/favicon.png" type="image/x-icon">
	<!-- Bootstarp File -->
	<link rel="stylesheet" href="css/bootstrap.min.css">

	<!-- Bootstrap Icon -->
	<link rel="stylesheet" href="css/bootstrap-icons.min.css">

	<!-- Fontawesome -->
	<link rel="stylesheet" href="css/all.min.css">

	<link rel="stylesheet" href="css/fake_loader.css">
    <script src="js/jquery-3.4.1.min.js"></script>
    <script src="js/fake_loader.js"></script>

	<style>
		.form-control {
			height: 50px;
			font-size: 18px;
		}
	</style>

</head>

<body>
<?php 
        include('fake_loader.php');
    ?>
	<?php
	include("partials/navbar.php");
	?>
	<section class="bill_font my-5" data-aos="zoom-in">
		<form method="POST">
			<div class="container">
				<div class="row justify-content-center">


					<div class="col-xl-7">
						<form action="#" class="billing-form">
							<h3 class="mb-4 billing-heading">Billing Details</h3>
							<div class="row align-items-end">
								<div class="col-md-12 bill_input">

									<div class="form-group">
										<label for="firstname" class="label_title"> Name</label>
										<input type="text" class="form-control" placeholder="Enter your name"
											name="name" required="required" pattern="[a-z A-Z]{1,50}" title="Please enter only character.">
									</div>
								</div>

								<div class="w-100"></div>
								<div class="col-md-12 bill_input">
									<div class="form-group">
										<label for="streetaddress" class="label_title">Street Address</label>
										<input type="text" name="address" class="form-control"
											placeholder="House number and street name" required="required">
									</div>
								</div>
								<div class="w-100"></div>
								<div class="col-md-12 bill_input">
									<div class="form-group">
										<label for="streetaddress" class="label_title">City</label>
										<input type="text" name="city" class="form-control"
											placeholder="Enter your city" required="required" pattern="[a-zA-Z]{1,20}" title="Please enter only character.">
									</div>
								</div>

								<div class="col-md-12 bill_input">
									<div class="form-group">
										<label for="postcodezip" class="label_title">Pincode</label>
										<input type="text" name="pincode" class="form-control"
											placeholder="Enter your pin code" maxlength="6" pattern="[0-9]{6}" title="Please enter only digit." required="required">
									</div>
								</div>
								<div class="w-100"></div>
								<div class="col-md-6">
									<div class="form-group">
										<label for="phone" class="label_title">Phone</label>
										<input type="text" name="phone" class="form-control"
											placeholder="Enter your phone number" maxlength="10" pattern="[0-9]{10}" title="Please enter only digit." required="required">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label for="emailaddress" class="label_title">Email Address</label>
										<input type="email" name="email" class="form-control"
											placeholder="Enter your email" required="required">
									</div>
								</div>
								<div class="w-100"></div>
								<div class="col-md-12">
									<div class="form-group mt-4">

									</div>
								</div>
							</div>
						</form><!-- END -->
					</div>
					<div class="col-xl-5">
						<div class="row mt-5 pt-3">

							<div class="col-md-12 d-flex mb-4">

								<div class="cart-detail cart-total p-3 p-md-4">

									<?php
									$detid = $_GET['id'];

									$query = "select * from cart1 where uid=$detid";
									$result = mysqli_query($con, $query);
									while ($data = mysqli_fetch_array($result)) {

										?>
										<h3 class="billing-heading mb-4">Product Total</h3>
										<p class="d-flex">

											<span>Product Price:&nbsp;</span>
											<span class="fw-bold">
												<?php echo $data['price']; ?>
											</span>

										</p>
										<p class="d-flex">

											<span>Product Qunatity:&nbsp;</span>
											<span  class="fw-bold">
												<?php echo $data['qty']; ?>
											</span>

										</p>
										<hr>
										<p class="d-flex total-price">
											<span>Total</span>&nbsp;:
											<span class="mx-2"><input type="text" class="total" name="total" value="<?php echo $data['total']; ?>"
													required="required" readonly></span>


										</p>
									<?php } ?>

								</div>

							</div>
							<div class="col-md-12 ">
								<div class="cart-detail p-3 p-md-4">
									<h3 class="billing-heading mb-4">Payment Method</h3>

									<div class="form-group">
										<div class="col-md-12">
											<div class="radio">
												<label><input type="radio" class="payment_type" name="payment"
														value="Cash on Delivery" required>Cash on
													Delivery</label>
											</div>
										</div>
										<div class="col-md-12">
											<div class="radio">
												<label><input type="radio" class="payment_type" name="payment"
														value="Debit Card" required>Debit Card</label>
											</div>
										</div>
										<div class="col-md-12">
											<div class="radio">
												<label><input type="radio" class="payment_type" name="payment"
														value="Credit Card" required>Credit Card</label>
											</div>
										</div>
									</div>
									<input type="submit" name="placeorder" class="order_btn mt-2" value="Place Order">
								</div>
							</div>
						</div>
					</div>
				</div>

			</div>
		</form>
	</section>
	<?php
	include("partials/footer.php");
	?>

	<!-- Js file -->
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

<?php
if (isset($_POST['placeorder'])) {
	$detid = $_GET['id'];
	$uid = $_SESSION['user_id'];

	$query = "select * from cart1 where uid=$detid";
	$result = mysqli_query($con, $query);
	$data = mysqli_fetch_array($result);

	$name = $_POST['name'];
	$city = $_POST['city'];
	$add = $_POST['address'];
	$pin = $_POST['pincode'];
	$mn = $_POST['phone'];
	$email = $_POST['email'];
	$tot = $_POST['total'];
	$pay = $_POST['payment'];
	$qty= $data['qty'];
	$product= $data['p_name'];
	$img= $data['p_img'];
	$status = "Pending";
	$query = "INSERT INTO ordersummary(u_id, Name , City , Address , Pincode,PhoneNumber,Email,
Total ,Payment_method,qty,product,image,status) VALUES 
                            ('$detid','$name','$city','$add','$pin','$mn','$email','$tot','$pay','$qty','$product','$img','$status')";
	if (mysqli_query($con, $query)) {

	
		if (isset($_POST['payment'])) {

			switch ($_POST['payment']) {
				case 'Cash on Delivery':
					$_SESSION['status'] = "Order Placed Successfully!";
					$_SESSION['status_code'] = "success";

					echo "<script>
    			     window.location.assign('myorder.php')</script>";
		
					break;
				case 'Debit Card':
					echo "<script>window.location.assign('debitcard.php')</script>";
					break;
				case 'Credit Card':
					echo "<script>window.location.assign('creditcard.php')</script>";
					break;
				default:
					# code...
					break;
			}
		}
		$query_delete = "DELETE FROM  cart1 where uid=$uid";
		$result = mysqli_query($con, $query_delete);
	} else {
		header("Location: checkout.php");
	}
}

?>