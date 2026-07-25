<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'library.php';
$uid = (int) $user['id'];

$enrollments = iga_student_enrollments($uid);
$continue = $enrollments[0] ?? null;

$recentLessons = iga_fetch_all(
    'SELECT l.title AS lesson_title, c.title AS course_title, lp.updated_at
     FROM lesson_progress lp
     JOIN lessons l ON l.id = lp.lesson_id
     JOIN courses c ON c.id = l.course_id
     WHERE lp.user_id = ?
     ORDER BY lp.updated_at DESC LIMIT 4',
    [$uid]
);

$readingLesson = null;
if ($continue && $continue['current_lesson_id']) {
    $readingLesson = iga_fetch_one('SELECT title, body FROM lessons WHERE id = ?', [(int) $continue['current_lesson_id']]);
}

$pageTitle = 'Library — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Library</span>
      </nav>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-aos="fade-up">
        <div><h2 class="h4 mb-1"><i class="fas fa-book text-success me-2"></i>My Library</h2><p class="text-muted mb-0">Enrolled courses and reading materials</p></div>
      </div>

      <div class="row g-4">
        <div class="col-lg-8">
          <?php if ($continue): ?>
          <div class="iga-card iga-card-static mb-4" data-aos="fade-up">
            <h5 class="mb-3"><i class="fas fa-play-circle text-success me-2"></i>Continue learning</h5>
            <div class="continue-card">
              <div class="continue-thumb"><i class="fas <?= e($continue['thumbnail_icon'] ?: 'fa-book') ?>"></i></div>
              <div class="flex-grow-1">
                <h6 class="mb-1"><?= e($continue['title']) ?></h6>
                <p class="small text-muted mb-2"><?= e($continue['lesson_title'] ?: 'Continue where you left off') ?></p>
                <div class="progress mb-2" style="height:8px;"><div class="progress-bar bg-success" style="width:<?= (int) $continue['progress_percent'] ?>%"></div></div>
                <a href="<?= e(iga_url('pages/student/player.php')) ?>" class="btn btn-iga btn-sm">Resume lesson</a>
              </div>
            </div>
          </div>
          <?php endif; ?>
          <div class="iga-card iga-card-static" data-aos="fade-up">
            <h5 class="mb-3"><i class="fas fa-clock-rotate-left text-muted me-2"></i>Recently viewed</h5>
            <div class="row g-3">
              <?php foreach ($recentLessons as $rl): ?>
              <div class="col-sm-6">
                <a href="<?= e(iga_url('pages/student/player.php')) ?>" class="iga-card d-block text-decoration-none h-100 p-3">
                  <h6 class="mb-1 text-body"><?= e($rl['lesson_title']) ?></h6>
                  <p class="small text-muted mb-0"><?= e($rl['course_title']) ?> · <?= e(date('M j', strtotime((string) $rl['updated_at']))) ?></p>
                </a>
              </div>
              <?php endforeach; ?>
              <?php if (!$recentLessons): ?><div class="col-12"><p class="text-muted small mb-0">No recent activity yet.</p></div><?php endif; ?>
            </div>
          </div>
          <div class="iga-card iga-card-static mt-4" data-aos="fade-up">
            <h5 class="mb-3"><i class="fas fa-layer-group text-success me-2"></i>Enrolled resources</h5>
            <div class="row g-3">
              <?php foreach ($enrollments as $en): ?>
              <div class="col-sm-6">
                <div class="iga-card h-100 p-3">
                  <h6 class="mb-1"><?= e($en['title']) ?></h6>
                  <p class="small text-muted mb-2"><?= (int) $en['progress_percent'] ?>% complete · <?= e(ucfirst((string) $en['format'])) ?></p>
                  <a href="<?= e(iga_url('pages/student/player.php')) ?>" class="btn btn-iga btn-sm">Open</a>
                </div>
              </div>
              <?php endforeach; ?>
              <?php if (!$enrollments): iga_empty_state('Enroll in a course to build your library.'); endif; ?>
            </div>
          </div>
        </div>
        <div class="col-lg-4" data-aos="fade-left">
          <div class="iga-card iga-card-static">
            <h5 class="mb-3"><i class="fas fa-glasses text-warning me-2"></i>Reading mode sample</h5>
            <article class="reading-content">
              <?php if ($readingLesson && !empty($readingLesson['body'])): ?>
              <h6><?= e($readingLesson['title']) ?></h6>
              <p class="small text-muted">From your current lesson</p>
              <?= nl2br(e(mb_substr(strip_tags((string) $readingLesson['body']), 0, 800))) ?>
              <?php else: ?>
              <h6>Your reading materials</h6>
              <p class="small text-muted">Chapter excerpt · reading mode</p>
              <p>Start a learning unit from the course player to see reading content here.</p>
              <?php endif; ?>
              <button class="btn btn-iga btn-sm" data-ai-generate="Reading Summary">AI summarize</button>
            </article>
          </div>
        </div>
      </div>

      <div class="iga-card iga-card-static d-none" id="aiOutputWrap" data-aos="fade-up">
        <h6 class="mb-2">AI Output</h6>
        <div id="aiOutput" class="ai-panel"></div>
      </div>
<?php iga_portal_end(); ?>
