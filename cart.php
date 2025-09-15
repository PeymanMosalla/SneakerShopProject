<?php include "includes/user-protect.php"; 
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_SESSION['redirect_after_login'])) {
    $redirectTo = $_SESSION['redirect_after_login'];
    unset($_SESSION['redirect_after_login']);
    
    // فقط آدرس داخلی مجاز باشد
    if (strpos($redirectTo, '/') === 0) {
        header("Location: " . $redirectTo);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cart - page</title>
    <link rel="stylesheet" href="./assets/css/cart.css">
    <link rel="stylesheet" href="./css/all.css">
</head>
<body>
    <h1><i class="fa fa-cart-arrow-down" aria-hidden="true"></i>Your Cart</h1>
    <?php include "./includes/navbar.php"?>

    <a href="products.html"></a>

    <div id="cart-container"></div>
    <div id="cart-final-price"></div>

    <script src="assets/js/cart/cart.js" type="module"></script>
</body>
</html>
