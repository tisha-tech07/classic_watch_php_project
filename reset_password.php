<?php
session_start();
include "partials/conn.php";
if(!isset($_SESSION["user_id"]))
{
    echo "<script>window.location='user_login.php';</script>";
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

    <!-- Bootstarp File -->
    <link rel="stylesheet" href="css/bootstrap.min.css" />

    <!-- Bootstrap Icon -->
    <link rel="stylesheet" href="css/bootstrap-icons.min.css" />

    <!-- Fontawesome -->
    <link rel="stylesheet" href="css/all.min.css" />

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


    <!-- Navbar -->
    <?php
    include('partials/navbar.php');
    ?>

    <!-- navbar end -->
    <div class="forgot_pass">
        <form class="form" method="post">
            <p class="form-title">Reset Password</p>
            <div class="input-container">
                <input type="password" placeholder="Enter Current Password" name="current" id="current">
                <span>
                </span>
            </div>
            <div class="input-container">
                <input type="password" name="new_pass" id="new_pass" placeholder="Enter New password">
            </div>
            <div class="input-container">
                <input type="password" name="cpass" id="cpass" placeholder="Enter confirm password">
            </div>
            <button type="submit" class="submit" name="submit" onclick="return validate()">
                Submit
            </button>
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

<script>
    function validate() {
        var current = document.getElementById("current");
        var new_pass = document.getElementById("new_pass");
        var cpass = document.getElementById("cpass");

        if (current.value == "") {
            alert("Please Enter Current Password");
            email.focus();
            return false;
        }
        else if (new_pass.value == "") {
            alert("Please Enter Your new Password");
            scode.focus();
            return false;
        }
        else if (cpass.value == "") {
            alert("Please Enter Your Confirm Password");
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
<?php
if (isset($_POST['submit'])) {
    if (isset($_SESSION['user_id'])) {
        $id = $_SESSION['user_id'];
        // echo $id; exit;
        $c_pass = $_POST['current'];
        $n_pass = $_POST['new_pass'];
        $cn_pass = $_POST['cp_pass'];

        // $main = "SELECT `pass` FROM `reg_user` WHERE `pass` =". $c_pass ."AND `id` =". $_SESSION['id']."" ;
        $main = "SELECT * FROM `user_master` WHERE `Password` = '$c_pass' AND `user_id` = $id";
        $main_result = mysqli_query($con, $main);
        $row = mysqli_fetch_array($main_result);
        $count = mysqli_num_rows($main_result);
        // echo $count; exit;
        if ($count == 0) {
            echo "<script>alert('Please Enter Correct Password');</script>";
        } else {
            // print_r($row); exit;
            if ($row['Password'] == $c_pass && $row['user_id'] == $id) {
                $sql = "UPDATE `user_master` SET `Password`= '$n_pass' WHERE `user_id` = $id";
                $result = mysqli_query($con, $sql);
            }

            if ($result) {
                ?>
                <script>
                    alert("Password Updated...");
                </script>
                <?php
                header('Location: /new_classic_watch/');
            }
        }

    }
}
?>