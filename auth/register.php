<?php
session_start();
include "../includes/db.php";

$error = "";
$success = "";

if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // بررسی تطابق رمزها
    if ($password !== $confirmPassword) {
        $error = "❌ Passwords do not match!";
    } else {
        // هش کردن رمز
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // فقط اگر ایمیل خاصی بود admin بشه
        $role = ($email === 'admin@example.com') ? 'admin' : 'user';

        // بررسی وجود ایمیل (اختیاری)
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "❌ Email is already registered.";
        } else {
            // درج کاربر جدید
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $email, $hashedPassword, $role);

            if ($stmt->execute()) {
                $success = "✅ Registration successful! Redirecting to login...";
                header("Refresh: 2; url=login.php");
                exit;
            } else {
                $error = "❌ Error during registration: " . $stmt->error;
            }

            $stmt->close();
        }

        $check->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="../assets/css/signUp.css">
</head>
<body>
    <div class="form-container">
        
        <?php if (!empty($error)): ?>
            <p style="color:red;"><?= $error ?></p>
            <?php elseif (!empty($success)): ?>
                <p style="color:green;"><?= $success ?></p>
                <?php endif; ?>
                
        <form method="post" action="">
            <div class="container-input">
                <div class="logo-icon"></div>
                <h1 class="register-h1">- Register -</h1>
                <h3>enter your username , email and create password to join us</h3>
            </div>
            <div class="container-input">
                <input type="text" name="username" required />
                <label>Username *</label>
            </div>
            <div class="container-input">
                <input type="email" name="email" required />
                <label>Email *</label>
            </div>
            <div class="container-input">
                <input type="password" name="password" required />
                <label>Password *</label>
            </div>
            <div class="container-input">
                <input type="password" name="confirm_password" required />
                <label>Confirm Password *</label>
            </div>

            <div class="button-container">
                <button type="submit" class="register-button" name="submit">Register</button>
                <span class="span-to-link">if you have already logged in , go to the <a class="login-link" href="./login.php">login</a></span>
            </div>
        </form>
    </div>
</body>
</html>
