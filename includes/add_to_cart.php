<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
session_start();
require_once 'db.php';

// دریافت ورودی‌ها از POST
$product_id = isset($_POST['product_id']) ? $_POST['product_id'] : null;
$size = isset($_POST['size']) ? trim($_POST['size']) : '';
$quantity = isset($_POST['quantity']) ? $_POST['quantity'] : 1;

// اعتبارسنجی اولیه
if (
  $product_id === null || $product_id === '' || 
  $quantity === null || $quantity === '' || 
  !is_numeric($product_id) || !is_numeric($quantity) || 
  intval($product_id) <= 0 || intval($quantity) <= 0
) {
  echo json_encode(['success'=>false,'message'=>'Invalid input']);
  exit;
}

$product_id = intval($product_id);
$quantity = intval($quantity);

// بررسی لاگین بودن کاربر
if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success'=>false,'code'=>'not_logged_in','message'=>'User not logged in']);
  exit;
}
$user_id = $_SESSION['user_id'];

// چک وجود محصول فقط برای اطمینان
$stmt = $conn->prepare("SELECT id FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res->fetch_assoc()) {
  echo json_encode(['success'=>false,'message'=>'Product not found']);
  exit;
}
$stmt->close();

// بررسی وجود محصول در سبد خرید با همین سایز
$check = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ? AND size = ?");
$check->bind_param("iis", $user_id, $product_id, $size);
$check->execute();
$r2 = $check->get_result();

if ($row2 = $r2->fetch_assoc()) {
  $newQty = $row2['quantity'] + $quantity;
  $up = $conn->prepare("UPDATE cart SET quantity = ?, added_at = NOW() WHERE id = ?");
  $up->bind_param("ii", $newQty, $row2['id']);
  $up->execute();
  echo json_encode(['success'=>true,'action'=>'updated','quantity'=>$newQty]);
  $up->close();
} else {
  $ins = $conn->prepare("INSERT INTO cart (user_id, product_id, size, quantity) VALUES (?, ?, ?, ?)");
  $ins->bind_param("iisi", $user_id, $product_id, $size, $quantity);
  $ins->execute();
  echo json_encode(['success'=>true,'action'=>'inserted','insert_id'=>$ins->insert_id]);
  $ins->close();
}

$check->close();
$conn->close();
