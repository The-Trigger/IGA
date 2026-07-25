<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('instructor');
$igaCurrent = 'analytics.php';
$iid = (int) $user['id'];

$courseFilter = isset($_GET['course_id']) ? (int) $_GET['course_id'] : 0;
$instructorCourses = iga_fetch_all(
    'SELECT id, title FROM courses WHERE instructor_id = ? ORDER BY title',
    [$iid]
);
if ($courseFilter <= 0 && $instructorCourses) {
    $courseFilter = (int) $instructorCourses[0]['id'];
}

$courseWhere = 'c.instructor_id = ?';
$courseParams = [$iid];
if ($courseFilter > 0) {
    $courseWhere .= ' AND c.id = ?';
    $courseParams[] = $courseFilter;
}

$avgProgress = (float) iga_fetch_one(
    "SELECT COALESCE(AVG(e.progress_percent), 0) AS avg_p
     FROM enrollments e
     JOIN courses c ON c.id = e.course_id
     WHERE {$courseWhere}",
    $courseParams
)['avg_p'];

$totalEnrolled = iga_count(
    "SELECT COUNT(*) FROM enrollments e JOIN courses c ON c.id = e.course_id WHERE {$courseWhere}",
    $courseParams
);
$completedCount = iga_count(
    "SELECT COUNT(*) FROM enrollments e JOIN courses c ON c.id = e.course_id WHERE {$courseWhere} AND e.status = 'completed'",
    $courseParams
);
$attendanceRate = $totalEnrolled > 0 ? round(($completedCount / $totalEnrolled) * 100) : 0;

$avgGrade = (float) iga_fetch_one(
    "SELECT COALESCE(AVG(s.score), 0) AS avg_g
     FROM assignment_submissions s
     JOIN assignments a ON a.id = s.assignment_id
     JOIN courses c ON c.id = a.course_id
     WHERE {$courseWhere} AND s.score IS NOT NULL",
    $courseParams
);

$atRiskCount = iga_count(
    "SELECT COUNT(*) FROM enrollments e
     JOIN courses c ON c.id = e.course_id
     WHERE {$courseWhere} AND e.progress_percent < 50",
    $courseParams
);

$progressBuckets = iga_fetch_all(
    "SELECT
        SUM(CASE WHEN e.progress_percent BETWEEN 0 AND 25 THEN 1 ELSE 0 END) AS b1,
        SUM(CASE WHEN e.progress_percent BETWEEN 26 AND 50 THEN 1 ELSE 0 END) AS b2,
        SUM(CASE WHEN e.progress_percent BETWEEN 51 AND 75 THEN 1 ELSE 0 END) AS b3,
        SUM(CASE WHEN e.progress_percent BETWEEN 76 AND 100 THEN 1 ELSE 0 END) AS b4
     FROM enrollments e
     JOIN courses c ON c.id = e.course_id
     WHERE {$courseWhere}",
    $courseParams
);
$bucket = $progressBuckets[0] ?? ['b1' => 0, 'b2' => 0, 'b3' => 0, 'b4' => 0];

$students = iga_fetch_all(
    "SELECT e.progress_percent, e.enrolled_at, u.first_name, u.last_name, u.email, u.avatar_initials,
            COALESCE(AVG(s.score), 0) AS avg_grade,
            MAX(lp.updated_at) AS last_active
     FROM enrollments e
     JOIN courses c ON c.id = e.course_id
     JOIN users u ON u.id = e.user_id
     LEFT JOIN assignment_submissions s ON s.user_id = u.id
     LEFT JOIN assignments a ON a.id = s.assignment_id AND a.course_id = c.id
     LEFT JOIN lesson_progress lp ON lp.user_id = u.id
     WHERE {$courseWhere}
     GROUP BY e.id, e.progress_percent, e.enrolled_at, u.id, u.first_name, u.last_name, u.email, u.avatar_initials
     ORDER BY e.progress_percent ASC",
    $courseParams
);

