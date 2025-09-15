<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    $currentUrl = $_SERVER['REQUEST_URI'];
    $_SESSION['redirect_after_login'] = $currentUrl;
    header("Location: ../auth/login.php?msg=please_login");
    exit;
}

if (isset($_SESSION['role']) && $_SESSION['role'] !== 'user') {
    header("Location: ../index.html");
    exit;
}
?>

