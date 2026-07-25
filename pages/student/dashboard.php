<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'dashboard.php';
$uid = (int) $user['id'];

$notifications = iga_notifications($uid, 5);
$notifCount = iga_unread_notif_count($uid);
$enrollments = iga_student_enrollments($uid);
$continue = $enrollments[0] ?? null;

$avgProgress = $enrollments
    ? (int) round(array_sum(array_column($enrollments, 'progress_percent')) / count($enrollments))
    : 0;

$certCount = iga_count('SELECT COUNT(*) FROM certificates WHERE user_id = ?', [$uid]);

$upcomingAssignments = iga_fetch_all(
    'SELECT a.title, a.due_at, c.title AS course_title
     FROM assignments a
     JOIN courses c ON c.id = a.course_id
     JOIN enrollments e ON e.course_id = a.course_id AND e.user_id = ?
     WHERE a.due_at IS NOT NULL AND a.status = ?
     ORDER BY a.due_at ASC LIMIT 3',
    [$uid, 'open']
);

$enrolledIds = array_map('intval', array_column($enrollments, 'course_id'));
$recSql = "SELECT title, difficulty, thumbnail_icon, price, id FROM courses WHERE status = 'published'";
if ($enrolledIds) {
    $recSql .= ' AND id NOT IN (' . implode(',', $enrolledIds) . ')';
}
$recSql .= ' ORDER BY students_count DESC LIMIT 2';
$recommended = iga_fetch_all($recSql);

$userBadges = iga_fetch_all(
    'SELECT b.icon, b.name FROM user_badges ub JOIN badges b ON b.id = ub.badge_id WHERE ub.user_id = ? ORDER BY ub.earned_at DESC LIMIT 3',
    [$uid]
);

$studyByDay = iga_fetch_all(
    'SELECT session_date, SUM(minutes) AS mins FROM study_sessions WHERE user_id = ? AND session_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY session_date ORDER BY session_date ASC',
    [$uid]
);
$dayLabels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
$hoursData = array_fill(0, 7, 0);
foreach ($studyByDay as $row) {
    $dow = (int) date('N', strtotime((string) $row['session_date'])) - 1;
    $hoursData[$dow] = round(((int) $row['mins']) / 60, 1);
}

$completedCount = count(array_filter($enrollments, fn($e) => (int) $e['progress_percent'] >= 100 || $e['status'] === 'completed'));
$inProgressCount = count(array_filter($enrollments, fn($e) => (int) $e['progress_percent'] > 0 && (int) $e['progress_percent'] < 100));
$notStartedCount = max(0, count($enrollments) - $completedCount - $inProgressCount);

$quizScores = iga_fetch_all(
    'SELECT qa.score FROM quiz_attempts qa WHERE qa.user_id = ? AND qa.score IS NOT NULL ORDER BY qa.finished_at DESC LIMIT 4',
    [$uid]
);
$quizData = array_reverse(array_map(fn($q) => (int) round((float) $q['score']), $quizScores));
while (count($quizData) < 4) {
    array_unshift($quizData, 0);
}

$hour = (int) date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

