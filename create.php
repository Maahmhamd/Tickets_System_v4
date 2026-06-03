<?php
require_once __DIR__ . '/../core/bootstrap.php';
Auth::requireLogin();

$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    
    $department = clean($_POST['department'] ?? '');
    $issueType = clean($_POST['issue_type'] ?? '');
    $priority = clean($_POST['priority'] ?? 'Normal');
    $location = clean($_POST['location'] ?? '');
    $description = clean($_POST['description'] ?? '');
    $contactPhone = clean($_POST['contact_phone'] ?? '');
    $contactEmail = clean($_POST['contact_email'] ?? '');
    
    $errors = [];
    if (empty($department)) $errors[] = 'القسم مطلوب';
    if (empty($issueType)) $errors[] = 'نوع المشكلة مطلوب';
    if (empty($description)) $errors[] = 'وصف المشكلة مطلوب';
    if (strlen($description) < 10) $errors[] = 'الوصف يجب أن يكون 10 أحرف على الأقل';
    
    if (empty($errors)) {
        $ticketNo = generateTicketNo();
        Database::execute("
            INSERT INTO tickets (ticket_no, user_id, department, issue_type, priority, location, description, contact_phone, contact_email)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ", [$ticketNo, Auth::id(), $department, $issueType, $priority, $location, $description, $contactPhone, $contactEmail]);
        
        logActivity(Auth::id(), 'create_ticket', "تم إنشاء تذكرة جديدة: $ticketNo");
        Session::flash('success', 'تم إنشاء التذكرة بنجاح! رقم التذكرة: ' . $ticketNo);
        redirect('tickets.php');
    } else {
        $error = implode('<br>', $errors);
    }
}

Layout::head('إنشاء تذكرة جديدة');
Layout::sidebar('create');
Layout::topbar('إنشاء تذكرة جديدة');
?>

<div class="fw">
    <form method="POST">
        <?= csrfInput() ?>
        
        <div class="fc">
            <div class="fh"><i data-lucide="info"></i><span>معلومات التذكرة</span></div>
            <div class="fg">
                <div class="fgr">
                    <label class="fl"><i data-lucide="building-2"></i> القسم</label>
                    <select name="department" class="fs" required>
                        <option value="">اختر القسم...</option>
                        <?php foreach (getDepartments() as $dept): ?>
                        <option value="<?= e($dept) ?>"><?= e($dept) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="fgr">
                    <label class="fl"><i data-lucide="alert-triangle"></i> نوع المشكلة</label>
                    <select name="issue_type" class="fs" required>
                        <option value="">اختر النوع...</option>
                        <?php foreach (getIssueTypes() as $type): ?>
                        <option value="<?= e($type) ?>"><?= e($type) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="fgr">
                    <label class="fl"><i data-lucide="flag"></i> الأولوية</label>
                    <div class="pg">
                        <label class="po pu"><input type="radio" name="priority" value="Urgent"><span class="pol"><i data-lucide="zap"></i>عاجل</span></label>
                        <label class="po ph"><input type="radio" name="priority" value="High"><span class="pol"><i data-lucide="arrow-up"></i>عالية</span></label>
                        <label class="po pn"><input type="radio" name="priority" value="Normal" checked><span class="pol"><i data-lucide="minus"></i>عادية</span></label>
                        <label class="po pl"><input type="radio" name="priority" value="Low"><span class="pol"><i data-lucide="arrow-down"></i>منخفضة</span></label>
                    </div>
                </div>
                <div class="fgr">
                    <label class="fl"><i data-lucide="map-pin"></i> الموقع</label>
                    <input type="text" name="location" class="fi" placeholder="مثال: الطابق الثالث، غرفة 305">
                </div>
                <div class="fgr fg1">
                    <label class="fl"><i data-lucide="file-text"></i> وصف المشكلة</label>
                    <textarea name="description" class="fta" required placeholder="صف المشكلة بالتفصيل..."></textarea>
                </div>
                <div class="fgr">
                    <label class="fl"><i data-lucide="phone"></i> هاتف للتواصل</label>
                    <input type="tel" name="contact_phone" class="fi" placeholder="رقم الهاتف">
                </div>
                <div class="fgr">
                    <label class="fl"><i data-lucide="mail"></i> البريد الإلكتروني</label>
                    <input type="email" name="contact_email" class="fi" placeholder="example@hospital.com">
                </div>
            </div>
            <div class="fact">
                <button type="submit" class="btn bp"><i data-lucide="send"></i> إنشاء التذكرة</button>
                <a href="tickets.php" class="btn bg2">إلغاء</a>
            </div>
        </div>
    </form>
</div>

<?php Layout::closeContent(); Layout::foot(); ?>