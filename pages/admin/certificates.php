<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_once IGA_ROOT . '/includes/certificate-preview.php';

$user = iga_require_login('admin');
$igaCurrent = 'certificates.php';
$pdo = iga_db();

// Ensure templates table exists + professional layouts seeded
try {
    $pdo->query('SELECT 1 FROM certificate_templates LIMIT 1');
    // Widen themes if older install only had classic/modern/elegant
    try {
        $pdo->exec("ALTER TABLE certificate_templates MODIFY COLUMN theme ENUM(
            'classic','modern','elegant','professional','corporate','academic','ribbon','prestige','minimal','tech'
        ) NOT NULL DEFAULT 'classic'");
    } catch (Throwable $e) {
        // already widened / no permission
    }
    $tplCount = iga_count('SELECT COUNT(*) FROM certificate_templates');
    if ($tplCount < 8) {
        $extraFile = IGA_ROOT . '/database/seed_certificate_templates_extra.sql';
        if (is_file($extraFile)) {
            $mysqlBin = 'C:\\laragon\\bin\\mysql\\mysql-8.4.3-winx64\\bin\\mysql.exe';
            if (!is_file($mysqlBin)) {
                $mysqlBin = 'C:\\laragon\\bin\\mysql\\mysql-8.0.40-winx64\\bin\\mysql.exe';
            }
            if (is_file($mysqlBin)) {
                $cmd = '"' . $mysqlBin . '" -u root --execute="source ' . str_replace('\\', '/', $extraFile) . '"';
                exec($cmd . ' 2>&1');
            }
        }
    }
} catch (Throwable $e) {
    $sqlFile = IGA_ROOT . '/database/seed_certificate_templates.sql';
    if (is_file($sqlFile)) {
        $mysqlBin = 'C:\\laragon\\bin\\mysql\\mysql-8.4.3-winx64\\bin\\mysql.exe';
        if (!is_file($mysqlBin)) {
            $mysqlBin = 'C:\\laragon\\bin\\mysql\\mysql-8.0.40-winx64\\bin\\mysql.exe';
        }
        if (is_file($mysqlBin)) {
            $cmd = '"' . $mysqlBin . '" -u root --execute="source ' . str_replace('\\', '/', $sqlFile) . '"';
            exec($cmd . ' 2>&1');
            $extraFile = IGA_ROOT . '/database/seed_certificate_templates_extra.sql';
            if (is_file($extraFile)) {
                $cmd = '"' . $mysqlBin . '" -u root --execute="source ' . str_replace('\\', '/', $extraFile) . '"';
                exec($cmd . ' 2>&1');
            }
        }
    }
}

$flashSuccess = iga_flash('success');
$flashError = iga_flash('error');

function iga_cert_make_code(string $courseTitle): string
{
    $prefix = strtoupper(substr(preg_replace('/[^A-Z0-9]/i', '', $courseTitle) ?? 'IGA', 0, 4));
    if ($prefix === '') {
        $prefix = 'IGA';
    }
    return 'IGA-' . $prefix . '-' . date('Y') . '-' . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
}

function iga_cert_template_slugify(string $text): string
{
    $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $text) ?? ''));
    return trim($slug, '-') ?: 'template';
}

function iga_cert_default_template(): ?array
{
    return iga_fetch_one("SELECT * FROM certificate_templates WHERE is_default = 1 AND status = 'active' LIMIT 1")
        ?: iga_fetch_one("SELECT * FROM certificate_templates WHERE status = 'active' ORDER BY id ASC LIMIT 1");
}

function iga_cert_preview_data(array $cert, ?array $template): array
{
    $tpl = $template ?: [];
    return [
        'student' => trim(($cert['first_name'] ?? '') . ' ' . ($cert['last_name'] ?? '')) ?: 'Student Name',
        'course' => (string) ($cert['course_title'] ?? 'Course Title'),
        'code' => (string) ($cert['code'] ?? 'IGA-DEMO-0001'),
        'date' => !empty($cert['issued_at']) ? date('F j, Y', strtotime((string) $cert['issued_at'])) : date('F j, Y'),
        'title_text' => $tpl['title_text'] ?? 'Certificate of Completion',
        'subtitle_text' => $tpl['subtitle_text'] ?? 'Ikigugu Group Academy',
        'body_text' => $tpl['body_text'] ?? 'This is to certify that {{student}} has successfully completed {{course}} on {{date}}.',
        'accent_color' => $tpl['accent_color'] ?? '#198754',
        'signature_name' => $tpl['signature_name'] ?? 'Academic Director',
        'signature_title' => $tpl['signature_title'] ?? 'Ikigugu Group Academy',
        'theme' => $tpl['theme'] ?? 'classic',
        'status' => $cert['status'] ?? 'issued',
    ];
}

