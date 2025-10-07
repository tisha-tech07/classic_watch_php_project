<?php session_start(); ?>
<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CLASSIC_WATCH</title>
        <!-- Favicon -->
        <link rel="shortcut icon" href="../image/favicon.png" type="image/x-icon">
    <style>
        @import url('https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900&display=swap');

        * {
            padding: 0;
            margin: 0;
            outline: none;
        }

        body {
            font-family: 'Roboto', sans-serif !important;
            height: 100vh;
            color: #3a3e42 !important;
        }

        .AppForm .AppFormLeft h1 {
            font-size: 35px;
        }

        .AppForm .AppFormLeft input:focus {
            border-color: #ced4da;
        }

        .AppForm .AppFormLeft input::placeholder {
            font-size: 15px;
        }

        .AppForm .AppFormLeft i {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
        }

        .AppForm .AppFormLeft a {
            color: #3a3e42;
        }

        .AppForm .AppFormLeft button {
            background: linear-gradient(45deg, #8D334C, #CF6964);
            border-radius: 30px;
        }

        .AppForm .AppFormLeft p span {
            color: #007bff;
        }

        .AppForm .AppFormRight {
            background-image: url('watch_admin1.jpg');
            height: 450px;
            background-size: cover;
            background-position: center;
        }

        .AppForm .AppFormRight:after {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            /* background: linear-gradient(45deg,#8D334C,#CF6964); */
            opacity: 0.5;
        }

        .AppForm .AppFormRight h2 {
            z-index: 1;
        }

        .AppForm .AppFormRight h2::after {
            content: "";
            position: absolute;
            width: 100%;
            height: 2px;
            background-color: #fff;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
        }

        .AppForm .AppFormRight p {
            z-index: 1;
        }
    </style>

    <link
        href='http://fonts.googleapis.com/css?family=Lato:100,300,400,700,900,100italic,300italic,400italic,700italic,900italic'
        rel='stylesheet' type='text/css'>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Aguafina+Script" />


    <!-- <link href="style.css" rel="stylesheet" type="text/css" /> -->
    <!-- <link href="../css/bootstrap.css" rel='stylesheet' type='text/css' /> -->
    <!-- <link href="../css/style.css" rel="stylesheet" type="text/css" media="all" /> -->
    <link href="../css/style1.css" rel="stylesheet" type="text/css" media="all" />


    <script
        type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
    <!--js-->
    <script src="../js/jquery-3.4.1.min.js"></script>


</head>

<body id="body">
    <!--header-->
    <?php include('function.php'); ?>
    <?php
    $message = "";
    $_SESSION['loginstatus'] = "";
    if (isset($_POST["sbmt"])) {
        $cn = makeconnection();
        $s = "select * from admin_login_table where Admin_Login_id ='" . $_POST["t1"] . "' and Admin_password ='" . $_POST["t2"] . "'";

        $q = mysqli_query($cn, $s);
        $r = mysqli_num_rows($q);
        $data = mysqli_fetch_array($q);
        mysqli_close($cn);
        if ($r > 0) {
            $_SESSION["Admin_Login_id"] = $_POST["t1"];
            $_SESSION["Admin_password"] = $data[2];
            $_SESSION['loginstatus'] = "yes";
            $_SESSION['status']="Login Successfully";
            $_SESSION['status_code']="success";
            header("location:dashboard.php");
        } else {
            // $message = "Invalid Username or Password";
            $_SESSION['status']="Login Failded!";
            $_SESSION['status_code']="warning";
        }
    }
    ?>

    <div class="container h-100">
        <div class="row h-100 justify-content-center align-items-center">

            <form class="col-md-9" method="post">
                <div class="AppForm shadow-lg">
                    <div class="row">
                        <div class="col-md-6 d-flex justify-content-center align-items-center">
                            <div class="AppFormLeft">

                                <h1>Login</h1>
                                <div class="form-group position-relative mb-4">
                                    <input type="text" name="t1"
                                        class="form-control border-top-0 border-right-0 border-left-0 rounded-0 shadow-none"
                                        id="username" placeholder="Enter Email">
                                    <i class="fa fa-user-o"></i>
                                </div>
                                <div class="form-group position-relative mb-4">
                                    <input type="password" name="t2"
                                        class="form-control border-top-0 border-right-0 border-left-0 rounded-0 shadow-none"
                                        id="password" placeholder="Enter Password">
                                    <i class="fa fa-key"></i>

                                </div>

                                <button class="btn btn-success btn-block shadow border-0 py-2 text-uppercase "
                                    name="sbmt">
                                    Login
                                </button>
                            </div>

                        </div>
                        <div class="col-md-6">
                            <div
                                class="AppFormRight position-relative d-flex justify-content-center flex-column align-items-center text-center p-5 text-white">
                            
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php
  include("sweetalert.php");
  ?>

</body>

</html>
