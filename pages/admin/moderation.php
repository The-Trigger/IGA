<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('admin');
$igaCurrent = 'moderation.php';
$pdo = iga_db();

$flashSuccess = iga_flash('success');
$flashError = iga_flash('error');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);
    $flag = $id > 0 ? iga_fetch_one('SELECT * FROM moderation_flags WHERE id = ?', [$id]) : null;

    if ($flag && in_array($action, ['resolve', 'dismiss', 'reopen'], true)) {
        $statusMap = [
            'resolve' => 'resolved',
            'dismiss' => 'dismissed',
            'reopen' => 'open',
        ];
        $newStatus = $statusMap[$action];
        $pdo->prepare('UPDATE moderation_flags SET status = ? WHERE id = ?')->execute([$newStatus, $id]);

        $messages = [
            'resolve' => 'Flag resolved (content removed / action taken).',
            'dismiss' => 'Flag dismissed.',
            'reopen' => 'Flag reopened.',
        ];
        iga_flash('success', $messages[$action]);

        try {
            $pdo->prepare('INSERT INTO audit_logs (actor_id, action, target, ip_address) VALUES (?, ?, ?, ?)')
                ->execute([
                    (int) $user['id'],
                    'moderation.' . $action,
                    ($flag['content_type'] ?? 'flag') . '#' . ($flag['content_ref'] ?? $id),
                    $_SERVER['REMOTE_ADDR'] ?? null,
                ]);
        } catch (Throwable $e) {
        }
    } elseif ($action === 'warn' && $flag) {
        // Warn = resolve + note in audit (no separate warn table)
        $pdo->prepare("UPDATE moderation_flags SET status = 'resolved' WHERE id = ?")->execute([$id]);
        iga_flash('success', 'Warning recorded and flag resolved.');
        try {
            $pdo->prepare('INSERT INTO audit_logs (actor_id, action, target, ip_address) VALUES (?, ?, ?, ?)')
                ->execute([
                    (int) $user['id'],
                    'moderation.warn',
                    ($flag['content_type'] ?? 'flag') . '#' . ($flag['content_ref'] ?? $id),
                    $_SERVER['REMOTE_ADDR'] ?? null,
                ]);
        } catch (Throwable $e) {
        }
    } else {
        iga_flash('error', 'Invalid moderation action.');
    }

    header('Location: ' . iga_url('pages/admin/moderation.php'));
    exit;
}

$pendingCount = iga_count("SELECT COUNT(*) FROM moderation_flags WHERE status = 'open'");
$resolvedToday = iga_count(
    "SELECT COUNT(*) FROM moderation_flags WHERE status IN ('resolved','dismissed') AND DATE(created_at) = CURDATE()"
);
$highPriority = iga_count("SELECT COUNT(*) FROM moderation_flags WHERE status = 'open' AND priority = 'high'");

$openFlags = iga_fetch_all(
    'SELECT mf.*, u.email AS reporter_email, u.first_name AS reporter_first, u.last_name AS reporter_last
     FROM moderation_flags mf
     LEFT JOIN users u ON u.id = mf.reporter_id
     WHERE mf.status = ?
     ORDER BY FIELD(mf.priority, "high","medium","low"), mf.created_at DESC',
    ['open']
);

$resolvedFlags = iga_fetch_all(
    'SELECT mf.*, u.email AS reporter_email
     FROM moderation_flags mf
     LEFT JOIN users u ON u.id = mf.reporter_id
     WHERE mf.status IN ("resolved","dismissed")
     ORDER BY mf.created_at DESC
     LIMIT 50'
);

$isForum = static fn(array $f): bool => str_contains((string) $f['content_type'], 'forum');
$isCourse = static fn(array $f): bool => str_contains((string) $f['content_type'], 'course')
    || str_contains((string) $f['content_type'], 'review')
    || str_contains((string) $f['content_type'], 'lesson');
$isMessage = static fn(array $f): bool => str_contains((string) $f['content_type'], 'chat')
    || str_contains((string) $f['content_type'], 'message');

$forumFlags = array_values(array_filter($openFlags, $isForum));
$courseFlags = array_values(array_filter($openFlags, $isCourse));
$messageFlags = array_values(array_filter($openFlags, $isMessage));

$viewId = (int) ($_GET['view'] ?? 0);
$viewFlag = $viewId > 0 ? iga_fetch_one(
    'SELECT mf.*, u.email AS reporter_email, u.first_name AS reporter_first, u.last_name AS reporter_last
     FROM moderation_flags mf
     LEFT JOIN users u ON u.id = mf.reporter_id
     WHERE mf.id = ?',
    [$viewId]
) : null;