// CSV export
if (isset($_GET['export']) && (string) $_GET['export'] === '1') {
    $rows = iga_fetch_all(
        'SELECT cert.code, cert.status, cert.issued_at, u.first_name, u.last_name, u.email, c.title AS course_title
         FROM certificates cert
         JOIN users u ON u.id = cert.user_id
         JOIN courses c ON c.id = cert.course_id
         ORDER BY cert.issued_at DESC'
    );
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="iga-certificates-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Code', 'Student', 'Email', 'Course', 'Status', 'Issued At']);
    foreach ($rows as $r) {
        fputcsv($out, [
            $r['code'],
            trim($r['first_name'] . ' ' . $r['last_name']),
            $r['email'],
            $r['course_title'],
            $r['status'],
            $r['issued_at'],
        ]);
    }
    fclose($out);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    $tab = (string) ($_POST['return_tab'] ?? 'issued');
    if (!in_array($tab, ['issued', 'templates'], true)) {
        $tab = 'issued';
    }
    $layout = (string) ($_POST['return_layout'] ?? 'list');
    if (!in_array($layout, ['list', 'grid'], true)) {
        $layout = 'list';
    }
    $redirect = iga_url('pages/admin/certificates.php') . '?tab=' . rawurlencode($tab) . '&layout=' . rawurlencode($layout);

    if ($action === 'verify') {
        $code = trim((string) ($_POST['code'] ?? ''));
        if ($code === '') {
            iga_flash('error', 'Enter a certificate code to verify.');
            header('Location: ' . $redirect);
            exit;
        }
        header('Location: ' . $redirect . '&verify=' . rawurlencode($code));
        exit;
    }

    if ($action === 'revoke') {
        $id = (int) ($_POST['id'] ?? 0);
        $cert = iga_fetch_one('SELECT id, code FROM certificates WHERE id = ?', [$id]);
        if ($cert) {
            $pdo->prepare("UPDATE certificates SET status = 'revoked' WHERE id = ?")->execute([$id]);
            iga_flash('success', 'Certificate ' . $cert['code'] . ' revoked.');
        }
        header('Location: ' . $redirect);
        exit;
    }

    if ($action === 'reinstate') {
        $id = (int) ($_POST['id'] ?? 0);
        $cert = iga_fetch_one('SELECT id, code FROM certificates WHERE id = ?', [$id]);
        if ($cert) {
            $pdo->prepare("UPDATE certificates SET status = 'issued' WHERE id = ?")->execute([$id]);
            iga_flash('success', 'Certificate ' . $cert['code'] . ' reinstated.');
        }
        header('Location: ' . $redirect);
        exit;
    }

    if ($action === 'issue') {
        $userId = (int) ($_POST['user_id'] ?? 0);
        $courseId = (int) ($_POST['course_id'] ?? 0);
        $templateId = (int) ($_POST['template_id'] ?? 0) ?: null;
        $student = iga_fetch_one("SELECT id, first_name, last_name FROM users WHERE id = ? AND role = 'student'", [$userId]);
        $course = iga_fetch_one('SELECT id, title FROM courses WHERE id = ?', [$courseId]);
        if (!$student || !$course) {
            iga_flash('error', 'Select a valid student and course.');
        } else {
            if (!$templateId) {
                $def = iga_cert_default_template();
                $templateId = $def ? (int) $def['id'] : null;
            }
            $existing = iga_fetch_one(
                'SELECT id, code, status FROM certificates WHERE user_id = ? AND course_id = ? LIMIT 1',
                [$userId, $courseId]
            );
            if ($existing && $existing['status'] === 'issued') {
                iga_flash('error', 'An active certificate already exists: ' . $existing['code']);
            } elseif ($existing && $existing['status'] === 'revoked') {
                try {
                    $pdo->prepare("UPDATE certificates SET status = 'issued', issued_at = NOW(), template_id = ? WHERE id = ?")
                        ->execute([$templateId, (int) $existing['id']]);
                } catch (Throwable $e) {
                    $pdo->prepare("UPDATE certificates SET status = 'issued', issued_at = NOW() WHERE id = ?")
                        ->execute([(int) $existing['id']]);
                }
                iga_flash('success', 'Re-issued certificate ' . $existing['code'] . '.');
            } else {
                $code = iga_cert_make_code((string) $course['title']);
                for ($i = 0; $i < 5; $i++) {
                    if (!iga_fetch_one('SELECT id FROM certificates WHERE code = ?', [$code])) {
                        break;
                    }
                    $code = iga_cert_make_code((string) $course['title']);
                }
                try {
                    try {
                        $pdo->prepare(
                            'INSERT INTO certificates (user_id, course_id, template_id, code, status) VALUES (?, ?, ?, ?, \'issued\')'
                        )->execute([$userId, $courseId, $templateId, $code]);
                    } catch (Throwable $e) {
                        $pdo->prepare(
                            'INSERT INTO certificates (user_id, course_id, code, status) VALUES (?, ?, ?, \'issued\')'
                        )->execute([$userId, $courseId, $code]);
                    }
                    iga_flash('success', 'Certificate ' . $code . ' issued.');
                } catch (Throwable $e) {
                    iga_flash('error', 'Could not issue certificate.');
                }
            }
        }
        header('Location: ' . $redirect);
        exit;
    }

    if ($action === 'save_template') {
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $slugInput = trim((string) ($_POST['slug'] ?? ''));
        $theme = (string) ($_POST['theme'] ?? 'classic');
        $titleText = trim((string) ($_POST['title_text'] ?? 'Certificate of Completion'));
        $subtitleText = trim((string) ($_POST['subtitle_text'] ?? ''));
        $bodyText = trim((string) ($_POST['body_text'] ?? ''));
        $accent = trim((string) ($_POST['accent_color'] ?? '#198754'));
        $sigName = trim((string) ($_POST['signature_name'] ?? ''));
        $sigTitle = trim((string) ($_POST['signature_title'] ?? ''));
        $status = (string) ($_POST['status'] ?? 'active');
        $isDefault = !empty($_POST['is_default']) ? 1 : 0;

        if (!array_key_exists($theme, iga_certificate_themes())) {
            $theme = 'classic';
        }
        if (!in_array($status, ['active', 'inactive'], true)) {
            $status = 'active';
        }
        if (!preg_match('/^#[0-9A-Fa-f]{3,8}$/', $accent)) {
            $accent = '#198754';
        }
        if ($bodyText === '') {
            $bodyText = 'This is to certify that {{student}} has successfully completed {{course}} on {{date}}.';
        }

        if ($name === '') {
            iga_flash('error', 'Template name is required.');
        } else {
            $slug = iga_cert_template_slugify($slugInput !== '' ? $slugInput : $name);
            $clash = iga_fetch_one(
                'SELECT id FROM certificate_templates WHERE slug = ? AND id <> ? LIMIT 1',
                [$slug, $id]
            );
            if ($clash) {
                $slug .= '-' . time();
            }
            try {
                if ($isDefault) {
                    $pdo->exec('UPDATE certificate_templates SET is_default = 0');
                }
                if ($id > 0) {
                    $pdo->prepare(
                        'UPDATE certificate_templates
                         SET name=?, slug=?, theme=?, title_text=?, subtitle_text=?, body_text=?, accent_color=?,
                             signature_name=?, signature_title=?, is_default=?, status=?
                         WHERE id=?'
                    )->execute([
                        $name, $slug, $theme, $titleText, $subtitleText !== '' ? $subtitleText : null,
                        $bodyText, $accent, $sigName !== '' ? $sigName : null, $sigTitle !== '' ? $sigTitle : null,
                        $isDefault, $status, $id,
                    ]);
                    iga_flash('success', 'Template updated.');
                } else {
                    $pdo->prepare(
                        'INSERT INTO certificate_templates
                         (name, slug, theme, title_text, subtitle_text, body_text, accent_color, signature_name, signature_title, is_default, status)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                    )->execute([
                        $name, $slug, $theme, $titleText, $subtitleText !== '' ? $subtitleText : null,
                        $bodyText, $accent, $sigName !== '' ? $sigName : null, $sigTitle !== '' ? $sigTitle : null,
                        $isDefault, $status,
                    ]);
                    iga_flash('success', 'Template created.');
                }
            } catch (Throwable $e) {
                iga_flash('error', 'Could not save template.');
            }
        }
        header('Location: ' . iga_url('pages/admin/certificates.php') . '?tab=templates&layout=' . rawurlencode($layout));
        exit;
    }

    if ($action === 'delete_template') {
        $id = (int) ($_POST['id'] ?? 0);
        $tpl = iga_fetch_one('SELECT id, name, is_default FROM certificate_templates WHERE id = ?', [$id]);
        if ($tpl) {
            if ((int) $tpl['is_default'] === 1) {
                iga_flash('error', 'Set another default template before deleting this one.');
            } else {
                $pdo->prepare('DELETE FROM certificate_templates WHERE id = ?')->execute([$id]);
                iga_flash('success', 'Template deleted.');
            }
        }
        header('Location: ' . iga_url('pages/admin/certificates.php') . '?tab=templates&layout=' . rawurlencode($layout));
        exit;
    }

    if ($action === 'set_default_template') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $pdo->exec('UPDATE certificate_templates SET is_default = 0');
            $pdo->prepare('UPDATE certificate_templates SET is_default = 1, status = \'active\' WHERE id = ?')->execute([$id]);
            iga_flash('success', 'Default template updated.');
        }
        header('Location: ' . iga_url('pages/admin/certificates.php') . '?tab=templates&layout=' . rawurlencode($layout));
        exit;
    }

    header('Location: ' . $redirect);
    exit;
}

