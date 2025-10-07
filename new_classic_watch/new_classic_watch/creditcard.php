
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
</head>

    <style>
        .form-group{
            margin-bottom: 10px;
        }
        .form-control{
            height: 40px;
        }
        .debit{
        /* border: 1px solid black; */
        box-shadow: 0px 0px 3px black;
        border-radius: 10px;
    }
    label{
        font-weight: 500;
    }
    </style>

<body>

    <!-- Navbar -->
    <?php
    include('partials/navbar.php');
    ?>


<section class="my-5 debit-card">
    <div class="container pb-4">
        <div class="row no-gutters align-items-center justify-content-center">
            <div class="col-md-9 text-center">
                <h2>CREDIT CARD</h2>
            </div>
        </div>
    </div>

        <form method="post">
            <div class="container">
                <div class="row justify-content-center">

                    <div class="col-xl-6 debit p-5">
                        <form action="#" class="billing-form">
                            <h3 class="mb-4 billing-heading">CreditCard Details</h3>

                            <div class="row align-items-end">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="firstname">Card Number</label>
                                        <input type="text" class="form-control" placeholder="xxxx xxxx xxxx xxxx"
                                            name="cnum" required="required" pattern="[0-9]{16}" maxlength="16" title="Please enter only digit.">
                                    </div>
                                </div>
                                
                                <div class="w-100"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>CVV</label>
                                        <input type="password" name="cvv" class="form-control" placeholder="xxx"
                                            required="required" pattern="[0-9]{3}" maxlength="3" title="Please enter only digit.">
                                    </div>
                                </div>
                                <div class="w-100"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Expiry Date</label>
                                        <input type="month" name="expdate" class="form-control"
                                            placeholder="Expiry Date" required="required">
                                    </div>
                                </div>
                                <div class="w-100"></div>
                                
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Card On Name</label>
                                        <input type="text" name="cname" class="form-control" placeholder="Card On Name"
                                            required="required" pattern="[a-zA-Z]{1,20}" title="Please enter only character.">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <img src="image/card.jpg" height="40px" width="180px">
                                    </div>
                                </div>

                                <div class="w-100"></div>
                                <div class="col-md-12">
                                    <div class="form-group mt-4">

                                        <!-- <center> <input type="submit" name="submit" value="Place an Order"></center> -->
                                        <button class="btn btn-success" name="submit">Checkout</button>

                                    </div>
                                </div>

                            </div>
                        </form><!-- END -->
                    </div>
                </div>
            </div>
        </form>
    </section>

    <!-- Footer -->
    <?php
    include('partials/footer.php');
    ?>

    <!-- Bootstrap JS File -->
    <script src="js/jquery-3.4.1.min.js"></script>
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
    if (isset($_POST['submit'])) {
        $cnum = $_POST['cnum'];
        $cvv = $_POST['cvv'];
        $expdate = $_POST['expdate'];
        $cname = $_POST['cname'];
      
        $query = "INSERT INTO `creditcard` ( `cardnumber`, `cvv`, `expdate`, `cname`) VALUES ( '$cnum', '$cvv', '$expdate', '$cname')";
        if (mysqli_query($con, $query)) {
            $_SESSION['status'] = "Order Placed Successfully!";
            $_SESSION['status_code'] = "success";
        //   echo "<script>alert('Payment Suceesfully')
        //              window.location.assign('myorder.php')</script>";
        ?>
        <script>
            window.location = "myorder.php";
        </script>
        <?php
        } else {
          header("Location:debitcard.php");
        }
      }
      ?>
?>