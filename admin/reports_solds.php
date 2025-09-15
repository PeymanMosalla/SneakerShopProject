<?php
require_once "../includes/db.php"; // اتصال به دیتابیس

$sql = "
SELECT 
    p.id AS product_id,
    p.name AS product_name,
    SUM(c.quantity) AS total_sold,
    SUM(c.quantity * p.price) AS total_revenue
FROM cart c
JOIN products p ON c.product_id = p.id
GROUP BY p.id, p.name
ORDER BY total_revenue DESC;
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Report</title>
    <link rel="stylesheet" href="../assets/css/admin-style.css">
</head>
<body>
    <div class="report-title">
        <h2>Reports - Product Sales</h2>
        <a class="report-link" href="./report_sales_date.php">reports by date</a>
    </div>
    <table class="report-table" border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Product ID</th>
                <th>Name</th>
                <th>Total Sold</th>
                <th>Total Revenue</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['product_id'] ?></td>
                    <td><?= htmlspecialchars($row['product_name']) ?></td>
                    <td><?= $row['total_sold'] ?? 0 ?></td>
                    <td><?= $row['total_revenue'] ?? 0 ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
