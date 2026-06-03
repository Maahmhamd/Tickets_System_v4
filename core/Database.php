<?php
/**
 * MedDesk Pro — core/Database.php
 * اتصال قاعدة البيانات — PDO Singleton محسّن للأداء
 *
 * مميزات الأداء:
 *  - اتصال واحد طول دورة الطلب (Singleton)
 *  - Prepared Statements مُعاد استخدامها (Statement Cache)
 *  - ATTR_EMULATE_PREPARES = false للأمان والسرعة
 *  - Persistent connections اختياري عند الحاجة
 */

declare(strict_types=1);

class Database
{
    private static ?PDO $instance = null;

    /** مخزن Prepared Statements المُعادة الاستخدام */
    private static array $stmtCache = [];

    // ── منع إنشاء نسخ ───────────────────────────────────────
    private function __construct() {}
    private function __clone() {}

    /**
     * الحصول على اتصال PDO — Singleton
     */
    public static function getInstance(): PDO
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,   // أمان + أداء أفضل
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci,
                                                 time_zone = '+00:00',
                                                 sql_mode = 'STRICT_TRANS_TABLES'",
            // تحسينات الأداء لـ MySQL
            PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true,
        ];

        try {
            self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            self::fatalError($e->getMessage());
        }

        return self::$instance;
    }

    /**
     * تنفيذ استعلام مع Prepared Statement مُعاد الاستخدام
     * يقلل التحميل على MySQL بشكل كبير مع 200+ مستخدم
     */
    public static function query(string $sql, array $params = []): PDOStatement
    {
        $pdo = self::getInstance();

        // إعادة استخدام Prepared Statement إن وُجد
        $hash = md5($sql);
        if (!isset(self::$stmtCache[$hash])) {
            self::$stmtCache[$hash] = $pdo->prepare($sql);
        }

        try {
            self::$stmtCache[$hash]->execute($params);
        } catch (PDOException $e) {
            if (DEV_MODE) {
                throw $e;
            }
            error_log('[MedDesk DB Error] ' . $e->getMessage() . ' | SQL: ' . $sql);
            self::fatalError('خطأ في قاعدة البيانات. يرجى المحاولة لاحقاً.');
        }

        return self::$stmtCache[$hash];
    }

    /**
     * جلب صف واحد
     */
    public static function fetchOne(string $sql, array $params = []): array|false
    {
        return self::query($sql, $params)->fetch();
    }

    /**
     * جلب جميع الصفوف
     */
    public static function fetchAll(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    /**
     * جلب قيمة واحدة (العمود الأول)
     */
    public static function fetchColumn(string $sql, array $params = []): mixed
    {
        return self::query($sql, $params)->fetchColumn();
    }

    /**
     * INSERT / UPDATE / DELETE — إرجاع عدد الصفوف المتأثرة
     */
    public static function execute(string $sql, array $params = []): int
    {
        return self::query($sql, $params)->rowCount();
    }

    /**
     * آخر ID مُدرج
     */
    public static function lastInsertId(): string
    {
        return self::getInstance()->lastInsertId();
    }

    /**
     * Transaction helpers
     */
    public static function beginTransaction(): void
    {
        self::getInstance()->beginTransaction();
    }

    public static function commit(): void
    {
        self::getInstance()->commit();
    }

    public static function rollback(): void
    {
        if (self::getInstance()->inTransaction()) {
            self::getInstance()->rollBack();
        }
    }

    /**
     * رسالة خطأ فادح
     */
    private static function fatalError(string $msg): never
    {
        http_response_code(503);
        $safe = DEV_MODE ? htmlspecialchars($msg) : 'خطأ في الخادم. يرجى التواصل مع المسؤول.';
        die(<<<HTML
        <!DOCTYPE html><html dir="rtl" lang="ar">
        <head><meta charset="UTF-8"><title>خطأ في الاتصال</title>
        <style>body{font-family:Tahoma;display:flex;justify-content:center;align-items:center;min-height:100vh;background:#f8f9fa;margin:0}
        .box{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:2.5rem;max-width:500px;text-align:center;box-shadow:0 4px 20px rgba(0,0,0,.08)}
        h2{color:#dc2626;margin-bottom:1rem}p{color:#64748b;font-size:.9rem;line-height:1.6}</style></head>
        <body><div class="box"><h2>⚠ تعذّر الاتصال بقاعدة البيانات</h2>
        <p>$safe</p><p><strong>تأكد من:</strong><br>1. تشغيل MySQL في XAMPP<br>2. استيراد ملف <code>database/meddesk.sql</code><br>3. صحة إعدادات <code>config/config.php</code></p></div></body></html>
        HTML);
    }
}
