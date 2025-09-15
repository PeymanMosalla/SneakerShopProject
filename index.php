<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="./css/all.css">
    <title>Document</title>
</head>
<body>
    <header>
        <div class="top-header">
            <div class="logo-search-container">
                <div class="logo">
                    <a href="cart.php"><i class="fa fa-cart-plus" aria-hidden="true"></i></a>
                    <div id="welcome-message" class="welcome-text"></div>
                </div>
                <!-- <div>
                    <div class="search-header">
                        <input type="text" placeholder="search...">
                        <a href="#"><i class="fa fa-search" aria-hidden="true"></i></a>
                    </div>
                </div> -->
            </div>
            <div class="auth-btns">
                <a href="./auth/login.php"><button class="login-btn">LOGIN</button></a>
                <a href="./auth/register.php"><button class="signing-btn">SIGN UP</button></a>
                <?php
                session_start();
                if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
                echo '<a href="./admin/index.php" class="admin-btn"><i class="fa fa-user-secret" aria-hidden="true"></i></a>';}
                ?>
            
            </div>
        </div>
        <?php include "./includes/navbar.php"?>
        <div class="slider">
            <button class="prev">&#10094;</button>
            <div class="slider-container">
              <div class="slider-item" onclick="window.location.href='./products.php'" style="background-image: url('./assets/images/banner4.jpg');"></div>
              <div class="slider-item" onclick="window.location.href='./products.php'" style="background-image: url('./assets/images/banner9.jpg');"></div>
              <div class="slider-item" onclick="window.location.href='./products.php'" style="background-image: url('./assets/images/banner2.jpg');"></div>
              <div class="slider-item" onclick="window.location.href='./products.php'" style="background-image: url('./assets/images/banner3.jpg');"></div>
            </div>
            <button class="next">&#10095;</button>
            <div class="indicators" id="indicators"></div>
          </div>         
    </header>
    <main>
        <div class="latest-products">
            <h1 id="products-news">products news</h1>
            <div id="latest-product-container" class="product-container"></div>
            <div class="go-more">
                <a href="./products.php"><p>see all products</p> <i class="fa-solid fa-chevron-right"></i><i class="fa-solid fa-chevron-right"></i></a>
            </div>
        </div>
    </main>

    <section class="hero">
        <div class="hero-content">
            <h1>Welcome to ShoeStore</h1>
            <p>Your destination for the latest and most stylish sneakers.</p>
            <a href="products.php" class="btn">Shop Now</a>
         </div>
    </section>

    <section class="features">
        <div class="feature-box">
            <h3>High Quality</h3>
            <p>We provide only premium and durable sneakers for all styles and needs.</p>
        </div>
        <div class="feature-box">
            <h3>Fast Delivery</h3>
            <p>Get your favorite sneakers delivered to your doorstep quickly and safely.</p>
        </div>
        <div class="feature-box">
            <h3>Customer Support</h3>
            <p>Our team is here 24/7 to help you with your questions and orders.</p>
        </div>
    </section>


    <section>
        <?php include "./includes/about_includes.php"?>
    </section>
    <?php include "./includes/footer.php"?>
    <script type="module" src="./assets/js/main.js"></script>
</body>
</html>
