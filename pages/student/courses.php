<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'courses.php';
$uid = (int) $user['id'];

$enrollments = iga_student_enrollments($uid);
$enrolledIds = array_map('intval', array_column($enrollments, 'course_id'));
$categories = iga_fetch_all("SELECT id, name FROM categories WHERE status = 'active' ORDER BY name");

$availableSql = "SELECT c.*, cat.name AS category_name,
                        u.first_name, u.last_name, u.title AS instructor_title
                 FROM courses c
                 JOIN users u ON u.id = c.instructor_id
                 LEFT JOIN categories cat ON cat.id = c.category_id
                 WHERE c.status = 'published'";
if ($enrolledIds) {
    $availableSql .= ' AND c.id NOT IN (' . implode(',', $enrolledIds) . ')';
}
$availableSql .= ' ORDER BY c.students_count DESC';
$available = iga_fetch_all($availableSql);

$formatIcons = ['video' => 'fa-video', 'units' => 'fa-book-open', 'live' => 'fa-broadcast-tower', 'hybrid' => 'fa-layer-group'];
$formatLabels = ['video' => 'Video', 'units' => 'Learning units', 'live' => 'Live', 'hybrid' => 'Hybrid'];

$pageTitle = 'My Courses — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>My Courses</span>
      </nav>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-aos="fade-up">
        <div><h2 class="h4 mb-1">Browse courses</h2><p class="text-muted mb-0">Video, learning units, or hybrid paths</p></div>
        <div class="d-flex flex-wrap gap-2">
          <a href="<?= e(iga_url('pages/student/player.php?type=unit')) ?>" class="btn btn-iga-outline btn-sm"><i class="fas fa-book-open me-1"></i> Open unit demo</a>
          <a href="<?= e(iga_url('pages/student/player.php')) ?>" class="btn btn-iga"><i class="fas fa-play me-1"></i> Resume last course</a>
        </div>
      </div>
      <div class="iga-card iga-card-static mb-4" data-aos="fade-up">
        <div class="row g-3 align-items-end">
          <div class="col-md-3"><label class="form-label small fw-semibold">Search</label><input type="search" class="form-control" id="courseSearch" placeholder="Course name, skill, instructor…" /></div>
          <div class="col-md-3"><label class="form-label small fw-semibold">Category</label><select class="form-select" id="categoryFilter"><option value="all">All</option><?php foreach ($categories as $cat): ?><option value="<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></option><?php endforeach; ?></select></div>
          <div class="col-md-3"><label class="form-label small fw-semibold">Format</label>
            <select class="form-select" id="formatFilter">
              <option value="all">All formats</option>
              <option value="video">Video courses</option>
              <option value="units">Learning units</option>
              <option value="hybrid">Hybrid (video + units)</option>
            </select>
          </div>
          <div class="col-md-3"><label class="form-label small fw-semibold">Level</label><select class="form-select" id="levelFilter"><option value="all">Any level</option><option value="beginner">Beginner</option><option value="intermediate">Intermediate</option><option value="advanced">Advanced</option></select></div>
        </div>
      </div>
      <div class="row g-4" id="courseGrid">
        <?php foreach ($enrollments as $en):
            $fmt = (string) ($en['format'] ?? 'hybrid');
            $icon = $formatIcons[$fmt] ?? 'fa-book';
            $label = $formatLabels[$fmt] ?? ucfirst($fmt);
            $progress = (int) $en['progress_percent'];
            $status = (string) $en['status'];
            if ($status === 'completed' || $progress >= 100) {
                $badge = '<span class="badge bg-success">Completed</span>';
                $action = '<a href="' . e(iga_url('pages/student/certificates.php')) . '" class="btn btn-outline-success btn-sm">Certificate</a>';
            } elseif ($status === 'in_progress' || $progress > 0) {
                $badge = '<span class="badge bg-warning text-dark">In progress</span>';
                $action = '<a href="' . e(iga_url('pages/student/player.php')) . '" class="btn btn-iga btn-sm">Continue</a>';
            } else {
                $badge = '<span class="badge bg-secondary">Enrolled</span>';
                $action = '<a href="' . e(iga_url('pages/student/player.php')) . '" class="btn btn-iga btn-sm">Start</a>';
            }
            $instructor = iga_instructor_display_name(['first_name' => $en['instructor_first'], 'last_name' => $en['instructor_last']]);
        ?>
        <div class="col-md-6 col-xl-3 course-item" data-format="<?= e($fmt) ?>" data-level="<?= e((string) $en['difficulty']) ?>" data-aos="fade-up">
          <div class="iga-card h-100">
            <div class="continue-thumb mb-3" style="width:100%;height:100px;"><i class="fas <?= e($en['thumbnail_icon'] ?: $icon) ?>"></i></div>
            <span class="format-badge <?= e($fmt) ?> mb-2"><i class="fas <?= e($icon) ?>"></i> <?= e($label) ?></span>
            <div class="d-flex justify-content-between align-items-start mb-2">
              <h6 class="mb-0"><?= e($en['title']) ?></h6>
              <button class="btn btn-sm btn-link p-0" data-wishlist aria-label="Wishlist"><i class="far fa-heart"></i></button>
            </div>
            <p class="small text-muted mb-2"><?= e(ucfirst((string) $en['difficulty'])) ?> · <?= e($instructor) ?></p>
            <div class="progress mb-2" style="height:6px;"><div class="progress-bar bg-success" style="width:<?= $progress ?>%"></div></div>
            <div class="d-flex justify-content-between align-items-center">
              <?= $badge ?>
              <?= $action ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php foreach ($available as $course):
            $fmt = (string) ($course['format'] ?? 'hybrid');
            $icon = $formatIcons[$fmt] ?? 'fa-book';
            $label = $formatLabels[$fmt] ?? ucfirst($fmt);
            $instructor = iga_instructor_display_name($course);
        ?>
        <div class="col-md-6 col-xl-3 course-item" data-format="<?= e($fmt) ?>" data-level="<?= e((string) $course['difficulty']) ?>" data-category="<?= (int) ($course['category_id'] ?? 0) ?>" data-aos="fade-up">
          <div class="iga-card h-100">
            <div class="continue-thumb mb-3" style="width:100%;height:100px;"><i class="fas <?= e($course['thumbnail_icon'] ?: $icon) ?>"></i></div>
            <span class="format-badge <?= e($fmt) ?> mb-2"><i class="fas <?= e($icon) ?>"></i> <?= e($label) ?></span>
            <div class="d-flex justify-content-between align-items-start mb-2">
              <h6 class="mb-0"><?= e($course['title']) ?></h6>
              <button class="btn btn-sm btn-link p-0" data-wishlist aria-label="Wishlist"><i class="far fa-heart"></i></button>
            </div>
            <p class="small text-muted mb-2"><?= e($course['category_name'] ?? ucfirst((string) $course['difficulty'])) ?> · <?= e($instructor) ?></p>
            <div class="progress mb-2" style="height:6px;"><div class="progress-bar bg-success" style="width:0%"></div></div>
            <div class="d-flex justify-content-between align-items-center">
              <span class="badge bg-secondary">Available</span>
              <button class="btn btn-iga btn-sm" data-enroll>Enroll</button>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if (!$enrollments && !$available): ?>
        <div class="col-12"><?php iga_empty_state('No courses available yet.'); ?></div>
        <?php endif; ?>
      </div>
<?php
iga_portal_end();
?>
<script>
document.getElementById("formatFilter")?.addEventListener("change", filterCourses);
document.getElementById("levelFilter")?.addEventListener("change", filterCourses);
document.getElementById("categoryFilter")?.addEventListener("change", filterCourses);
document.getElementById("courseSearch")?.addEventListener("input", filterCourses);
function filterCourses() {
  const fmt = document.getElementById("formatFilter")?.value || "all";
  const lvl = document.getElementById("levelFilter")?.value || "all";
  const cat = document.getElementById("categoryFilter")?.value || "all";
  const q = (document.getElementById("courseSearch")?.value || "").toLowerCase();
  document.querySelectorAll(".course-item").forEach((card) => {
    const showFmt = fmt === "all" || card.dataset.format === fmt;
    const showLvl = lvl === "all" || card.dataset.level === lvl;
    const showCat = cat === "all" || card.dataset.category === cat;
    const text = card.textContent.toLowerCase();
    const showQ = !q || text.includes(q);
    card.classList.toggle("d-none", !(showFmt && showLvl && showCat && showQ));
  });
}
</script>
