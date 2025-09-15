<?php
require_once "db.php";
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['query'])) {
    $q = '%' . $_POST['query'] . '%';

    $stmt = $conn->prepare("SELECT id, name, price, image, created_at FROM products WHERE name LIKE ? ORDER BY name LIMIT 20");
    $stmt->bind_param("s", $q);
    $stmt->execute();
    $res = $stmt->get_result();

    $out = [];
    while ($row = $res->fetch_assoc()) {
        // نرمال‌سازی مسیر تصویر تا با لیست اصلی یکی باشد (./assets/...)
        $img = $row['image'];
        if (strpos($img, './') !== 0) {
            if (strpos($img, '/assets/') === 0) {
                $img = '.' . $img;           // '/assets/...' -> './assets/...'
            } elseif (strpos($img, 'assets/') === 0) {
                $img = './' . $img;          // 'assets/...'  -> './assets/...'
            }
        }

        $out[] = [
            'id'         => (int)$row['id'],
            'name'       => $row['name'],
            'price'      => $row['price'],
            'img'        => $img,                 // ⬅️ کلید سازگار با createProductCard
            'created_at' => $row['created_at'],
        ];
    }

    echo json_encode($out);
    exit;
}

echo json_encode([]);
