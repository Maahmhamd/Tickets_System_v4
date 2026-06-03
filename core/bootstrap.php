<?php
/**
 * MedDesk Pro — core/bootstrap.php
 * نقطة التهيئة المركزية — تُضمَّن في كل صفحة
 *
 * يحمّل: الإعدادات → قاعدة البيانات → الجلسة → المساعدات
 */

declare(strict_types=1);

// ── الأخطاء ─────────────────────────────────────────────────
if (!defined('DEV_MODE')) {
    // قبل تحميل الإعدادات، افتراضي
    ini_set('display_errors', '0');
    error_reporting(0);
}

// ── تحميل الإعدادات ──────────────────────────────────────────
$configPath = __DIR__ . '/../config/config.php';
if (!file_exists($configPath)) {
    die('<div style="font-family:Tahoma;padding:2rem;color:#dc2626">
        ملف الإعدادات غير موجود: config/config.php</div>');
}
require_once $configPath;

// ── ضبط الأخطاء حسب الوضع ───────────────────────────────────
if (DEV_MODE) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
    ini_set('log_errors', '1');
    ini_set('error_log', ROOT_PATH . '/logs/error.log');
}

// ── ضبط الترميز والمنطقة الزمنية ────────────────────────────
mb_internal_encoding('UTF-8');
date_default_timezone_set('Asia/Riyadh');

// ── تحميل Classes الأساسية ───────────────────────────────────
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Session.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/helpers.php';

// ── بدء الجلسة ───────────────────────────────────────────────
Session::start();

// ── ترويسات الأمان ───────────────────────────────────────────
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Content-Type: text/html; charset=UTF-8');
