<?php

session_start();
require 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']         = $user['user_id'];
        $_SESSION['first_name']      = $user['first_name'];
        $_SESSION['role']            = $user['role'];
        $_SESSION['investor_id']     = $user['investor_id'];
        $_SESSION['entrepreneur_id'] = $user['entrepreneur_id'];

        header("Location: index.php");
        exit;
    } else {
        $error = "البريد الإلكتروني أو كلمة المرور غير صحيحة!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول - منصة التمويل الذكي</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .auth-box {
            max-width: 420px;
            margin: 60px auto;
            background-color: #1e293b;
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #334155;
        }
        .auth-box h2 { color: #38bdf8; margin-bottom: 20px; text-align: center; }
        .auth-box input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #334155;
            background-color: #0f172a;
            color: #f8fafc;
            font-size: 15px;
        }
        .auth-box button { width: 100%; padding: 12px; font-size: 16px; }
        .error-msg { text-align: center; margin-bottom: 15px; color: #f87171; font-weight: bold; }
        .link-text { text-align: center; margin-top: 15px; color: #94a3b8; }
        .link-text a { color: #38bdf8; text-decoration: none; }
    </style>
</head>
<body>

    <div class="auth-box">
        <h2>تسجيل الدخول</h2>

        <?php if ($error != ""): ?>
            <p class="error-msg"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="email" name="email" placeholder="البريد الإلكتروني" required>
            <input type="password" name="password" placeholder="كلمة المرور" required>
            <button type="submit">دخول</button>
        </form>

        <p class="link-text">ليس لديك حساب؟ <a href="register.php">إنشاء حساب جديد</a></p>
        <p class="link-text"><a href="index.php">العودة للرئيسية</a></p>
    </div>

</body>
</html>
