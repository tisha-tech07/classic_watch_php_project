<?php
include('partials/conn.php');
?>
<!-- Top Header -->
<header class="top_nav">
  <div class="bg-blue py-2">
    <div class="container px-0 top_header">
      <div class="row">
        <div class="col-sm-auto text-center">
          <i class="fa-regular fa-envelope"></i>
          <span>classicwatch@gmail.com</span>
        </div>
        <div class="col-sm-auto text-center">
          <i class="bi bi-telephone-fill"></i>
          <span>+91 8000 454546</span>
        </div>
        <div class="col-lg-auto col-md-12 ms-auto social_icon text-center d-flex">
          <a href="#"><i class="bi bi-facebook top_icon"></i></a>
          <a href="#"><i class="bi bi-twitter top_icon"></i></a>
          <a href="#"><i class="bi bi-instagram top_icon"></i></a>
          <div class="user">
            
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>
</header>

<!-- Logo Header -->
<nav class="navbar navbar-expand-lg bg-white sticky-top">
  <div class="container-fluid ">
    <h1 class="logo"><a class="navbar-brand nav-logo" href="index.php">CLASSIC WATCH</a></h1>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav mob_menu ms-auto mb-2 mb-lg-0 main_menu">
        <li class="nav-item">
          <a class="nav-link" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="about.php">About</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Shop
          </a>
          <div class="dropdown-menu sub_menu" aria-labelledby="dropdown04">
            <?php
            $sql = "select * from categories_types";
            $result = mysqli_query($con, $sql);
            while ($row = mysqli_fetch_array($result)) {
              ?>

              <a class="dropdown-item" href="watch_main.php?c_name=<?php echo $row['Category_Name']; ?>">
                <?php echo $row['Category_Name']; ?>
              </a>
              
              <?php } ?>
              <div class="mt-2">
              <a href="watch_main.php">All Watch</a>
              </div>
          </div>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="contact.php">Contact</a>
        </li>

        <?php if (!isset($_SESSION['user'])) { ?>

          <li class="nav-item">
            <a class="nav-link" href="user_login.php">Login</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="signup.php">Sign Up</a>
          </li>
        <?php } ?>


        <!-- <?php if (isset($_SESSION['user_id'])) { ?>
          <li class="nav-item">
            <a class="nav-link" href="logout.php">Logout</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="user_profile.php">Profile</a>
          </li>
        <?php } ?> -->

        <?php if (isset($_SESSION['user_id'])) { ?>

          <li class="nav-item">
            <a class="nav-link" href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a>
          </li>
        <?php } ?>
      </ul>
      <form method="POST" class="d-flex ms-auto search" role="search">
        <input type="text" name="search" class="form-control input" id="input" placeholder="Search" required>
        <button class="btn bg-white s-btn" name="search-watch">
          <i class="fa-solid fa-magnifying-glass"></i>
        </button>
      </form>
      <?php if (isset($_SESSION['user_id'])) { ?>

      <ul class="navbar-nav">
            <li class="nav-item">
                <div class="dropdown">
                    <button class="dropbtn btn"><i class="fa-regular fa-user"></i></button>
                    <div class="dropdown-content">
                        <a href="user_profile.php" style="text-decoration: none;">Profile</a>
                        <a href="myorder.php" style="text-decoration: none;">My Order</a>
                        <a href="wishlist.php" style="text-decoration: none;">Wishlist</a>
                        <!-- <a href="reset_password.php" style="text-decoration: none;">Reset Password</a> -->
                        <a href="logout.php" style="text-decoration: none;">Logout</a>
                    </div>
                </div>
            </li>
        </ul>
        <?php }
        if(isset($_POST['search-watch'])){
            $search = $_POST['search'];
            header("Location: search_watch.php?Product_name=$search");
        }
        ?>

    </div>
  </div>
</nav>