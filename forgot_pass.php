<?php
session_start();
error_reporting(E_ERROR);
if (count($_POST) > 0) {
    include 'partials/conn.php';

    $one = "SELECT `Email_Id`,`scode` FROM user_master WHERE Email_Id='" . $_POST["email"] . "' and scode='" . $_POST["scode"] . "'";
    $oneR = mysqli_query($con, $one);
    $row = mysqli_fetch_assoc($oneR);
    if ($row['Email_Id'] == $_POST["email"] && $row['scode'] == $_POST["scode"]) {
        $sql = "UPDATE user_master SET Password='" . $_POST['pass'] . "' WHERE Email_Id='" . $_POST["email"] . "' and scode='" . $_POST["scode"] . "'";
        $result = mysqli_query($con, $sql);
        if (array_key_exists('submit', $_POST)) {
            // header('Location:user_login.php');
            // $_SESSION['status'] = "Password Forgotted Successfully!";
            // $_SESSION['status_code'] = "success";

            ?>
            <script>
                alert("Password Forgotted Successfully!")
                window.location = 'user_login.php'
            </script>
            <?php

        }
    } else {
        // $_SESSION['status'] = "Password Not Forgotted!";
        // $_SESSION['status_code'] = "error";
        ?>
        <script>
            alert('Invalid Secrate code!');
            window.location = 'forgot_pass.php'
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- AOS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <!-- Stylesheet -->
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/responsive.css" />
    <!-- <link rel="stylesheet" href="css/loader.css"> -->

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

    <title>Classic Watch</title>

    <style>
        .forgot_pass {
            display: flex;
            justify-content: center;
            margin: 50px 0;
        }

        .form {
            background-color: #fff;
            display: block;
            padding: 1rem;
            max-width: 350px;
            border-radius: 0.5rem;
            /* box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); */
            box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.5);
        }

        .form-title {
            font-size: 1.25rem;
            line-height: 1.75rem;
            font-weight: 600;
            text-align: center;
            color: #000;
        }

        .input-container {
            position: relative;
        }

        .input-container input,
        .form button {
            outline: none;
            border: 1px solid #e5e7eb;
            margin: 8px 0;
        }

        .input-container input {
            background-color: #fff;
            padding: 1rem;
            padding-right: 3rem;
            font-size: 0.875rem;
            line-height: 1.25rem;
            width: 300px;
            border-radius: 0.5rem;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }

        .submit {
            display: block;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
            padding-left: 1.25rem;
            padding-right: 1.25rem;
            background-color: #4F46E5;
            color: #ffffff;
            font-size: 0.875rem;
            line-height: 1.25rem;
            font-weight: 500;
            width: 100%;
            border-radius: 0.5rem;
            text-transform: uppercase;
        }

        .signup-link {
            color: #6B7280;
            font-size: 0.875rem;
            line-height: 1.25rem;
            text-align: center;
        }

        .signup-link a {
            text-decoration: underline;
        }
    </style>

</head>

<body>

<?php 
        include('fake_loader.php');
    ?>
    <!-- Navbar -->
    <?php
    include('partials/navbar.php');
    ?>

    <!-- navbar end -->
    <div class="forgot_pass">
        <form class="form" method="post">
            <p class="form-title">Forgot Password</p>
            <div class="input-container">
                <input type="email" placeholder="Enter email" name="email" id="email">
                <span>
                </span>
            </div>
            <div class="input-container">
                <input type="text" placeholder="Enter Secrate code" name="scode" id="scode">
                <span>
                </span>
            </div>
            <div class="input-container">
                <input type="password" name="pass" id="pass" placeholder="Enter New password">
            </div>
            <div class="input-container">
                <input type="password" name="cpass" id="cpass" placeholder="Enter confirm password">
            </div>
            <button type="submit" class="submit" name="submit" onclick="return validate()">
                Submit
            </button>

            <p class="signup-link">
                No account?
                <a href="signup.php">Sign up</a>
            </p>
        </form>
    </div>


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
    function validate() {
        var email = document.getElementById("email");
        var scode = document.getElementById("scode");
        var pass = document.getElementById("pass");
        var cpass = document.getElementById("cpass");

        if (email.value == "") {
            alert("Please Enter Your Email Address");
            email.focus();
            return false;
        }
        else if (scode.value == "") {
            alert("Please Enter Your Secrete Code");
            scode.focus();
            return false;
        }
        else if (pass.value == "") {
            alert("Please Enter Your Password");
            pass.focus();
            return false;
        }
        else if (pass.value != cpass.value) {
            alert("Please Enter Same Password");
            cpass.focus();
            return false;
        }
        else {
            true;
        }
    }
</script>