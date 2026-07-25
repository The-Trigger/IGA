<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('instructor');
$igaCurrent = 'revenue.php';
$iid = (int) $user['id'];

$monthRevenue = (float) iga_fetch_one(
    'SELECT COALESCE(SUM(p.amount), 0) AS total
     FROM payments p
     JOIN courses c ON c.id = p.course_id
     WHERE c.instructor_id = ? AND p.status = ? AND MONTH(p.created_at) = MONTH(CURDATE()) AND YEAR(p.created_at) = YEAR(CURDATE())',
    [$iid, 'completed']
)['total'];

$ytdRevenue = (float) iga_fetch_one(
    'SELECT COALESCE(SUM(p.amount), 0) AS total
     FROM payments p
     JOIN courses c ON c.id = p.course_id
     WHERE c.instructor_id = ? AND p.status = ? AND YEAR(p.created_at) = YEAR(CURDATE())',
    [$iid, 'completed']
)['total'];

$pendingPayout = (float) iga_fetch_one(
    'SELECT COALESCE(SUM(p.amount), 0) AS total
     FROM payments p
     JOIN courses c ON c.id = p.course_id
     WHERE c.instructor_id = ? AND p.status = ?',
    [$iid, 'pending']
)['total'];

$reviewStats = iga_fetch_one(
    'SELECT COALESCE(AVG(cr.rating), 0) AS avg_rating, COUNT(*) AS cnt
     FROM course_reviews cr
     JOIN courses c ON c.id = cr.course_id
     WHERE c.instructor_id = ?',
    [$iid]
);
$avgRating = round((float) ($reviewStats['avg_rating'] ?? 0), 1);
$reviewCount = (int) ($reviewStats['cnt'] ?? 0);

$monthlyRows = iga_fetch_all(
    'SELECT DATE_FORMAT(p.created_at, "%b") AS month_label, MONTH(p.created_at) AS m,
            COALESCE(SUM(p.amount), 0) AS total
     FROM payments p
     JOIN courses c ON c.id = p.course_id
     WHERE c.instructor_id = ? AND p.status = ?
       AND p.created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
     GROUP BY YEAR(p.created_at), MONTH(p.created_at), DATE_FORMAT(p.created_at, "%b")
     ORDER BY YEAR(p.created_at), MONTH(p.created_at)',
    [$iid, 'completed']
);
$monthLabels = array_column($monthlyRows, 'month_label');
$monthTotals = array_map(fn($r) => (float) $r['total'], $monthlyRows);

$topCourses = iga_fetch_all(
    'SELECT c.title, c.students_count,
            COALESCE(SUM(CASE WHEN p.status = "completed" THEN p.amount ELSE 0 END), 0) AS revenue
     FROM courses c
     LEFT JOIN payments p ON p.course_id = c.id
     WHERE c.instructor_id = ?
     GROUP BY c.id, c.title, c.students_count
     ORDER BY revenue DESC, c.students_count DESC
     LIMIT 5',
    [$iid]
);

$revenueByCourse = iga_fetch_all(
    'SELECT c.title, COALESCE(SUM(p.amount), 0) AS revenue
     FROM courses c
     LEFT JOIN payments p ON p.course_id = c.id AND p.status = "completed"
     WHERE c.instructor_id = ?
     GROUP BY c.id, c.title
     HAVING revenue > 0
     ORDER BY revenue DESC
     LIMIT 4',
    [$iid]
);
$courseChartLabels = array_map(fn($c) => mb_strlen($c['title']) > 12 ? mb_substr($c['title'], 0, 10) . '…' : $c['title'], $revenueByCourse);
$courseChartData = array_map(fn($c) => (float) $c['revenue'], $revenueByCourse);
$courseTotal = array_sum($courseChartData) ?: 1;
$courseChartPercents = array_map(fn($v) => round(($v / $courseTotal) * 100), $courseChartData);

$recentReviews = iga_fetch_all(
    'SELECT cr.rating, cr.body, c.title AS course_title, u.first_name, u.last_name
     FROM course_reviews cr
     JOIN courses c ON c.id = cr.course_id
     JOIN users u ON u.id = cr.user_id
     WHERE c.instructor_id = ?
     ORDER BY cr.created_at DESC
     LIMIT 3',
    [$iid]
);

