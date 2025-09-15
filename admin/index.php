<?php
session_start();

require_once('../includes/db.php');
include "../includes/admin-protect.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: ../auth/login.php");
    exit;
}

$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <link rel="stylesheet" href="../css/all.css">
    <title>Admin - Product List</title>
  </head>
  <body>

  <h1>Product Management</h1>

  <div class="links">
    <a class="web-link" href="../index.php">Go to Website</a>
    <a class="add-product" href="add.php">+ Add New Product</a>
    <a class="reports-likes" href="reports_likes.php">pupolar</a>
    <a class="reports-solds" href="reports_solds.php">sales report</a>
  </div>
  
  <table border="1" cellpadding="8" cellspacing="0">
    <thead>
      <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Name</th>
        <th>Price</th>
        <th>Sizes</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()):
        $product_id = $row['id'];
        $sizes_result = $conn->query("SELECT size FROM product_sizes WHERE product_id = $product_id");
        $sizes = [];
        while ($size_row = $sizes_result->fetch_assoc()) {
            $sizes[] = $size_row['size'];
        }
        $sizes_string = implode(', ', $sizes);
      ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><img src=".<?= $row['image'] ?>" width="180" height="120" /></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['price']) ?> $</td>
        <td><?= htmlspecialchars($sizes_string) ?></td>
        <td>
          <a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
          <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-danger">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</body>
</html>
