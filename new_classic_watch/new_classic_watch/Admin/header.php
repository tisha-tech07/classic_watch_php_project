
<?php
  $filename = basename($_SERVER['REQUEST_URI']);
?>
<style>
  .logout{
    font-size: 18px;
    color: red;
  }
</style>

<main class="d-flex flex-nowrap pos">

  <div class="d-flex flex-column flex-shrink-0 p-3 bg-light" style="width: 230px;">
    <!-- <img class="ml-5" src="../images/classic_logo.png" alt="" height="80" width="100"> -->
    <a class="navbar-brand text-center admin_logo" href="dashboard.php">CLASSIC WATCH</a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto" id="hm">
      <li>
        <a href="dashboard.php" id="dashboard" class="nav-link <?php echo ($filename == "dashboard.php") ? 'active' : '' ; ?>">
          <i class="fa-solid fa-gauge-high"></i>
          Dashboard
        </a>
      </li>
      <li>
        <a href="category.php" id="orders" class="nav-link <?php echo ($filename == "category.php") ? 'active' : '' ; ?>">
          <i class="fa-regular fa-calendar-days"></i>
          Categories
        </a>
      </li>
      <li>
        <a href="product.php" id="books" class="nav-link <?php echo ($filename == "product.php") ? 'active' : '' ; ?>">
        <!-- <i class="fa-solid fa-book"></i> -->
        <i class="fas fa-clock"></i>
          Products
        </a>
      </li>
      <li>
        <a href="order.php" id="orders" class="nav-link <?php echo ($filename == "order.php") ? 'active' : '' ; ?>">
          <i class="fa-regular fa-calendar-days"></i>
          Order
        </a>
      </li>
      <li>
        <a href="user.php" id="users" class="nav-link <?php echo ($filename == "user.php") ? 'active' : '' ; ?>">
          <i class="fa-regular fa-user"></i>
          Users
        </a>
      </li>
      <li>
        <a href="inquiry.php" id="users" class="nav-link <?php echo ($filename == "inquiry.php") ? 'active' : '' ; ?>">
        <i class="fa-solid fa-phone"></i>
          Inquiry
        </a>
      </li>

      <li>
        <a href="faq.php" id="users" class="nav-link <?php echo ($filename == "faq.php") ? 'active' : '' ; ?>">
        <i class="fas fa-question-circle"></i>
          FAQ
        </a>
      </li>
    </ul>
    <a href="logout_admin.php" title="Logout" class="logout"><i class="fas fa-sign-out"></i>&nbsp;Log out</button></a>
  </div>

  <div class="b-example-divider b-example-vr"></div>
</main>