$tab = (string) ($_GET['tab'] ?? 'issued');
if (!in_array($tab, ['issued', 'templates'], true)) {
    $tab = 'issued';
}
$layout = (string) ($_GET['layout'] ?? 'list');
if (!in_array($layout, ['list', 'grid'], true)) {
    $layout = 'list';
}

$totalIssued = iga_count("SELECT COUNT(*) FROM certificates WHERE status = 'issued'");
$monthIssued = iga_count(
    "SELECT COUNT(*) FROM certificates WHERE status = 'issued' AND MONTH(issued_at) = MONTH(CURDATE()) AND YEAR(issued_at) = YEAR(CURDATE())"
);
$revokedCount = iga_count("SELECT COUNT(*) FROM certificates WHERE status = 'revoked'");

$certificates = iga_fetch_all(
    'SELECT cert.*, u.first_name, u.last_name, u.email, c.title AS course_title, t.name AS template_name, t.theme AS template_theme
     FROM certificates cert
     JOIN users u ON u.id = cert.user_id
     JOIN courses c ON c.id = cert.course_id
     LEFT JOIN certificate_templates t ON t.id = cert.template_id
     ORDER BY cert.issued_at DESC'
);

// Fallback if template_id column missing
if (!$certificates && iga_count('SELECT COUNT(*) FROM certificates') > 0) {
    $certificates = iga_fetch_all(
        'SELECT cert.*, u.first_name, u.last_name, u.email, c.title AS course_title, NULL AS template_name, NULL AS template_theme
         FROM certificates cert
         JOIN users u ON u.id = cert.user_id
         JOIN courses c ON c.id = cert.course_id
         ORDER BY cert.issued_at DESC'
    );
}

