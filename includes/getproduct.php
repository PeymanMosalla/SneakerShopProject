<?php
header("Content-Type: application/json");

// اتصال به دیتابیس
$conn = new mysqli("localhost", "root", "", "sneaker_shop");

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed."]);
    exit();
}

// اگر id ست شده بود (برای صفحه تک محصولی)
if (isset($_GET["id"])) {
    $id = intval($_GET["id"]);
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {

        // گرفتن سایزها از جدول product_sizes
        $sizes_query = $conn->prepare("SELECT size FROM product_sizes WHERE product_id = ?");
        $sizes_query->bind_param("i", $id);
        $sizes_query->execute();
        $sizes_result = $sizes_query->get_result();
        $sizes = [];
        while ($s = $sizes_result->fetch_assoc()) {
            $sizes[] = $s['size'];
        }

        $product = [
            "id" => $row["id"],
            "name" => $row["name"],
            "price" => $row["price"],
            "sizes" => $sizes,
            "img" => $row["image"],
            "created_at" => $row["created_at"]
        ];
        
        echo json_encode($product);
    } else {
        http_response_code(404);
        echo json_encode(["error" => "Product not found."]);
    }

    $stmt->close();
    $conn->close();
    exit();
}

// در غیر این صورت، همه محصولات را برگردان
$sql = "SELECT * FROM products";
$result = $conn->query($sql);

$products = [];

while ($row = $result->fetch_assoc()) {

    // گرفتن سایزهای هر محصول
    $sizes_query = $conn->prepare("SELECT size FROM product_sizes WHERE product_id = ?");
    $sizes_query->bind_param("i", $row['id']);
    $sizes_query->execute();
    $sizes_result = $sizes_query->get_result();
    $sizes = [];
    while ($s = $sizes_result->fetch_assoc()) {
        $sizes[] = $s['size'];
    }

    $products[] = [
        "id" => $row["id"],
        "name" => $row["name"],
        "price" => $row["price"],
        "sizes" => $sizes,
        "img" => $row["image"],
        "created_at" => $row["created_at"]
    ];
}

echo json_encode($products);
$conn->close();
?>
