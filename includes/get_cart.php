<?php
error_reporting(0);
header('Content-Type: application/json');
?>


<?php
header('Content-Type: application/json');
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success'=>false,'code'=>'not_logged_in','message'=>'User not logged in','items'=>[]]);
  exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT c.id AS cart_id, c.product_id, c.size, c.quantity, p.name, p.price, p.image
        FROM cart c
        JOIN products p ON p.id = c.product_id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();

$items = [];
while ($r = $res->fetch_assoc()) {
  $items[] = [
    'cart_id' => $r['cart_id'],
    'product_id' => $r['product_id'],
    'size' => $r['size'],
    'quantity' => (int)$r['quantity'],
    'name' => $r['name'],
    'price' => $r['price'],
    'img' => $r['image']
  ];
}

echo json_encode(['success'=>true,'items'=>$items]);
$conn->close();
