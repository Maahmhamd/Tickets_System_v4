<?php
/**
 * MedDesk Pro — core/helpers.php
 * دوال مساعدة عامة
 */

declare(strict_types=1);

// ── إخراج آمن ──────────────────────────────────────────────
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// ── إعادة التوجيه ───────────────────────────────────────────
function redirect(string $url): never
{
    header('Location: ' . BASE_URL . '/' . ltrim($url, '/'));
    exit;
}

// ── توليد رقم التذكرة ───────────────────────────────────────
function generateTicketNo(): string
{
    $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    do {
        $no = 'TK-';
        for ($i = 0; $i < 6; $i++) {
            $no .= $chars[random_int(0, 35)];
        }
        $exists = Database::fetchColumn(
            'SELECT id FROM tickets WHERE ticket_no = ?', [$no]
        );
    } while ($exists);
    return $no;
}

// ── تسجيل النشاط ────────────────────────────────────────────
function logActivity(int $userId, string $action, string $detail = ''): void
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    Database::execute(
        'INSERT INTO activity_log (user_id, action, detail, ip_address) VALUES (?,?,?,?)',
        [$userId, $action, $detail, $ip]
    );
}

// ── وقت مضى ─────────────────────────────────────────────────
function timeAgo(string $datetime): string
{
    $diff = time() - strtotime($datetime);
    if ($diff < 60)     return 'الآن';
    if ($diff < 3600)   return 'منذ ' . floor($diff / 60)    . ' دقيقة';
    if ($diff < 86400)  return 'منذ ' . floor($diff / 3600)  . ' ساعة';
    if ($diff < 604800) return 'منذ ' . floor($diff / 86400) . ' يوم';
    return date('d/m/Y', strtotime($datetime));
}

// ── صيغة التاريخ ─────────────────────────────────────────────
function fDate(string $datetime): string
{
    return date('d/m/Y', strtotime($datetime));
}

function fDateTime(string $datetime): string
{
    return date('d/m/Y H:i', strtotime($datetime));
}

// ── Badge الحالة ────────────────────────────────────────────
function statusBadge(string $status): string
{
    $map = [
        'New'         => ['b-new',     'radio',          'جديدة'],
        'In Progress' => ['b-prog',    'loader',         'قيد التنفيذ'],
        'Resolved'    => ['b-res',     'check-circle-2', 'محلولة'],
        'Closed'      => ['b-closed',  'lock',           'مغلقة'],
    ];
    [$cls, $icon, $label] = $map[$status] ?? ['b-new', 'radio', $status];
    return "<span class='badge {$cls}'><i data-lucide='{$icon}'></i>" . e($label) . "</span>";
}

// ── Badge الأولوية ───────────────────────────────────────────
function prioBadge(string $prio): string
{
    $map = [
        'Urgent' => ['b-urg',    'zap',        'عاجل'],
        'High'   => ['b-high',   'arrow-up',   'عالية'],
        'Normal' => ['b-normal', 'minus',      'عادية'],
        'Low'    => ['b-low',    'arrow-down', 'منخفضة'],
    ];
    [$cls, $icon, $label] = $map[$prio] ?? ['b-normal', 'minus', $prio];
    return "<span class='badge {$cls}'><i data-lucide='{$icon}'></i>" . e($label) . "</span>";
}

// ── CSRF Input ───────────────────────────────────────────────
function csrfInput(): string
{
    return '<input type="hidden" name="' . CSRF_TOKEN_NAME
         . '" value="' . e(Session::csrfToken()) . '"/>';
}

// ── التحقق من CSRF ──────────────────────────────────────────
function verifyCsrf(): void
{
    $token = $_POST[CSRF_TOKEN_NAME] ?? '';
    if (!Session::verifyCsrf($token)) {
        http_response_code(403);
        die('طلب غير صالح. يرجى إعادة تحميل الصفحة.');
    }
}

// ── قائمة الأقسام ────────────────────────────────────────────
function getDepartments(): array
{
    return [
        'طوارئ (ER)', 'العناية المركزة (ICU)', 'الجراحة',
        'الأشعة', 'الصيدلية', 'المختبر', 'القلبية',
        'الأطفال', 'الأورام', 'الإدارة', 'قسم IT', 'الصيانة',
    ];
}

// ── قائمة أنواع المشاكل ──────────────────────────────────────
function getIssueTypes(): array
{
    return [
        'عطل جهاز طبي', 'خطأ برنامجي / نظام', 'شبكة / اتصال',
        'كهرباء / طاقة', 'تكييف / مناخ', 'سباكة',
        'نظام الأمن', 'استبدال أجهزة', 'مصعد / رافعة',
        'معدات الحريق', 'أخرى',
    ];
}

// ── تنظيف مدخلات النصوص ─────────────────────────────────────
function clean(string $val): string
{
    return trim(strip_tags($val));
}

// ── Pagination helper ────────────────────────────────────────
function paginate(int $total, int $page, int $perPage = ITEMS_PER_PAGE): array
{
    $totalPages = (int)ceil($total / $perPage);
    $page       = max(1, min($page, $totalPages ?: 1));
    $offset     = ($page - 1) * $perPage;
    return [
        'total'       => $total,
        'per_page'    => $perPage,
        'current'     => $page,
        'total_pages' => $totalPages,
        'offset'      => $offset,
        'has_prev'    => $page > 1,
        'has_next'    => $page < $totalPages,
    ];
}
