<?php
/**
 * MedDesk Pro — includes/layout.php
 * دوال تخطيط الصفحات المشتركة
 * الاستخدام:
 *   Layout::head('عنوان الصفحة');
 *   Layout::sidebar('dashboard');
 *   Layout::topbar('عنوان الصفحة');
 *   Layout::openContent();
 *   ... محتوى الصفحة ...
 *   Layout::closeContent();
 *   Layout::foot();
 */

declare(strict_types=1);

class Layout
{
    // ── رأس HTML المشترك ─────────────────────────────────────
    public static function head(string $title = 'MedDesk'): void
    {
        $fullTitle = e($title) . ' — MedDesk';
        echo <<<HTML
        <!DOCTYPE html>
        <html lang="ar" dir="rtl">
        <head>
        <meta charset="UTF-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <meta name="robots" content="noindex,nofollow"/>
        <title>{$fullTitle}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com"/>
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
        <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet"/>
        <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js" defer></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js" defer></script>
        <link rel="stylesheet" href="../assets/css/app.css"/>
        </head>
        <body>
        HTML;
    }

    // ── Sidebar ──────────────────────────────────────────────
    public static function sidebar(string $currentPage): void
    {
        $user     = Auth::user();
        $isAdmin  = Auth::isAdmin();
        $initials = mb_substr($user['full_name'], 0, 1, 'UTF-8');
        $role     = $user['role'] === 'admin' ? 'مسؤول النظام' : 'موظف';

        $totalTickets = (int)Database::fetchColumn(
            'SELECT COUNT(*) FROM tickets WHERE is_active = 1'
        );
        $urgentCount = (int)Database::fetchColumn(
            "SELECT COUNT(*) FROM tickets
             WHERE priority='Urgent' AND status NOT IN ('Resolved','Closed')
             AND is_active=1"
        );

        $nav = [
            ['page' => 'dashboard',  'icon' => 'layout-dashboard', 'label' => 'لوحة التحكم'],
            ['page' => 'create',     'icon' => 'plus-circle',       'label' => 'إنشاء تذكرة'],
            ['page' => 'tickets',    'icon' => 'ticket',            'label' => 'جميع التذاكر', 'badge' => $totalTickets],
            ['page' => 'my_tickets', 'icon' => 'user-check',        'label' => 'تذاكري'],
        ];
        $reportNav = [
            ['page' => 'analytics', 'icon' => 'bar-chart-3',   'label' => 'التحليلات'],
            ['page' => 'activity',  'icon' => 'list-checks',    'label' => 'سجل النشاط'],
        ];
        $adminNav = [
            ['page' => 'admin', 'icon' => 'shield-check', 'label' => 'لوحة الإدارة'],
            ['page' => 'users', 'icon' => 'users',         'label' => 'إدارة المستخدمين'],
        ];

        echo '<div class="ov" id="ov"></div>';
        echo '<aside class="sb" id="sb">';
        echo '<div class="sb-brand"><div class="sb-logo"><i data-lucide="activity"></i></div>';
        echo '<div><span class="sb-bname">MedDesk</span><span class="sb-bsub">IT &amp; Maintenance</span></div></div>';
        echo '<nav class="sb-nav">';
        echo '<span class="nav-lbl">الرئيسية</span>';

        foreach ($nav as $item) {
            $active = $currentPage === $item['page'] ? 'on' : '';
            $badge  = '';
            if (!empty($item['badge']) && $item['badge'] > 0) {
                $badge = "<span class='nav-chip'>{$item['badge']}</span>";
            }
            $href = self::pageUrl($item['page']);
            echo "<a href='{$href}' class='nav-a {$active}'>"
               . "<i data-lucide='{$item['icon']}'></i>"
               . "<span>{$item['label']}</span>{$badge}</a>";
        }

        echo '<span class="nav-lbl">التقارير</span>';
        foreach ($reportNav as $item) {
            $active = $currentPage === $item['page'] ? 'on' : '';
            $href   = self::pageUrl($item['page']);
            echo "<a href='{$href}' class='nav-a {$active}'>"
               . "<i data-lucide='{$item['icon']}'></i>"
               . "<span>{$item['label']}</span></a>";
        }

        if ($isAdmin) {
            echo '<span class="nav-lbl">الإدارة</span>';
            foreach ($adminNav as $item) {
                $active = $currentPage === $item['page'] ? 'on' : '';
                $href   = self::pageUrl($item['page']);
                echo "<a href='{$href}' class='nav-a {$active}'>"
                   . "<i data-lucide='{$item['icon']}'></i>"
                   . "<span>{$item['label']}</span></a>";
            }
            echo "<a href='../pages/export.php' class='nav-a'>"
               . "<i data-lucide='download'></i><span>تصدير CSV</span></a>";
        }

        echo '</nav>';
        echo '<div class="sb-foot">';
        echo "<a href='../pages/profile.php' class='uc'>"
           . "<div class='uava'>{$initials}</div>"
           . "<div><span class='uname'>" . e($user['full_name']) . "</span>"
           . "<span class='urole'>{$role}</span></div></a>";
        echo "<a href='../pages/logout.php' class='sb-logout'>"
           . "<i data-lucide='log-out'></i> تسجيل الخروج</a>";
        echo '</div></aside>';

        // شريط التحذير إن وُجدت تذاكر عاجلة
        if ($urgentCount > 0) {
            echo "<div class='urgent-bar'><i data-lucide='zap'></i>"
               . " {$urgentCount} تذكرة عاجلة تحتاج اهتماماً فورياً</div>";
        }
    }

