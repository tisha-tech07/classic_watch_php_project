<?php
include("partials/conn.php");
ob_start();
session_start();
$query = "select * from categories_types";
$results = mysqli_query($con, $query);
$watch_records = mysqli_num_rows($results);
$rows = mysqli_fetch_array($results);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Classic Watch</title>

  <!-- AOS -->
  <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
  <!-- Stylesheet -->
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/responsive.css" />
  <!-- <link rel="stylesheet" href="css/loader.css"> -->

  <!-- Bootstarp File -->
  <link rel="stylesheet" href="css/bootstrap.min.css" />
    <!-- Favicon -->
    <link rel="shortcut icon" href="image/favicon.png" type="image/x-icon">
    
  <!-- Bootstrap Icon -->
  <link rel="stylesheet" href="css/bootstrap-icons.min.css" />

  <!-- Fontawesome -->
  <link rel="stylesheet" href="css/all.min.css" />

  <!-- Animate File -->
  <link rel="stylesheet" href="css/animate.css" />
  <link rel="stylesheet" href="css/flaticon.css" />

  <link rel="stylesheet" href="css/fake_loader.css">
  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/fake_loader.js"></script>

</head>

<body>

<?php 
        include('fake_loader.php');
    ?>
    
  <?php
  include('partials/navbar.php');
  ?>
  <!-- Hero_Section start -->
  <div class="home1" data-aos="zoom-in">
    <div class="content1">
      <h5>Welcome To Classic Watch!</h5>

      <h3><span class="changecontent1"></span></h3>
      <!-- <p>The only truth is music.</p> -->
      <!-- <a href="#book">View More</a> -->
    </div>
  </div>
  <!-- Hero_Section end -->

  <!-- Categories -->
  <!-- <div class="cat_back"> -->
  <div class="container my-5">
    <div class="row">
      <div class="col-12 text-center">
        <h2 class="my-5 cat_title watch_animate" data-aos="zoom-in">
          Categories
        </h2>
      </div>
      <?php
      if ($results) {
        $sql = "select * from categories_types";
        $result = mysqli_query($con, $sql);
        while ($row = mysqli_fetch_array($result)) {
          ?>
          <div class="col-lg-4 col-md-6 mb-5" data-aos="zoom-in">
            <div class="cat_hover">
              <a href="watch_main.php?c_name=<?php echo $row['Category_Name']; ?>">
                <img src="Admin/category_images/<?php echo $row['image']; ?>" class="mx-auto d-block" alt="Image"
                  height="200" />
                <div class="overlay"></div>
              </a>
              <div class="text-center cat_name">
                <h4 class="my-3">
                  <?php echo $row['Category_Name']; ?>
                </h4>
              </div>
            </div>
          </div>
          <?php
        }
      }
      ?>
    </div>
  </div>
  <!-- </div> -->



  <!-- Parters Section Start -->
  <section>
    <div class="part" data-aos="zoom-in">
      <h5 class="part-text">Our Valuable Brands</h5>
      <h3>Brands</h3>
    </div>
    <hr />
    <div class="container">
      <div class="row py-5" data-aos="zoom-in">
        <div class="col-lg-3 col-sm-6">
          <div class="img-brand justify-content-center text-center">
            <img src="image/logo1.png" alt="" />
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="img-brand justify-content-center text-center">
            <img src="image/logo2.jpg" alt="" />
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="img-brand justify-content-center text-center">
            <img src="image/logo3.jpg" alt="" />
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="img-brand justify-content-center text-center">
            <img src="image/logo4.jpg" alt="" />
          </div>
        </div>
      </div>
    </div>
  </section>
  <hr />

  <!-- Shipping -->
  <section class="ftco-section mt-5">
    <div class="container">
      <div class="row no-gutters ftco-services" data-aos="fade-right">
        <div class="col-lg-3 col-sm-6 text-center d-flex align-self-stretch ftco-animate">
          <div class="media block-6 services mb-md-0 mb-4">
            <div class="icon bg-color-1 active d-flex justify-content-center align-items-center mb-2">
              <span class="flaticon-shipped"></span>
            </div>
            <div class="media-body">
              <h3 class="heading">Free Shipping</h3>
              <span>On order over Rs.500</span>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6 text-center d-flex align-self-stretch ftco-animate">
          <div class="media block-6 services mb-md-0 mb-4">
            <div class="icon bg-color-2 d-flex justify-content-center align-items-center mb-2">
              <span class="flaticon-diet"></span>
            </div>
            <div class="media-body">
              <h3 class="heading">Brand New</h3>
              <span>Product well package</span>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6 text-center d-flex align-self-stretch ftco-animate">
          <div class="media block-6 services mb-md-0 mb-4">
            <div class="icon bg-color-3 d-flex justify-content-center align-items-center mb-2">
              <span class="flaticon-award"></span>
            </div>
            <div class="media-body">
              <h3 class="heading">Superior Quality</h3>
              <span>Quality Products</span>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6 text-center d-flex align-self-stretch ftco-animate">
          <div class="media block-6 services mb-md-0 mb-4">
            <div class="icon bg-color-4 d-flex justify-content-center align-items-center mb-2">
              <span class="flaticon-customer-service"></span>
            </div>
            <div class="media-body">
              <h3 class="heading">Support</h3>
              <span>24/7 Support</span>
            </div>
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
  <!-- Bootstrap JS File -->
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