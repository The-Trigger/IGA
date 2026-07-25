<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('admin');
$igaCurrent = 'dashboard.php';

$totalUsers = iga_count('SELECT COUNT(*) FROM users');
$students = iga_count("SELECT COUNT(*) FROM users WHERE role = 'student'");
$instructors = iga_count("SELECT COUNT(*) FROM users WHERE role = 'instructor'");
$courses = iga_count('SELECT COUNT(*) FROM courses');
$pendingCourses = iga_count("SELECT COUNT(*) FROM courses WHERE status = 'pending'");
$subs = iga_count("SELECT COUNT(*) FROM subscriptions WHERE status = 'active'");
$certs = iga_count('SELECT COUNT(*) FROM certificates');
$revenue = (float) iga_fetch_one(
    "SELECT COALESCE(SUM(amount), 0) AS t FROM payments WHERE status = 'completed' AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())"
)['t'];
$aiUsage = (int) iga_fetch_one(
    "SELECT COALESCE(SUM(tokens_used), 0) AS t FROM ai_usage_logs WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())"
)['t'];

$activity = iga_fetch_all(
    'SELECT lh.status, lh.created_at, u.first_name, u.last_name, u.email
     FROM login_history lh
     LEFT JOIN users u ON u.id = lh.user_id
     ORDER BY lh.created_at DESC LIMIT 8'
);

$topbarTitle = 'Dashboard';
$pageTitle = 'Admin Dashboard | IGA';
$pageDescription = 'IGA Admin platform overview';
iga_portal_begin('admin', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="welcome-card mb-4">
        <div class="row align-items-center">
          <div class="col-lg-8">
            <h2 class="mb-2">Platform Overview</h2>
            <p class="mb-0 opacity-90">Monitor growth, revenue, AI usage, and recent activity across Ikigugu Group Academy.</p>
          </div>
          <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
            <span class="xp-chip"><i class="fas fa-circle text-success" style="font-size:0.5rem"></i> All systems operational</span>
          </div>
        </div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
              <div><p class="stat-label">Total Users</p><p class="stat-value"><?= number_format($totalUsers) ?></p></div>
              <div class="stat-icon"><i class="fas fa-users"></i></div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
              <div><p class="stat-label">Students</p><p class="stat-value"><?= number_format($students) ?></p></div>
              <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
              <div><p class="stat-label">Instructors</p><p class="stat-value"><?= number_format($instructors) ?></p></div>
              <div class="stat-icon gold"><i class="fas fa-chalkboard-user"></i></div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
              <div><p class="stat-label">Courses</p><p class="stat-value"><?= number_format($courses) ?></p><small class="text-muted"><?= $pendingCourses ?> pending</small></div>
              <div class="stat-icon"><i class="fas fa-book"></i></div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
              <div><p class="stat-label">Revenue</p><p class="stat-value">$<?= number_format($revenue / 1000, 1) ?>k</p><small class="text-success">This month</small></div>
              <div class="stat-icon gold"><i class="fas fa-dollar-sign"></i></div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
              <div><p class="stat-label">Subscriptions</p><p class="stat-value"><?= number_format($subs) ?></p><small class="text-success">Active</small></div>
              <div class="stat-icon"><i class="fas fa-repeat"></i></div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
              <div><p class="stat-label">AI Usage</p><p class="stat-value"><?= number_format($aiUsage / 1000, 1) ?>k</p><small class="text-muted">Tokens this month</small></div>
              <div class="stat-icon"><i class="fas fa-robot"></i></div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
              <div><p class="stat-label">Certificates</p><p class="stat-value"><?= number_format($certs) ?></p><small class="text-muted">Issued</small></div>
              <div class="stat-icon gold"><i class="fas fa-certificate"></i></div>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-6"><div class="iga-card iga-card-static h-100"><h3 class="h6 fw-bold mb-3">User Growth</h3><div style="height:240px"><canvas id="chartUserGrowth"></canvas></div></div></div>
        <div class="col-lg-6"><div class="iga-card iga-card-static h-100"><h3 class="h6 fw-bold mb-3">Course Popularity</h3><div style="height:240px"><canvas id="chartCoursePopularity"></canvas></div></div></div>
        <div class="col-lg-6"><div class="iga-card iga-card-static h-100"><h3 class="h6 fw-bold mb-3">AI Usage</h3><div style="height:240px"><canvas id="chartAiUsage"></canvas></div></div></div>
        <div class="col-lg-6"><div class="iga-card iga-card-static h-100"><h3 class="h6 fw-bold mb-3">Platform Revenue</h3><div style="height:240px"><canvas id="chartPlatformRevenue"></canvas></div></div></div>
      </div>

      <div class="iga-card iga-card-static">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h3 class="h6 fw-bold mb-0">Recent activity</h3>
          <a href="<?= e(iga_url('pages/admin/audit-logs.php')) ?>" class="small">Audit logs</a>
        </div>
        <ul class="list-unstyled mb-0">
          <?php foreach ($activity as $row): ?>
          <li class="d-flex justify-content-between py-2 border-bottom small">
            <span><i class="fas fa-<?= $row['status'] === 'success' ? 'check text-success' : 'xmark text-danger' ?> me-2"></i><?= e(trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')) ?: ($row['email'] ?? 'Unknown')) ?> — login <?= e($row['status']) ?></span>
            <span class="text-muted"><?= e(date('M j, H:i', strtotime((string) $row['created_at']))) ?></span>
          </li>
          <?php endforeach; ?>
          <?php if (!$activity): ?><li class="text-muted small">No login activity yet.</li><?php endif; ?>
        </ul>
      </div>
<?php iga_portal_end(); ?>
