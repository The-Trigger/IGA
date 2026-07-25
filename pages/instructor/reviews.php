<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('instructor');
$igaCurrent = 'reviews.php';
$iid = (int) $user['id'];

$reviews = iga_fetch_all(
    'SELECT cr.*, c.title AS course_title, cat.name AS category_name,
            u.first_name, u.last_name, u.email
     FROM course_reviews cr
     JOIN courses c ON c.id = cr.course_id
     LEFT JOIN categories cat ON cat.id = c.category_id
     JOIN users u ON u.id = cr.user_id
     WHERE c.instructor_id = ?
     ORDER BY cr.created_at DESC',
    [$iid]
);

$stats = iga_fetch_one(
    'SELECT COUNT(*) AS total, COALESCE(AVG(cr.rating), 0) AS avg_rating
     FROM course_reviews cr
     JOIN courses c ON c.id = cr.course_id
     WHERE c.instructor_id = ?',
    [$iid]
);
$totalReviews = (int) ($stats['total'] ?? 0);
$avgRating = round((float) ($stats['avg_rating'] ?? 0), 1);

$starCounts = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
foreach ($reviews as $r) {
    $star = (int) $r['rating'];
    if ($star >= 1 && $star <= 5) {
        $starCounts[$star]++;
    }
}
$starPercents = [];
for ($s = 5; $s >= 1; $s--) {
    $starPercents[$s] = $totalReviews > 0 ? round(($starCounts[$s] / $totalReviews) * 100) : 0;
}

$courseRatings = iga_fetch_all(
    'SELECT c.title, COALESCE(AVG(cr.rating), c.rating) AS avg_rating
     FROM courses c
     LEFT JOIN course_reviews cr ON cr.course_id = c.id
     WHERE c.instructor_id = ?
     GROUP BY c.id, c.title, c.rating
     ORDER BY avg_rating DESC
     LIMIT 8',
    [$iid]
);

$instructorCourses = iga_fetch_all(
    'SELECT id, title FROM courses WHERE instructor_id = ? ORDER BY title',
    [$iid]
);

$chartLabels = array_map(fn($c) => mb_strlen($c['title']) > 18 ? mb_substr($c['title'], 0, 16) . '…' : $c['title'], $courseRatings);
$chartData = array_map(fn($c) => round((float) $c['avg_rating'], 1), $courseRatings);

$topbarTitle = 'Reviews';
$pageTitle = 'Reviews | IGA Instructor';
$pageDescription = 'Student reviews and ratings across your courses.';
iga_portal_begin('instructor', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="row g-4 mb-4">
        <div class="col-md-8">
          <h1 class="h4 mb-1">Student Reviews &amp; Ratings</h1>
          <p class="text-muted mb-0">Feedback across all your courses.</p>
        </div>
        <div class="col-md-4 text-md-end">
          <div class="display-6 fw-bold text-warning"><?= e((string) $avgRating) ?> <i class="fas fa-star"></i></div>
          <div class="small text-muted"><?= number_format($totalReviews) ?> total reviews</div>
        </div>
      </div>

      <div class="row g-3 mb-4">
        <?php
        $starLabels = [5 => '★★★★★', 4 => '★★★★', 3 => '★★★', 2 => '★★', 1 => '★'];
        foreach ([5, 4, 3, 2, 1] as $star):
        ?>
        <div class="col">
          <div class="iga-card iga-card-static text-center py-2">
            <span class="text-warning"><?= $starLabels[$star] ?></span>
            <div class="fw-bold"><?= $starPercents[$star] ?>%</div>
            <small class="text-muted"><?= $star ?> star</small>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-6">
          <div class="iga-card iga-card-static">
            <h6 class="mb-3">Ratings by course</h6>
            <div style="height:220px"><canvas id="chartRatingsByCourse" aria-label="Ratings by course"></canvas></div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="iga-card iga-card-static">
            <h6 class="mb-3">Filter</h6>
            <select class="form-select form-select-sm mb-3" aria-label="Filter by course" id="filterCourse">
              <option value="all">All courses</option>
              <?php foreach ($instructorCourses as $c): ?>
              <option value="<?= (int) $c['id'] ?>"><?= e($c['title']) ?></option>
              <?php endforeach; ?>
            </select>
            <select class="form-select form-select-sm" aria-label="Filter by rating" id="filterRating">
              <option value="all">All ratings</option>
              <option value="5">5 stars only</option>
              <option value="4">4+ stars</option>
              <option value="3">Needs attention (≤3)</option>
            </select>
          </div>
        </div>
      </div>

      <div id="reviewsList">
      <?php if (!$reviews): ?>
        <?php iga_empty_state('No reviews yet on your courses.'); ?>
      <?php endif; ?>
      <?php foreach ($reviews as $idx => $rev):
          $rating = (int) $rev['rating'];
          $stars = str_repeat('★', $rating) . str_repeat('☆', max(0, 5 - $rating));
          $name = trim($rev['first_name'] . ' ' . $rev['last_name']);
          $badgeClass = match ($idx % 3) { 0 => 'bg-success', 1 => 'bg-primary', default => 'bg-warning text-dark' };
          $btnClass = $rating <= 3 ? 'btn-iga' : 'btn-iga-outline';
      ?>
      <div class="iga-card iga-card-static mb-3 review-card" data-course-id="<?= (int) $rev['course_id'] ?>" data-rating="<?= $rating ?>">
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
          <div><strong><?= e($name) ?></strong> · <span class="text-warning"><?= $stars ?></span> · <span class="badge <?= $badgeClass ?>"><?= e($rev['course_title']) ?></span></div>
          <small class="text-muted"><?= e(date('M j, Y', strtotime((string) $rev['created_at']))) ?></small>
        </div>
        <p class="mb-2">"<?= e((string) ($rev['body'] ?? '')) ?>"</p>
        <button class="btn btn-sm <?= $btnClass ?>" onclick="IGA.toast('Reply posted (demo)', 'success')"><i class="fas fa-reply me-1"></i> Reply</button>
      </div>
      <?php endforeach; ?>
      </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const ctx = document.getElementById('chartRatingsByCourse');
      if (ctx && window.IGACharts) {
        IGACharts.bar(ctx, <?= json_encode($chartLabels) ?>, [{
          label: 'Avg rating',
          data: <?= json_encode($chartData) ?>,
          backgroundColor: '#ffc107',
          borderRadius: 8
        }], { scales: { y: { min: 0, max: 5 } }, plugins: { legend: { display: false } } });
      }
      const filterCourse = document.getElementById('filterCourse');
      const filterRating = document.getElementById('filterRating');
      const applyFilters = () => {
        const courseVal = filterCourse?.value || 'all';
        const ratingVal = filterRating?.value || 'all';
        document.querySelectorAll('.review-card').forEach((card) => {
          const cid = card.dataset.courseId;
          const rating = parseInt(card.dataset.rating, 10);
          let show = true;
          if (courseVal !== 'all' && cid !== courseVal) show = false;
          if (ratingVal === '5' && rating !== 5) show = false;
          if (ratingVal === '4' && rating < 4) show = false;
          if (ratingVal === '3' && rating > 3) show = false;
          card.classList.toggle('d-none', !show);
        });
      };
      filterCourse?.addEventListener('change', applyFilters);
      filterRating?.addEventListener('change', applyFilters);
    });
  </script>
<?php iga_portal_end(); ?>
