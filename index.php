<?php
session_start();
?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة التمويل الجماعي الذكي</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h2>منصة استثمار</h2>
        <nav>
            <button>الرئيسية</button>
            <button>المشاريع</button>
            <button>المحفظة</button>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span style="color: #38bdf8; margin-left: 10px;">أهلاً، <?php echo htmlspecialchars($_SESSION['first_name']); ?></span>
                <a href="logout.php"><button>تسجيل الخروج</button></a>
            <?php else: ?>
                <a href="login.php"><button>تسجيل الدخول</button></a>
            <?php endif; ?>
        </nav>
    </header>

    <section>
        <h2>استثمر في المستقبل أو نمي مشروعك اليوم</h2>
        <p>منصة ذكية تربط أصحاب المشاريع الصغيرة بالمستثمرين لتقديم تمويل ميسر وتمويل جماعي آمن.</p>
        <button>ابدأ الاستثمار الآن</button>
        <button>أضف مشروعك</button>
    </section>

    <hr>

    <section>
        <h2>المشاريع المتاحة للتمويل</h2>
        <div class="card-container">

            <div class="card">
                <h3>مشروع: تطبيق توصيل الطلبات الذكي</h3>
                <p>هدف التمويل: 50,000 جنيه</p>
                <p id="text-1">تم جمع: 20,000 جنيه (40%)</p>
                <div class="progress-bar">
                    <div id="progress-1" class="progress-fill" style="width: 40%;"></div>
                </div>
                <button onclick="donateToProject('text-1', 'progress-1', 20000, 50000)">ادعم هذا المشروع</button>
            </div>

            <div class="card">
                <h3>مشروع: متجر إلكتروني للمنتجات اليدوية</h3>
                <p>هدف التمويل: 150,000 جنيه</p>
                <p id="text-2">تم جمع: 90,000 جنيه (60%)</p>
                <div class="progress-bar">
                    <div id="progress-2" class="progress-fill" style="width: 60%;"></div>
                </div>
                <button onclick="donateToProject('text-2', 'progress-2', 90000, 150000)">ادعم هذا المشروع</button>
            </div>

        </div>
    </section>

    <div id="donation-modal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <h3>ادعم هذا المشروع</h3>
        <p>أدخل المبلغ الذي ترغب في المساهمة به:</p>
        <input type="number" id="modal-amount-input" placeholder="المبلغ بالجنيه" min="1">
        <div class="modal-actions">
            <button onclick="confirmDonation()">تأكيد الدعم</button>
            <button class="cancel-btn" onclick="closeModal()">إلغاء</button>
        </div>
    </div>
</div>

    <script src="./script.js"></script>

</body>

</html>