$renderFlagCard = static function (array $flag): void {
    $prioBadge = match ($flag['priority']) {
        'high' => 'bg-danger',
        'medium' => 'bg-warning text-dark',
        default => 'bg-info text-dark',
    };
    $border = $flag['priority'] === 'high' ? 'border-warning border-start border-4' : '';
    $reporter = $flag['reporter_email'] ?? 'system';
    if (!empty($flag['reporter_first'])) {
        $reporter = trim(($flag['reporter_first'] ?? '') . ' ' . ($flag['reporter_last'] ?? '')) . ' · ' . ($flag['reporter_email'] ?? '');
    }
    ?>
    <div class="col-lg-6">
      <div class="iga-card iga-card-static <?= $border ?>">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <span class="badge <?= $prioBadge ?>"><?= e(ucfirst((string) $flag['priority'])) ?></span>
          <span class="text-muted small"><?= e(date('M j, H:i', strtotime((string) $flag['created_at']))) ?></span>
        </div>
        <h6><?= e(ucfirst(str_replace('_', ' ', (string) $flag['content_type']))) ?> — ref #<?= e((string) ($flag['content_ref'] ?? '')) ?></h6>
        <p class="small text-muted mb-2">Reported by: <?= e($reporter) ?></p>
        <blockquote class="small bg-light rounded p-2 mb-3"><?= e($flag['reason']) ?></blockquote>
        <div class="d-flex flex-wrap gap-2 mt-3">
          <a class="btn btn-sm btn-iga-ghost" href="<?= e(iga_url('pages/admin/moderation.php') . '?view=' . (int) $flag['id']) ?>">
            <i class="fas fa-eye me-1"></i>View
          </a>
          <form method="post" class="d-inline">
            <input type="hidden" name="action" value="resolve" />
            <input type="hidden" name="id" value="<?= (int) $flag['id'] ?>" />
            <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash me-1"></i>Remove</button>
          </form>
          <form method="post" class="d-inline">
            <input type="hidden" name="action" value="warn" />
            <input type="hidden" name="id" value="<?= (int) $flag['id'] ?>" />
            <button type="submit" class="btn btn-sm btn-warning"><i class="fas fa-exclamation-triangle me-1"></i>Warn</button>
          </form>
          <form method="post" class="d-inline">
            <input type="hidden" name="action" value="dismiss" />
            <input type="hidden" name="id" value="<?= (int) $flag['id'] ?>" />
            <button type="submit" class="btn btn-sm btn-iga-outline">Dismiss</button>
          </form>
        </div>
      </div>
    </div>
    <?php
};

