<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'ai-exam-readiness.php';
$uid = (int) $user['id'];
$tool = 'ai-exam-readiness';

$aiCount = iga_count('SELECT COUNT(*) FROM ai_usage_logs WHERE user_id = ? AND tool_name = ?', [$uid, $tool]);
$aiLogs = iga_fetch_all('SELECT * FROM ai_usage_logs WHERE user_id = ? AND tool_name = ? ORDER BY created_at DESC LIMIT 5', [$uid, $tool]);

$avgQuiz = (int) round((float) (iga_fetch_one('SELECT AVG(score) AS a FROM quiz_attempts WHERE user_id = ? AND score IS NOT NULL', [$uid])['a'] ?? 0));
$avgProgress = 0;
$enrollments = iga_student_enrollments($uid);
if ($enrollments) {
    $avgProgress = (int) round(array_sum(array_column($enrollments, 'progress_percent')) / count($enrollments));
}
$readiness = min(100, (int) round(($avgQuiz * 0.6) + ($avgProgress * 0.4)));

$weakCourses = iga_fetch_all(
    'SELECT c.title, e.progress_percent FROM enrollments e JOIN courses c ON c.id = e.course_id WHERE e.user_id = ? AND e.progress_percent < 80 ORDER BY e.progress_percent ASC LIMIT 3',
    [$uid]
);

$pageTitle = 'Exam Readiness — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Exam Readiness</span>
      </nav>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-aos="fade-up">
        <div><h2 class="h4 mb-1"><i class="fas fa-gauge-high text-success me-2"></i>Exam Readiness</h2><p class="text-muted mb-0">AI-powered performance prediction · <?= $aiCount ?> analyses</p></div>
        <a href="<?= e(iga_url('pages/student/ai-hub.php')) ?>" class="btn btn-outline-success btn-sm"><i class="fas fa-arrow-left me-1"></i>Back to AI Hub</a>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-5" id="score" data-aos="fade-up">
          <div class="iga-card iga-card-static text-center">
            <h5 class="mb-3">Readiness Score</h5>
            <div style="height:220px;position:relative;">
              <canvas id="chartReadiness"></canvas>
              <div class="position-absolute top-50 start-50 translate-middle">
                <span class="display-4 fw-bold text-success"><?= $readiness ?>%</span>
              </div>
            </div>
            <p class="small text-muted mb-0">Based on quiz avg (<?= $avgQuiz ?>%) & course progress (<?= $avgProgress ?>%)</p>
          </div>
        </div>
        <div class="col-lg-7" id="gaps" data-aos="fade-up" data-aos-delay="50">
          <div class="iga-card iga-card-static h-100">
            <h5 class="mb-3"><i class="fas fa-chart-pie text-warning me-2"></i>Knowledge Gap Detection</h5>
            <div style="height:180px;" class="mb-3"><canvas id="chartGaps"></canvas></div>
            <ul class="list-unstyled small mb-0">
              <?php foreach ($weakCourses as $wc):
                  $p = (int) $wc['progress_percent'];
                  $gap = $p < 40 ? 'High gap' : ($p < 70 ? 'Medium' : 'Low');
                  $badge = $p < 40 ? 'bg-danger' : ($p < 70 ? 'bg-warning text-dark' : 'bg-success');
              ?>
              <li class="d-flex justify-content-between py-2 border-bottom"><span><i class="fas fa-circle text-warning me-2" style="font-size:0.5rem;"></i><?= e($wc['title']) ?></span><span class="badge <?= $badge ?>"><?= e($gap) ?></span></li>
              <?php endforeach; ?>
              <?php if (!$weakCourses): ?><li class="text-muted">No significant gaps detected — keep practicing!</li><?php endif; ?>
            </ul>
            <a href="<?= e(iga_url('pages/student/past-exams.php')) ?>" class="btn btn-iga-gold btn-sm mt-3">Practice weak topics</a>
          </div>
        </div>
      </div>

      <div class="iga-card iga-card-static" data-aos="fade-up">
        <h5 class="mb-3">AI Output</h5>
        <div id="aiOutput" class="ai-panel">
          <p class="small mb-0">Your exam readiness is <?= $readiness ?>%. <?php if ($weakCourses): ?>Focus on <?= e($weakCourses[0]['title']) ?> (<?= (int) $weakCourses[0]['progress_percent'] ?>% complete).<?php else: ?>Continue reviewing past exams and quiz results.<?php endif; ?></p>
          <?php if ($aiLogs): ?><ul class="small mt-2 mb-0"><?php foreach ($aiLogs as $log): ?><li>Analysis <?= e(date('M j', strtotime((string) $log['created_at']))) ?></li><?php endforeach; ?></ul><?php endif; ?>
        </div>
      </div>
<?php
iga_portal_end();
?>
<script>
document.addEventListener("DOMContentLoaded", () => {
  const green = "#198754", gold = "#ffc107", light = "#d1e7dd";
  const readiness = document.getElementById("chartReadiness");
  const score = <?= $readiness ?>;
  if (readiness && typeof Chart !== "undefined") {
    new Chart(readiness, { type: "doughnut", data: { datasets: [{ data: [score, 100 - score], backgroundColor: [green, light], borderWidth: 0, cutout: "75%" }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { enabled: false } } } });
  }
  const gaps = document.getElementById("chartGaps");
  const gapData = <?= json_encode(array_map(fn($c) => (int) $c['progress_percent'], $weakCourses ?: [['progress_percent' => $avgProgress]])) ?>;
  const gapLabels = <?= json_encode(array_map(fn($c) => $c['title'] ?? 'Overall', $weakCourses ?: [['title' => 'Overall']])) ?>;
  if (gaps && typeof Chart !== "undefined") {
    new Chart(gaps, { type: "bar", data: { labels: gapLabels, datasets: [{ label: "Mastery %", data: gapData, backgroundColor: gapData.map(v => v >= 70 ? green : v >= 40 ? gold : "#dc3545"), borderRadius: 8 }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { max: 100, ticks: { callback: v => v + "%" } } } } });
  }
  const el = document.getElementById(location.hash.replace("#", ""));
  if (el) el.scrollIntoView({ behavior: "smooth", block: "start" });
});
</script>
