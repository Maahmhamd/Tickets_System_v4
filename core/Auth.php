<?php
/**
 * MedDesk Pro — core/Auth.php
 * مساعد المصادقة وصلاحيات المستخدمين
 */

declare(strict_types=1);

class Auth
{
    /** الحصول على المستخدم الحالي من الجلسة */
    public static function user(): ?array
    {
        return Session::get('user');
    }

    /** هل المستخدم مسجل الدخول؟ */
    public static function check(): bool
    {
        $user = self::user();
        return $user !== null && ($user['is_active'] ?? 1) == 1;
    }

    /** هل المستخدم مسؤول؟ */
    public static function isAdmin(): bool
    {
        return self::user()['role'] ?? '' === 'admin';
    }

    /** معرّف المستخدم الحالي */
    public static function id(): int
    {
        return (int)(self::user()['id'] ?? 0);
    }

    /** إعادة التوجيه إذا لم يكن مسجلاً */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            Session::flash('error', 'يجب تسجيل الدخول أولاً.');
            redirect('index.php');
        }
    }

    /** إعادة التوجيه إذا لم يكن مسؤولاً */
    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            Session::flash('error', 'غير مصرح لك بالوصول.');
            redirect('pages/dashboard.php');
        }
    }

    /**
     * تسجيل الدخول — يُخزّن المستخدم في الجلسة
     */
    public static function login(array $user): void
    {
        Session::set('user', [
            'id'         => (int)$user['id'],
            'username'   => $user['username'],
            'full_name'  => $user['full_name'],
            'role'       => $user['role'],
            'department' => $user['department'],
            'email'      => $user['email'],
            'is_active'  => (int)$user['is_active'],
        ]);
        // تجديد Session ID عند تسجيل الدخول (أمان)
        session_regenerate_id(true);
    }

    /** تسجيل الخروج */
    public static function logout(): void
    {
        Session::destroy();
    }

    /**
     * التحقق من محاولات الدخول (Rate Limiting بسيط في الجلسة)
     */
    public static function tooManyAttempts(): bool
    {
        $attempts = Session::get('login_attempts', 0);
        $lastTime = Session::get('login_attempt_time', 0);

        // إعادة التعيين بعد فترة الحجب
        if ($lastTime && (time() - $lastTime) > LOGIN_LOCKOUT_TIME) {
            Session::delete('login_attempts');
            Session::delete('login_attempt_time');
            return false;
        }

        return $attempts >= MAX_LOGIN_ATTEMPTS;
    }

    public static function incrementAttempts(): void
    {
        $attempts = Session::get('login_attempts', 0) + 1;
        Session::set('login_attempts', $attempts);
        Session::set('login_attempt_time', time());
    }

    public static function clearAttempts(): void
    {
        Session::delete('login_attempts');
        Session::delete('login_attempt_time');
    }
}
