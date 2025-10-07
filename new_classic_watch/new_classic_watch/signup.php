<?php

session_start();

include 'partials/conn.php';

if (isset($_POST['signup'])) {

    $nm = $_POST['name'];
    $mn = $_POST['phonenumber'];
    $em = $_POST['email'];
    $psw = $_POST['pass'];

    $bdt = $_POST['birthdate'];
    $add = $_POST['address'];
    $city = $_POST['city'];
    $pin = $_POST['pincode'];
    $scode = $_POST['scode'];

    // Email Exists or Not
    $check_email_verify = "SELECT Email_Id FROM user_master where Email_Id='$em'";
    $selectResult = mysqli_query($con, $check_email_verify);

    if (mysqli_num_rows($selectResult) > 0) {
        // $_SESSION['ststus'] = "Emai id already exists";
        // $_SESSION['status_code']="error";

        ?>
            <script>
                alert("Email id already exists!")
                window.location='signup.php';
            </script>
        <?php
    } else {

        $q2 = "insert into user_master(Name,Mobile_Number,Email_Id,Password,Birthdate,Address ,City,Pincode ,scode)  values('$nm','$mn','$em','$psw','$bdt','$add','$city','$pin','$scode')";
        $result = mysqli_query($con, $q2);
        if ($result) {
            $_SESSION['ststus'] = "Registration Successfull!";
            $_SESSION['status_code']="success";

            $_SESSION['login'] = $_POST['email'];
            $_SESSION['user_id'] = $_POST['User_Id'];
            header("Location: user_login.php?user_id='" . $data['User_id'] . "'");
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Classic Watch</title>

    <!-- AOS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <!-- Stylesheet -->
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/responsive.css" />

        <!-- Favicon -->
        <link rel="shortcut icon" href="image/favicon.png" type="image/x-icon">
    <!-- Bootstarp File -->
    <link rel="stylesheet" href="css/bootstrap.min.css" />

    <!-- Bootstrap Icon -->
    <link rel="stylesheet" href="css/bootstrap-icons.min.css" />

    <!-- Fontawesome -->
    <link rel="stylesheet" href="css/all.min.css" />

    <!-- Main css -->
    <link rel="stylesheet" href="css/style_login.css">

    <link rel="stylesheet" href="css/fake_loader.css">
    <script src="js/jquery-3.4.1.min.js"></script>
    <script src="js/fake_loader.js"></script>
</head>

<style>
    .message {
        margin-left: 22px;
        font-weight: bold;
        font-size: 12px;
    }

    .form-group {
        margin-bottom: 0px;
    }

    .acc {
        color: black;
        /* font-size: 18px; */
    }
</style>

<body>
<?php 
        include('fake_loader.php');
    ?>
    <?php
    include('partials/navbar.php');
    ?>

    <div class="main pt-5">

        <!-- Sign up form -->

        <section class="signup">
            <div class="container form-body">
                <div class="signup-content">

                    <div class="signup-form">
                        <h2 class="form-title">Sign Up</h2>
                        <form method="POST" class="register-form" id="register-form" onsubmit="return validate()">
                            <div class="form-group">
                                <label for="name"><i class="zmdi zmdi-account material-icons-name"></i></label>
                                <input type="text" name="name" id="name" placeholder=" Enter Your Name" pattern="[a-z A-Z]{1,20}" title="Please enter only character">
                                <span id="fname" class="message"></span>
                            </div>
                            <div class="form-group">
                                <label for="name"><i class="zmdi zmdi-pin-drop"></i></label>
                                <input type="address" name="address" id="address" placeholder="Enter Your Address" />
                                <span id="add" class="message"></span>

                            </div>
                            <div class="form-group">
                                <label for="name"><i class=></i></label>
                                <input type="text" name="city" id="city" placeholder="Enter Your City" pattern="[a-z A-Z]{1,20}" title="Please enter only charecter"/>
                                <span id="cty" class="message"></span>

                            </div>
                            <div class="form-group">
                                <label for="name"><i class="zmdi zmdi-pin"></i></label>
                                <input type="text" name="pincode" id="pincode" placeholder="Enter Your City Pincode" maxlength="6" pattern="[0-9]{6}"  title="Please enter only digit"/>
                                <span id="pin" class="message"></span>

                            </div>
                            <div class="form-group">
                                <label for="name"><i class="zmdi zmdi-calendar"></i></label>
                                <input type="date" name="birthdate" id="birthdate" placeholder="Enter Your Birthdate" />
                                <span id="dob" class="message"></span>

                            </div>
                            <div class="form-group">
                                <label for="name"><i class="zmdi zmdi-phone"></i></label>
                                <input type="text" name="phonenumber" id="phonenumber"
                                    placeholder="Enter Your PhoneNumber" pattern="[0-9]{10}" maxlength="10" title="Please enter only digit"
                                    title="please enter valid mobilenumber" />
                                <span id="mobile" class="message"></span>

                            </div>
                            <div class="form-group">
                                <label for="email"><i class="zmdi zmdi-email"></i></label>
                                <input type="email" name="email" id="email" placeholder="Your Email"
                                    pattern="[a-z A-Z 0-9]+@[a-z 0-9]+\.[a-z]{3,3}$" />
                                <span id="emai_id" class="message"></span>

                            </div>
                            <div class="form-group">
                                <label for="pass"><i class="zmdi zmdi-lock"></i></label>
                                <input type="password" name="pass" id="pass" placeholder="Password"
                                    pattern="[a-z A-Z 0-9]{6,12}"
                                    title="please enter the valid password between 6 to 12 letter" />
                                <span id="password" class="message"></span>

                            </div>
                            <div class="form-group">
                                <label for="scode"><i class="zmdi zmdi-lock"></i></label>
                                <input type="text" name="scode" id="scode" placeholder="Secrate Code"
                                    pattern="[0-9]{4,6}"
                                    title="please enter the valid Secrate Number between 4 to 6 letter" />
                                <span id="scode" class="message"></span>

                            </div>

                            <div class="form-group form-button">
                                <input type="submit" name="signup" id="signup" class="form-submit fs-6 fw-bold"
                                    value="Sign Up" />
                            </div>
                        </form>
                    </div>
                    <div class="signup-image d-flex justify-content-center align-items-center">
                        <div>
                            <figure><img src="image/signup-image.jpg" alt="sing up image">
                            </figure>
                            <!-- <a href="user_login.php" class="signup-image-link">Existing User?</a> -->
                            <p class="d-flex acc justify-content-center mt-5 acc">Existing User?&nbsp;<a
                                    href="user_login.php" class="signup-image-link">Login</a></p>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Navbar -->
    <?php
    include('partials/footer.php');
    ?>
        <?php
  include("sweetalert.php");
  ?>

    <!-- Js file -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JS -->
    <script src="js/main.js"></script>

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