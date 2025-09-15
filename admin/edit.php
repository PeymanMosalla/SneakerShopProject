<?php
include "../includes/db.php";
include "../includes/admin-protect.php";

if (!isset($_GET['id'])) {
    echo "Product ID is missing!";
    exit;
}

$productId = $_GET['id'];

// دریافت محصول
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Product not found!";
    exit;
}

$product = $result->fetch_assoc();

// دریافت سایزها به صورت آرایه برای نمایش در فرم
$sizes_result = $conn->query("SELECT size FROM product_sizes WHERE product_id = $productId");
$sizes_array = [];
while ($row = $sizes_result->fetch_assoc()) {
    $sizes_array[] = $row['size'];
}
$sizes_string = implode(', ', $sizes_array);

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $sizes_raw = $_POST['sizes'];
    $sizes_array = array_filter(array_map('trim', explode(',', $sizes_raw)));

    if (!empty($_FILES['image']['name'])) {
        $imageName = $_FILES['image']['name'];
        $imageTmp = $_FILES['image']['tmp_name'];
        $uploadDir = "../assets/images/";
        $uploadPath = $uploadDir . basename($imageName);
        $imgRelativePath = "./assets/images/" . basename($imageName);

        if (move_uploaded_file($imageTmp, $uploadPath)) {
            $imageToSave = $imgRelativePath;
        } else {
            $imageToSave = $product['image'];
        }
    } else {
        $imageToSave = $product['image'];
    }

    $updateSql = "UPDATE products SET name = ?, price = ?, image = ? WHERE id = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("sssi", $name, $price, $imageToSave, $productId);

    if ($updateStmt->execute()) {
        // حذف سایزهای قبلی
        $conn->query("DELETE FROM product_sizes WHERE product_id = $productId");

        // درج سایزهای جدید
        foreach ($sizes_array as $size) {
            $insertSize = $conn->prepare("INSERT INTO product_sizes (product_id, size) VALUES (?, ?)");
            $insertSize->bind_param("is", $productId, $size);
            $insertSize->execute();
            $insertSize->close();
        }

        header("Location: index.php?msg=Product updated successfully");
        exit;
    } else {
        echo "Error updating product: " . $updateStmt->error;
    }
}
?>

<!DOCTYPE html>
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/admin-edit.css">
    <link rel="stylesheet" href="../css/all.css">
    <title>Admin - Edit Product</title>
  </head>
<body>
<h1>Edit Product</h1>

<form action="" method="post" enctype="multipart/form-data">
    <label>Name:</label>
    <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required /><br/>

    <label>Price:</label>
    <input type="text" name="price" value="<?= htmlspecialchars($product['price']) ?>" required /><br/>

    <label>Sizes (comma separated):</label>
    <input type="text" name="sizes" value="<?= htmlspecialchars($sizes_string) ?>" /><br/>

    <label>Current Image:</label><br/>
    <img src="<?= str_replace('./', '../', htmlspecialchars($product['image'])) ?>" alt="Current Image" width="150"/><br/>

    <label>Change Image:</label>
    <input type="file" name="image" accept="image/*" /><br/>

    <button type="submit" name="submit">Update Product</button>
</form>

<a href="index.php" class="back-link">Back to Products List</a>
</body>
</html>
