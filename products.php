<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./assets/css/style.css">
  <link rel="stylesheet" href="./css/all.css">
  <title>Products</title>
</head>
<body>
  <div class="top-header">
    <div class="logo-search-container">
      <div class="logo">
        <a href="cart.php"><i class="fa fa-cart-plus" aria-hidden="true"></i></a>
        <div id="welcome-message" class="welcome-text">
          <?php if (isset($_SESSION['username'])): ?>
            Welcome, <?= htmlspecialchars($_SESSION['username']) ?>
          <?php endif; ?>
        </div>
      </div>
      <div class="search-home-container">
        <div class="search-header">
          <!-- اینجا id اضافه کردم -->
          <input type="text" id="searchInput" placeholder="search...">
          <a href="#"><i class="fa fa-search" aria-hidden="true"></i></a>
        </div>
      </div>
    </div>

    <div class="auth-btns">
      <?php if (isset($_SESSION['username'])): ?>
        <a href="./auth/logout.php"><button class="login-btn">LOGOUT</button></a>
        <?php if ($_SESSION['role'] === 'admin'): ?>
          <a href="./admin/index.php"><i class="fa fa-user-secret" aria-hidden="true"></i></a>
        <?php endif; ?>
      <?php else: ?>
        <a href="./auth/login.php"><button class="login-btn">LOGIN</button></a>
        <a href="./auth/register.php"><button class="signing-btn">SIGN UP</button></a>
      <?php endif; ?>
    </div>
  </div>

  <?php include "./includes/navbar.php"?>

  <div class="filter-container">
    <button class="all-filter filter-child">All</button>
    <button class="new-filter filter-child">Newest</button>
    <button class="favorite-filter filter-child">favorite</button>
    <button class="price-filter filter-child">Price<i class="fa fa-sort" aria-hidden="true"></i></button>
  </div>

  <div id="product-container" class="product-container"></div>
  <?php include "./includes/footer.php"?>
  <script type="module" src="./assets/js/product.js"></script>
</body>
</html>
