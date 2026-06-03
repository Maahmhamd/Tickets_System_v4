<?php
require_once __DIR__ . '/../core/bootstrap.php';
Auth::requireLogin();

$userId = Auth::id();

// إحصائيات سريعة
$stats = Database::fetchOne("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'New' THEN 1 ELSE 0 END) as new_count,
        SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) as in_progress,
        SUM(CASE WHEN status = 'Resolved' THEN 1 ELSE 0 END) as resolved,
        SUM(CASE WHEN priority = 'Urgent' AND status NOT IN ('Resolved','Closed') THEN 1 ELSE 0 END) as urgent
    FROM tickets WHERE is_active = 1
");

// آخر 5 تذاكر
$recentTickets = Database::fetchAll("
    SELECT t.*, u.full_name as created_by
    FROM tickets t
    JOIN users u ON t.user_id = u.id
    WHERE t.is_active = 1
    ORDER BY t.created_at DESC
    LIMIT 5
");

Layout::head('لوحة التحكم');
Layout::sidebar('dashboard');
Layout::topbar('لوحة التحكم');
?>

<div class="sg">
    <div class="sc s-tot"><div class="si"><i data-lucide="ticket"></i></div>
        <div><div class="sv"><?= $stats['total'] ?? 0 ?></div><div class="slb">إجمالي التذاكر</div></div></div>
    <div class="sc s-new"><div class="si"><i data-lucide="radio"></i></div>
        <div><div class="sv"><?= $stats['new_count'] ?? 0 ?></div><div class="slb">جديدة</div></div></div>
    <div class="sc s-pro"><div class="si"><i data-lucide="loader"></i></div>
        <div><div class="sv"><?= $stats['in_progress'] ?? 0 ?></div><div class="slb">قيد التنفيذ</div></div></div>
    <div class="sc s-res"><div class="si"><i data-lucide="check-circle-2"></i></div>
        <div><div class="sv"><?= $stats['resolved'] ?? 0 ?></div><div class="slb">محلولة</div></div></div>
    <div class="sc s-urg"><div class="si"><i data-lucide="zap"></i></div>
        <div><div class="sv"><?= $stats['urgent'] ?? 0 ?></div><div class="slb">عاجلة</div></div></div>
</div>

<div class="card" style="margin-bottom:1.5rem">
    <div class="ch"><div class="ct">📋 آخر التذاكر</div></div>
    <div class="cb">
        <div class="tw">
            <table class="tbl">
                <thead><tr><th>رقم التذكرة</th><th>القسم</th><th>النوع</th><th>الحالة</th><th>الأولوية</th><th>المنشئ</th><th>التاريخ</th><th></th></tr></thead>
                <tbody>
                    <?php foreach ($recentTickets as $ticket): ?>
                    <tr>
                        <td class="tid"><?= e($ticket['ticket_no']) ?></td>
                        <td><?= e($ticket['department']) ?></td>
                        <td><?= e($ticket['issue_type']) ?></td>
                        <td><?= statusBadge($ticket['status']) ?></td>
                        <td><?= prioBadge($ticket['priority']) ?></td>
                        <td><?= e($ticket['created_by']) ?></td>
                        <td><?= timeAgo($ticket['created_at']) ?></td>
                        <td class="tab-btns"><a href="view_ticket.php?id=<?= $ticket['id'] ?>" class="tab tab-view"><i data-lucide="eye"></i></a></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recentTickets)): ?>
                    <tr><td colspan="8" style="text-align:center">لا توجد تذاكر حالياً</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php Layout::closeContent(); Layout::foot(); ?>