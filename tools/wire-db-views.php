<?php
$f = dirname(__DIR__) . '/pages/admin/users.php';
$src = file_get_contents($f);
$start = strpos($src, '<tbody>');
$end = strpos($src, '</tbody>');
if ($start === false || $end === false) {
    fwrite(STDERR, "tbody not found\n");
    exit(1);
}
$tbody = <<<'PHP'
            <tbody>
              <?php foreach ($dbUsers as $u):
                $role = $u['role'];
                $roleBadge = match ($role) {
                  'admin' => 'bg-danger',
                  'instructor' => 'bg-warning text-dark',
                  default => 'bg-success',
                };
                $status = $u['status'];
                $statusBadge = match ($status) {
                  'active' => 'bg-success-subtle text-success',
                  'pending' => 'bg-warning-subtle text-warning',
                  'suspended' => 'bg-danger-subtle text-danger',
                  default => 'bg-secondary-subtle text-secondary',
                };
              ?>
              <tr data-role="<?= e($role) ?>">
                <td>#<?= str_pad((string)$u['id'], 4, '0', STR_PAD_LEFT) ?></td>
                <td><?= e(trim($u['first_name'].' '.$u['last_name'])) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><span class="badge <?= $roleBadge ?>"><?= e(ucfirst($role)) ?></span></td>
                <td><span class="badge <?= $statusBadge ?>"><?= e(ucfirst($status)) ?></span></td>
                <td><?= e(date('Y-m-d', strtotime((string)$u['created_at']))) ?></td>
                <td>
                  <button class="btn btn-sm btn-iga-ghost" data-bs-toggle="modal" data-bs-target="#editUserModal" title="Edit"><i class="fas fa-pen"></i></button>
                  <?php if ($status === 'suspended'): ?>
                  <button class="btn btn-sm btn-iga-ghost text-success" onclick="IGA.toast('User reactivated (connect update API)')" title="Reactivate"><i class="fas fa-check"></i></button>
                  <?php else: ?>
                  <button class="btn btn-sm btn-iga-ghost text-warning" data-bs-toggle="modal" data-bs-target="#suspendUserModal" title="Suspend"><i class="fas fa-ban"></i></button>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
PHP;
$new = substr($src, 0, $start) . $tbody . substr($src, $end + strlen('</tbody>'));
file_put_contents($f, $new);
echo "users.php tbody updated\n";

// Public courses grid from DB
$cf = dirname(__DIR__) . '/pages/courses.php';
$csrc = file_get_contents($cf);
if (!str_contains($csrc, '$dbCourses')) {
    $csrc = str_replace(
        "require_once __DIR__ . '/../includes/bootstrap.php';\n?>",
        "require_once __DIR__ . '/../includes/bootstrap.php';\n\$dbCourses = iga_db()->query(\n    \"SELECT c.*, cat.name AS category_name, cat.slug AS category_slug,\n            u.first_name, u.last_name, u.avatar_initials\n     FROM courses c\n     LEFT JOIN categories cat ON cat.id = c.category_id\n     JOIN users u ON u.id = c.instructor_id\n     WHERE c.status = 'published'\n     ORDER BY c.students_count DESC\"\n)->fetchAll();\n?>",
        $csrc
    );
}
$gStart = strpos($csrc, '<div class="row g-4" id="courseGrid">');
$gEnd = strpos($csrc, '<div id="noCourses"');
if ($gStart === false || $gEnd === false) {
    fwrite(STDERR, "course grid not found\n");
    exit(1);
}
$grid = <<<'PHP'
      <div class="row g-4" id="courseGrid">
        <?php foreach ($dbCourses as $i => $course):
          $price = (float) $course['price'];
          $cat = strtolower((string)($course['category_slug'] ?? 'tech'));
          $catLabel = $course['category_name'] ?? 'Course';
          $initials = $course['avatar_initials'] ?: strtoupper(substr($course['first_name'],0,1).substr($course['last_name'],0,1));
          $delay = ($i % 3) * 50;
        ?>
        <div class="col-md-6 col-lg-4 course-item" data-category="<?= e($cat) ?>" data-difficulty="<?= e($course['difficulty']) ?>" data-price="<?= e((string)$price) ?>" data-rating="<?= e((string)$course['rating']) ?>" data-title="<?= e($course['title']) ?>" data-aos="fade-up"<?= $delay ? ' data-aos-delay="'.$delay.'"' : '' ?>>
          <article class="iga-card course-card h-100">
            <div class="course-thumb<?= $i % 2 === 1 ? ' alt-1' : '' ?>"><i class="fas <?= e($course['thumbnail_icon'] ?: 'fa-book') ?>"></i></div>
            <span class="badge-iga"><?= e($catLabel) ?></span>
            <h2 class="h5 mt-2"><?= e($course['title']) ?></h2>
            <p class="text-muted small"><?= e(mb_strimwidth(strip_tags((string)$course['description']), 0, 110, '…')) ?></p>
            <div class="d-flex align-items-center gap-2 mb-2">
              <div class="avatar"><?= e($initials) ?></div>
              <div>
                <div class="fw-semibold small"><?= e(trim($course['first_name'].' '.$course['last_name'])) ?></div>
                <div class="text-muted small">Instructor</div>
              </div>
            </div>
            <div class="course-meta">
              <span class="rating-stars"><i class="fas fa-star"></i> <?= e(number_format((float)$course['rating'], 1)) ?></span>
              <span><?= e(ucfirst((string)$course['difficulty'])) ?></span>
              <span><i class="fas fa-users"></i> <?= number_format((int)$course['students_count']) ?></span>
            </div>
            <div class="d-flex justify-content-between align-items-center">
              <span class="price-tag"><?= $price <= 0 ? 'Free' : '$'.number_format($price, 0) ?></span>
              <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-wishlist aria-label="Add to wishlist"><i class="far fa-heart"></i></button>
                <button type="button" class="btn btn-sm btn-iga" data-enroll>Enroll</button>
              </div>
            </div>
          </article>
        </div>
        <?php endforeach; ?>
      </div>

PHP;
$csrc = substr($csrc, 0, $gStart) . $grid . substr($csrc, $gEnd);
file_put_contents($cf, $csrc);
echo "courses.php grid updated\n";