$pageTitle = 'Dashboard — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent, [
    'notifications' => $notifications,
    'notifCount' => $notifCount,
]);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Dashboard</span>
      </nav>

      <div class="welcome-card mb-4" data-aos="fade-up">
        <div class="row align-items-center position-relative" style="z-index:1;">
          <div class="col-lg-8">
            <span class="ai-badge mb-2"><i class="fas fa-sparkles"></i> <?= e($greeting) ?></span>
            <h2 class="mb-2">Welcome back, <?= e($user['first_name']) ?>!</h2>
            <p class="mb-3 opacity-90">You're on a <?= (int) $user['streak_days'] ?>-day streak. Keep going — your AI tutor has a personalized plan ready.</p>
            <div class="d-flex flex-wrap gap-2">
              <span class="xp-chip"><i class="fas fa-star text-warning"></i> <?= number_format((int) $user['xp']) ?> XP</span>
              <span class="xp-chip"><i class="fas fa-fire streak-fire"></i> <?= (int) $user['streak_days'] ?>-day streak</span>
              <span class="xp-chip"><i class="fas fa-medal text-warning"></i> <?= (int) $user['badges_count'] ?> badges</span>
            </div>
          </div>
          <div class="col-lg-4 mt-3 mt-lg-0">
            <div class="d-flex gap-2 justify-content-lg-end">
              <?php foreach ($userBadges as $b): ?>
              <div class="badge-earned" title="<?= e($b['name']) ?>"><i class="fas <?= e($b['icon'] ?: 'fa-medal') ?>"></i></div>
              <?php endforeach; ?>
              <?php if (!$userBadges): ?><span class="small opacity-75">Earn badges by learning</span><?php endif; ?>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="50">
          <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <p class="stat-value"><?= count($enrollments) ?></p>
            <p class="stat-label">Active enrollments</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
          <div class="stat-card">
            <div class="stat-icon gold"><i class="fas fa-percent"></i></div>
            <p class="stat-value"><?= $avgProgress ?>%</p>
            <p class="stat-label">Course completion</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="150">
          <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-certificate"></i></div>
            <p class="stat-value"><?= $certCount ?></p>
            <p class="stat-label">Certificates earned</p>
          </div>
        </div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-8">
          <div class="iga-card iga-card-static mb-4" data-aos="fade-up">
            <h5 class="mb-3"><i class="fas fa-play-circle text-success me-2"></i>Continue learning</h5>
            <?php if ($continue): ?>
            <div class="continue-card">
              <div class="continue-thumb"><i class="fas <?= e($continue['thumbnail_icon'] ?: 'fa-code') ?>"></i></div>
              <div class="flex-grow-1">
                <h6 class="mb-1"><?= e($continue['title']) ?></h6>
                <p class="small text-muted mb-2"><?= e($continue['lesson_title'] ?: 'Continue where you left off') ?></p>
                <div class="progress mb-2" style="height:8px;"><div class="progress-bar bg-success" style="width:<?= (int) $continue['progress_percent'] ?>%"></div></div>
                <a href="<?= e(iga_url('pages/student/player.php')) ?>" class="btn btn-iga btn-sm">Resume lesson</a>
              </div>
            </div>
            <?php else: ?>
            <p class="text-muted mb-2">You are not enrolled in a course yet.</p>
            <a href="<?= e(iga_url('pages/student/courses.php')) ?>" class="btn btn-iga btn-sm">Browse courses</a>
            <?php endif; ?>
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <div class="iga-card iga-card-static h-100" data-aos="fade-up">
                <h6 class="mb-3"><i class="fas fa-calendar-day text-success me-2"></i>Your enrollments</h6>
                <ul class="list-unstyled mb-0 small">
                  <?php foreach (array_slice($enrollments, 0, 4) as $en): ?>
                  <li class="d-flex justify-content-between py-2 border-bottom">
                    <span><i class="fas fa-book-open text-success me-2"></i><?= e($en['title']) ?></span>
                    <span class="text-muted"><?= (int) $en['progress_percent'] ?>%</span>
                  </li>
                  <?php endforeach; ?>
                  <?php if (!$enrollments): ?><li class="text-muted">No enrollments yet</li><?php endif; ?>
                </ul>
              </div>
            </div>
            <div class="col-md-6">
              <div class="iga-card iga-card-static h-100" data-aos="fade-up" data-aos-delay="50">
                <h6 class="mb-3"><i class="fas fa-calendar-week text-warning me-2"></i>Upcoming due dates</h6>
                <ul class="list-unstyled mb-0 small">
                  <?php foreach ($upcomingAssignments as $a): ?>
                  <li class="py-1"><span class="badge bg-warning text-dark me-2">Due</span> <?= e($a['title']) ?> <span class="text-muted">(<?= e(date('M j', strtotime((string) $a['due_at']))) ?>)</span></li>
                  <?php endforeach; ?>
                  <?php if (!$upcomingAssignments): ?><li class="text-muted">No upcoming assignments</li><?php endif; ?>
                </ul>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="iga-card iga-card-static mb-4" data-aos="fade-left">
            <h6 class="mb-3">Notifications</h6>
            <?php foreach ($notifications as $n): ?>
            <div class="notif-item"><span class="notif-dot<?= (int) $n['is_read'] ? ' read' : '' ?>"></span><div><strong class="small"><?= e($n['title']) ?></strong><p class="small text-muted mb-0"><?= e($n['body'] ?? '') ?></p></div></div>
            <?php endforeach; ?>
            <?php if (!$notifications): ?><p class="small text-muted mb-0">You're all caught up.</p><?php endif; ?>
          </div>
          <div class="iga-card iga-card-static" data-aos="fade-left" data-aos-delay="50">
            <h6 class="mb-2"><i class="fas fa-certificate text-warning me-2"></i>Certificates</h6>
            <p class="small text-muted">You've earned <?= $certCount ?> certificate<?= $certCount === 1 ? '' : 's' ?>. Keep learning to unlock more.</p>
            <a href="<?= e(iga_url('pages/student/certificates.php')) ?>" class="btn btn-outline-success btn-sm">View all</a>
          </div>
        </div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-4" data-aos="fade-up"><div class="iga-card iga-card-static"><h6 class="mb-3">Learning progress</h6><div style="height:220px;"><canvas id="chartProgress"></canvas></div></div></div>
        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="50"><div class="iga-card iga-card-static"><h6 class="mb-3">Course completion</h6><div style="height:220px;"><canvas id="chartCompletion"></canvas></div></div></div>
        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100"><div class="iga-card iga-card-static"><h6 class="mb-3">Quiz performance</h6><div style="height:220px;"><canvas id="chartQuiz"></canvas></div></div></div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-6" data-aos="fade-up">
          <h5 class="mb-3">Recommended courses</h5>
          <?php if ($recommended): ?>
          <div class="row g-3">
            <?php foreach ($recommended as $i => $course): ?>
            <div class="col-sm-6">
              <div class="iga-card h-100">
                <div class="continue-thumb mb-3" style="width:100%;height:80px;<?= $i === 1 ? 'background:linear-gradient(135deg,#ffc107,#e0a800);' : '' ?>"><i class="fas <?= e($course['thumbnail_icon'] ?: 'fa-book') ?>"></i></div>
                <h6><?= e($course['title']) ?></h6>
                <p class="small text-muted"><?= e(ucfirst((string) $course['difficulty'])) ?> · <?= ((float) $course['price'] <= 0) ? 'Free' : '$' . number_format((float) $course['price'], 0) ?></p>
                <button class="btn btn-iga btn-sm" data-enroll>Enroll</button>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
          <?php else: ?>
          <div class="iga-card iga-card-static"><p class="small text-muted mb-0">No additional recommendations — you're enrolled in all published courses.</p></div>
          <?php endif; ?>
        </div>
        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="50">
          <h5 class="mb-3">Upcoming</h5>
          <?php foreach ($upcomingAssignments as $a): ?>
          <div class="iga-card iga-card-static mb-3"><div class="d-flex gap-3"><span class="badge bg-warning text-dark">Due</span><div><strong><?= e($a['title']) ?></strong><p class="small text-muted mb-0">Due <?= e(date('M j', strtotime((string) $a['due_at']))) ?> · <?= e($a['course_title']) ?></p></div></div></div>
          <?php endforeach; ?>
          <?php if (!$upcomingAssignments): ?>
          <div class="iga-card iga-card-static"><p class="small text-muted mb-0">No upcoming deadlines.</p></div>
          <?php endif; ?>
        </div>
      </div>

      <div class="iga-card iga-card-static" data-aos="fade-up">
        <h5 class="mb-3"><i class="fas fa-compass text-success me-2"></i>Career suggestions</h5>
        <div class="row g-3">
          <div class="col-md-4"><div class="tool-tile"><i class="fas fa-laptop-code"></i><h6>Full-Stack Developer</h6><p class="small text-muted mb-0">Based on your enrollments</p></div></div>
          <div class="col-md-4"><div class="tool-tile"><i class="fas fa-database"></i><h6>Data Engineer</h6><p class="small text-muted mb-0">Explore data courses</p></div></div>
          <div class="col-md-4"><div class="tool-tile"><i class="fas fa-shield-alt"></i><h6>DevOps Specialist</h6><p class="small text-muted mb-0">Level <?= (int) $user['level'] ?> path</p></div></div>
        </div>
        <a href="<?= e(iga_url('pages/student/career.php')) ?>" class="btn btn-iga-gold btn-sm mt-3">Explore career center</a>
      </div>
<?php
iga_portal_end();
?>
<script>
document.addEventListener("DOMContentLoaded", function () {
  if (typeof IGACharts === "undefined") return;
  IGACharts.line(document.getElementById("chartProgress"), <?= json_encode($dayLabels) ?>, [{ label: "Hours learned", data: <?= json_encode($hoursData) ?>, borderColor: IGACharts.colors.green, backgroundColor: "rgba(25,135,84,0.15)", fill: true, tension: 0.4 }]);
  IGACharts.doughnut(document.getElementById("chartCompletion"), ["Completed", "In progress", "Not started"], [<?= $completedCount ?>, <?= $inProgressCount ?>, <?= $notStartedCount ?>], [IGACharts.colors.green, IGACharts.colors.gold, IGACharts.colors.lightGreen]);
  IGACharts.bar(document.getElementById("chartQuiz"), ["Attempt 1", "Attempt 2", "Attempt 3", "Attempt 4"], [{ label: "Quiz score %", data: <?= json_encode($quizData) ?>, backgroundColor: IGACharts.colors.green, borderRadius: 8 }]);
});
</script>