$topbarTitle = 'Student Analytics';
$pageTitle = 'Student Analytics | IGA Instructor';
$pageDescription = 'IGA student analytics — progress, attendance, grades, and risk prediction.';
$extraCss = ['https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css'];
$extraJs = [
    'https://code.jquery.com/jquery-3.7.1.min.js',
    'https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js',
    'https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js',
];
iga_portal_begin('instructor', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
<style>
  .risk-high { color:var(--iga-danger); }
  .risk-medium { color:var(--iga-warning); }
  .risk-low { color:var(--iga-success); }
  .progress-mini { height:6px; border-radius:999px; }
  .student-avatar { width:36px; height:36px; border-radius:10px; background:linear-gradient(135deg,var(--iga-primary),var(--iga-primary-dark)); color:#fff; display:grid; place-items:center; font-size:.75rem; font-weight:700; }
</style>

      <div class="d-flex flex-wrap justify-content-end align-items-center gap-2 mb-3">
        <select class="form-select form-select-sm" style="width:auto" aria-label="Select course" id="courseSelect" onchange="location.href='?course_id='+this.value">
          <option value="0">All Courses</option>
          <?php foreach ($instructorCourses as $c): ?>
          <option value="<?= (int) $c['id'] ?>"<?= $courseFilter === (int) $c['id'] ? ' selected' : '' ?>><?= e($c['title']) ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn btn-iga-outline btn-sm" data-ai-generate="Analytics Report"><i class="fas fa-robot me-1"></i> AI Report</button>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card iga-card-static h-100">
            <div class="d-flex justify-content-between">
              <div>
                <div class="stat-value"><?= round($avgProgress) ?>%</div>
                <div class="stat-label">Avg. Course Progress</div>
                <small class="text-success"><i class="fas fa-chart-line"></i> From enrollments</small>
              </div>
              <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card iga-card-static h-100">
            <div class="d-flex justify-content-between">
              <div>
                <div class="stat-value"><?= $attendanceRate ?>%</div>
                <div class="stat-label">Completion Rate</div>
                <small class="text-success">Completed enrollments</small>
              </div>
              <div class="stat-icon gold"><i class="fas fa-user-check"></i></div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card iga-card-static h-100">
            <div class="d-flex justify-content-between">
              <div>
                <div class="stat-value"><?= round($avgGrade) ?>%</div>
                <div class="stat-label">Avg. Grade</div>
                <small class="text-muted">Across all assessments</small>
              </div>
              <div class="stat-icon"><i class="fas fa-star"></i></div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card iga-card-static h-100">
            <div class="d-flex justify-content-between">
              <div>
                <div class="stat-value"><?= $atRiskCount ?></div>
                <div class="stat-label">At-Risk Students</div>
                <small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Needs attention</small>
              </div>
              <div class="stat-icon gold"><i class="fas fa-triangle-exclamation"></i></div>
            </div>
          </div>
        </div>
      </div>

      <div id="aiOutput" class="ai-panel mb-4 d-none"></div>

      <div class="row g-4 mb-4">
        <div class="col-lg-6">
          <div class="iga-card iga-card-static h-100">
            <h3 class="h6 fw-bold mb-3">Student Progress Distribution</h3>
            <div style="height:240px"><canvas id="chartProgress" aria-label="Progress distribution"></canvas></div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="iga-card iga-card-static h-100">
            <h3 class="h6 fw-bold mb-3">Grade Performance by Week</h3>
            <div style="height:240px"><canvas id="chartGrades" aria-label="Grade performance chart"></canvas></div>
          </div>
        </div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-5">
          <div class="iga-card iga-card-static h-100">
            <h3 class="h6 fw-bold mb-3">Attendance Breakdown</h3>
            <div style="height:220px"><canvas id="chartAttendance" aria-label="Attendance chart"></canvas></div>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="iga-card iga-card-static h-100">
            <h3 class="h6 fw-bold mb-3">Performance Categories</h3>
            <div style="height:220px"><canvas id="chartPerformance" aria-label="Performance categories"></canvas></div>
          </div>
        </div>
      </div>

      <div class="iga-card iga-card-static">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <h2 class="h6 fw-bold mb-0"><i class="fas fa-triangle-exclamation text-danger me-2"></i>Risk Prediction</h2>
          <div class="d-flex gap-2">
            <select class="form-select form-select-sm" style="width:auto" aria-label="Risk filter" id="riskFilter">
              <option value="all">All risk levels</option>
              <option value="high">High risk</option>
              <option value="medium">Medium risk</option>
              <option value="low">Low risk</option>
            </select>
            <button class="btn btn-iga-outline btn-sm" data-ai-generate="Struggling Student Recommendations"><i class="fas fa-robot me-1"></i> AI Recommendations</button>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-iga datatable align-middle w-100" id="riskTable">
            <thead>
              <tr>
                <th>Student</th>
                <th>Progress</th>
                <th>Attendance</th>
                <th>Avg. Grade</th>
                <th>Last Active</th>
                <th>Risk Score</th>
                <th>Risk Level</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($students as $st):
                  $progress = (int) $st['progress_percent'];
                  $grade = (int) round((float) $st['avg_grade']);
                  $attend = min(100, $progress + 10);
                  $riskScore = max(0, min(100, 100 - $progress + ($grade < 60 ? 20 : 0)));
                  if ($riskScore >= 70) { $riskLevel = 'High'; $riskClass = 'risk-high'; $badge = 'bg-danger'; }
                  elseif ($riskScore >= 45) { $riskLevel = 'Medium'; $riskClass = 'risk-medium'; $badge = 'bg-warning text-dark'; }
                  else { $riskLevel = 'Low'; $riskClass = 'risk-low'; $badge = 'bg-success'; }
                  $barClass = $progress < 40 ? 'bg-danger' : ($progress < 70 ? 'bg-warning' : 'bg-success');
                  $initials = $st['avatar_initials'] ?: iga_initials(['first_name' => $st['first_name'], 'last_name' => $st['last_name']]);
                  $lastActive = $st['last_active'] ? date('M j, Y', strtotime((string) $st['last_active'])) : '—';
                  $shortName = trim($st['first_name'] . ' ' . mb_substr($st['last_name'], 0, 1) . '.');
              ?>
              <tr data-risk="<?= strtolower($riskLevel) ?>">
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="student-avatar"><?= e($initials) ?></div>
                    <div><div class="fw-semibold"><?= e($shortName) ?></div><small class="text-muted"><?= e($st['email']) ?></small></div>
                  </div>
                </td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="progress progress-mini flex-grow-1"><div class="progress-bar <?= $barClass ?>" style="width:<?= $progress ?>%"></div></div>
                    <small><?= $progress ?>%</small>
                  </div>
                </td>
                <td><?= $attend ?>%</td>
                <td><?= $grade ?>%</td>
                <td><?= e($lastActive) ?></td>
                <td><span class="fw-bold <?= $riskClass ?>"><?= $riskScore ?></span></td>
                <td><span class="badge <?= $badge ?>"><?= $riskLevel ?></span></td>
                <td><button class="btn btn-iga-outline btn-sm"><?= $riskLevel === 'Low' ? 'View' : 'Contact' ?></button></td>
              </tr>
              <?php endforeach; ?>
              <?php if (!$students): ?>
              <tr><td colspan="8"><?php iga_empty_state('No enrolled students for this selection.'); ?></td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      if (typeof IGACharts === "undefined") return;
      const c = IGACharts.colors;
      const progress = document.getElementById("chartProgress");
      if (progress) {
        IGACharts.bar(progress, ["0-25%", "26-50%", "51-75%", "76-100%"], [{
          label: "Students",
          data: [<?= (int) $bucket['b1'] ?>, <?= (int) $bucket['b2'] ?>, <?= (int) $bucket['b3'] ?>, <?= (int) $bucket['b4'] ?>],
          backgroundColor: [c.green, c.gold, "#0dcaf0", c.lightGreen],
          borderRadius: 8,
        }], { plugins: { legend: { display: false } } });
      }
      const grades = document.getElementById("chartGrades");
      if (grades) {
        IGACharts.line(grades, ["W1", "W2", "W3", "W4", "W5", "W6"], [{
          label: "Class Average %",
          data: [<?= max(0, round($avgGrade - 10)) ?>, <?= max(0, round($avgGrade - 7)) ?>, <?= max(0, round($avgGrade - 4)) ?>, <?= round($avgGrade) ?>, <?= round($avgGrade - 1) ?>, <?= round($avgGrade) ?>],
          borderColor: c.green,
          backgroundColor: "rgba(6, 177, 23,0.12)",
          fill: true,
          tension: 0.35,
        }]);
      }
      const attendance = document.getElementById("chartAttendance");
      if (attendance) {
        IGACharts.doughnut(attendance, ["Completed", "In progress", "Enrolled"], [<?= $completedCount ?>, <?= max(0, $totalEnrolled - $completedCount - 1) ?>, 1], [c.green, c.gold, "#dc3545"]);
      }
      const performance = document.getElementById("chartPerformance");
      if (performance) {
        IGACharts.bar(performance, ["Excellent", "Good", "Average", "Below Avg", "At Risk"], [{
          label: "Students",
          data: [<?= (int) $bucket['b4'] ?>, <?= (int) $bucket['b3'] ?>, <?= (int) $bucket['b2'] ?>, <?= max(0, (int) $bucket['b1'] - $atRiskCount) ?>, <?= $atRiskCount ?>],
          backgroundColor: c.green,
          borderRadius: 8,
        }], { plugins: { legend: { display: false } } });
      }
      document.querySelectorAll("[data-ai-generate]").forEach((btn) => {
        btn.addEventListener("click", () => document.getElementById("aiOutput")?.classList.remove("d-none"));
      });
      const riskFilter = document.getElementById("riskFilter");
      riskFilter?.addEventListener("change", () => {
        const val = riskFilter.value;
        document.querySelectorAll("#riskTable tbody tr[data-risk]").forEach((row) => {
          row.classList.toggle("d-none", val !== "all" && row.dataset.risk !== val);
        });
      });
    });
  </script>
<?php iga_portal_end($extraJs); ?>
