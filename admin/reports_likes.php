<?php
require_once "../includes/db.php"; // اتصال به دیتابیس

// کوئری گرفتن تعداد لایک‌ها برای هر محصول
$sql = "
    SELECT p.id, p.name, COUNT(l.id) AS like_count
    FROM products p
    LEFT JOIN user_likes l ON p.id = l.product_id
    GROUP BY p.id, p.name
    ORDER BY like_count DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Reports</title>
    <link rel="stylesheet" href="../assets/css/admin-style.css">
</head>
<body>
    <div class="report-title">
        <h2>Reports - Product Likes</h2>
    </div>

    <table class="report-table" border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Product ID</th>
                <th>Name</th>
                <th>Total Likes</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= $row['like_count'] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
