<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'analytics.php';
$uid = (int) $user['id'];

$todayMins = (int) iga_fetch_one(
    'SELECT COALESCE(SUM(minutes),0) AS m FROM study_sessions WHERE user_id = ? AND session_date = CURDATE()',
    [$uid]
)['m'];
$weekMins = (int) iga_fetch_one(
    'SELECT COALESCE(SUM(minutes),0) AS m FROM study_sessions WHERE user_id = ? AND session_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)',
    [$uid]
)['m'];

$enrollments = iga_student_enrollments($uid);
$avgProgress = $enrollments
    ? (int) round(array_sum(array_column($enrollments, 'progress_percent')) / count($enrollments))
    : 0;

$avgQuiz = iga_fetch_one(
    'SELECT AVG(qa.score) AS avg_score FROM quiz_attempts qa WHERE qa.user_id = ? AND qa.score IS NOT NULL',
    [$uid]
);
$avgQuizPct = $avgQuiz && $avgQuiz['avg_score'] !== null ? (int) round((float) $avgQuiz['avg_score']) : 0;

$avgAssign = iga_fetch_one(
    'SELECT AVG(s.score) AS avg_score FROM assignment_submissions s WHERE s.user_id = ? AND s.score IS NOT NULL',
    [$uid]
);
$avgAssignPct = $avgAssign && $avgAssign['avg_score'] !== null ? (int) round((float) $avgAssign['avg_score']) : 0;

$aiSessions = iga_count('SELECT COUNT(*) FROM ai_usage_logs WHERE user_id = ?', [$uid]);
$completedLessons = iga_count(
    'SELECT COUNT(*) FROM lesson_progress lp WHERE lp.user_id = ? AND lp.completed = 1',
    [$uid]
);
$engagement = min(100, (int) round(($avgProgress + $avgQuizPct + min(100, $completedLessons * 5)) / 3));

$weeklyHours = iga_fetch_all(
    'SELECT YEARWEEK(session_date, 1) AS yw, SUM(minutes) AS mins
     FROM study_sessions WHERE user_id = ? AND session_date >= DATE_SUB(CURDATE(), INTERVAL 42 DAY)
     GROUP BY YEARWEEK(session_date, 1) ORDER BY yw ASC LIMIT 6',
    [$uid]
);
$weekLabels = [];
$weekData = [];
foreach ($weeklyHours as $i => $wh) {
    $weekLabels[] = 'W' . ($i + 1);
    $weekData[] = round(((int) $wh['mins']) / 60, 1);
}

$aiByTool = iga_fetch_all(
    'SELECT tool_name, COUNT(*) AS uses FROM ai_usage_logs WHERE user_id = ? GROUP BY tool_name ORDER BY uses DESC LIMIT 5',
    [$uid]
);

$courseTime = iga_fetch_all(
    'SELECT c.title, SUM(ss.minutes) AS mins
     FROM study_sessions ss
     JOIN courses c ON c.id = ss.course_id
     WHERE ss.user_id = ?
     GROUP BY c.id ORDER BY mins DESC LIMIT 4',
    [$uid]
);

$heatmapSessions = iga_fetch_all(
    'SELECT session_date, SUM(minutes) AS mins FROM study_sessions WHERE user_id = ? AND session_date >= DATE_SUB(CURDATE(), INTERVAL 84 DAY) GROUP BY session_date',
    [$uid]
);
$heatmapMap = [];
foreach ($heatmapSessions as $hs) {
    $heatmapMap[(string) $hs['session_date']] = (int) $hs['mins'];
}

