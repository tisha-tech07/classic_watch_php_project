<?php

session_start();

include 'partials/conn.php';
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

<script>
  function validate(){
    var email=document.getElementById('user_email').value;
    var password=document.getElementById('user_pass').value;

    if(email==""){
      document.getElementById('error_email').innerHTML="*Please enter your email"
      document.getElementById('error_email').style.color="red"
      return false;
    }
    if(password==""){
      document.getElementById('error_pass').innerHTML="*Please enter your Password"
      document.getElementById('error_pass').style.color="red"
      return false;
    }
  }
</script>

  <style>
    .login_error{
      margin-left: 22px;
      font-weight: bold;
    }
    .form-group{
      margin-bottom: 0px;
    }
    .acc{
      color: black;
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


  <form method="post">
    <div class="main pt-5">

      <!-- Sing in  Form -->
      <section class="sign-in">
        <div class="container form-body">
          <div class="signin-content">
            <div class="signin-image">
              <figure><img src="image/signin-image.jpg" alt="sing up image"></figure>
              <p class="d-flex acc justify-content-center">I don't have account?&nbsp;<a href="signup.php" class="signup-image-link">Sign Up</a></p>
              <p class="d-flex acc justify-content-center">Forgot Password?&nbsp;<a href="forgot_pass.php" class="signup-image-link">Click</a></p>

            </div>

            <div class="signin-form">
              
              <h2 class="form-title">Login</h2>
              <form method="post" class="register-form" id="login-form">
                <div class="form-group">
                  <label for="your_name"><i class="zmdi zmdi-account material-icons-name"></i></label>
                  <input type="email" name="email" id="user_email" placeholder="Your Email" />
                  <span id="error_email" class="login_error"></span>
                </div>
                <div class="form-group">
                  <label for="your_pass"><i class="zmdi zmdi-lock"></i></label>
                  <input type="password" name="your_pass" id="user_pass" placeholder="Password" />
                  <span id="error_pass" class="login_error"></span>
                </div>

                <div class="form-group form-button mt-4">
                  <input type="submit" name="signin" id="signin" class="form-submit fs-6 fw-bold" value="Log in" />
                </div>
              </form>
            </div>
          </div>
        </div>
      </section>
    </div>
  </form>

  <!-- Footer -->
  <?php
  include('partials/footer.php');
  ?>
    <?php
  include("sweetalert.php");
  ?>
  <!-- Js file -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- JS -->
  <!-- <script src="js/main.js"></script> -->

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

if (isset($_POST['signin'])) {

  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // username and password sent from form          
    $myemail = $_POST['email'];
    $mypassword = $_POST['your_pass'];

    $sql = "SELECT  * FROM USER_MASTER WHERE Email_Id = '$myemail' and Password = '$mypassword'";

    $result = mysqli_query($con, $sql);
    // $r=mysqli_num_rows($result);


    while ($data = mysqli_fetch_array($result)) {
      // If result matched $myusername and $mypassword, table row must be 1 row
      $_SESSION['login'] = $data['email'];
      $_SESSION['user_id'] = $data['User_Id'];
      $_SESSION["user"] = "User Exit";
    }

    // print_r($data);
    if (isset($_SESSION['user'])) {
      $_SESSION['status']="Login Successfully!";
      $_SESSION['status_code']="success";
      ?>  
    <script>
      // alert("Login Successfully");
      window.location="index.php";
      </script>
    <?php
  }else{
    $_SESSION['status']="Login Failded!";
    $_SESSION['status_code']="warning";
    ?>
      <script>
        window.location="user_login.php"
      </script>
    <?php
  }
  }
}
?>