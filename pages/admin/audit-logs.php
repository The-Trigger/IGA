<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('admin');
$igaCurrent = 'audit-logs.php';

$auditLogs = iga_fetch_all(
    'SELECT al.*, u.email AS actor_email, u.first_name, u.last_name
     FROM audit_logs al
     LEFT JOIN users u ON u.id = al.actor_id
     ORDER BY al.created_at DESC'
);

function iga_audit_severity(string $action): string
{
    if (str_contains($action, 'failed') || str_contains($action, 'blocked')) {
        return 'critical';
    }
    if (str_contains($action, 'suspend') || str_contains($action, 'refund')) {
        return 'warning';
    }
    return 'info';
}

$topbarTitle = 'Audit Logs';
$pageTitle = 'Audit Logs | IGA Admin';
$pageDescription = 'Track all administrative and security events.';
$extraCss = ['https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css'];
$extraJs = [
    'https://code.jquery.com/jquery-3.7.1.min.js',
    'https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js',
    'https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js',
];
iga_portal_begin('admin', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h4 class="mb-1">Audit Logs</h4><p class="text-muted mb-0">Track all administrative and security events.</p></div>
        <button class="btn btn-iga-outline" onclick="IGA.toast('Audit log exported (demo)', 'success')"><i class="fas fa-download me-1"></i> Export</button>
      </div>

      <div class="iga-card iga-card-static mb-4">
        <div class="row g-3">
          <div class="col-md-3"><label for="filterAction" class="form-label small">Action type</label><select class="form-select form-select-sm" id="filterAction"><option value="">All actions</option><?php foreach (array_unique(array_column($auditLogs, 'action')) as $act): ?><option><?= e($act) ?></option><?php endforeach; ?></select></div>
          <div class="col-md-3"><label for="filterActor" class="form-label small">Actor</label><select class="form-select form-select-sm" id="filterActor"><option value="">All actors</option><?php foreach (array_unique(array_filter(array_column($auditLogs, 'actor_email'))) as $email): ?><option><?= e($email) ?></option><?php endforeach; ?><option>system</option></select></div>
          <div class="col-md-3"><label for="filterSeverity" class="form-label small">Severity</label><select class="form-select form-select-sm" id="filterSeverity"><option value="">All</option><option>info</option><option>warning</option><option>critical</option></select></div>
          <div class="col-md-3 d-flex align-items-end"><button class="btn btn-sm btn-iga w-100" onclick="IGA.toast('Filters applied (demo)')">Apply Filters</button></div>
        </div>
      </div>

      <div class="iga-card iga-card-static">
        <div class="table-responsive">
          <table class="table table-iga datatable w-100" id="auditTable">
            <thead><tr><th>Timestamp</th><th>Actor</th><th>Action</th><th>Target</th><th>IP</th><th>Severity</th><th>Details</th></tr></thead>
            <tbody>
              <?php foreach ($auditLogs as $log):
                  $severity = iga_audit_severity((string) $log['action']);
                  $sevBadge = match ($severity) {
                      'critical' => 'bg-danger',
                      'warning' => 'bg-warning text-dark',
                      default => 'bg-info',
                  };
                  $actor = $log['actor_email'] ?? 'system';
                  if ($log['first_name']) {
                      $actor = trim($log['first_name'] . ' ' . ($log['last_name'] ?? '')) . ' (' . $log['actor_email'] . ')';
                  }
              ?>
              <tr>
                <td><?= e(date('Y-m-d H:i:s', strtotime((string) $log['created_at']))) ?></td>
                <td><?= e($actor) ?></td>
                <td><code><?= e($log['action']) ?></code></td>
                <td><?= e((string) ($log['target'] ?? '')) ?></td>
                <td><?= e((string) ($log['ip_address'] ?? '—')) ?></td>
                <td><span class="badge <?= $sevBadge ?>"><?= e($severity) ?></span></td>
                <td><?= e((string) ($log['target'] ?? '')) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
<?php iga_portal_end($extraJs); ?>