$topbarTitle = 'Moderation';
$pageTitle = 'Moderation | IGA Admin';
$pageDescription = 'Review flagged forum posts, comments, course content, and messages.';
$extraCss = ['https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css'];
$extraJs = [
    'https://code.jquery.com/jquery-3.7.1.min.js',
    'https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js',
    'https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js',
];
iga_portal_begin('admin', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="mb-4">
        <h4 class="mb-1">Content Moderation Queue</h4>
        <p class="text-muted mb-0">Review flagged forum posts, comments, course content, and messages.</p>
      </div>

      <?php if ($flashSuccess): ?>
      <div class="alert alert-success border-0"><?= e($flashSuccess) ?></div>
      <?php endif; ?>
      <?php if ($flashError): ?>
      <div class="alert alert-danger border-0"><?= e($flashError) ?></div>
      <?php endif; ?>

      <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="stat-card"><p class="stat-label">Pending Review</p><p class="stat-value"><?= $pendingCount ?></p></div></div>
        <div class="col-md-3"><div class="stat-card"><p class="stat-label">Resolved Today</p><p class="stat-value"><?= $resolvedToday ?></p></div></div>
        <div class="col-md-3"><div class="stat-card"><p class="stat-label">High Priority</p><p class="stat-value text-danger"><?= $highPriority ?></p></div></div>
        <div class="col-md-3"><div class="stat-card"><p class="stat-label">Open Flags</p><p class="stat-value"><?= count($openFlags) ?></p></div></div>
      </div>

      <ul class="nav nav-pills mb-4 gap-2" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#queueAll" type="button">All (<?= count($openFlags) ?>)</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#queueForum" type="button">Forum (<?= count($forumFlags) ?>)</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#queueCourse" type="button">Courses (<?= count($courseFlags) ?>)</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#queueMessages" type="button">Messages (<?= count($messageFlags) ?>)</button></li>
      </ul>

      <div class="tab-content">
        <div class="tab-pane fade show active" id="queueAll">
          <div class="row g-4">
            <?php foreach ($openFlags as $flag) { $renderFlagCard($flag); } ?>
            <?php if (!$openFlags): ?><div class="col-12"><?php iga_empty_state('Moderation queue is clear.'); ?></div><?php endif; ?>
          </div>
        </div>
        <div class="tab-pane fade" id="queueForum">
          <div class="row g-4">
            <?php foreach ($forumFlags as $flag) { $renderFlagCard($flag); } ?>
            <?php if (!$forumFlags): ?><div class="col-12"><?php iga_empty_state('No open forum flags.'); ?></div><?php endif; ?>
          </div>
        </div>
        <div class="tab-pane fade" id="queueCourse">
          <div class="row g-4">
            <?php foreach ($courseFlags as $flag) { $renderFlagCard($flag); } ?>
            <?php if (!$courseFlags): ?><div class="col-12"><?php iga_empty_state('No open course flags.'); ?></div><?php endif; ?>
          </div>
        </div>
        <div class="tab-pane fade" id="queueMessages">
          <div class="row g-4">
            <?php foreach ($messageFlags as $flag) { $renderFlagCard($flag); } ?>
            <?php if (!$messageFlags): ?><div class="col-12"><?php iga_empty_state('No open message flags.'); ?></div><?php endif; ?>
          </div>
        </div>
      </div>

      <div class="iga-card iga-card-static mt-4">
        <h5 class="mb-3">Moderation History</h5>
        <div class="table-responsive">
          <table class="table table-iga datatable w-100">
            <thead><tr><th>Date</th><th>Content</th><th>Action</th><th>Priority</th><th>Reporter</th><th>Reason</th><th></th></tr></thead>
            <tbody>
              <?php foreach ($resolvedFlags as $flag): ?>
              <tr>
                <td><?= e(date('Y-m-d', strtotime((string) $flag['created_at']))) ?></td>
                <td><?= e($flag['content_type']) ?> #<?= e((string) ($flag['content_ref'] ?? '')) ?></td>
                <td><span class="badge <?= iga_status_badge_class((string) $flag['status']) ?>"><?= e(ucfirst((string) $flag['status'])) ?></span></td>
                <td><?= e(ucfirst((string) $flag['priority'])) ?></td>
                <td><?= e($flag['reporter_email'] ?? 'system') ?></td>
                <td><?= e($flag['reason']) ?></td>
                <td>
                  <form method="post" class="d-inline">
                    <input type="hidden" name="action" value="reopen" />
                    <input type="hidden" name="id" value="<?= (int) $flag['id'] ?>" />
                    <button type="submit" class="btn btn-sm btn-iga-ghost" title="Reopen"><i class="fas fa-rotate-left"></i></button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

  <?php if ($viewFlag): ?>
  <div class="modal fade" id="flagViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Flag details</h5>
          <a href="<?= e(iga_url('pages/admin/moderation.php')) ?>" class="btn-close" aria-label="Close"></a>
        </div>
        <div class="modal-body">
          <p class="mb-2"><span class="text-muted">Type</span><br /><?= e(ucfirst(str_replace('_', ' ', (string) $viewFlag['content_type']))) ?></p>
          <p class="mb-2"><span class="text-muted">Reference</span><br /><?= e((string) ($viewFlag['content_ref'] ?? '—')) ?></p>
          <p class="mb-2"><span class="text-muted">Priority</span><br /><span class="badge bg-secondary"><?= e(ucfirst((string) $viewFlag['priority'])) ?></span></p>
          <p class="mb-2"><span class="text-muted">Status</span><br /><span class="badge <?= iga_status_badge_class((string) $viewFlag['status']) ?>"><?= e(ucfirst((string) $viewFlag['status'])) ?></span></p>
          <p class="mb-2"><span class="text-muted">Reporter</span><br /><?= e($viewFlag['reporter_email'] ?? 'system') ?></p>
          <p class="mb-2"><span class="text-muted">Reason</span><br /><?= e($viewFlag['reason']) ?></p>
          <p class="mb-0"><span class="text-muted">Reported</span><br /><?= e(date('Y-m-d H:i', strtotime((string) $viewFlag['created_at']))) ?></p>
        </div>
        <div class="modal-footer flex-wrap gap-2">
          <?php if (($viewFlag['status'] ?? '') === 'open'): ?>
          <form method="post" class="d-inline">
            <input type="hidden" name="action" value="resolve" />
            <input type="hidden" name="id" value="<?= (int) $viewFlag['id'] ?>" />
            <button type="submit" class="btn btn-danger btn-sm">Remove / Resolve</button>
          </form>
          <form method="post" class="d-inline">
            <input type="hidden" name="action" value="dismiss" />
            <input type="hidden" name="id" value="<?= (int) $viewFlag['id'] ?>" />
            <button type="submit" class="btn btn-iga-outline btn-sm">Dismiss</button>
          </form>
          <?php else: ?>
          <form method="post" class="d-inline">
            <input type="hidden" name="action" value="reopen" />
            <input type="hidden" name="id" value="<?= (int) $viewFlag['id'] ?>" />
            <button type="submit" class="btn btn-iga btn-sm">Reopen</button>
          </form>
          <?php endif; ?>
          <a href="<?= e(iga_url('pages/admin/moderation.php')) ?>" class="btn btn-secondary btn-sm">Close</a>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

<?php
$GLOBALS['inlineFooterScripts'] = <<<'JS'
<script>
(function () {
  const viewModal = document.getElementById('flagViewModal');
  if (viewModal && window.bootstrap) {
    bootstrap.Modal.getOrCreateInstance(viewModal).show();
    viewModal.addEventListener('hidden.bs.modal', () => {
      const url = new URL(window.location.href);
      url.searchParams.delete('view');
      window.history.replaceState({}, '', url.pathname + url.search);
    });
  }
})();
</script>
JS;
iga_portal_end($extraJs);
?>