$pageTitle = 'Learning Analytics — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Learning Analytics</span>
      </nav>

      <div class="mb-4" data-aos="fade-up"><h2 class="h4 mb-1">Learning analytics</h2><p class="text-muted mb-0">Daily/weekly/monthly progress, engagement, and AI usage</p></div>
      <div class="row g-3 mb-4">
        <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-icon"><i class="fas fa-clock"></i></div><p class="stat-value"><?= number_format($todayMins / 60, 1) ?>h</p><p class="stat-label">Daily learning time</p></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-icon gold"><i class="fas fa-calendar-week"></i></div><p class="stat-value"><?= number_format($weekMins / 60, 1) ?>h</p><p class="stat-label">Weekly learning time</p></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-icon"><i class="fas fa-chart-pie"></i></div><p class="stat-value"><?= $avgProgress ?>%</p><p class="stat-label">Course completion</p></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-icon gold"><i class="fas fa-bolt"></i></div><p class="stat-value"><?= $engagement ?></p><p class="stat-label">Engagement score</p></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-icon"><i class="fas fa-user-check"></i></div><p class="stat-value"><?= $avgProgress ?>%</p><p class="stat-label">Attendance rate</p></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-icon gold"><i class="fas fa-clipboard-check"></i></div><p class="stat-value"><?= $avgQuizPct ?>%</p><p class="stat-label">Avg quiz score</p></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-icon"><i class="fas fa-file-pen"></i></div><p class="stat-value"><?= $avgAssignPct ?>%</p><p class="stat-label">Assignment avg</p></div></div>
        <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-icon gold"><i class="fas fa-robot"></i></div><p class="stat-value"><?= $aiSessions ?></p><p class="stat-label">AI sessions</p></div></div>
      </div>
      <div class="row g-4 mb-4">
        <div class="col-12">
          <div class="iga-card iga-card-static">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h6 class="mb-0">Learning heatmap <span class="text-muted fw-normal">(last 12 weeks)</span></h6>
              <small class="text-muted">Less <span class="d-inline-block rounded" style="width:10px;height:10px;background:var(--iga-bg-muted)"></span> <span class="d-inline-block rounded l1" style="width:10px;height:10px;background:#c3e6cb"></span> <span class="d-inline-block rounded" style="width:10px;height:10px;background:#198754"></span> More</small>
            </div>
            <div class="heatmap" id="learningHeatmap" aria-label="Learning activity heatmap"></div>
          </div>
        </div>
      </div>
      <div class="row g-4">
        <div class="col-lg-6"><div class="iga-card iga-card-static"><h6 class="mb-3">Weekly study hours</h6><div style="height:260px;"><canvas id="chartAnalyticsHours"></canvas></div></div></div>
        <div class="col-lg-6"><div class="iga-card iga-card-static"><h6 class="mb-3">Quiz &amp; assignment trends</h6><div style="height:260px;"><canvas id="chartAnalyticsSkills"></canvas></div></div></div>
        <div class="col-lg-6"><div class="iga-card iga-card-static"><h6 class="mb-3">AI tool usage</h6><div style="height:260px;"><canvas id="chartAnalyticsAi"></canvas></div></div></div>
        <div class="col-lg-6"><div class="iga-card iga-card-static"><h6 class="mb-3">Course time distribution</h6><div style="height:260px;"><canvas id="chartAnalyticsCourses"></canvas></div></div></div>
      </div>
      <div class="iga-card iga-card-static mt-4">
        <h6 class="mb-3">Personalized recommendations</h6>
        <ul class="list-unstyled mb-0">
          <?php if ($avgProgress < 100 && $enrollments): ?>
          <li class="mb-2"><i class="fas fa-lightbulb text-gold me-2"></i>Continue <?= e($enrollments[0]['title']) ?> — you're at <?= (int) $enrollments[0]['progress_percent'] ?>% completion.</li>
          <?php endif; ?>
          <?php if ($avgQuizPct > 0): ?>
          <li class="mb-2"><i class="fas fa-lightbulb text-gold me-2"></i>Your average quiz score is <?= $avgQuizPct ?>% — try a mock exam to boost readiness.</li>
          <?php endif; ?>
          <?php if ($aiSessions === 0): ?>
          <li class="mb-0"><i class="fas fa-lightbulb text-gold me-2"></i>Try the AI Tutor for personalized study help.</li>
          <?php else: ?>
          <li class="mb-0"><i class="fas fa-lightbulb text-gold me-2"></i>You've used AI tools <?= $aiSessions ?> times — explore more from the AI Hub.</li>
          <?php endif; ?>
        </ul>
      </div>
<?php
iga_portal_end();
?>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const heat = document.getElementById("learningHeatmap");
  const heatData = <?= json_encode($heatmapMap) ?>;
  if (heat) {
    const levels = ["", "l1", "l2", "l3", "l4"];
    let html = "";
    for (let i = 83; i >= 0; i--) {
      const d = new Date(); d.setDate(d.getDate() - i);
      const key = d.toISOString().slice(0, 10);
      const mins = heatData[key] || 0;
      const lvl = mins >= 120 ? "l4" : mins >= 60 ? "l3" : mins >= 30 ? "l2" : mins > 0 ? "l1" : "";
      html += `<span class="${lvl}" title="${key}: ${mins} min"></span>`;
    }
    heat.innerHTML = html;
  }
  if (typeof IGACharts === "undefined") return;
  IGACharts.line(document.getElementById("chartAnalyticsHours"), <?= json_encode($weekLabels ?: ['W1']) ?>, [{ label: "Hours", data: <?= json_encode($weekData ?: [0]) ?>, borderColor: IGACharts.colors.green, fill: true, backgroundColor: "rgba(25,135,84,0.15)", tension: 0.4 }]);
  IGACharts.line(document.getElementById("chartAnalyticsSkills"), ["Quiz", "Assignment"], [
    { label: "Avg %", data: [<?= $avgQuizPct ?>, <?= $avgAssignPct ?>], borderColor: IGACharts.colors.green, tension: 0.35 },
  ]);
  IGACharts.bar(document.getElementById("chartAnalyticsAi"), <?= json_encode(array_column($aiByTool, 'tool_name') ?: ['None']) ?>, [{ label: "Uses", data: <?= json_encode(array_map('intval', array_column($aiByTool, 'uses')) ?: [0]) ?>, backgroundColor: IGACharts.colors.green, borderRadius: 8 }], { plugins: { legend: { display: false } } });
  IGACharts.doughnut(document.getElementById("chartAnalyticsCourses"), <?= json_encode(array_column($courseTime, 'title') ?: ['No data']) ?>, <?= json_encode(array_map(fn($c) => (int) $c['mins'], $courseTime) ?: [1]) ?>);
});
</script>
