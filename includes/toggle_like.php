<?php
session_start();
require_once("db.php");

if (!isset($_SESSION['user_id']) || !isset($_POST['product_id'])) {
    http_response_code(400);
    echo "Missing data";
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = intval($_POST['product_id']);

// بررسی آیا قبلاً لایک شده؟
$check = $conn->prepare("SELECT id FROM user_likes WHERE user_id = ? AND product_id = ?");
$check->bind_param("ii", $user_id, $product_id);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    // اگر وجود داشت، حذف کن (آنلایک)
    $del = $conn->prepare("DELETE FROM user_likes WHERE user_id = ? AND product_id = ?");
    $del->bind_param("ii", $user_id, $product_id);
    $del->execute();
    echo json_encode(["liked" => false]);
} else {
    // اگر نبود، اضافه کن (لایک)
    $ins = $conn->prepare("INSERT INTO user_likes (user_id, product_id) VALUES (?, ?)");
    $ins->bind_param("ii", $user_id, $product_id);
    $ins->execute();
    echo json_encode(["liked" => true]);
}
?>
