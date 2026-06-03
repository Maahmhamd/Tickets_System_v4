<?php
/**
 * MedDesk Pro — config/config.php
 * الإعدادات الرئيسية للنظام
 * ─────────────────────────────
 * عدّل هذا الملف فقط عند نقل المشروع لخادم آخر
 */

// ── قاعدة البيانات ──────────────────────────────────────────
define('DB_HOST',    'localhost');
define('DB_PORT',    '3306');
define('DB_NAME',    'meddesk_ar');
define('DB_USER',    'root');
define('DB_PASS',    '');               // XAMPP default = فارغ
define('DB_CHARSET', 'utf8mb4');

// ── مسارات المشروع ──────────────────────────────────────────
define('ROOT_PATH', dirname(__DIR__));       // مسار الجذر على الخادم
define('BASE_URL',  '');                     // اتركه فارغاً لـ XAMPP المحلي
                                             // مثال للسيرفر: 'https://yoursite.com'

// ── الجلسات ─────────────────────────────────────────────────
define('SESSION_NAME',     'MEDDESK_SESS');
define('SESSION_LIFETIME', 7200);           // ثانية = ساعتان

// ── الصفحات ─────────────────────────────────────────────────
define('ITEMS_PER_PAGE', 20);               // عدد التذاكر في كل صفحة

// ── الأمان ──────────────────────────────────────────────────
define('CSRF_TOKEN_NAME', '_csrf');
define('MAX_LOGIN_ATTEMPTS', 5);            // محاولات تسجيل دخول قبل الحجب
define('LOGIN_LOCKOUT_TIME', 900);          // 15 دقيقة حجب بعد تجاوز المحاولات

// ── كاش الاستعلامات (مُدة بالثواني، 0 = مُعطّل) ─────────────
define('QUERY_CACHE_TTL', 60);

// ── وضع التطوير (false في الإنتاج) ─────────────────────────
define('DEV_MODE', true);
