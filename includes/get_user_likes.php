<?php
session_start();
require_once("db.php");

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT product_id FROM user_likes WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$liked_products = [];

while ($row = $result->fetch_assoc()) {
    $liked_products[] = $row['product_id'];
}

echo json_encode($liked_products);
?>