    // ── Topbar ───────────────────────────────────────────────
    public static function topbar(string $pageTitle, bool $showSearch = false, string $searchAction = ''): void
    {
        $flash_ok  = Session::flash('success') ?: '';
        $flash_err = Session::flash('error')   ?: '';

        echo '<div class="main">';
        echo '<header class="tb">';
        echo '<button class="hbg" id="hbg"><i data-lucide="menu"></i></button>';
        echo "<div class='tb-title'>" . e($pageTitle) . '</div>';
        echo '<div class="tb-right">';

        if ($showSearch) {
            echo "<form method='GET' action='" . e($searchAction) . "' class='sbox'>";
            echo "<i data-lucide='search'></i>";
            $q = e($_GET['q'] ?? '');
            echo "<input type='text' name='q' placeholder='بحث…' value='{$q}'/>";
            echo '</form>';
        }

        echo "<a href='../pages/create.php' class='btn bp bsm'>"
           . "<i data-lucide='plus'></i> جديدة</a>";
        echo '</div></header>';

        // Flash messages
        if ($flash_ok) {
            echo "<div class='flash flash-ok'><i data-lucide='check-circle-2'></i>"
               . e($flash_ok) . '</div>';
        }
        if ($flash_err) {
            echo "<div class='flash flash-err'><i data-lucide='alert-circle'></i>"
               . e($flash_err) . '</div>';
        }

        echo '<main class="cnt">';
    }

    // ── Close content + footer ───────────────────────────────
    public static function closeContent(): void
    {
        echo '</main></div>';
    }

    public static function foot(): void
    {
        echo '<div class="toast" id="toast">';
        echo '<i data-lucide="check-circle-2" id="ti"></i>';
        echo '<span id="tm"></span>';
        echo '</div>';
        echo '<script src="../assets/js/app.js" defer></script>';
        echo '</body></html>';
    }

    // ── URL Helper ───────────────────────────────────────────
    private static function pageUrl(string $page): string
    {
        $map = [
            'dashboard'  => '../pages/dashboard.php',
            'create'     => '../pages/create.php',
            'tickets'    => '../pages/tickets.php',
            'my_tickets' => '../pages/my_tickets.php',
            'analytics'  => '../pages/analytics.php',
            'activity'   => '../pages/activity.php',
            'admin'      => '../pages/admin.php',
            'users'      => '../pages/users.php',
        ];
        return $map[$page] ?? '#';
    }
}
