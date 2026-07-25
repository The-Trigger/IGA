<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('admin');
$igaCurrent = 'reports.php';

$totalUsers = iga_count('SELECT COUNT(*) FROM users');
$totalCourses = iga_count('SELECT COUNT(*) FROM courses');
$totalRevenue = (float) iga_fetch_one("SELECT COALESCE(SUM(amount), 0) AS t FROM payments WHERE status = 'completed'")['t'];
$totalEnrollments = iga_count('SELECT COUNT(*) FROM enrollments');
$totalCerts = iga_count('SELECT COUNT(*) FROM certificates');
$aiTokens = (int) iga_fetch_one('SELECT COALESCE(SUM(tokens_used), 0) AS t FROM ai_usage_logs')['t'];

$topbarTitle = 'Reports';
$pageTitle = 'Reports | IGA Admin';
$pageDescription = 'Generate and export platform reports.';
iga_portal_begin('admin', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h4 class="mb-1">Reports &amp; Analytics</h4><p class="text-muted mb-0">Generate and export platform reports.</p></div>
        <select class="form-select form-select-sm" id="reportPeriod" style="width:auto"><option>Last 7 days</option><option selected>Last 30 days</option><option>Last 90 days</option><option>This year</option></select>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="stat-card"><p class="stat-label">Users</p><p class="stat-value"><?= number_format($totalUsers) ?></p></div></div>
        <div class="col-md-3"><div class="stat-card"><p class="stat-label">Courses</p><p class="stat-value"><?= number_format($totalCourses) ?></p></div></div>
        <div class="col-md-3"><div class="stat-card"><p class="stat-label">Revenue</p><p class="stat-value">$<?= number_format($totalRevenue, 0) ?></p></div></div>
        <div class="col-md-3"><div class="stat-card"><p class="stat-label">Enrollments</p><p class="stat-value"><?= number_format($totalEnrollments) ?></p></div></div>
      </div>

      <div class="row g-4">
        <div class="col-md-6 col-xl-4">
          <div class="iga-card h-100">
            <div class="d-flex align-items-start gap-3">
              <div class="stat-icon"><i class="fas fa-users"></i></div>
              <div class="flex-grow-1">
                <h5>User Growth Report</h5>
                <p class="text-muted small mb-3"><?= number_format($totalUsers) ?> registered users across all roles.</p>
                <div class="d-flex gap-2"><button class="btn btn-sm btn-iga" onclick="exportReport('User Growth', 'csv')"><i class="fas fa-file-csv me-1"></i>CSV</button><button class="btn btn-sm btn-iga-outline" onclick="exportReport('User Growth', 'pdf')"><i class="fas fa-file-pdf me-1"></i>PDF</button></div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-xl-4">
          <div class="iga-card h-100">
            <div class="d-flex align-items-start gap-3">
              <div class="stat-icon gold"><i class="fas fa-sack-dollar"></i></div>
              <div class="flex-grow-1">
                <h5>Revenue Report</h5>
                <p class="text-muted small mb-3">$<?= number_format($totalRevenue, 2) ?> in completed payments.</p>
                <div class="d-flex gap-2"><button class="btn btn-sm btn-iga" onclick="exportReport('Revenue', 'csv')"><i class="fas fa-file-csv me-1"></i>CSV</button><button class="btn btn-sm btn-iga-outline" onclick="exportReport('Revenue', 'pdf')"><i class="fas fa-file-pdf me-1"></i>PDF</button></div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-xl-4">
          <div class="iga-card h-100">
            <div class="d-flex align-items-start gap-3">
              <div class="stat-icon"><i class="fas fa-book-open"></i></div>
              <div class="flex-grow-1">
                <h5>Course Performance</h5>
                <p class="text-muted small mb-3"><?= number_format($totalCourses) ?> courses · <?= number_format($totalEnrollments) ?> enrollments.</p>
                <div class="d-flex gap-2"><button class="btn btn-sm btn-iga" onclick="exportReport('Course Performance', 'csv')"><i class="fas fa-file-csv me-1"></i>CSV</button><button class="btn btn-sm btn-iga-outline" onclick="exportReport('Course Performance', 'pdf')"><i class="fas fa-file-pdf me-1"></i>PDF</button></div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-xl-4">
          <div class="iga-card h-100">
            <div class="d-flex align-items-start gap-3">
              <div class="stat-icon"><i class="fas fa-robot"></i></div>
              <div class="flex-grow-1">
                <h5>AI Usage Report</h5>
                <p class="text-muted small mb-3"><?= number_format($aiTokens) ?> tokens consumed platform-wide.</p>
                <div class="d-flex gap-2"><button class="btn btn-sm btn-iga" onclick="exportReport('AI Usage', 'csv')"><i class="fas fa-file-csv me-1"></i>CSV</button><button class="btn btn-sm btn-iga-outline" onclick="exportReport('AI Usage', 'pdf')"><i class="fas fa-file-pdf me-1"></i>PDF</button></div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-xl-4">
          <div class="iga-card h-100">
            <div class="d-flex align-items-start gap-3">
              <div class="stat-icon gold"><i class="fas fa-certificate"></i></div>
              <div class="flex-grow-1">
                <h5>Certificates Report</h5>
                <p class="text-muted small mb-3"><?= number_format($totalCerts) ?> certificates issued.</p>
                <div class="d-flex gap-2"><button class="btn btn-sm btn-iga" onclick="exportReport('Certificates', 'csv')"><i class="fas fa-file-csv me-1"></i>CSV</button><button class="btn btn-sm btn-iga-outline" onclick="exportReport('Certificates', 'pdf')"><i class="fas fa-file-pdf me-1"></i>PDF</button></div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-xl-4">
          <div class="iga-card h-100">
            <div class="d-flex align-items-start gap-3">
              <div class="stat-icon"><i class="fas fa-shield-halved"></i></div>
              <div class="flex-grow-1">
                <h5>Compliance Report</h5>
                <p class="text-muted small mb-3">Audit logs, moderation actions, and access events.</p>
                <div class="d-flex gap-2"><button class="btn btn-sm btn-iga" onclick="exportReport('Compliance', 'csv')"><i class="fas fa-file-csv me-1"></i>CSV</button><button class="btn btn-sm btn-iga-outline" onclick="exportReport('Compliance', 'pdf')"><i class="fas fa-file-pdf me-1"></i>PDF</button></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="iga-card iga-card-static mt-4">
        <h5 class="mb-3">Platform aggregates summary</h5>
        <div class="table-responsive">
          <table class="table table-iga mb-0">
            <thead><tr><th>Metric</th><th>Count / Total</th><th>Source</th></tr></thead>
            <tbody>
              <tr><td>Registered users</td><td><?= number_format($totalUsers) ?></td><td>users</td></tr>
              <tr><td>Published &amp; draft courses</td><td><?= number_format($totalCourses) ?></td><td>courses</td></tr>
              <tr><td>Completed payment revenue</td><td>$<?= number_format($totalRevenue, 2) ?></td><td>payments</td></tr>
              <tr><td>Total enrollments</td><td><?= number_format($totalEnrollments) ?></td><td>enrollments</td></tr>
              <tr><td>Certificates issued</td><td><?= number_format($totalCerts) ?></td><td>certificates</td></tr>
              <tr><td>AI tokens used</td><td><?= number_format($aiTokens) ?></td><td>ai_usage_logs</td></tr>
            </tbody>
          </table>
        </div>
      </div>

  <script>
    function exportReport(name, format) {
      IGA.showLoading();
      setTimeout(() => { IGA.hideLoading(); IGA.toast(name + " report exported as " + format.toUpperCase() + " (demo)", "success"); }, 900);
    }
  </script>
<?php iga_portal_end(); ?>
