<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('admin');
$igaCurrent = 'security-dashboard.php';

$failed24h = iga_count(
    "SELECT COUNT(*) FROM login_history WHERE status IN ('failed','blocked') AND created_at >= DATE_SUB(NOW(), INTERVAL 1 DAY)"
);
$blockedIps = iga_count(
    "SELECT COUNT(DISTINCT ip_address) FROM login_history WHERE status = 'blocked' AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)"
);
$totalUsers = max(1, iga_count('SELECT COUNT(*) FROM users'));
$twoFaCount = iga_count('SELECT COUNT(*) FROM users WHERE two_factor_enabled = 1');
$twoFaPct = round(($twoFaCount / $totalUsers) * 100, 1);
$activeSessions = iga_count('SELECT COUNT(*) FROM user_sessions');

$failedWeekly = iga_fetch_all(
    "SELECT DATE(created_at) AS d, DAYNAME(created_at) AS day_name, COUNT(*) AS cnt
     FROM login_history
     WHERE status IN ('failed','blocked') AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
     GROUP BY DATE(created_at), DAYNAME(created_at)
     ORDER BY d ASC"
);
$dayLabels = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
$failedByDay = array_fill_keys($dayLabels, 0);
foreach ($failedWeekly as $row) {
    $short = substr((string) $row['day_name'], 0, 3);
    if (isset($failedByDay[$short])) {
        $failedByDay[$short] = (int) $row['cnt'];
    }
}

$recentFailed = iga_fetch_all(
    "SELECT lh.*, u.email FROM login_history lh LEFT JOIN users u ON u.id = lh.user_id
     WHERE lh.status IN ('failed','blocked') ORDER BY lh.created_at DESC LIMIT 3"
);

$topbarTitle = 'Security';
$pageTitle = 'Security Dashboard | IGA Admin';
$pageDescription = 'Platform-wide security metrics and threat monitoring.';
iga_portal_begin('admin', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="mb-4"><h4 class="mb-1">Security Overview</h4><p class="text-muted mb-0">Platform-wide security metrics and threat monitoring.</p></div>

      <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-value text-danger"><?= $failed24h ?></div><div class="stat-label">Failed logins (24h)</div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-value"><?= $blockedIps ?></div><div class="stat-label">Blocked IPs (7d)</div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-value text-success"><?= $twoFaPct ?>%</div><div class="stat-label">2FA adoption</div><small class="text-muted"><?= $twoFaCount ?> users</small></div></div>
        <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-value"><?= $activeSessions ?></div><div class="stat-label">Active sessions</div><small class="text-success">Monitored</small></div></div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-8">
          <div class="iga-card iga-card-static">
            <h5 class="mb-3"><i class="fas fa-chart-line text-danger me-2"></i>Failed Login Attempts (7 days)</h5>
            <div style="height:260px"><canvas id="chartFailedLogins" aria-label="Failed logins chart"></canvas></div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="iga-card iga-card-static h-100">
            <h5 class="mb-3">Recent alerts</h5>
            <?php foreach ($recentFailed as $i => $fail): ?>
            <div class="notif-item">
              <span class="notif-dot<?= $i > 0 ? ' read' : '' ?>"></span>
              <div>
                <strong class="small"><?= e(ucfirst((string) $fail['status'])) ?> login</strong>
                <p class="small text-muted mb-0"><?= e($fail['ip_address'] ?? 'Unknown IP') ?> · <?= e($fail['email'] ?? 'Unknown user') ?></p>
              </div>
            </div>
            <?php endforeach; ?>
            <?php if (!$recentFailed): ?><p class="text-muted small">No recent failed logins.</p><?php endif; ?>
            <a href="<?= e(iga_url('pages/admin/audit-logs.php')) ?>" class="btn btn-sm btn-iga-outline mt-2">View audit logs</a>
          </div>
        </div>
      </div>

      <div class="iga-card iga-card-static">
        <h5 class="mb-3"><i class="fas fa-shield-halved text-success me-2"></i>Backend Security Controls</h5>
        <div class="row g-3">
          <div class="col-md-6"><div class="tool-tile text-start h-100"><h6><i class="fas fa-lock me-2 text-success"></i>CSRF Protection</h6><p class="small text-muted mb-0">Double-submit cookie + synchronizer tokens on all state-changing requests.</p></div></div>
          <div class="col-md-6"><div class="tool-tile text-start h-100"><h6><i class="fas fa-code me-2 text-warning"></i>XSS Prevention</h6><p class="small text-muted mb-0">Content Security Policy headers, output encoding, and HTML sanitization.</p></div></div>
          <div class="col-md-6"><div class="tool-tile text-start h-100"><h6><i class="fas fa-database me-2 text-primary"></i>SQL Injection</h6><p class="small text-muted mb-0">Parameterized queries via PDO. Input validation on all endpoints.</p></div></div>
          <div class="col-md-6"><div class="tool-tile text-start h-100"><h6><i class="fas fa-gauge-high me-2 text-info"></i>Rate Limiting</h6><p class="small text-muted mb-0">Login: 5 attempts / 15 min. API: 60 req/min per token.</p></div></div>
        </div>
      </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const ctx = document.getElementById('chartFailedLogins');
      if (ctx && window.IGACharts) {
        IGACharts.bar(ctx, <?= json_encode(array_keys($failedByDay)) ?>, [{
          label: 'Failed attempts',
          data: <?= json_encode(array_values($failedByDay)) ?>,
          backgroundColor: '#dc3545',
          borderRadius: 8
        }], { plugins: { legend: { display: false } } });
      }
    });
  </script>
<?php iga_portal_end(); ?>
