<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'proctoring.php';
$uid = (int) $user['id'];

$attempts = iga_fetch_all(
    'SELECT qa.*, q.title AS quiz_title, c.title AS course_title
     FROM quiz_attempts qa
     JOIN quizzes q ON q.id = qa.quiz_id
     JOIN courses c ON c.id = q.course_id
     WHERE qa.user_id = ?
     ORDER BY qa.started_at DESC LIMIT 10',
    [$uid]
);

$featured = $attempts[0] ?? null;
$passedCount = count(array_filter($attempts, fn($a) => (int) ($a['passed'] ?? 0) === 1));
$failedCount = count(array_filter($attempts, fn($a) => isset($a['passed']) && (int) $a['passed'] === 0));

$pageTitle = 'Proctoring — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Proctoring</span>
      </nav>

      <div class="mb-4" data-aos="fade-up"><h2 class="h4 mb-1">Exam proctoring dashboard</h2><p class="text-muted mb-0"><?php if ($featured): ?><?= e($featured['quiz_title']) ?> — <?= e($featured['course_title']) ?><?php else: ?>Proctored quiz sessions<?php endif; ?></p></div>
      <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="stat-card"><div class="stat-icon"><i class="fas fa-face-smile"></i></div><p class="stat-value text-success"><?= count($attempts) ? 'Active' : '—' ?></p><p class="stat-label">Sessions recorded</p></div></div>
        <div class="col-md-3"><div class="stat-card"><div class="stat-icon gold"><i class="fas fa-video"></i></div><p class="stat-value"><?= $passedCount ?></p><p class="stat-label">Passed</p></div></div>
        <div class="col-md-3"><div class="stat-card"><div class="stat-icon"><i class="fas fa-volume-up"></i></div><p class="stat-value"><?= $failedCount ?></p><p class="stat-label">Failed</p></div></div>
        <div class="col-md-3"><div class="stat-card"><div class="stat-icon" style="background:#f8d7da;color:#842029"><i class="fas fa-window-restore"></i></div><p class="stat-value text-danger"><?= count($attempts) ?></p><p class="stat-label">Total attempts</p></div></div>
      </div>
      <?php if ($featured && (int) ($featured['passed'] ?? 1) === 0): ?>
      <div class="proctor-alert mb-4" data-aos="fade-up"><i class="fas fa-triangle-exclamation me-2"></i><strong>Alert:</strong> Session did not meet passing criteria — review required.</div>
      <?php endif; ?>
      <div class="row g-4">
        <div class="col-lg-5">
          <div class="iga-card iga-card-static" data-aos="fade-up">
            <h6 class="mb-3">Live feed placeholder</h6>
            <div class="video-stage" style="aspect-ratio:4/3;"><i class="fas fa-user"></i><span class="position-absolute top-0 end-0 m-2 badge bg-success"><?= $featured && (int)($featured['passed'] ?? 0) === 1 ? 'Verified' : 'Monitoring' ?></span></div>
            <p class="small text-muted mt-2 mb-0">Camera: HD Webcam · Mic: enabled · Screen: not shared</p>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="iga-card iga-card-static" data-aos="fade-up">
            <h6 class="mb-3">Proctored sessions</h6>
            <ul class="list-unstyled small mb-0">
              <?php foreach ($attempts as $a):
                  $status = (int) ($a['passed'] ?? -1);
                  $badge = $status === 1 ? 'bg-success' : ($status === 0 ? 'bg-danger' : 'bg-secondary');
                  $label = $status === 1 ? 'Passed' : ($status === 0 ? 'Failed' : 'In progress');
                  $time = date('H:i', strtotime((string) $a['started_at']));
              ?>
              <li class="d-flex gap-3 py-2 border-bottom"><span class="text-muted" style="min-width:70px"><?= e($time) ?></span><span class="badge <?= $badge ?>"><?= e($label) ?></span> <?= e($a['quiz_title']) ?> — Score: <?= $a['score'] !== null ? e((string) round((float) $a['score'])) . '%' : '—' ?></li>
              <?php endforeach; ?>
              <?php if (!$attempts): ?><li class="text-muted">No proctored sessions yet</li><?php endif; ?>
            </ul>
          </div>
          <div class="iga-card iga-card-static mt-4" data-aos="fade-up">
            <h6 class="mb-3">Session rules</h6>
            <ul class="small mb-0"><li>Remain in frame at all times</li><li>No additional tabs or applications</li><li>Microphone may record ambient checks</li><li>Violations may void exam attempt</li></ul>
          </div>
        </div>
      </div>
<?php iga_portal_end(); ?>