$templates = [];
try {
    $templates = iga_fetch_all('SELECT * FROM certificate_templates ORDER BY is_default DESC, name ASC');
} catch (Throwable $e) {
    $templates = [];
}

$students = iga_fetch_all(
    "SELECT id, first_name, last_name, email FROM users WHERE role = 'student' AND status = 'active' ORDER BY first_name ASC"
);
$courses = iga_fetch_all(
    "SELECT id, title FROM courses WHERE status IN ('published','pending','draft') ORDER BY title ASC"
);
$activeTemplates = array_values(array_filter($templates, fn($t) => ($t['status'] ?? '') === 'active'));
$defaultTemplate = iga_cert_default_template();

$verifyCode = trim((string) ($_GET['verify'] ?? ''));
$verifyResult = null;
if ($verifyCode !== '') {
    $verifyResult = iga_fetch_one(
        'SELECT cert.*, u.first_name, u.last_name, u.email, c.title AS course_title
         FROM certificates cert
         JOIN users u ON u.id = cert.user_id
         JOIN courses c ON c.id = cert.course_id
         WHERE cert.code = ?
         LIMIT 1',
        [$verifyCode]
    );
}

$previewId = (int) ($_GET['preview'] ?? 0);
$previewCert = null;
$previewTemplate = $defaultTemplate;
if ($previewId > 0) {
    $previewCert = iga_fetch_one(
        'SELECT cert.*, u.first_name, u.last_name, u.email, c.title AS course_title
         FROM certificates cert
         JOIN users u ON u.id = cert.user_id
         JOIN courses c ON c.id = cert.course_id
         WHERE cert.id = ?',
        [$previewId]
    );
    if ($previewCert && !empty($previewCert['template_id'])) {
        $previewTemplate = iga_fetch_one('SELECT * FROM certificate_templates WHERE id = ?', [(int) $previewCert['template_id']]) ?: $defaultTemplate;
    }
}

$previewTemplateId = (int) ($_GET['preview_template'] ?? 0);
$previewTemplateOnly = $previewTemplateId > 0
    ? iga_fetch_one('SELECT * FROM certificate_templates WHERE id = ?', [$previewTemplateId])
    : null;

$baseQs = 'tab=' . rawurlencode($tab) . '&layout=';

