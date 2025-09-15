<?php
require_once "../includes/db.php"; // اتصال به دیتابیس

// مقدار پیشفرض: هیچ فیلتری اعمال نشه
$start_date = "";
$end_date = "";
$sales = [];

if (isset($_POST['filter'])) {
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    if (!empty($start_date) && !empty($end_date)) {
        $sql = "
            SELECT 
                p.id AS product_id,
                p.name AS product_name,
                SUM(c.quantity) AS total_sold,
                SUM(c.quantity * p.price) AS total_revenue
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.added_at BETWEEN '$start_date' AND '$end_date'
            GROUP BY p.id, p.name
            ORDER BY total_revenue DESC
        ";

        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $sales[] = $row;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Report by Date</title>
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f8f8;
            padding: 20px;
        }
        h1 {
            margin-bottom: 20px;
        }
        form {
            background: #fff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        input[type="date"] {
            padding: 5px;
            margin: 0 10px 0 0;
        }
        button {
            padding: 6px 15px;
            background: #b00202;
            border: none;
            color: white;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #900000;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background: #ebe7e7;
        }
    </style>
</head>
<body>
    <h1>Sales Report (By Date Range)</h1>

    <!-- فرم انتخاب بازه -->
    <form method="POST">
        <label>Start Date:</label>
        <input type="date" name="start_date" value="<?= $start_date ?>" required>
        <label>End Date:</label>
        <input type="date" name="end_date" value="<?= $end_date ?>" required>
        <button type="submit" name="filter">Filter</button>
    </form>

    <!-- جدول نتایج -->
    <?php if (!empty($sales)) : ?>
        <table>
            <tr>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Total Sold</th>
                <th>Total Revenue</th>
            </tr>
            <?php foreach ($sales as $row) : ?>
                <tr>
                    <td><?= $row['product_id'] ?></td>
                    <td><?= $row['product_name'] ?></td>
                    <td><?= $row['total_sold'] ?></td>
                    <td>$<?= number_format($row['total_revenue'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>

            </tr>
        </table>
    <?php elseif (isset($_POST['filter'])) : ?>
        <p>No sales found in this date range.</p>
    <?php endif; ?>

</body>
</html>
