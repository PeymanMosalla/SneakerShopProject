<?php
header('Content-Type: application/json');
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success'=>false,'code'=>'not_logged_in','message'=>'Not logged in']);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(['success'=>false,'message'=>'Invalid request method']);
  exit;
}

$cart_id = isset($_POST['cart_id']) ? intval($_POST['cart_id']) : 0;
if ($cart_id <= 0) {
  echo json_encode(['success'=>false,'message'=>'Invalid cart id']);
  exit;
}

$user_id = $_SESSION['user_id'];

$del = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
if (!$del) {
  echo json_encode(['success'=>false,'message'=>'Prepare failed: '.$conn->error]);
  exit;
}
$del->bind_param("ii", $cart_id, $user_id);

if (!$del->execute()) {
  echo json_encode(['success'=>false,'message'=>'Execute failed: '.$del->error]);
  $del->close();
  exit;
}

if ($del->affected_rows > 0) {
  echo json_encode(['success'=>true,'message'=>'Deleted']);
} else {
  echo json_encode(['success'=>false,'message'=>'Item not found or already removed']);
}

$del->close();
$conn->close();
