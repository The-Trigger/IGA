<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'roadmap.php';
$uid = (int) $user['id'];

$enrollments = iga_student_enrollments($uid);
$primary = $enrollments[0] ?? null;

$chapters = [];
$lessons = [];
$lessonCount = 0;
if ($primary) {
    $chapters = iga_fetch_all(
        'SELECT ch.*, (SELECT COUNT(*) FROM lessons l WHERE l.chapter_id = ch.id) AS lesson_count,
                (SELECT COUNT(*) FROM lessons l JOIN lesson_progress lp ON lp.lesson_id = l.id AND lp.user_id = ? AND lp.completed = 1 WHERE l.chapter_id = ch.id) AS done_count
         FROM chapters ch WHERE ch.course_id = ? ORDER BY ch.sort_order ASC',
        [$uid, (int) $primary['course_id']]
    );
    $lessonCount = iga_count('SELECT COUNT(*) FROM lessons WHERE course_id = ?', [(int) $primary['course_id']]);
    $currentLesson = iga_fetch_one('SELECT sort_order, chapter_id FROM lessons WHERE id = ?', [(int) ($primary['current_lesson_id'] ?? 0)]);
}

$weeksLeft = $primary ? max(1, (int) ceil((100 - (int) $primary['progress_percent']) / 12)) : 0;

$pageTitle = 'Roadmap — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Roadmap</span>
      </nav>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-aos="fade-up">
        <div>
          <h2 class="h4 mb-1"><i class="fas fa-route text-success me-2"></i><?= $primary ? e($primary['title']) . ' Roadmap' : 'Learning Roadmap' ?></h2>
          <p class="text-muted mb-0">Your personalized path from fundamentals to capstone</p>
        </div>
        <?php if ($primary): ?><span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Est. <?= $weeksLeft ?> weeks remaining</span><?php endif; ?>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-8">
          <div class="iga-card iga-card-static" data-aos="fade-up">
            <h5 class="mb-4"><i class="fas fa-map text-success me-2"></i>Learning timeline</h5>
            <?php if ($chapters): ?>
            <div class="roadmap">
              <?php foreach ($chapters as $i => $ch):
                  $done = (int) $ch['done_count'];
                  $total = (int) $ch['lesson_count'];
                  $pct = $total > 0 ? (int) round($done / $total * 100) : 0;
                  $isCurrent = $pct > 0 && $pct < 100;
                  $stepClass = $pct >= 100 ? 'done' : ($isCurrent ? 'current' : '');
                  $badge = $pct >= 100 ? '<span class="badge bg-success">Done</span>' : ($isCurrent ? '<span class="badge bg-warning text-dark">Current</span>' : '<span class="badge bg-secondary">Locked</span>');
              ?>
              <div class="roadmap-step <?= $stepClass ?>">
                <h6 class="mb-1"><?= e($ch['title']) ?></h6>
                <p class="small text-muted mb-2"><?= $pct >= 100 ? 'Completed' : ($isCurrent ? 'In progress' : 'Up next') ?> · <?= $done ?>/<?= $total ?> lessons</p>
                <?php if ($isCurrent): ?><div class="progress mb-2" style="height:8px;"><div class="progress-bar bg-success" style="width:<?= $pct ?>%"></div></div><?php endif; ?>
                <?= $badge ?>
              </div>
              <?php endforeach; ?>
            </div>
            <?php else: ?>
            <?php iga_empty_state($primary ? 'No chapters defined for this course yet.' : 'Enroll in a course to see your roadmap.'); ?>
            <?php endif; ?>
          </div>

          <?php if ($primary): ?>
          <div class="row g-3 mt-1">
            <div class="col-md-6" data-aos="fade-up">
              <div class="iga-card iga-card-static h-100">
                <h6 class="mb-3"><i class="fas fa-list-check text-success me-2"></i>Progress</h6>
                <ul class="list-unstyled small mb-0">
                  <li class="py-1"><i class="fas fa-check-circle text-success me-2"></i><?= (int) $primary['progress_percent'] ?>% course complete</li>
                  <li class="py-1"><i class="fas fa-check-circle text-success me-2"></i><?= $lessonCount ?> total lessons</li>
                  <li class="py-1"><i class="fas fa-check-circle text-success me-2"></i><?= e(ucfirst((string) $primary['difficulty'])) ?> level</li>
                </ul>
              </div>
            </div>
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="50">
              <div class="iga-card iga-card-static h-100">
                <h6 class="mb-3"><i class="fas fa-bullseye text-warning me-2"></i>Course objectives</h6>
                <ul class="list-unstyled small mb-0">
                  <li class="py-1"><i class="fas fa-arrow-right text-success me-2"></i>Complete all modules</li>
                  <li class="py-1"><i class="fas fa-arrow-right text-success me-2"></i>Pass quizzes & assignments</li>
                  <li class="py-1"><i class="fas fa-arrow-right text-success me-2"></i>Earn your certificate</li>
                </ul>
              </div>
            </div>
          </div>
          <?php endif; ?>
        </div>

        <div class="col-lg-4">
          <?php if ($primary): ?>
          <div class="iga-card iga-card-static mb-4" data-aos="fade-left">
            <h6 class="mb-3"><i class="fas fa-play-circle text-success me-2"></i>Continue watching</h6>
            <div class="continue-card">
              <div class="continue-thumb"><i class="fas <?= e($primary['thumbnail_icon'] ?: 'fa-book') ?>"></i></div>
              <div class="flex-grow-1">
                <h6 class="mb-1"><?= e($primary['lesson_title'] ?: 'Next lesson') ?></h6>
                <p class="small text-muted mb-2"><?= e($primary['title']) ?></p>
                <a href="<?= e(iga_url('pages/student/player.php')) ?>" class="btn btn-iga btn-sm">Resume</a>
              </div>
            </div>
          </div>
          <?php endif; ?>
          <div class="iga-card iga-card-static" data-aos="fade-left">
            <h6 class="mb-3"><i class="fas fa-layer-group text-muted me-2"></i>All enrollments</h6>
            <?php foreach ($enrollments as $en): ?>
            <div class="d-flex justify-content-between py-2 border-bottom small">
              <span><?= e($en['title']) ?></span>
              <span class="text-muted"><?= (int) $en['progress_percent'] ?>%</span>
            </div>
            <?php endforeach; ?>
            <?php if (!$enrollments): ?><p class="small text-muted mb-0">No enrollments</p><?php endif; ?>
          </div>
        </div>
      </div>
<?php iga_portal_end(); ?>
