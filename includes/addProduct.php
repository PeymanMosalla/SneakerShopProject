<?php
include "db.php";

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $sizes_raw = $_POST['sizes']; // "40,41,42"
    $sizes_array = array_filter(array_map('trim', explode(',', $sizes_raw)));

    $imageName = $_FILES['image']['name'];
    $imageTmp = $_FILES['image']['tmp_name'];
    $uploadDir = "../assets/images/";
    $uploadPath = $uploadDir . basename($imageName);
    $imgRelativePath = "./assets/images/" . basename($imageName);

    if (move_uploaded_file($imageTmp, $uploadPath)) {
        // ذخیره محصول در جدول products
        $sql = "INSERT INTO products (name, price, image) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $name, $price, $imgRelativePath);

        if ($stmt->execute()) {
            $product_id = $stmt->insert_id; // گرفتن ID محصول ذخیره شده

            // ذخیره هر سایز در جدول product_sizes
            foreach ($sizes_array as $size) {
                $sizeStmt = $conn->prepare("INSERT INTO product_sizes (product_id, size) VALUES (?, ?)");
                $sizeStmt->bind_param("is", $product_id, $size);
                $sizeStmt->execute();
                $sizeStmt->close();
            }

            header("Location: ../admin/add.php?msg=success");
            exit;
        } else {
            echo " Error saving product: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo " Error uploading the image file.";
    }
}
?>
