-- ============================================================
--  MedDesk Pro — Hospital IT & Maintenance Ticketing System
--  قاعدة البيانات — استوردها في phpMyAdmin مرة واحدة
--  File: database/meddesk.sql
--  Import: phpMyAdmin → Import → اختر هذا الملف → Go
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ── إنشاء قاعدة البيانات ───────────────────────────────────
CREATE DATABASE IF NOT EXISTS `meddesk_ar`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `meddesk_ar`;

-- ══════════════════════════════════════════════════════════
--  جدول المستخدمين
-- ══════════════════════════════════════════════════════════
CREATE TABLE IF NOT EXISTS `users` (
    `id`            INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `username`      VARCHAR(60)     NOT NULL,
    `password`      VARCHAR(255)    NOT NULL,
    `full_name`     VARCHAR(120)    NOT NULL,
    `role`          ENUM('admin','staff') NOT NULL DEFAULT 'staff',
    `department`    VARCHAR(100)    DEFAULT NULL,
    `email`         VARCHAR(150)    DEFAULT NULL,
    `phone`         VARCHAR(40)     DEFAULT NULL,
    `is_active`     TINYINT(1)      NOT NULL DEFAULT 1,
    `last_login`    DATETIME        DEFAULT NULL,
    `created_at`    DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_username` (`username`),
    KEY `idx_role` (`role`),
    KEY `idx_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ══════════════════════════════════════════════════════════
--  جدول التذاكر
-- ══════════════════════════════════════════════════════════
CREATE TABLE IF NOT EXISTS `tickets` (
    `id`              INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `ticket_no`       VARCHAR(12)     NOT NULL,
    `user_id`         INT UNSIGNED    NOT NULL,
    `department`      VARCHAR(100)    NOT NULL,
    `issue_type`      VARCHAR(100)    NOT NULL,
    `priority`        ENUM('Urgent','High','Normal','Low') NOT NULL DEFAULT 'Normal',
    `status`          ENUM('New','In Progress','Resolved','Closed') NOT NULL DEFAULT 'New',
    `is_active`       TINYINT(1)      NOT NULL DEFAULT 1,
    `location`        VARCHAR(150)    DEFAULT NULL,
    `description`     TEXT            NOT NULL,
    `contact_phone`   VARCHAR(40)     DEFAULT NULL,
    `contact_email`   VARCHAR(150)    DEFAULT NULL,
    `resolved_at`     DATETIME        DEFAULT NULL,
    `created_at`      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_ticket_no` (`ticket_no`),
    KEY `idx_user`      (`user_id`),
    KEY `idx_status`    (`status`),
    KEY `idx_priority`  (`priority`),
    KEY `idx_active`    (`is_active`),
    KEY `idx_created`   (`created_at`),
    KEY `idx_dept`      (`department`(50)),
    CONSTRAINT `fk_ticket_user` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ══════════════════════════════════════════════════════════
--  جدول التعليقات
-- ══════════════════════════════════════════════════════════
CREATE TABLE IF NOT EXISTS `comments` (
    `id`          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `ticket_id`   INT UNSIGNED    NOT NULL,
    `user_id`     INT UNSIGNED    NOT NULL,
    `body`        TEXT            NOT NULL,
    `created_at`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_ticket` (`ticket_id`),
    CONSTRAINT `fk_comment_ticket` FOREIGN KEY (`ticket_id`)
        REFERENCES `tickets` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_comment_user` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ══════════════════════════════════════════════════════════
--  سجل النشاط
-- ══════════════════════════════════════════════════════════
CREATE TABLE IF NOT EXISTS `activity_log` (
    `id`          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `user_id`     INT UNSIGNED    DEFAULT NULL,
    `action`      VARCHAR(60)     NOT NULL,
    `detail`      TEXT            DEFAULT NULL,
    `ip_address`  VARCHAR(45)     DEFAULT NULL,
    `created_at`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_user`    (`user_id`),
    KEY `idx_action`  (`action`),
    KEY `idx_created` (`created_at`),
    CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ══════════════════════════════════════════════════════════
--  جلسات المستخدمين (لـ session لقواعد بيانات متعددة)
-- ══════════════════════════════════════════════════════════
CREATE TABLE IF NOT EXISTS `sessions` (
    `id`           VARCHAR(128)    NOT NULL,
    `user_id`      INT UNSIGNED    DEFAULT NULL,
    `payload`      MEDIUMTEXT      NOT NULL,
    `last_activity` INT UNSIGNED   NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_user`     (`user_id`),
    KEY `idx_activity` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ══════════════════════════════════════════════════════════
--  إعدادات النظام
-- ══════════════════════════════════════════════════════════
CREATE TABLE IF NOT EXISTS `settings` (
    `key`    VARCHAR(100) NOT NULL,
    `value`  TEXT         DEFAULT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ══════════════════════════════════════════════════════════
--  بيانات افتراضية — الإعدادات
-- ══════════════════════════════════════════════════════════
INSERT IGNORE INTO `settings` (`key`, `value`) VALUES
('app_name',       'MedDesk'),
('app_lang',       'ar'),
('items_per_page', '20'),
('session_lifetime','120');

-- ══════════════════════════════════════════════════════════
--  بيانات افتراضية — المستخدمون
--  كلمة المرور لجميع الحسابات: password123
-- ══════════════════════════════════════════════════════════
INSERT IGNORE INTO `users`
    (`username`, `password`, `full_name`, `role`, `department`, `email`)
VALUES
    ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
     'د. مدير النظام',  'admin', 'قسم IT',            'admin@hospital.com'),
    ('john',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
     'جون دو',           'staff', 'طوارئ (ER)',         'john@hospital.com'),
    ('sarah', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
     'د. سارة كيم',      'staff', 'العناية المركزة',    'sarah@hospital.com'),
    ('omar',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
     'تق. عمر حسن',      'staff', 'الأشعة',            'omar@hospital.com');

-- ══════════════════════════════════════════════════════════
--  بيانات تجريبية — التذاكر
-- ══════════════════════════════════════════════════════════
INSERT IGNORE INTO `tickets`
    (`ticket_no`,`user_id`,`department`,`issue_type`,`priority`,`status`,`location`,`description`)
VALUES
    ('TK-A1B2C3',2,'طوارئ (ER)',      'عطل جهاز طبي',           'Urgent','In Progress','قاعة الطوارئ 3',       'جهاز التنفس الصناعي رقم 3 يعرض كود خطأ E-204 ويفشل في المعايرة. يتم التعامل مع المريض يدوياً.'),
    ('TK-D4E5F6',3,'الأشعة',          'خطأ برنامجي / نظام',     'High',  'New',         'قاعة الأشعة A',        'برنامج PACS يتعطل عند تحميل صور CT أكبر من 500MB. بدأت المشكلة بعد تحديث الخادم.'),
    ('TK-G7H8I9',3,'العناية المركزة', 'شبكة / اتصال',           'High',  'New',         'الطابق الرابع ICU',    'نظام مراقبة المرضى يفقد الاتصال بمحطة التمريض كل 20-30 دقيقة.'),
    ('TK-J1K2L3',2,'الصيدلية',        'خطأ برنامجي / نظام',     'Normal','Resolved',    'الصيدلية الرئيسية',    'برنامج الصرف لا يتزامن مع قاعدة بيانات المخزون مما يسبب تأخيراً في صرف الأدوية.'),
    ('TK-M4N5O6',4,'الجراحة',         'كهرباء / طاقة',          'Urgent','In Progress', 'غرفة العمليات 2',      'الضوء الجراحي في غرفة العمليات 2 يومض بشكل متقطع. أخفق كلياً لمدة 8 ثوانٍ أثناء عملية.'),
    ('TK-P7Q8R9',2,'الإدارة',         'استبدال أجهزة',          'Low',   'New',         'مكتب الفواتير 101',    'جهازا كمبيوتر في قسم الفواتير يُظهران تحذيرات فشل القرص الصلب.'),
    ('TK-S1T2U3',4,'المختبر',         'تكييف / مناخ',           'High',  'In Progress', 'مخزن العينات B',       'درجة حرارة مخزن العينات تتراوح 2-9 درجات. النطاق المقبول 2-8 درجات.'),
    ('TK-V4W5X6',3,'القلبية',         'عطل جهاز طبي',           'Normal','Resolved',    'جناح القلبية 5C',      'جهاز ECG في غرفة 5C يُنتج إشارات متقطعة غير مستقرة.');

-- ══════════════════════════════════════════════════════════
--  تعليقات تجريبية
-- ══════════════════════════════════════════════════════════
INSERT IGNORE INTO `comments` (`ticket_id`,`user_id`,`body`) VALUES
    (1, 1, 'تم إرسال فريق الهندسة الطبية الحيوية. الوصول خلال 30 دقيقة.'),
    (1, 2, 'نستخدم جهاز تنفس احتياطي في الوقت الراهن. يرجى التسريع.'),
    (5, 1, 'تم تكليف كهربائي. رقم أمر العمل: WO-2024-441.');

-- ══════════════════════════════════════════════════════════
--  سجل نشاط تجريبي
-- ══════════════════════════════════════════════════════════
INSERT IGNORE INTO `activity_log` (`user_id`,`action`,`detail`) VALUES
    (1, 'system', 'تم تهيئة قاعدة البيانات'),
    (2, 'create', 'تم إنشاء التذكرة TK-A1B2C3'),
    (1, 'update', 'تذكرة TK-J1K2L3 → محلولة');

SET FOREIGN_KEY_CHECKS = 1;
-- ══════════════════════════════════════════════════════════
--  نهاية الملف
-- ══════════════════════════════════════════════════════════
