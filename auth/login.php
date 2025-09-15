<?php
session_start();
session_unset(); // پاک کردن متغیرهای session قبلی
session_destroy(); // حذف session قبلی
session_start(); // شروع session جدید از صفر

include "../includes/db.php";

// اگر کاربر قبلاً لاگین کرده بود، مستقیماً هدایت شود
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: ../admin/index.php");
        exit;
    } else {
        header("Location: ../index.php");
        exit;
    }
}

// فقط وقتی فرم ارسال شد پردازش را انجام بده
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $username, $hashedPassword, $role);
        $stmt->fetch();

        if (password_verify($password, $hashedPassword)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;

            // اگر مسیر قبلی ذخیره شده بود
            if (isset($_SESSION['redirect_after_login'])) {
                $redirectTo = $_SESSION['redirect_after_login'];
                unset($_SESSION['redirect_after_login']);
                header("Location: " . $redirectTo);
                exit;
            }

            // مسیر پیش‌فرض بر اساس نقش
            if ($role === 'admin') {
                header("Location: ../admin/index.php");
            } else {
                header("Location: ../index.php");
            }
            exit;
        } else {
            $error = "❌ Incorrect password.";
        }
    } else {
        $error = "❌ No user found with that email.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
    <div class="form-container">
        <h2>Login</h2>
        <?php if (!empty($error)) echo "<p style='color: red;'>$error</p>"; ?>
        <form method="POST" action="">
        <div class="container-input">
                <input type="email" name="email" required />
                <label>Email *</label>
            </div>
            <div class="container-input">
                <input type="password" name="password" required />
                <label>Password *</label>
            </div>
            <div class="button-container">
                <button type="submit" class="register-button" name="submit">Login</button>
                <span class="span-to-link">if you need to signup , go to the <a class="login-link" href="./register.php">sign-Up</a></span>
            </div>
        </form>
    
        <!-- <form action="./logout.php" method="post" class="logout">
            <button type="submit" class="logout-btn">LOGOUT</button>
        </form> -->
    </div>

</body>
</html>
