<?php
require_once __DIR__ . '/../core/bootstrap.php';
Auth::requireLogin();

$page = (int)($_GET['page'] ?? 1);
$status = $_GET['status'] ?? '';
$priority = $_GET['priority'] ?? '';
$search = clean($_GET['q'] ?? '');

$where = ['t.is_active = 1'];
$params = [];

if ($status) {
    $where[] = 't.status = ?';
    $params[] = $status;
}
if ($priority) {
    $where[] = 't.priority = ?';
    $params[] = $priority;
}
if ($search) {
    $where[] = '(t.ticket_no LIKE ? OR t.department LIKE ? OR t.description LIKE ? OR u.full_name LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$whereClause = implode(' AND ', $where);

$total = (int)Database::fetchColumn(
    "SELECT COUNT(*) FROM tickets t WHERE $whereClause",
    $params
);

$pagination = paginate($total, $page, ITEMS_PER_PAGE);

$tickets = Database::fetchAll("
    SELECT t.*, u.full_name as creator_name
    FROM tickets t
    JOIN users u ON t.user_id = u.id
    WHERE $whereClause
    ORDER BY 
        CASE t.priority
            WHEN 'Urgent' THEN 1
            WHEN 'High' THEN 2
            WHEN 'Normal' THEN 3
            WHEN 'Low' THEN 4
        END,
        t.created_at DESC
    LIMIT {$pagination['offset']}, {$pagination['per_page']}
", $params);

Layout::head('جميع التذاكر');
Layout::sidebar('tickets');
Layout::topbar('جميع التذاكر', true, 'tickets.php');
?>

<div class="filters">
    <div class="fp"><i data-lucide="filter"></i><select onchange="window.location.href=this.value">
        <option value="tickets.php">جميع الحالات</option>
        <option value="?status=New" <?= $status === 'New' ? 'selected' : '' ?>>جديدة</option>
        <option value="?status=In Progress" <?= $status === 'In Progress' ? 'selected' : '' ?>>قيد التنفيذ</option>
        <option value="?status=Resolved" <?= $status === 'Resolved' ? 'selected' : '' ?>>محلولة</option>
        <option value="?status=Closed" <?= $status === 'Closed' ? 'selected' : '' ?>>مغلقة</option>
    </select></div>
    <div class="fp"><i data-lucide="flag"></i><select onchange="window.location.href=this.value">
        <option value="tickets.php">كل الأولويات</option>
        <option value="?priority=Urgent" <?= $priority === 'Urgent' ? 'selected' : '' ?>>عاجل</option>
        <option value="?priority=High" <?= $priority === 'High' ? 'selected' : '' ?>>عالية</option>
        <option value="?priority=Normal" <?= $priority === 'Normal' ? 'selected' : '' ?>>عادية</option>
        <option value="?priority=Low" <?= $priority === 'Low' ? 'selected' : '' ?>>منخفضة</option>
    </select></div>
    <div class="rc">📋 إجمالي: <?= $total ?> تذكرة</div>
</div>

<div class="tgrid">
    <?php foreach ($tickets as $ticket): 
        $priorityClass = match($ticket['priority']) {
            'Urgent' => 'pu', 'High' => 'ph', 'Normal' => 'pn', 'Low' => 'pl', default => 'pn'
        };
    ?>
    <a href="view_ticket.php?id=<?= $ticket['id'] ?>" class="tc <?= $priorityClass ?>">
        <div class="tc-top">
            <span class="tc-id"><?= e($ticket['ticket_no']) ?></span>
            <?= statusBadge($ticket['status']) ?>
        </div>
        <div class="tc-dept"><?= e($ticket['department']) ?></div>
        <div class="tc-iss"><i data-lucide="tag"></i><?= e($ticket['issue_type']) ?></div>
        <div class="tc-desc"><?= e(mb_substr($ticket['description'], 0, 100)) ?>...</div>
        <div class="tc-foot">
            <div class="tc-meta"><i data-lucide="user"></i><?= e($ticket['creator_name']) ?></div>
            <div class="tc-meta"><i data-lucide="calendar"></i><?= timeAgo($ticket['created_at']) ?></div>
        </div>
        <div class="tc-meta" style="margin-top:6px"><?= prioBadge($ticket['priority']) ?></div>
    </a>
    <?php endforeach; ?>
</div>

<?php if (empty($tickets)): ?>
<div class="empty"><i data-lucide="inbox"></i><h3>لا توجد تذاكر</h3><p>لم يتم العثور على أي تذاكر مطابقة</p></div>
<?php endif; ?>

<?php if ($pagination['total_pages'] > 1): ?>
<div class="pager">
    <div class="pager-info">الصفحة <?= $pagination['current'] ?> من <?= $pagination['total_pages'] ?></div>
    <div class="pager-btns">
        <?php if ($pagination['has_prev']): ?>
        <a href="?page=<?= $pagination['current'] - 1 ?>&status=<?= urlencode($status) ?>&priority=<?= urlencode($priority) ?>&q=<?= urlencode($search) ?>" class="pager-btn">←</a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
            <?php if ($i == $pagination['current']): ?>
            <span class="pager-btn active"><?= $i ?></span>
            <?php else: ?>
            <a href="?page=<?= $i ?>&status=<?= urlencode($status) ?>&priority=<?= urlencode($priority) ?>&q=<?= urlencode($search) ?>" class="pager-btn"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>
        <?php if ($pagination['has_next']): ?>
        <a href="?page=<?= $pagination['current'] + 1 ?>&status=<?= urlencode($status) ?>&priority=<?= urlencode($priority) ?>&q=<?= urlencode($search) ?>" class="pager-btn">→</a>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<?php Layout::closeContent(); Layout::foot(); ?>