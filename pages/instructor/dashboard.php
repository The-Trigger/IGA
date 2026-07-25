<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('instructor');
$igaCurrent = 'dashboard.php';
$iid = (int) $user['id'];

$activeCourses = iga_count('SELECT COUNT(*) FROM courses WHERE instructor_id = ? AND status = ?', [$iid, 'published']);
$totalStudents = (int) iga_fetch_one(
    'SELECT COALESCE(SUM(c.students_count), 0) AS t FROM courses c WHERE c.instructor_id = ?',
    [$iid]
)['t'];
$pendingReviews = iga_count(
    'SELECT COUNT(*) FROM assignment_submissions s
     JOIN assignments a ON a.id = s.assignment_id
     JOIN courses c ON c.id = a.course_id
     WHERE c.instructor_id = ? AND s.status = ?',
    [$iid, 'submitted']
);
$monthRevenue = (float) iga_fetch_one(
    'SELECT COALESCE(SUM(p.amount), 0) AS t
     FROM payments p
     JOIN courses c ON c.id = p.course_id
     WHERE c.instructor_id = ? AND p.status = ?
       AND MONTH(p.created_at) = MONTH(CURDATE()) AND YEAR(p.created_at) = YEAR(CURDATE())',
    [$iid, 'completed']
)['t'];

$assignments = iga_fetch_all(
    'SELECT a.title, c.title AS course_title, COUNT(s.id) AS submissions
     FROM assignments a
     JOIN courses c ON c.id = a.course_id
     LEFT JOIN assignment_submissions s ON s.assignment_id = a.id
     WHERE c.instructor_id = ?
     GROUP BY a.id, a.title, c.title
     ORDER BY a.id DESC LIMIT 5',
    [$iid]
);

$enrollMonthly = iga_fetch_all(
    'SELECT DATE_FORMAT(e.enrolled_at, "%b") AS lbl, MONTH(e.enrolled_at) AS m, COUNT(*) AS cnt
     FROM enrollments e
     JOIN courses c ON c.id = e.course_id
     WHERE c.instructor_id = ? AND e.enrolled_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
     GROUP BY YEAR(e.enrolled_at), MONTH(e.enrolled_at), DATE_FORMAT(e.enrolled_at, "%b")
     ORDER BY YEAR(e.enrolled_at), MONTH(e.enrolled_at)',
    [$iid]
);
$revMonthly = iga_fetch_all(
    'SELECT DATE_FORMAT(p.created_at, "%b") AS lbl, COALESCE(SUM(p.amount), 0) AS total
     FROM payments p
     JOIN courses c ON c.id = p.course_id
     WHERE c.instructor_id = ? AND p.status = ? AND p.created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
     GROUP BY YEAR(p.created_at), MONTH(p.created_at), DATE_FORMAT(p.created_at, "%b")
     ORDER BY YEAR(p.created_at), MONTH(p.created_at)',
    [$iid, 'completed']
);

$perfBuckets = iga_fetch_one(
    'SELECT
        SUM(CASE WHEN e.progress_percent >= 80 THEN 1 ELSE 0 END) AS excellent,
        SUM(CASE WHEN e.progress_percent BETWEEN 50 AND 79 THEN 1 ELSE 0 END) AS good,
        SUM(CASE WHEN e.progress_percent < 50 THEN 1 ELSE 0 END) AS at_risk
     FROM enrollments e
     JOIN courses c ON c.id = e.course_id
     WHERE c.instructor_id = ?',
    [$iid]
);

$avgRating = round((float) iga_fetch_one(
    'SELECT COALESCE(AVG(cr.rating), 0) AS r FROM course_reviews cr JOIN courses c ON c.id = cr.course_id WHERE c.instructor_id = ?',
    [$iid]
)['r'], 1);

$hour = (int) date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
$displayName = (stripos((string) $user['first_name'], 'Dr') === 0) ? iga_full_name($user) : ((!empty($user['title']) ? $user['title'] . ' ' : 'Dr. ') . $user['last_name']);

