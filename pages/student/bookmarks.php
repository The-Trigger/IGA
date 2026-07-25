<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'bookmarks.php';
$uid = (int) $user['id'];

$bookmarks = iga_fetch_all(
    'SELECT b.*, l.title AS lesson_title, c.title AS course_title, ch.title AS chapter_title
     FROM bookmarks b
     JOIN lessons l ON l.id = b.lesson_id
     JOIN courses c ON c.id = l.course_id
     LEFT JOIN chapters ch ON ch.id = l.chapter_id
     WHERE b.user_id = ?
     ORDER BY b.created_at DESC',
    [$uid]
);

$pageTitle = 'Bookmarks — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Bookmarks</span>
      </nav>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-aos="fade-up">
        <div>
          <h2 class="h4 mb-1"><i class="fas fa-bookmark text-warning me-2"></i>Lesson Bookmarks</h2>
          <p class="text-muted mb-0">Timestamped moments saved from your lessons</p>
        </div>
        <a href="<?= e(iga_url('pages/student/player.php')) ?>" class="btn btn-iga btn-sm"><i class="fas fa-plus me-1"></i>Add bookmark</a>
      </div>

      <div class="iga-card iga-card-static" data-aos="fade-up">
        <?php if ($bookmarks): ?>
        <div class="list-group list-group-flush">
          <?php foreach ($bookmarks as $bm):
              $note = (string) ($bm['note'] ?? $bm['lesson_title']);
              $badgeClass = str_contains(strtolower($note), 'warning') ? 'bg-warning text-dark' : 'bg-success';
          ?>
          <a href="<?= e(iga_url('pages/student/player.php')) ?>" class="list-group-item list-group-item-action d-flex gap-3 align-items-start py-3">
            <span class="badge <?= $badgeClass ?> rounded-pill mt-1"><?= e(mb_substr($note, 0, 5)) ?></span>
            <div class="flex-grow-1">
              <h6 class="mb-1"><?= e($note) ?></h6>
              <p class="small text-muted mb-1"><?= e($bm['course_title']) ?> · <?= e($bm['lesson_title']) ?><?php if ($bm['chapter_title']): ?> — <?= e($bm['chapter_title']) ?><?php endif; ?></p>
              <span class="small text-muted"><i class="fas fa-clock me-1"></i>Saved <?= e(date('M j, Y · g:i A', strtotime((string) $bm['created_at']))) ?></span>
            </div>
            <i class="fas fa-chevron-right text-muted"></i>
          </a>
          <?php endforeach; ?>
        </div>
        <?php else: ?>
        <?php iga_empty_state('No bookmarks saved yet.'); ?>
        <?php endif; ?>
      </div>
<?php iga_portal_end(); ?>
