<?php
/**
 * MedDesk Pro — index.php
 * صفحة تسجيل الدخول الرئيسية
 */

require_once __DIR__ . '/core/bootstrap.php';

// إذا كان المستخدم مسجلاً بالفعل، انتقل إلى لوحة التحكم
if (Auth::check()) {
    redirect('pages/dashboard.php');
}

$error = Session::flash('error');
$success = Session::flash('success');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دخول — MedDesk</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js" defer></script>
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="login-body">
    <div class="ll">
        <div class="ll-logo">
            <div class="ll-logo-icon"><i data-lucide="activity"></i></div>
            <div>
                <div class="ll-logo-name">MedDesk Pro</div>
                <div class="ll-logo-sub">نظام تذاكر الصيانة التقنية</div>
            </div>
        </div>
        <h1>إدارة <span>تذاكر الصيانة</span><br>لمستشفيات المستقبل</h1>
        <p>نظام متكامل لإدارة الأعطال والصيانة في المستشفيات والمراكز الطبية</p>
        <div class="lfeats">
            <div class="lf"><div class="lf-dot"><i data-lucide="zap"></i></div>تتبع التذاكر العاجلة فورياً</div>
            <div class="lf"><div class="lf-dot"><i data-lucide="bar-chart-3"></i></div>تحليلات وتقارير ذكية</div>
            <div class="lf"><div class="lf-dot"><i data-lucide="shield-check"></i></div>صلاحيات متعددة للمستخدمين</div>
        </div>
    </div>
    <div class="lr">
        <div class="lcard">
            <h2>تسجيل الدخول</h2>
            <p>أدخل بياناتك للدخول إلى النظام</p>
            
            <?php if ($error): ?>
                <div class="al al-err"><i data-lucide="alert-circle"></i><?= e($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="al al-ok"><i data-lucide="check-circle-2"></i><?= e($success) ?></div>
            <?php endif; ?>
            
            <form method="POST" action="pages/login.php">
                <div class="lfg">
                    <label class="ll2"><i data-lucide="user"></i> اسم المستخدم</label>
                    <input type="text" name="username" class="li2" required autofocus>
                </div>
                <div class="lfg">
                    <label class="ll2"><i data-lucide="lock"></i> كلمة المرور</label>
                    <input type="password" name="password" class="li2" required>
                </div>
                <button type="submit" class="btn bp" style="width:100%; justify-content:center; margin-top:1rem">
                    <i data-lucide="log-in"></i> دخول
                </button>
            </form>
            
            <div class="demo">
                <div class="demo-t"><i data-lucide="info"></i> بيانات تجريبية</div>
                <div class="dr"><strong>مسؤول:</strong> admin / password123</div>
                <div class="dr"><strong>موظف:</strong> john / password123</div>
                <div class="dr"><strong>موظف:</strong> sarah / password123</div>
            </div>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>