$topbarTitle = 'Instructor Dashboard';
$pageTitle = 'Instructor Dashboard | IGA';
$pageDescription = 'IGA Instructor Dashboard — course stats, revenue, and student performance.';
iga_portal_begin('instructor', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription, 'pendingBadge' => $pendingReviews]);
?>
      <section class="welcome-card mb-4">
        <div class="row align-items-center g-3">
          <div class="col-lg-8">
            <span class="ai-badge mb-2" style="background:rgba(255,255,255,.2);color:#fff"><i class="fas fa-robot"></i> AI Teaching Assistant</span>
            <h2 class="mb-2"><?= e($greeting) ?>, <?= e($displayName) ?></h2>
            <p class="mb-3 opacity-90">You have <strong><?= $activeCourses ?> active courses</strong> and <strong><?= $pendingReviews ?> submissions</strong> awaiting review.</p>
            <div class="d-flex flex-wrap gap-2">
              <span class="xp-chip"><i class="fas fa-users"></i> <?= number_format($totalStudents) ?> students</span>
              <span class="xp-chip"><i class="fas fa-star text-warning"></i> <?= e((string) $avgRating) ?> rating</span>
              <span class="xp-chip"><i class="fas fa-coins text-warning"></i> $<?= number_format($monthRevenue, 0) ?> this month</span>
            </div>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a href="<?= e(iga_url('pages/instructor/ai-tools.php')) ?>" class="btn btn-iga-gold me-2"><i class="fas fa-wand-magic-sparkles me-1"></i> AI Lecturer Suite</a>
            <a href="<?= e(iga_url('pages/instructor/assignments.php')) ?>" class="btn btn-outline-light btn-sm me-2">Review Submissions</a>
            <a href="<?= e(iga_url('pages/instructor/course-edit.php')) ?>" class="btn btn-outline-light btn-sm">New Course</a>
          </div>
        </div>
      </section>

      <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card iga-card-static h-100">
            <div class="d-flex justify-content-between align-items-start">
              <div><div class="stat-value"><?= $activeCourses ?></div><div class="stat-label">Active Courses</div><small class="text-success"><i class="fas fa-book"></i> Published</small></div>
              <div class="stat-icon"><i class="fas fa-book"></i></div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card iga-card-static h-100">
            <div class="d-flex justify-content-between align-items-start">
              <div><div class="stat-value"><?= number_format($totalStudents) ?></div><div class="stat-label">Total Students</div><small class="text-success"><i class="fas fa-users"></i> Across courses</small></div>
              <div class="stat-icon gold"><i class="fas fa-user-graduate"></i></div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card iga-card-static h-100">
            <div class="d-flex justify-content-between align-items-start">
              <div><div class="stat-value">$<?= number_format($monthRevenue, 0) ?></div><div class="stat-label">Monthly Revenue</div><small class="text-success"><i class="fas fa-arrow-up"></i> Payments</small></div>
              <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card iga-card-static h-100">
            <div class="d-flex justify-content-between align-items-start">
              <div><div class="stat-value"><?= $pendingReviews ?></div><div class="stat-label">Pending Reviews</div><small class="text-warning"><i class="fas fa-clock"></i> Needs attention</small></div>
              <div class="stat-icon gold"><i class="fas fa-clipboard-check"></i></div>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-8">
          <div class="iga-card iga-card-static h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h3 class="h6 mb-0 fw-bold">Enrollment Trends</h3>
              <select class="form-select form-select-sm w-auto" aria-label="Chart period"><option>Last 6 months</option><option>Last 12 months</option></select>
            </div>
            <div style="height:260px"><canvas id="chartEnrollments" aria-label="Enrollment trends chart"></canvas></div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="iga-card iga-card-static h-100">
            <h3 class="h6 fw-bold mb-3">Student Performance</h3>
            <div style="height:260px"><canvas id="chartStudentPerf" aria-label="Student performance chart"></canvas></div>
          </div>
        </div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-5">
          <div class="iga-card iga-card-static h-100">
            <h3 class="h6 fw-bold mb-3">Revenue Overview</h3>
            <div style="height:220px"><canvas id="chartRevenue" aria-label="Revenue chart"></canvas></div>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="iga-card iga-card-static h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h3 class="h6 mb-0 fw-bold">Assignment Status</h3>
              <a href="<?= e(iga_url('pages/instructor/assignments.php')) ?>" class="small">View all</a>
            </div>
            <div class="table-responsive">
              <table class="table table-iga table-sm align-middle mb-0">
                <thead><tr><th>Assignment</th><th>Course</th><th>Submissions</th></tr></thead>
                <tbody>
                  <?php foreach ($assignments as $row): ?>
                  <tr><td><?= e($row['title']) ?></td><td><?= e($row['course_title']) ?></td><td><?= (int) $row['submissions'] ?></td></tr>
                  <?php endforeach; ?>
                  <?php if (!$assignments): ?><tr><td colspan="3" class="text-muted">No assignments yet</td></tr><?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (!window.IGACharts) return;
      const c = IGACharts.colors;
      const enroll = document.getElementById('chartEnrollments');
      if (enroll) {
        IGACharts.line(enroll, <?= json_encode(array_column($enrollMonthly, 'lbl') ?: ['No data']) ?>, [{
          label: 'Enrollments',
          data: <?= json_encode(array_map('intval', array_column($enrollMonthly, 'cnt')) ?: [0]) ?>,
          borderColor: c.green,
          backgroundColor: 'rgba(25,135,84,0.12)',
          fill: true,
          tension: 0.35,
        }]);
      }
      const revenue = document.getElementById('chartRevenue');
      if (revenue) {
        IGACharts.bar(revenue, <?= json_encode(array_column($revMonthly, 'lbl') ?: ['No data']) ?>, [{
          label: 'Revenue ($)',
          data: <?= json_encode(array_map(fn($r) => (float) $r['total'], $revMonthly) ?: [0]) ?>,
          backgroundColor: c.gold,
          borderRadius: 8,
        }]);
      }
      const perf = document.getElementById('chartStudentPerf');
      if (perf) {
        IGACharts.doughnut(perf, ['Excellent', 'Good', 'At risk'], [
          <?= (int) ($perfBuckets['excellent'] ?? 0) ?>,
          <?= (int) ($perfBuckets['good'] ?? 0) ?>,
          <?= (int) ($perfBuckets['at_risk'] ?? 0) ?>
        ], [c.green, c.gold, '#dc3545']);
      }
    });
  </script>
<?php iga_portal_end(); ?>
