<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'favorites.php';
$uid = (int) $user['id'];

$favorites = iga_fetch_all(
    'SELECT f.*, c.title, c.thumbnail_icon, c.duration_hours, c.difficulty,
            e.progress_percent, e.status AS enroll_status
     FROM favorites f
     JOIN courses c ON c.id = f.course_id
     LEFT JOIN enrollments e ON e.course_id = c.id AND e.user_id = f.user_id
     WHERE f.user_id = ?
     ORDER BY f.created_at DESC',
    [$uid]
);

$pageTitle = 'Favorites — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Favorites</span>
      </nav>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-aos="fade-up">
        <div>
          <h2 class="h4 mb-1"><i class="fas fa-heart text-danger me-2"></i>My Favorites</h2>
          <p class="text-muted mb-0">Courses you've saved for quick access</p>
        </div>
        <span class="badge bg-success"><?= count($favorites) ?> course<?= count($favorites) === 1 ? '' : 's' ?></span>
      </div>

      <?php if ($favorites): ?>
      <div class="row g-3 mb-5" data-aos="fade-up">
        <?php foreach ($favorites as $fav):
            $progress = (int) ($fav['progress_percent'] ?? 0);
            $meta = $progress > 0
                ? $progress . '% complete · ' . (float) $fav['duration_hours'] . 'h'
                : 'Not started · ' . (float) $fav['duration_hours'] . 'h';
            $btn = $progress > 0
                ? '<a href="' . e(iga_url('pages/student/player.php')) . '" class="btn btn-iga btn-sm">Continue</a>'
                : ($fav['enroll_status'] ? '<a href="' . e(iga_url('pages/student/player.php')) . '" class="btn btn-iga btn-sm">Open</a>' : '<button class="btn btn-iga btn-sm" data-enroll>Enroll</button>');
        ?>
        <div class="col-sm-6 col-lg-3">
          <div class="iga-card h-100">
            <div class="continue-thumb mb-3" style="width:100%;height:80px;"><i class="fas <?= e($fav['thumbnail_icon'] ?: 'fa-book') ?>"></i></div>
            <div class="d-flex justify-content-between align-items-start mb-2">
              <h6 class="mb-0"><?= e($fav['title']) ?></h6>
              <button class="btn btn-sm p-0 text-danger" data-wishlist aria-label="Remove favorite"><i class="fas fa-heart"></i></button>
            </div>
            <p class="small text-muted"><?= e($meta) ?></p>
            <?= $btn ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php else: ?>
      <div class="empty-state" data-aos="fade-up">
        <div class="empty-icon"><i class="fas fa-heart"></i></div>
        <h3>No favorites yet</h3>
        <p>Tap the heart icon on any course to save it here for quick access.</p>
        <a href="<?= e(iga_url('pages/student/courses.php')) ?>" class="btn btn-iga">Browse courses</a>
      </div>
      <?php endif; ?>
<?php iga_portal_end(); ?>
