<?php
include("partials/conn.php");
session_start();
if (isset($_POST['sendmsg'])) {
  if (isset($_SESSION["user_id"])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $sub = $_POST['sub'];
    $msg = $_POST['msg'];

    $query = "INSERT INTO contact_table( Name  ,Email , Subject  , Message   ) VALUES ('$name','$email','$sub','$msg')";
    if (mysqli_query($con, $query)) {
      $_SESSION['status'] = "Message sent Successfully!";
      $_SESSION['status_code'] = "success";
    }
  } else {
    $_SESSION['status'] = "Please Login!";
    $_SESSION['status_code'] = "warning";
  }
}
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

</head>

<style>
  .contact_error {
    /* margin-left: 22px; */
    font-weight: bold;
    font-size: 12px
  }

  .form-group {
    margin-bottom: 15px;
  }

  .contact_btn {
    background-color: #0787d9 !important;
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
  <div class="about_back mb-5">
    <!-- <video src="video/background.mp4"> -->
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="about_title">
            <h2 class="">Contact Us</h2>
          </div>
        </div>
      </div>
    </div>
    <!-- </video> -->
  </div>
  <section class="bg-light py-5 contact-font">
    <div class="container">
      <div class="row">
        <div class="col-md-3 mb-md-3 d-flex">
          <div class="info bg-white p-4 w-100">
            <p class="text-muted fs-9"><span>Address:</span>&nbsp;201,City Center Yogi chowk,Surat-395006</p>
          </div>
        </div>
        <div class="col-md-3 mb-md-3 d-flex">
          <div class="info bg-white p-4 w-100">
            <p class="text-muted fs-9"><span>Contact:</span>&nbsp;+91 8000 454546</p>
            <p class="text-muted fs-9"><span>Contact:</span>&nbsp;+91 9998 787897</p>
          </div>
        </div>
        <div class="col-md-3 mb-md-3 d-flex">
          <div class="info bg-white p-4 w-100">
            <p class="text-muted fs-9"><span>Email:</span>&nbsp;classicwatch@gmail.com</p>
          </div>
        </div>
        <div class="col-md-3 mb-md-3 d-flex">
          <div class="info bg-white p-4 w-100">
            <p class="text-muted fs-9"><span>Website:</span>&nbsp;www.classicwatch.com</p>
          </div>
        </div>
      </div>

      <div class="row py-5 contact-block">
        <div class="col-md-6 bg-white order-last py-5 px-5 contact-box">
          <form method="post" onsubmit="return validate()">
            <div class="form-group contact-title">
              <label for="exampleInputEmail1" class="contact-label">Name</label>
              <input type="text" class="form-control contact-input" name="name" id="name" pattern="[a-z A-Z]{1,50}" title="Please enter only alphabets." placeholder="Enter your Name">
              <span id="error_name" class="contact_error"></span>
            </div>
            <div class="form-group contact-title">
              <label for="exampleInputEmail1" class="contact-label">Email</label>
              <input type="email" class="form-control contact-input" name="email" id="email"
                placeholder="Enter your email">
              <span id="error_email" class="contact_error"></span>

            </div>
            <div class="form-group contact-title">
              <label for="exampleInputEmail1" class="contact-label">Subject</label>
              <input type="text" class="form-control contact-input" name="sub" id="subject"
                placeholder="Enter your Subject" pattern="[a-z A-Z]{1,50}" title="Please enter only alphabets.">
              <span id="error_subject" class="contact_error"></span>

            </div>
            <div class="form-group contact-title">
              <label for="exampleInputEmail1" class="contact-label">Message</label>
              <input type="text" class="form-control contact-input" name="msg" id="message"
                placeholder="Enter your Message">
              <span id="error_message" class="contact_error"></span>

            </div>

            <div class="form-group btn-contact py-3">
              <input type="submit" name="sendmsg" value="Send Message" class="btn contact_btn py-3 px-5">
              <!-- <button class="btn btn-outline-primary" name="sendmsg">Send Message</button> -->
            </div>
          </form>
        </div>

        <div class="col-md-5 mx-4">
          <div class="contact-box contact_back d-flex w-100 h-100 align-items-center justify-content-center bg-white">
            <img src="image/LOGO.PNG" alt="">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <?php
  include('partials/footer.php');
  ?>

  <?php
  include("sweetalert.php");
  ?>
  <!-- Js file -->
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
    var name = document.getElementById('name').value;
    var email = document.getElementById('email').value;
    var sub = document.getElementById('subject').value;
    var mess = document.getElementById('message').value;

    if (name == "") {
      document.getElementById('error_name').innerHTML = '*Please Enter your Name';
      document.getElementById('error_name').style.color = 'red';
      return false
    }
    if (email == "") {
      document.getElementById('error_email').innerHTML = '*Please Enter your Email Id';
      document.getElementById('error_email').style.color = 'red';
      return false
    }
    if (sub == "") {
      document.getElementById('error_subject').innerHTML = '*Please Enter your Subject';
      document.getElementById('error_subject').style.color = 'red';
      return false
    }
    if (mess == "") {
      document.getElementById('error_message').innerHTML = '*Please Enter your Message';
      document.getElementById('error_message').style.color = 'red';
      return false
    }
  }
</script>