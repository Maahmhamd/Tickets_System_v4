<?php
/**
 * MedDesk Pro — core/Session.php
 * إدارة الجلسات بأمان وكفاءة
 */

declare(strict_types=1);

class Session
{
    private static bool $started = false;

    public static function start(): void
    {
        if (self::$started || session_status() === PHP_SESSION_ACTIVE) {
            self::$started = true;
            return;
        }

        // إعدادات الجلسة الآمنة
        ini_set('session.cookie_httponly',  '1');
        ini_set('session.use_strict_mode',  '1');
        ini_set('session.cookie_samesite', 'Lax');
        ini_set('session.gc_maxlifetime',  (string)SESSION_LIFETIME);

        session_name(SESSION_NAME);
        session_start();
        self::$started = true;

        // تجديد ID الجلسة كل 30 دقيقة (حماية Session Fixation)
        if (!isset($_SESSION['_last_regen']) ||
            time() - $_SESSION['_last_regen'] > 1800) {
            session_regenerate_id(true);
            $_SESSION['_last_regen'] = time();
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    public static function delete(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public static function flash(string $key, ?string $value = null): mixed
    {
        if ($value !== null) {
            $_SESSION['_flash'][$key] = $value;
            return null;
        }
        $val = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $val;
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        self::$started = false;
    }

    // ── CSRF Token ───────────────────────────────────────────
    public static function csrfToken(): string
    {
        if (!isset($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function verifyCsrf(string $token): bool
    {
        return isset($_SESSION['_csrf']) &&
               hash_equals($_SESSION['_csrf'], $token);
    }
}
