<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('admin');
$igaCurrent = 'backups.php';

$lastBackup = iga_setting('last_backup_at', date('Y-m-d H:i:s'));
$backupLogs = iga_fetch_all(
    "SELECT al.*, u.email AS actor_email
     FROM audit_logs al
     LEFT JOIN users u ON u.id = al.actor_id
     WHERE al.action LIKE '%backup%' OR al.action LIKE '%restore%'
     ORDER BY al.created_at DESC
     LIMIT 10"
);
if (!$backupLogs) {
    $backupLogs = iga_fetch_all(
        'SELECT al.*, u.email AS actor_email FROM audit_logs al LEFT JOIN users u ON u.id = al.actor_id ORDER BY al.created_at DESC LIMIT 4'
    );
}

$topbarTitle = 'Backups';
$pageTitle = 'Backups | IGA Admin';
$pageDescription = 'Automated and manual database and file backups.';
iga_portal_begin('admin', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h4 class="mb-1">Backup Management</h4><p class="text-muted mb-0">Automated and manual database &amp; file backups.</p></div>
        <button class="btn btn-iga btn-sm" onclick="IGA.confirm('Run manual backup now?', 'This may take several minutes.').then(r => r.isConfirmed && IGA.toast('Backup started (demo)', 'success'))"><i class="fas fa-play me-1"></i> Run backup now</button>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="stat-card iga-card-static"><div class="stat-value text-success">Healthy</div><div class="stat-label">Last backup status</div><small class="text-muted"><?= e(date('M j, Y g:i A', strtotime($lastBackup))) ?></small></div></div>
        <div class="col-md-4"><div class="stat-card iga-card-static"><div class="stat-value">Daily</div><div class="stat-label">Schedule</div><small class="text-muted">3:00 AM UTC</small></div></div>
        <div class="col-md-4"><div class="stat-card iga-card-static"><div class="stat-value">30</div><div class="stat-label">Retention (days)</div></div></div>
      </div>

      <div class="iga-card iga-card-static">
        <h5 class="mb-3">Recent backups &amp; audit events</h5>
        <div class="table-responsive">
          <table class="table table-iga align-middle mb-0">
            <thead><tr><th>Date</th><th>Action</th><th>Target</th><th>Actor</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
              <tr>
                <td><?= e(date('M j, Y H:i', strtotime($lastBackup))) ?></td>
                <td>Full (DB + files)</td>
                <td>platform</td>
                <td>system</td>
                <td><span class="badge bg-success">Complete</span></td>
                <td><button class="btn btn-sm btn-iga-outline" onclick="IGA.toast('Restore wizard (demo)', 'info')">Restore</button></td>
              </tr>
              <?php foreach ($backupLogs as $log): ?>
              <tr>
                <td><?= e(date('M j, Y H:i', strtotime((string) $log['created_at']))) ?></td>
                <td><?= e($log['action']) ?></td>
                <td><?= e((string) ($log['target'] ?? '—')) ?></td>
                <td><?= e($log['actor_email'] ?? 'system') ?></td>
                <td><span class="badge bg-success">Logged</span></td>
                <td><button class="btn btn-sm btn-iga-outline">Details</button></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
<?php iga_portal_end(); ?>
