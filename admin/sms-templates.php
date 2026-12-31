<?php
// admin/sms-templates.php — Manage DLT SMS Templates (`sms_templates`)
require_once __DIR__ . '/auth_check.php';
requireAdmin();
require_once dirname(__DIR__) . '/includes/sms.php';

$pageTitle = 'SMS Templates - Online Education Admin';
$msg = '';
$msgType = 'success';

// Ensure `sms_templates` table exists & seed default DLT templates
$pdo->exec("
    CREATE TABLE IF NOT EXISTS `sms_templates` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `template_key` VARCHAR(50) NOT NULL UNIQUE,
        `title` VARCHAR(150) NOT NULL,
        `template_id` VARCHAR(50) NOT NULL,
        `sender_id` VARCHAR(20) NOT NULL DEFAULT 'OEDUIN',
        `template_type` VARCHAR(50) NOT NULL DEFAULT 'Service Implicit',
        `body` TEXT NOT NULL,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

$countTpl = (int)$pdo->query("SELECT COUNT(*) FROM sms_templates")->fetchColumn();
if ($countTpl === 0) {
    $seedStmt = $pdo->prepare("
        INSERT INTO sms_templates (template_key, title, template_id, sender_id, template_type, body, is_active)
        VALUES (?, ?, ?, ?, ?, ?, 1)
    ");
    $seedStmt->execute([
        'otp',
        'OTP / Verification Code SMS',
        '1277179178303893981',
        'OEDUIN',
        'Service Implicit',
        "Dear {#alphanumeric#}, \n Your OTP / EVC / Password is {#alphanumeric#} \n \n Regards\n OEDUIN\n OfferPlant"
    ]);
    $seedStmt->execute([
        'profile',
        'Profile Status / First Login SMS',
        '1277179424892647135',
        'OEDUIN',
        'Service Implicit',
        "Dear {#alphanumeric#},\nYour profile is {#alphanumeric#} \nVisit https://oedu.in\n\nRegards\nOEDUIN\nOfferPlant"
    ]);
}

// Handle POST Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save_template') {
        $id = (int)($_POST['id'] ?? 0);
        $key = strtolower(preg_replace('/[^a-zA-Z0-9_]/', '', trim($_POST['template_key'] ?? '')));
        $title = trim($_POST['title'] ?? '');
        $templateId = trim($_POST['template_id'] ?? '');
        $senderId = strtoupper(trim($_POST['sender_id'] ?? 'OEDUIN'));
        $templateType = trim($_POST['template_type'] ?? 'Service Implicit');
        $body = str_replace("\r\n", "\n", trim($_POST['body'] ?? ''));
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($key === '' || $title === '' || $templateId === '' || $body === '') {
            $msg = "Template key, title, DLT template ID, and body are required.";
            $msgType = 'danger';
        } else {
            if ($id > 0) {
                $stmt = $pdo->prepare("
                    UPDATE sms_templates SET
                        template_key = :k, title = :title, template_id = :tid,
                        sender_id = :sid, template_type = :ttype, body = :body,
                        is_active = :active, updated_at = NOW()
                    WHERE id = :id
                ");
                $stmt->execute([
                    ':k' => $key,
                    ':title' => $title,
                    ':tid' => $templateId,
                    ':sid' => $senderId,
                    ':ttype' => $templateType,
                    ':body' => $body,
                    ':active' => $isActive,
                    ':id' => $id
                ]);
                $msg = "SMS template \"{$title}\" updated.";
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO sms_templates (template_key, title, template_id, sender_id, template_type, body, is_active)
                    VALUES (:k, :title, :tid, :sid, :ttype, :body, :active)
                    ON DUPLICATE KEY UPDATE
                        title = VALUES(title), template_id = VALUES(template_id),
                        sender_id = VALUES(sender_id), template_type = VALUES(template_type),
                        body = VALUES(body), is_active = VALUES(is_active), updated_at = NOW()
                ");
                $stmt->execute([
                    ':k' => $key,
                    ':title' => $title,
                    ':tid' => $templateId,
                    ':sid' => $senderId,
                    ':ttype' => $templateType,
                    ':body' => $body,
                    ':active' => $isActive
                ]);
                $msg = "SMS template \"{$title}\" saved.";
            }
        }
    } elseif ($action === 'delete_template') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $pdo->prepare("DELETE FROM sms_templates WHERE id = :id")->execute([':id' => $id]);
            $msg = "SMS template #{$id} deleted.";
        }
    } elseif ($action === 'test_sms') {
        $phone = preg_replace('/[^0-9]/', '', trim($_POST['test_phone'] ?? ''));
        $tplKey = trim($_POST['test_key'] ?? 'profile');
        $var1 = trim($_POST['var1'] ?? 'Student');
        $var2 = trim($_POST['var2'] ?? 'Active');

        if (strlen($phone) < 10) {
            $msg = "Enter a valid 10-digit mobile number for test SMS.";
            $msgType = 'danger';
        } else {
            if ($tplKey === 'otp') {
                $res = sendOeduOtp($phone, $var1, $var2);
            } elseif ($tplKey === 'profile') {
                $res = sendOeduProfileSms($phone, $var1, $var2);
            } else {
                $tpl = getOeduDbSmsTemplate($tplKey);
                $bodyText = $tpl ? renderOeduDltTemplate($tpl['body'], [$var1, $var2]) : "Dear {$var1}, {$var2}";
                $res = dispatchOeduSms($phone, $bodyText, "Test: {$tplKey}");
            }
            $msg = ($res['status'] === 'success')
                ? "Test SMS dispatched to {$phone}. Gateway response: " . htmlspecialchars((string)($res['response'] ?? 'OK'))
                : "Test SMS failed: " . htmlspecialchars((string)($res['msg'] ?? 'Unknown error'));
            $msgType = ($res['status'] === 'success') ? 'success' : 'danger';
        }
    }
}