$topbarTitle = 'Revenue';
$pageTitle = 'Revenue | IGA Instructor';
$pageDescription = 'Track earnings, payouts, and course performance.';
iga_portal_begin('instructor', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="mb-4">
        <h1 class="h4 mb-1">Revenue Dashboard</h1>
        <p class="text-muted mb-0">Track earnings, payouts, and course performance.</p>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3"><div class="stat-card iga-card-static"><div class="stat-value">$<?= number_format($monthRevenue, 0) ?></div><div class="stat-label">This month</div><small class="text-success"><i class="fas fa-arrow-up"></i> Completed payments</small></div></div>
        <div class="col-sm-6 col-xl-3"><div class="stat-card iga-card-static"><div class="stat-value">$<?= number_format($ytdRevenue, 0) ?></div><div class="stat-label">Year to date</div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="stat-card iga-card-static"><div class="stat-value">$<?= number_format($pendingPayout, 0) ?></div><div class="stat-label">Pending payout</div><?php if ($pendingPayout <= 0): ?><small class="text-muted">None pending</small><?php endif; ?></div></div>
        <div class="col-sm-6 col-xl-3"><div class="stat-card iga-card-static"><div class="stat-value"><?= e((string) $avgRating) ?></div><div class="stat-label">Avg. rating</div><small class="text-warning"><i class="fas fa-star"></i> <?= number_format($reviewCount) ?> reviews</small></div></div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-8">
          <div class="iga-card iga-card-static">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h3 class="h6 mb-0 fw-bold">Monthly Revenue</h3>
              <select class="form-select form-select-sm w-auto" aria-label="Period"><option>Last 6 months</option><option>Last 12 months</option></select>
            </div>
            <div style="height:280px"><canvas id="chartRevenueDetail" aria-label="Revenue detail chart"></canvas></div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="iga-card iga-card-static h-100">
            <h3 class="h6 fw-bold mb-3">Revenue by course</h3>
            <div style="height:280px"><canvas id="chartRevenueByCourse" aria-label="Revenue by course chart"></canvas></div>
          </div>
        </div>
      </div>

      <div class="row g-4">
        <div class="col-lg-6">
          <div class="iga-card iga-card-static">
            <h3 class="h6 fw-bold mb-3">Top earning courses</h3>
            <div class="table-responsive">
              <table class="table table-iga table-sm mb-0">
                <thead><tr><th>Course</th><th>Enrollments</th><th>Revenue</th></tr></thead>
                <tbody>
                  <?php foreach ($topCourses as $tc): ?>
                  <tr>
                    <td><?= e($tc['title']) ?></td>
                    <td><?= (int) $tc['students_count'] ?></td>
                    <td>$<?= number_format((float) $tc['revenue'], 0) ?></td>
                  </tr>
                  <?php endforeach; ?>
                  <?php if (!$topCourses): ?>
                  <tr><td colspan="3" class="text-muted">No revenue data yet</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="iga-card iga-card-static">
            <h3 class="h6 fw-bold mb-3">Recent reviews</h3>
            <?php foreach ($recentReviews as $i => $rev):
                $stars = str_repeat('★', (int) $rev['rating']) . str_repeat('☆', max(0, 5 - (int) $rev['rating']));
                $name = trim($rev['first_name'] . ' ' . mb_substr($rev['last_name'], 0, 1) . '.');
            ?>
            <div class="notif-item"><span class="notif-dot<?= $i > 0 ? ' read' : '' ?>"></span><div><div class="fw-semibold small"><?= e($name) ?> · <?= e($rev['course_title']) ?> <span class="text-warning"><?= $stars ?></span></div><p class="small text-muted mb-0">"<?= e(mb_strimwidth((string) ($rev['body'] ?? ''), 0, 60, '…')) ?>"</p></div></div>
            <?php endforeach; ?>
            <?php if (!$recentReviews): ?>
            <p class="text-muted small mb-0">No reviews yet.</p>
            <?php endif; ?>
            <a href="<?= e(iga_url('pages/instructor/reviews.php')) ?>" class="btn btn-sm btn-iga-outline mt-2">All reviews</a>
          </div>
        </div>
      </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (!window.IGACharts) return;
      const detail = document.getElementById('chartRevenueDetail');
      if (detail) {
        IGACharts.bar(detail, <?= json_encode($monthLabels ?: ['No data']) ?>, [{
          label: 'Revenue ($)',
          data: <?= json_encode($monthTotals ?: [0]) ?>,
          backgroundColor: IGACharts.colors.gold,
          borderRadius: 8
        }], { plugins: { legend: { display: false } } });
      }
      const byCourse = document.getElementById('chartRevenueByCourse');
      if (byCourse) {
        IGACharts.doughnut(byCourse, <?= json_encode($courseChartLabels ?: ['None']) ?>, <?= json_encode($courseChartPercents ?: [100]) ?>);
      }
    });
  </script>
<?php iga_portal_end(); ?>
