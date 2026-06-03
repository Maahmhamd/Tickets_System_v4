<?php
require_once __DIR__ . '/../core/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../index.php');
}

$username = clean($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// التحقق من المحاولات المتكررة
if (Auth::tooManyAttempts()) {
    Session::flash('error', 'لقد تجاوزت عدد المحاولات المسموح. حاول بعد 15 دقيقة.');
    redirect('../index.php');
}

// البحث عن المستخدم
$user = Database::fetchOne(
    'SELECT id, username, password, full_name, role, department, email, is_active 
     FROM users WHERE username = ? AND is_active = 1',
    [$username]
);

if (!$user || !password_verify($password, $user['password'])) {
    Auth::incrementAttempts();
    Session::flash('error', 'اسم المستخدم أو كلمة المرور غير صحيحة.');
    redirect('../index.php');
}

// تسجيل الدخول بنجاح
Auth::clearAttempts();
Auth::login($user);
logActivity($user['id'], 'login', 'تسجيل دخول ناجح');
Session::flash('success', 'مرحباً بك ' . $user['full_name']);

redirect('dashboard.php');