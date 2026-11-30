<?php

require 'db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);
    $role       = $_POST['role'];
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {

        $checkEmail = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $checkEmail->execute([$email]);

        if ($checkEmail->rowCount() > 0) {
            $message = "هذا البريد الإلكتروني مسجل بالفعل!";
        } else {

            if ($role == 'investor') {

                $stmtInv = $conn->prepare("INSERT INTO investors (first_name, last_name, email, phone, available_balance) VALUES (?, ?, ?, ?, 10000.00)");
                $stmtInv->execute([$first_name, $last_name, $email, $phone]);
                $investor_id = $conn->lastInsertId();

                $stmtUser = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, phone, role, investor_id) VALUES (?, ?, ?, ?, ?, 'investor', ?)");
                $stmtUser->execute([$first_name, $last_name, $email, $password, $phone, $investor_id]);

            } elseif ($role == 'entrepreneur') {

                $stmtEnt = $conn->prepare("INSERT INTO entrepreneurs (first_name, last_name, email, phone) VALUES (?, ?, ?, ?)");
                $stmtEnt->execute([$first_name, $last_name, $email, $phone]);
                $entrepreneur_id = $conn->lastInsertId();

                $stmtUser = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, phone, role, entrepreneur_id) VALUES (?, ?, ?, ?, ?, 'entrepreneur', ?)");
                $stmtUser->execute([$first_name, $last_name, $email, $password, $phone, $entrepreneur_id]);
            }

            $message = "تم إنشاء الحساب بنجاح! يمكنك تسجيل الدخول الآن.";
        }
    } catch (PDOException $e) {
        $message = "حدث خطأ: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب جديد - منصة التمويل الذكي</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .auth-box {
            max-width: 450px;
            margin: 40px auto;
            background-color: #1e293b;
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #334155;
        }
        .auth-box h2 { color: #38bdf8; margin-bottom: 20px; text-align: center; }
        .auth-box input, .auth-box select {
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
        .msg { text-align: center; margin-bottom: 15px; color: #38bdf8; font-weight: bold; }
        .link-text { text-align: center; margin-top: 15px; color: #94a3b8; }
        .link-text a { color: #38bdf8; text-decoration: none; }
    </style>
</head>
<body>

    <div class="auth-box">
        <h2>إنشاء حساب جديد</h2>

        <?php if ($message != ""): ?>
            <p class="msg"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="text" name="first_name" placeholder="الاسم الأول" required>
            <input type="text" name="last_name" placeholder="اسم العائلة" required>
            <input type="email" name="email" placeholder="البريد الإلكتروني" required>
            <input type="text" name="phone" placeholder="رقم الهاتف" required>
            <input type="password" name="password" placeholder="كلمة المرور" required>
            
            <select name="role" required>
                <option value="">-- اختر نوع الحساب --</option>
                <option value="investor">مستثمر / داعم للمشاريع</option>
                <option value="entrepreneur">صاحب مشروع</option>
            </select>

            <button type="submit">إنشاء الحساب</button>
        </form>

        <p class="link-text">لديك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a></p>
        <p class="link-text"><a href="index.php">العودة للرئيسية</a></p>
    </div>

</body>
</html>