<?php include "../includes/admin-protect.php"; 
    include "../includes/db.php";?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/admin-add.css">
    <title>add-admin</title>
</head>
<body>
    <h1>Add Product</h1>
<form action="../includes/addProduct.php" method="POST" enctype="multipart/form-data">
  <label>Product Name:</label>
  <input type="text" name="name" required />

  <label>Price:</label>
  <input type="text" name="price" required />

  <label>Available Size:</label>
  <input type="text" name="sizes" placeholder="40,41,42...">

  <label>Product Image:</label>
  <input type="file" name="image" accept="image/*" required />

  <button type="submit" name="submit">Add Product</button>
</form>

<?php

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $sizes_raw = $_POST['sizes']; // رشته سایزها مثل "40,41,42"
    $sizes_array = array_filter(array_map('trim', explode(',', $sizes_raw)));

    $imageName = $_FILES['image']['name'];
    $imageTmp = $_FILES['image']['tmp_name'];
    $uploadDir = "../assets/images/";
    $uploadPath = $uploadDir . basename($imageName);
    $imgRelativePath = "./assets/images/" . basename($imageName);

    if (move_uploaded_file($imageTmp, $uploadPath)) {
        $sql = "INSERT INTO products (name, price, image) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $name, $price, $imgRelativePath);

        if ($stmt->execute()) {
            $product_id = $stmt->insert_id;

            // درج سایزها در جدول product_sizes
            foreach ($sizes_array as $size) {
                $insertSize = $conn->prepare("INSERT INTO product_sizes (product_id, size) VALUES (?, ?)");
                $insertSize->bind_param("is", $product_id, $size);
                $insertSize->execute();
                $insertSize->close();
            }

            header("Location: ../admin/add.php?msg=success");
            exit;
        } else {
            echo "❌ Error saving product: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "❌ Error uploading the image file.";
    }
}
?>

<?php if (isset($_GET['msg'])): ?>
    <div class="notification <?php echo $_GET['msg'] === 'success' ? 'success' : 'error'; ?>">
        <?php
        if ($_GET['msg'] === 'success') {
            echo "✅ Product added successfully!";
        } elseif ($_GET['msg'] === 'error') {
            echo "❌ Failed to add product.";
        }
        ?>
    </div>
    <script src="../assets/js/admin.js"></script>
<?php endif; ?>

</body>
</html>
