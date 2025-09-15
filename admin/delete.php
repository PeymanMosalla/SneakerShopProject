<?php
include "../includes/db.php";
include "../includes/admin-protect.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // آماده‌سازی و اجرای دستور حذف
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // حذف موفق، بازگشت به صفحه مدیریت محصولات
        header("Location: index.php?msg=deleted");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "Invalid product ID.";
}
?>