$topbarTitle = 'Certificates';
$pageTitle = 'Certificates | IGA Admin';
$pageDescription = 'View, verify, issue certificates, and manage templates.';
$extraCss = ['https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css'];
$extraJs = [
    'https://code.jquery.com/jquery-3.7.1.min.js',
    'https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js',
    'https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js',
];
iga_portal_begin('admin', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
echo iga_certificate_preview_styles();
?>
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
          <h4 class="mb-1">Certificates</h4>
          <p class="text-muted mb-0">Issue certificates, switch grid/list views, manage templates, and preview designs.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <?php if ($tab === 'issued'): ?>
          <div class="btn-group" role="group" aria-label="Layout">
            <a class="btn btn-sm <?= $layout === 'list' ? 'btn-iga' : 'btn-iga-outline' ?>" href="<?= e(iga_url('pages/admin/certificates.php') . '?tab=issued&layout=list') ?>" title="List view"><i class="fas fa-list"></i></a>
            <a class="btn btn-sm <?= $layout === 'grid' ? 'btn-iga' : 'btn-iga-outline' ?>" href="<?= e(iga_url('pages/admin/certificates.php') . '?tab=issued&layout=grid') ?>" title="Grid view"><i class="fas fa-th-large"></i></a>
          </div>
          <button class="btn btn-iga-outline" type="button" data-bs-toggle="modal" data-bs-target="#issueCertModal">
            <i class="fas fa-plus me-1"></i> Issue
          </button>
          <a class="btn btn-iga" href="<?= e(iga_url('pages/admin/certificates.php') . '?export=1') ?>">
            <i class="fas fa-download me-1"></i> Export
          </a>
          <?php else: ?>
          <button class="btn btn-iga" type="button" id="btnNewTemplate" data-bs-toggle="modal" data-bs-target="#templateModal">
            <i class="fas fa-plus me-1"></i> New template
          </button>
          <?php endif; ?>
        </div>
      </div>

      <?php if ($flashSuccess): ?>
      <div class="alert alert-success border-0"><?= e($flashSuccess) ?></div>
      <?php endif; ?>
      <?php if ($flashError): ?>
      <div class="alert alert-danger border-0"><?= e($flashError) ?></div>
      <?php endif; ?>

      <ul class="nav nav-pills mb-4 gap-2">
        <li class="nav-item">
          <a class="nav-link <?= $tab === 'issued' ? 'active' : '' ?>" href="<?= e(iga_url('pages/admin/certificates.php') . '?tab=issued&layout=' . rawurlencode($layout)) ?>">Issued</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $tab === 'templates' ? 'active' : '' ?>" href="<?= e(iga_url('pages/admin/certificates.php') . '?tab=templates&layout=' . rawurlencode($layout)) ?>">Templates</a>
        </li>
      </ul>

      <?php if ($tab === 'issued'): ?>
      <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="stat-card"><p class="stat-label">Total Issued</p><p class="stat-value"><?= number_format($totalIssued) ?></p></div></div>
        <div class="col-md-4"><div class="stat-card"><p class="stat-label">This Month</p><p class="stat-value"><?= number_format($monthIssued) ?></p></div></div>
        <div class="col-md-4"><div class="stat-card"><p class="stat-label">Revoked</p><p class="stat-value"><?= number_format($revokedCount) ?></p></div></div>
      </div>

      <div class="iga-card iga-card-static mb-4">
        <form class="row g-3 align-items-end" method="post">
          <input type="hidden" name="action" value="verify" />
          <input type="hidden" name="return_tab" value="issued" />
          <input type="hidden" name="return_layout" value="<?= e($layout) ?>" />
          <div class="col-md-8">
            <label for="certCode" class="form-label">Verify certificate code</label>
            <input type="text" class="form-control" id="certCode" name="code" value="<?= e($verifyCode) ?>" placeholder="IGA-AI-2026-0001" required />
          </div>
          <div class="col-md-4">
            <button type="submit" class="btn btn-iga w-100"><i class="fas fa-search me-1"></i> Verify</button>
          </div>
        </form>
        <?php if ($verifyCode !== ''): ?>
          <?php if ($verifyResult):
              $ok = ($verifyResult['status'] ?? '') === 'issued';
          ?>
          <div class="alert <?= $ok ? 'alert-success' : 'alert-warning' ?> border-0 mt-3 mb-0">
            <div class="d-flex flex-wrap justify-content-between gap-2 align-items-start">
              <div>
                <strong><?= $ok ? 'Valid certificate' : 'Revoked certificate' ?></strong><br />
                Code: <code><?= e($verifyResult['code']) ?></code><br />
                Student: <?= e(trim($verifyResult['first_name'] . ' ' . $verifyResult['last_name'])) ?><br />
                Course: <?= e($verifyResult['course_title']) ?>
              </div>
              <a class="btn btn-sm btn-iga-outline" href="<?= e(iga_url('pages/admin/certificates.php') . '?' . $baseQs . rawurlencode($layout) . '&preview=' . (int) $verifyResult['id']) ?>">
                <i class="fas fa-certificate me-1"></i> Preview
              </a>
            </div>
          </div>
          <?php else: ?>
          <div class="alert alert-danger border-0 mt-3 mb-0">No certificate found for code <code><?= e($verifyCode) ?></code>.</div>
          <?php endif; ?>
        <?php endif; ?>
      </div>

      <?php if ($layout === 'grid'): ?>
      <div class="row g-3">
        <?php foreach ($certificates as $cert):
            $studentName = trim($cert['first_name'] . ' ' . $cert['last_name']);
            $isRevoked = ($cert['status'] ?? '') === 'revoked';
            $tpl = null;
            if (!empty($cert['template_id'])) {
                $tpl = iga_fetch_one('SELECT * FROM certificate_templates WHERE id = ?', [(int) $cert['template_id']]);
            }
            if (!$tpl) {
                $tpl = $defaultTemplate;
            }
        ?>
        <div class="col-md-6 col-xl-4">
          <div class="iga-card iga-card-static h-100 iga-cert-grid-card">
            <?php iga_render_certificate_preview(iga_cert_preview_data($cert, $tpl), ['compact' => true]); ?>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
              <div>
                <div class="fw-semibold"><?= e($studentName) ?></div>
                <div class="small text-muted"><?= e($cert['course_title']) ?></div>
                <span class="badge <?= $isRevoked ? 'bg-danger' : 'bg-success' ?>"><?= $isRevoked ? 'Revoked' : 'Valid' ?></span>
              </div>
              <div class="d-flex gap-1">
                <a class="btn btn-sm btn-iga-outline" href="<?= e(iga_url('pages/admin/certificates.php') . '?tab=issued&layout=grid&preview=' . (int) $cert['id']) ?>" title="Preview"><i class="fas fa-eye"></i></a>
                <?php if (!$isRevoked): ?>
                <form method="post" class="d-inline" onsubmit="return confirm('Revoke this certificate?');">
                  <input type="hidden" name="action" value="revoke" />
                  <input type="hidden" name="id" value="<?= (int) $cert['id'] ?>" />
                  <input type="hidden" name="return_tab" value="issued" />
                  <input type="hidden" name="return_layout" value="grid" />
                  <button type="submit" class="btn btn-sm btn-iga-ghost text-danger" title="Revoke"><i class="fas fa-ban"></i></button>
                </form>
                <?php else: ?>
                <form method="post" class="d-inline">
                  <input type="hidden" name="action" value="reinstate" />
                  <input type="hidden" name="id" value="<?= (int) $cert['id'] ?>" />
                  <input type="hidden" name="return_tab" value="issued" />
                  <input type="hidden" name="return_layout" value="grid" />
                  <button type="submit" class="btn btn-sm btn-iga-ghost text-success" title="Reinstate"><i class="fas fa-undo"></i></button>
                </form>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if (!$certificates): ?>
        <div class="col-12"><?php iga_empty_state('No certificates issued yet.'); ?></div>
        <?php endif; ?>
      </div>
      <?php else: ?>
      <div class="iga-card iga-card-static">
        <div class="table-responsive">
          <table class="table table-iga datatable w-100">
            <thead><tr><th>Certificate ID</th><th>Student</th><th>Course</th><th>Template</th><th>Issued</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
              <?php foreach ($certificates as $cert):
                  $studentName = trim($cert['first_name'] . ' ' . $cert['last_name']);
                  $isRevoked = ($cert['status'] ?? '') === 'revoked';
              ?>
              <tr>
                <td><code><?= e($cert['code']) ?></code></td>
                <td>
                  <?= e($studentName) ?>
                  <div class="small text-muted"><?= e($cert['email']) ?></div>
                </td>
                <td><?= e($cert['course_title']) ?></td>
                <td><?= e($cert['template_name'] ?? 'Default') ?></td>
                <td><?= e(date('Y-m-d', strtotime((string) $cert['issued_at']))) ?></td>
                <td><span class="badge <?= $isRevoked ? 'bg-danger' : 'bg-success' ?>"><?= $isRevoked ? 'Revoked' : 'Valid' ?></span></td>
                <td class="text-nowrap">
                  <a class="btn btn-sm btn-iga-ghost" href="<?= e(iga_url('pages/admin/certificates.php') . '?tab=issued&layout=list&preview=' . (int) $cert['id']) ?>" title="Preview certificate"><i class="fas fa-certificate"></i></a>
                  <?php if (!$isRevoked): ?>
                  <form method="post" class="d-inline" onsubmit="return confirm('Revoke this certificate?');">
                    <input type="hidden" name="action" value="revoke" />
                    <input type="hidden" name="id" value="<?= (int) $cert['id'] ?>" />
                    <input type="hidden" name="return_tab" value="issued" />
                    <input type="hidden" name="return_layout" value="list" />
                    <button type="submit" class="btn btn-sm btn-iga-ghost text-danger" title="Revoke"><i class="fas fa-ban"></i></button>
                  </form>
                  <?php else: ?>
                  <form method="post" class="d-inline">
                    <input type="hidden" name="action" value="reinstate" />
                    <input type="hidden" name="id" value="<?= (int) $cert['id'] ?>" />
                    <input type="hidden" name="return_tab" value="issued" />
                    <input type="hidden" name="return_layout" value="list" />
                    <button type="submit" class="btn btn-sm btn-iga-ghost text-success" title="Reinstate"><i class="fas fa-undo"></i></button>
                  </form>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php endif; ?>

      <?php else: /* templates tab */ ?>
      <div class="row g-3">
        <?php foreach ($templates as $tpl):
            $sample = [
                'first_name' => 'Aline',
                'last_name' => 'Uwase',
                'course_title' => 'Full-Stack Web Development',
                'code' => 'IGA-DEMO-0001',
                'issued_at' => date('Y-m-d'),
                'status' => 'issued',
            ];
            $payload = [
                'id' => (int) $tpl['id'],
                'name' => $tpl['name'],
                'slug' => $tpl['slug'],
                'theme' => $tpl['theme'],
                'title_text' => $tpl['title_text'],
                'subtitle_text' => $tpl['subtitle_text'] ?? '',
                'body_text' => $tpl['body_text'] ?? '',
                'accent_color' => $tpl['accent_color'],
                'signature_name' => $tpl['signature_name'] ?? '',
                'signature_title' => $tpl['signature_title'] ?? '',
                'status' => $tpl['status'],
                'is_default' => (int) $tpl['is_default'],
            ];
        ?>
        <div class="col-lg-6">
          <div class="iga-card iga-card-static h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
              <div>
                <h5 class="mb-1"><?= e($tpl['name']) ?></h5>
                <div class="d-flex flex-wrap gap-2">
                  <span class="badge bg-secondary-subtle text-secondary"><?= e(iga_certificate_themes()[$tpl['theme']] ?? ucfirst((string) $tpl['theme'])) ?></span>
                  <span class="badge <?= ($tpl['status'] ?? '') === 'active' ? 'bg-success' : 'bg-secondary' ?>"><?= e(ucfirst((string) $tpl['status'])) ?></span>
                  <?php if ((int) $tpl['is_default'] === 1): ?>
                  <span class="badge bg-warning text-dark">Default</span>
                  <?php endif; ?>
                </div>
              </div>
              <div class="d-flex flex-wrap gap-1">
                <a class="btn btn-sm btn-iga-outline" href="<?= e(iga_url('pages/admin/certificates.php') . '?tab=templates&preview_template=' . (int) $tpl['id']) ?>"><i class="fas fa-eye me-1"></i>Preview</a>
                <button type="button" class="btn btn-sm btn-iga-ghost btn-edit-template" data-bs-toggle="modal" data-bs-target="#templateModal" data-template="<?= e(json_encode($payload)) ?>"><i class="fas fa-pen"></i></button>
                <?php if ((int) $tpl['is_default'] !== 1): ?>
                <form method="post" class="d-inline">
                  <input type="hidden" name="action" value="set_default_template" />
                  <input type="hidden" name="id" value="<?= (int) $tpl['id'] ?>" />
                  <input type="hidden" name="return_layout" value="<?= e($layout) ?>" />
                  <button type="submit" class="btn btn-sm btn-iga-ghost" title="Set default"><i class="fas fa-star"></i></button>
                </form>
                <form method="post" class="d-inline" onsubmit="return confirm('Delete this template?');">
                  <input type="hidden" name="action" value="delete_template" />
                  <input type="hidden" name="id" value="<?= (int) $tpl['id'] ?>" />
                  <input type="hidden" name="return_layout" value="<?= e($layout) ?>" />
                  <button type="submit" class="btn btn-sm btn-iga-ghost text-danger" title="Delete"><i class="fas fa-trash"></i></button>
                </form>
                <?php endif; ?>
              </div>
            </div>
            <?php iga_render_certificate_preview(iga_cert_preview_data($sample, $tpl), ['compact' => true]); ?>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if (!$templates): ?>
        <div class="col-12"><?php iga_empty_state('No templates yet. Create one to get started.'); ?></div>
        <?php endif; ?>
      </div>
      <?php endif; ?>

  <div class="modal fade" id="issueCertModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="post">
          <input type="hidden" name="action" value="issue" />
          <input type="hidden" name="return_tab" value="issued" />
          <input type="hidden" name="return_layout" value="<?= e($layout) ?>" />
          <div class="modal-header">
            <h5 class="modal-title">Issue certificate</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label" for="issueStudent">Student</label>
              <select class="form-select" id="issueStudent" name="user_id" required>
                <option value="">Select student</option>
                <?php foreach ($students as $s): ?>
                <option value="<?= (int) $s['id'] ?>"><?= e(trim($s['first_name'] . ' ' . $s['last_name'])) ?> (<?= e($s['email']) ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label" for="issueCourse">Course</label>
              <select class="form-select" id="issueCourse" name="course_id" required>
                <option value="">Select course</option>
                <?php foreach ($courses as $c): ?>
                <option value="<?= (int) $c['id'] ?>"><?= e($c['title']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-0">
              <label class="form-label" for="issueTemplate">Template</label>
              <select class="form-select" id="issueTemplate" name="template_id">
                <option value="">Default template</option>
                <?php foreach ($activeTemplates as $t): ?>
                <option value="<?= (int) $t['id'] ?>" <?= ((int) ($defaultTemplate['id'] ?? 0) === (int) $t['id']) ? 'selected' : '' ?>><?= e($t['name']) ?><?= (int) $t['is_default'] === 1 ? ' (default)' : '' ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-iga">Issue certificate</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="templateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form method="post" id="templateForm">
          <input type="hidden" name="action" value="save_template" />
          <input type="hidden" name="id" id="templateId" value="0" />
          <input type="hidden" name="return_layout" value="<?= e($layout) ?>" />
          <div class="modal-header">
            <h5 class="modal-title" id="templateModalLabel">New template</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label" for="tplName">Name</label>
                <input type="text" class="form-control" id="tplName" name="name" required maxlength="120" />
              </div>
              <div class="col-md-6">
                <label class="form-label" for="tplSlug">Slug</label>
                <input type="text" class="form-control" id="tplSlug" name="slug" maxlength="140" placeholder="auto from name" />
              </div>
              <div class="col-md-4">
                <label class="form-label" for="tplTheme">Theme</label>
                <select class="form-select" id="tplTheme" name="theme">
                  <?php foreach (iga_certificate_themes() as $themeKey => $themeLabel): ?>
                  <option value="<?= e($themeKey) ?>"><?= e($themeLabel) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="tplAccent">Accent color</label>
                <input type="color" class="form-control form-control-color w-100" id="tplAccent" name="accent_color" value="#198754" />
              </div>
              <div class="col-md-4">
                <label class="form-label" for="tplStatus">Status</label>
                <select class="form-select" id="tplStatus" name="status">
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="tplTitle">Certificate title</label>
                <input type="text" class="form-control" id="tplTitle" name="title_text" value="Certificate of Completion" />
              </div>
              <div class="col-md-6">
                <label class="form-label" for="tplSubtitle">Subtitle</label>
                <input type="text" class="form-control" id="tplSubtitle" name="subtitle_text" value="Ikigugu Group Academy" />
              </div>
              <div class="col-12">
                <label class="form-label" for="tplBody">Body text</label>
                <textarea class="form-control" id="tplBody" name="body_text" rows="3">This is to certify that {{student}} has successfully completed {{course}} on {{date}}.</textarea>
                <div class="form-text">Placeholders: {{student}}, {{course}}, {{date}}, {{code}}</div>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="tplSigName">Signature name</label>
                <input type="text" class="form-control" id="tplSigName" name="signature_name" value="Academic Director" />
              </div>
              <div class="col-md-6">
                <label class="form-label" for="tplSigTitle">Signature title</label>
                <input type="text" class="form-control" id="tplSigTitle" name="signature_title" value="Ikigugu Group Academy" />
              </div>
              <div class="col-12">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="1" id="tplDefault" name="is_default" />
                  <label class="form-check-label" for="tplDefault">Set as default template</label>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-iga">Save template</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <?php if ($previewCert):
      $pvData = iga_cert_preview_data($previewCert, $previewTemplate);
  ?>
  <div class="modal fade" id="certPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Certificate preview — <?= e($previewCert['code']) ?></h5>
          <a href="<?= e(iga_url('pages/admin/certificates.php') . '?tab=issued&layout=' . rawurlencode($layout)) ?>" class="btn-close" aria-label="Close"></a>
        </div>
        <div class="modal-body iga-cert-print-root">
          <?php iga_render_certificate_preview($pvData); ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-iga-outline" onclick="window.print()"><i class="fas fa-print me-1"></i> Print</button>
          <a href="<?= e(iga_url('pages/admin/certificates.php') . '?tab=issued&layout=' . rawurlencode($layout)) ?>" class="btn btn-secondary">Close</a>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($previewTemplateOnly):
      $sampleCert = [
          'first_name' => 'Aline',
          'last_name' => 'Uwase',
          'course_title' => 'Full-Stack Web Development',
          'code' => 'IGA-DEMO-0001',
          'issued_at' => date('Y-m-d'),
          'status' => 'issued',
      ];
  ?>
  <div class="modal fade" id="templatePreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Template preview — <?= e($previewTemplateOnly['name']) ?></h5>
          <a href="<?= e(iga_url('pages/admin/certificates.php') . '?tab=templates') ?>" class="btn-close" aria-label="Close"></a>
        </div>
        <div class="modal-body iga-cert-print-root">
          <?php iga_render_certificate_preview(iga_cert_preview_data($sampleCert, $previewTemplateOnly)); ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-iga-outline" onclick="window.print()"><i class="fas fa-print me-1"></i> Print</button>
          <a href="<?= e(iga_url('pages/admin/certificates.php') . '?tab=templates') ?>" class="btn btn-secondary">Close</a>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

<?php
$GLOBALS['inlineFooterScripts'] = <<<'JS'
<script>
(function () {
  function showModal(id) {
    const el = document.getElementById(id);
    if (el && window.bootstrap) {
      bootstrap.Modal.getOrCreateInstance(el).show();
      el.addEventListener('hidden.bs.modal', () => {
        const url = new URL(window.location.href);
        url.searchParams.delete('preview');
        url.searchParams.delete('preview_template');
        window.history.replaceState({}, '', url.pathname + url.search);
      });
    }
  }
  showModal('certPreviewModal');
  showModal('templatePreviewModal');

  const form = document.getElementById('templateForm');
  const titleEl = document.getElementById('templateModalLabel');
  function resetTemplateForm() {
    if (!form) return;
    form.reset();
    document.getElementById('templateId').value = '0';
    document.getElementById('tplAccent').value = '#198754';
    document.getElementById('tplTitle').value = 'Certificate of Completion';
    document.getElementById('tplSubtitle').value = 'Ikigugu Group Academy';
    document.getElementById('tplBody').value = 'This is to certify that {{student}} has successfully completed {{course}} on {{date}}.';
    document.getElementById('tplSigName').value = 'Academic Director';
    document.getElementById('tplSigTitle').value = 'Ikigugu Group Academy';
    document.getElementById('tplDefault').checked = false;
    if (titleEl) titleEl.textContent = 'New template';
  }
  document.getElementById('btnNewTemplate')?.addEventListener('click', resetTemplateForm);
  document.querySelectorAll('.btn-edit-template').forEach((btn) => {
    btn.addEventListener('click', () => {
      let data = {};
      try { data = JSON.parse(btn.getAttribute('data-template') || '{}'); } catch (e) {}
      document.getElementById('templateId').value = data.id || 0;
      document.getElementById('tplName').value = data.name || '';
      document.getElementById('tplSlug').value = data.slug || '';
      document.getElementById('tplTheme').value = data.theme || 'classic';
      document.getElementById('tplAccent').value = data.accent_color || '#198754';
      document.getElementById('tplStatus').value = data.status || 'active';
      document.getElementById('tplTitle').value = data.title_text || '';
      document.getElementById('tplSubtitle').value = data.subtitle_text || '';
      document.getElementById('tplBody').value = data.body_text || '';
      document.getElementById('tplSigName').value = data.signature_name || '';
      document.getElementById('tplSigTitle').value = data.signature_title || '';
      document.getElementById('tplDefault').checked = !!data.is_default;
      if (titleEl) titleEl.textContent = 'Edit template';
    });
  });
})();
</script>
JS;
iga_portal_end($extraJs);
?>