$templates = $pdo->query("SELECT * FROM sms_templates ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="admin.css" rel="stylesheet">
</head>
<body>

<div class="admin-layout">
    <?php include __DIR__ . '/admin-menu.php'; ?>

    <div style="display: flex; flex-direction: column; min-width: 0; width: 100%;">
        <?php include __DIR__ . '/admin-header.php'; ?>

        <main class="admin-main">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
                <div>
                    <h4 class="fw-bold mb-1" style="color: #0F172A;">
                        <i class="fas fa-sms text-primary me-2"></i> DLT SMS Templates
                    </h4>
                    <p class="text-muted small mb-0">
                        Manage DLT-approved SMS templates for Sender ID <strong><?= htmlspecialchars(SMS_SENDER_ID) ?></strong>.
                    </p>
                </div>
                <div>
                    <button class="btn btn-primary-custom btn-sm px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#tplModal" onclick="openAddTplModal()">
                        <i class="fas fa-plus me-1"></i> Add SMS Template
                    </button>
                </div>
            </div>

            <?php if ($msg): ?>
                <div class="alert alert-<?= $msgType ?> alert-dismissible fade show" role="alert">
                    <?= $msg ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Key &amp; Title</th>
                                        <th>DLT Template ID</th>
                                        <th>Template Body</th>
                                        <th>Status</th>
                                        <th class="text-end" style="width: 120px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($templates as $t): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold text-dark"><?= htmlspecialchars($t['title']) ?></div>
                                                <code><?= htmlspecialchars($t['template_key']) ?></code>
                                                <small class="text-muted d-block"><?= htmlspecialchars($t['sender_id']) ?> &bull; <?= htmlspecialchars($t['template_type']) ?></small>
                                            </td>
                                            <td><code><?= htmlspecialchars($t['template_id']) ?></code></td>
                                            <td>
                                                <pre class="mb-0 small bg-light p-2 rounded border" style="white-space: pre-wrap; max-width: 320px;"><?= htmlspecialchars($t['body']) ?></pre>
                                            </td>
                                            <td>
                                                <?= $t['is_active'] ? '<span class="badge bg-success-subtle text-success">Active</span>' : '<span class="badge bg-secondary-subtle text-secondary">Inactive</span>' ?>
                                            </td>
                                            <td class="text-end">
                                                <button type="button" class="btn btn-sm btn-outline-primary"
                                                    onclick='openEditTplModal(<?= json_encode($t, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                                    data-bs-toggle="modal" data-bs-target="#tplModal">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form method="POST" class="d-inline" onsubmit="return confirm('Delete this SMS template?');">
                                                    <input type="hidden" name="action" value="delete_template">
                                                    <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Test SMS Card -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3">
                        <h6 class="fw-bold mb-3"><i class="fas fa-paper-plane text-success me-2"></i>Send Test SMS</h6>
                        <form method="POST" class="row g-2">
                            <input type="hidden" name="action" value="test_sms">
                            <div class="col-12">
                                <label class="form-label small fw-bold">Template</label>
                                <select name="test_key" class="form-select form-select-sm">
                                    <?php foreach ($templates as $t): ?>
                                        <option value="<?= htmlspecialchars($t['template_key']) ?>"><?= htmlspecialchars($t['title']) ?> (<?= htmlspecialchars($t['template_key']) ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Mobile Number *</label>
                                <input type="tel" name="test_phone" class="form-control form-control-sm" placeholder="10-digit mobile" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Var 1 (Name)</label>
                                <input type="text" name="var1" class="form-control form-control-sm" value="Student">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Var 2 (Code/Status)</label>
                                <input type="text" name="var2" class="form-control form-control-sm" value="Active">
                            </div>
                            <div class="col-12 mt-2">
                                <button type="submit" class="btn btn-success btn-sm w-100">Send Test SMS</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Add / Edit Template Modal -->
<div class="modal fade" id="tplModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" class="modal-content">
            <input type="hidden" name="action" value="save_template">
            <input type="hidden" name="id" id="tpl_id" value="0">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="tplModalTitle">Add SMS Template</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Template Key *</label>
                    <input type="text" name="template_key" id="tpl_key" class="form-control" placeholder="e.g. otp, profile" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label small fw-bold">Title *</label>
                    <input type="text" name="title" id="tpl_title" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">DLT Template ID *</label>
                    <input type="text" name="template_id" id="tpl_tid" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Sender ID *</label>
                    <input type="text" name="sender_id" id="tpl_sid" class="form-control" value="OEDUIN" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Category / Type</label>
                    <input type="text" name="template_type" id="tpl_type" class="form-control" value="Service Implicit">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Exact DLT Template Body * <small class="text-muted">(Use {#alphanumeric#} for variables)</small></label>
                    <textarea name="body" id="tpl_body" rows="6" class="form-control font-monospace" required></textarea>
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="tpl_active" checked>
                        <label class="form-check-label fw-semibold" for="tpl_active">Active</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary-custom">Save Template</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddTplModal() {
    document.getElementById('tplModalTitle').textContent = 'Add SMS Template';
    document.getElementById('tpl_id').value = 0;
    document.getElementById('tpl_key').value = '';
    document.getElementById('tpl_title').value = '';
    document.getElementById('tpl_tid').value = '';
    document.getElementById('tpl_sid').value = 'OEDUIN';
    document.getElementById('tpl_type').value = 'Service Implicit';
    document.getElementById('tpl_body').value = '';
    document.getElementById('tpl_active').checked = true;
}

function openEditTplModal(t) {
    document.getElementById('tplModalTitle').textContent = 'Edit SMS Template';
    document.getElementById('tpl_id').value = t.id || 0;
    document.getElementById('tpl_key').value = t.template_key || '';
    document.getElementById('tpl_title').value = t.title || '';
    document.getElementById('tpl_tid').value = t.template_id || '';
    document.getElementById('tpl_sid').value = t.sender_id || 'OEDUIN';
    document.getElementById('tpl_type').value = t.template_type || 'Service Implicit';
    document.getElementById('tpl_body').value = t.body || '';
    document.getElementById('tpl_active').checked = (parseInt(t.is_active || 0, 10) === 1);
}
</script>

<?php include __DIR__ . '/admin-footer.php'; ?>
