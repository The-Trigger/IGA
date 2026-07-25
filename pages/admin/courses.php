<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('admin');
$igaCurrent = 'courses.php';
$pdo = iga_db();

$flashSuccess = iga_flash('success');
$flashError = iga_flash('error');

function iga_admin_slugify(string $text): string
{
    $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $text) ?? ''));
    return trim($slug, '-') ?: 'item';
}

function iga_admin_unique_course_slug(PDO $pdo, string $base, ?int $ignoreId = null): string
{
    $slug = $base;
    $n = 2;
    while (true) {
        $sql = 'SELECT id FROM courses WHERE slug = ?';
        $params = [$slug];
        if ($ignoreId) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }
        $sql .= ' LIMIT 1';
        if (!iga_fetch_one($sql, $params)) {
            return $slug;
        }
        $slug = $base . '-' . $n;
        $n++;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $title = trim((string) ($_POST['title'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $categoryId = (int) ($_POST['category_id'] ?? 0) ?: null;
        $instructorId = (int) ($_POST['instructor_id'] ?? 0);
        $status = (string) ($_POST['status'] ?? 'draft');
        $format = (string) ($_POST['format'] ?? 'hybrid');
        $difficulty = (string) ($_POST['difficulty'] ?? 'beginner');
        $price = (float) ($_POST['price'] ?? 0);
        $duration = (float) ($_POST['duration_hours'] ?? 0);
        $slugInput = trim((string) ($_POST['slug'] ?? ''));

        if (!in_array($status, ['draft', 'published', 'pending', 'archived'], true)) {
            $status = 'draft';
        }
        if (!in_array($format, ['video', 'units', 'hybrid', 'live'], true)) {
            $format = 'hybrid';
        }
        if (!in_array($difficulty, ['beginner', 'intermediate', 'advanced'], true)) {
            $difficulty = 'beginner';
        }

        if ($title === '' || $instructorId < 1) {
            iga_flash('error', 'Title and instructor are required.');
        } else {
            $instructor = iga_fetch_one("SELECT id FROM users WHERE id = ? AND role = 'instructor'", [$instructorId]);
            if (!$instructor) {
                // Allow admin accounts that teach
                $instructor = iga_fetch_one('SELECT id FROM users WHERE id = ? AND role IN (\'instructor\',\'admin\')', [$instructorId]);
            }
            if (!$instructor) {
                iga_flash('error', 'Invalid instructor selected.');
            } else {
                $baseSlug = iga_admin_slugify($slugInput !== '' ? $slugInput : $title);
                $slug = iga_admin_unique_course_slug($pdo, $baseSlug, $id > 0 ? $id : null);
                try {
                    if ($id > 0) {
                        $existing = iga_fetch_one('SELECT id FROM courses WHERE id = ?', [$id]);
                        if (!$existing) {
                            iga_flash('error', 'Course not found.');
                        } else {
                            $pdo->prepare(
                                'UPDATE courses SET instructor_id=?, category_id=?, title=?, slug=?, description=?, format=?, difficulty=?, price=?, duration_hours=?, status=?
                                 WHERE id=?'
                            )->execute([
                                $instructorId,
                                $categoryId,
                                $title,
                                $slug,
                                $description !== '' ? $description : null,
                                $format,
                                $difficulty,
                                $price,
                                $duration,
                                $status,
                                $id,
                            ]);
                            iga_flash('success', 'Course updated.');
                        }
                    } else {
                        $pdo->prepare(
                            'INSERT INTO courses (instructor_id, category_id, title, slug, description, format, difficulty, price, duration_hours, status, thumbnail_icon)
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                        )->execute([
                            $instructorId,
                            $categoryId,
                            $title,
                            $slug,
                            $description !== '' ? $description : null,
                            $format,
                            $difficulty,
                            $price,
                            $duration,
                            $status,
                            'fa-book',
                        ]);
                        iga_flash('success', 'Course created.');
                    }
                    try {
                        $pdo->prepare('INSERT INTO audit_logs (actor_id, action, target, ip_address) VALUES (?, ?, ?, ?)')
                            ->execute([(int) $user['id'], $id > 0 ? 'course.update' : 'course.create', $title, $_SERVER['REMOTE_ADDR'] ?? null]);
                    } catch (Throwable $e) {
                    }
                } catch (Throwable $e) {
                    iga_flash('error', 'Could not save course.');
                }
            }
        }
        header('Location: ' . iga_url('pages/admin/courses.php'));
        exit;
    }

    if ($action === 'set_status') {
        $id = (int) ($_POST['id'] ?? 0);
        $status = (string) ($_POST['status'] ?? '');
        if ($id > 0 && in_array($status, ['draft', 'published', 'pending', 'archived'], true)) {
            $pdo->prepare('UPDATE courses SET status = ? WHERE id = ?')->execute([$status, $id]);
            $labels = [
                'published' => 'Course published.',
                'draft' => 'Course moved to draft.',
                'pending' => 'Course submitted for review.',
                'archived' => 'Course archived.',
            ];
            iga_flash('success', $labels[$status] ?? 'Status updated.');
            try {
                $pdo->prepare('INSERT INTO audit_logs (actor_id, action, target, ip_address) VALUES (?, ?, ?, ?)')
                    ->execute([(int) $user['id'], 'course.status.' . $status, 'course#' . $id, $_SERVER['REMOTE_ADDR'] ?? null]);
            } catch (Throwable $e) {
            }
        }
        header('Location: ' . iga_url('pages/admin/courses.php'));
        exit;
    }

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $course = iga_fetch_one('SELECT id, title FROM courses WHERE id = ?', [$id]);
            if ($course) {
                try {
                    $pdo->prepare('DELETE FROM courses WHERE id = ?')->execute([$id]);
                    iga_flash('success', 'Course deleted.');
                    try {
                        $pdo->prepare('INSERT INTO audit_logs (actor_id, action, target, ip_address) VALUES (?, ?, ?, ?)')
                            ->execute([(int) $user['id'], 'course.delete', $course['title'], $_SERVER['REMOTE_ADDR'] ?? null]);
                    } catch (Throwable $e) {
                    }
                } catch (Throwable $e) {
                    // Likely FK constraints — archive instead
                    $pdo->prepare("UPDATE courses SET status = 'archived' WHERE id = ?")->execute([$id]);
                    iga_flash('success', 'Course has related data and was archived instead of deleted.');
                }
            }
        }
        header('Location: ' . iga_url('pages/admin/courses.php'));
        exit;
    }
}

$publishedCount = iga_count("SELECT COUNT(*) FROM courses WHERE status = 'published'");
$draftCount = iga_count("SELECT COUNT(*) FROM courses WHERE status = 'draft'");
$pendingCount = iga_count("SELECT COUNT(*) FROM courses WHERE status = 'pending'");
$archivedCount = iga_count("SELECT COUNT(*) FROM courses WHERE status = 'archived'");

$allCourses = iga_fetch_all(
    'SELECT c.*, cat.name AS category_name, u.first_name, u.last_name, u.title AS instructor_title
     FROM courses c
     LEFT JOIN categories cat ON cat.id = c.category_id
     JOIN users u ON u.id = c.instructor_id
     ORDER BY c.updated_at DESC, c.id DESC'
);

$categories = iga_fetch_all("SELECT id, name FROM categories WHERE status = 'active' ORDER BY name ASC");
$instructors = iga_fetch_all(
    "SELECT id, first_name, last_name, title FROM users WHERE role IN ('instructor','admin') AND status = 'active' ORDER BY first_name ASC"
);

$viewId = (int) ($_GET['view'] ?? 0);
$viewCourse = $viewId > 0 ? iga_fetch_one(
    'SELECT c.*, cat.name AS category_name, u.first_name, u.last_name, u.title AS instructor_title, u.email AS instructor_email
     FROM courses c
     LEFT JOIN categories cat ON cat.id = c.category_id
     JOIN users u ON u.id = c.instructor_id
     WHERE c.id = ?',
    [$viewId]
) : null;
$viewChapters = $viewCourse
    ? iga_fetch_all('SELECT id, title, sort_order FROM chapters WHERE course_id = ? ORDER BY sort_order ASC, id ASC', [(int) $viewCourse['id']])
    : [];
$viewLessonCount = $viewCourse
    ? iga_count('SELECT COUNT(*) FROM lessons WHERE course_id = ?', [(int) $viewCourse['id']])
    : 0;

$topbarTitle = 'Courses';
$pageTitle = 'Courses | IGA Admin';
$pageDescription = 'Review, publish, and organize all platform courses.';
$extraCss = ['https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css'];
$extraJs = [
    'https://code.jquery.com/jquery-3.7.1.min.js',
    'https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js',
    'https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js',
];
iga_portal_begin('admin', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
          <h4 class="mb-1">Course Management</h4>
          <p class="text-muted mb-0">Review, publish, and organize all platform courses.</p>
        </div>
        <button class="btn btn-iga" type="button" id="btnNewCourse" data-bs-toggle="modal" data-bs-target="#courseModal">
          <i class="fas fa-plus me-1"></i> New Course
        </button>
      </div>

      <?php if ($flashSuccess): ?>
      <div class="alert alert-success border-0"><?= e($flashSuccess) ?></div>
      <?php endif; ?>
      <?php if ($flashError): ?>
      <div class="alert alert-danger border-0"><?= e($flashError) ?></div>
      <?php endif; ?>

      <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="stat-card"><p class="stat-label">Published</p><p class="stat-value"><?= $publishedCount ?></p></div></div>
        <div class="col-md-3"><div class="stat-card"><p class="stat-label">Draft</p><p class="stat-value"><?= $draftCount ?></p></div></div>
        <div class="col-md-3"><div class="stat-card"><p class="stat-label">Pending Review</p><p class="stat-value"><?= $pendingCount ?></p></div></div>
        <div class="col-md-3"><div class="stat-card"><p class="stat-label">Archived</p><p class="stat-value"><?= $archivedCount ?></p></div></div>
      </div>

      <div class="iga-card iga-card-static">
        <div class="table-responsive">
          <table class="table table-iga datatable w-100" id="coursesTable">
            <thead>
              <tr><th>Course</th><th>Category</th><th>Instructor</th><th>Students</th><th>Status</th><th>Updated</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php foreach ($allCourses as $c):
                  $status = (string) $c['status'];
                  $statusBadge = match ($status) {
                      'published' => 'bg-success',
                      'draft', 'pending' => 'bg-warning text-dark',
                      'archived' => 'bg-secondary',
                      default => 'bg-secondary-subtle text-secondary',
                  };
                  $instructorName = iga_instructor_display_name($c);
                  $updated = $c['updated_at'] ?? $c['created_at'];
                  $payload = [
                      'id' => (int) $c['id'],
                      'title' => $c['title'],
                      'slug' => $c['slug'],
                      'description' => $c['description'] ?? '',
                      'category_id' => (int) ($c['category_id'] ?? 0),
                      'instructor_id' => (int) $c['instructor_id'],
                      'status' => $status,
                      'format' => $c['format'],
                      'difficulty' => $c['difficulty'],
                      'price' => $c['price'],
                      'duration_hours' => $c['duration_hours'],
                  ];
              ?>
              <tr>
                <td><strong><?= e($c['title']) ?></strong></td>
                <td><?= e($c['category_name'] ?? '—') ?></td>
                <td><?= e($instructorName) ?></td>
                <td><?= (int) $c['students_count'] ?></td>
                <td><span class="badge <?= $statusBadge ?>"><?= e(ucfirst($status)) ?></span></td>
                <td><?= e(date('Y-m-d', strtotime((string) $updated))) ?></td>
                <td class="text-nowrap">
                  <a class="btn btn-sm btn-iga-ghost" href="<?= e(iga_url('pages/admin/courses.php') . '?view=' . (int) $c['id']) ?>" title="View"><i class="fas fa-eye"></i></a>
                  <button
                    type="button"
                    class="btn btn-sm btn-iga-ghost btn-edit-course"
                    data-bs-toggle="modal"
                    data-bs-target="#courseModal"
                    data-course="<?= e(json_encode($payload)) ?>"
                    title="Edit"
                  ><i class="fas fa-pen"></i></button>
                  <?php if ($status === 'pending'): ?>
                  <form method="post" class="d-inline">
                    <input type="hidden" name="action" value="set_status" />
                    <input type="hidden" name="id" value="<?= (int) $c['id'] ?>" />
                    <input type="hidden" name="status" value="published" />
                    <button type="submit" class="btn btn-sm btn-iga-ghost text-success" title="Publish"><i class="fas fa-check"></i></button>
                  </form>
                  <?php elseif ($status === 'published'): ?>
                  <form method="post" class="d-inline">
                    <input type="hidden" name="action" value="set_status" />
                    <input type="hidden" name="id" value="<?= (int) $c['id'] ?>" />
                    <input type="hidden" name="status" value="draft" />
                    <button type="submit" class="btn btn-sm btn-iga-ghost text-warning" title="Unpublish"><i class="fas fa-eye-slash"></i></button>
                  </form>
                  <?php elseif ($status === 'draft'): ?>
                  <form method="post" class="d-inline">
                    <input type="hidden" name="action" value="set_status" />
                    <input type="hidden" name="id" value="<?= (int) $c['id'] ?>" />
                    <input type="hidden" name="status" value="pending" />
                    <button type="submit" class="btn btn-sm btn-iga-ghost text-info" title="Submit for review"><i class="fas fa-paper-plane"></i></button>
                  </form>
                  <?php endif; ?>
                  <form method="post" class="d-inline" onsubmit="return confirm(<?= e(json_encode('Delete or archive "' . $c['title'] . '"?')) ?>);">
                    <input type="hidden" name="action" value="delete" />
                    <input type="hidden" name="id" value="<?= (int) $c['id'] ?>" />
                    <button type="submit" class="btn btn-sm btn-iga-ghost text-danger" title="Delete"><i class="fas fa-trash"></i></button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

  <div class="modal fade" id="courseModal" tabindex="-1" aria-labelledby="courseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form method="post" id="courseForm">
          <input type="hidden" name="action" value="save" />
          <input type="hidden" name="id" id="courseId" value="0" />
          <div class="modal-header">
            <h5 class="modal-title" id="courseModalLabel">New Course</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-8">
                <label class="form-label" for="courseTitle">Title</label>
                <input type="text" class="form-control" id="courseTitle" name="title" required maxlength="200" />
              </div>
              <div class="col-md-4">
                <label class="form-label" for="courseSlug">Slug</label>
                <input type="text" class="form-control" id="courseSlug" name="slug" maxlength="220" placeholder="auto from title" />
              </div>
              <div class="col-md-6">
                <label class="form-label" for="courseCategory">Category</label>
                <select class="form-select" id="courseCategory" name="category_id">
                  <option value="">— None —</option>
                  <?php foreach ($categories as $cat): ?>
                  <option value="<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="courseInstructor">Instructor</label>
                <select class="form-select" id="courseInstructor" name="instructor_id" required>
                  <option value="">Select instructor</option>
                  <?php foreach ($instructors as $ins): ?>
                  <option value="<?= (int) $ins['id'] ?>"><?= e(trim($ins['first_name'] . ' ' . $ins['last_name'])) ?><?= $ins['title'] ? ' — ' . e($ins['title']) : '' ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="courseStatus">Status</label>
                <select class="form-select" id="courseStatus" name="status">
                  <option value="draft">Draft</option>
                  <option value="pending">Pending</option>
                  <option value="published">Published</option>
                  <option value="archived">Archived</option>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="courseFormat">Format</label>
                <select class="form-select" id="courseFormat" name="format">
                  <option value="hybrid">Hybrid</option>
                  <option value="video">Video</option>
                  <option value="units">Units</option>
                  <option value="live">Live</option>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="courseDifficulty">Difficulty</label>
                <select class="form-select" id="courseDifficulty" name="difficulty">
                  <option value="beginner">Beginner</option>
                  <option value="intermediate">Intermediate</option>
                  <option value="advanced">Advanced</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="coursePrice">Price (RWF)</label>
                <input type="number" class="form-control" id="coursePrice" name="price" min="0" step="0.01" value="0" />
              </div>
              <div class="col-md-6">
                <label class="form-label" for="courseDuration">Duration (hours)</label>
                <input type="number" class="form-control" id="courseDuration" name="duration_hours" min="0" step="0.1" value="0" />
              </div>
              <div class="col-12">
                <label class="form-label" for="courseDescription">Description</label>
                <textarea class="form-control" id="courseDescription" name="description" rows="4"></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-iga">Save Course</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <?php if ($viewCourse): ?>
  <div class="modal fade" id="courseViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><?= e($viewCourse['title']) ?></h5>
          <a href="<?= e(iga_url('pages/admin/courses.php')) ?>" class="btn-close" aria-label="Close"></a>
        </div>
        <div class="modal-body">
          <div class="row g-3 mb-3">
            <div class="col-md-6"><span class="text-muted small">Category</span><div><?= e($viewCourse['category_name'] ?? '—') ?></div></div>
            <div class="col-md-6"><span class="text-muted small">Instructor</span><div><?= e(iga_instructor_display_name($viewCourse)) ?></div></div>
            <div class="col-md-4"><span class="text-muted small">Status</span><div><span class="badge <?= iga_status_badge_class((string) $viewCourse['status']) ?>"><?= e(ucfirst((string) $viewCourse['status'])) ?></span></div></div>
            <div class="col-md-4"><span class="text-muted small">Students</span><div><?= (int) $viewCourse['students_count'] ?></div></div>
            <div class="col-md-4"><span class="text-muted small">Lessons</span><div><?= $viewLessonCount ?></div></div>
            <div class="col-md-4"><span class="text-muted small">Format</span><div><?= e(ucfirst((string) $viewCourse['format'])) ?></div></div>
            <div class="col-md-4"><span class="text-muted small">Difficulty</span><div><?= e(ucfirst((string) $viewCourse['difficulty'])) ?></div></div>
            <div class="col-md-4"><span class="text-muted small">Price</span><div><?= number_format((float) $viewCourse['price'], 0) ?> RWF</div></div>
          </div>
          <?php if (!empty($viewCourse['description'])): ?>
          <p class="mb-3"><?= nl2br(e($viewCourse['description'])) ?></p>
          <?php endif; ?>
          <h6 class="mb-2">Chapters (<?= count($viewChapters) ?>)</h6>
          <?php if ($viewChapters): ?>
          <ol class="mb-0">
            <?php foreach ($viewChapters as $ch): ?>
            <li><?= e($ch['title']) ?></li>
            <?php endforeach; ?>
          </ol>
          <?php else: ?>
          <p class="text-muted small mb-0">No chapters yet.</p>
          <?php endif; ?>
        </div>
        <div class="modal-footer">
          <a href="<?= e(iga_url('pages/admin/courses.php')) ?>" class="btn btn-secondary">Close</a>
          <button
            type="button"
            class="btn btn-iga btn-edit-course"
            data-bs-dismiss="modal"
            data-bs-toggle="modal"
            data-bs-target="#courseModal"
            data-course="<?= e(json_encode([
                'id' => (int) $viewCourse['id'],
                'title' => $viewCourse['title'],
                'slug' => $viewCourse['slug'],
                'description' => $viewCourse['description'] ?? '',
                'category_id' => (int) ($viewCourse['category_id'] ?? 0),
                'instructor_id' => (int) $viewCourse['instructor_id'],
                'status' => $viewCourse['status'],
                'format' => $viewCourse['format'],
                'difficulty' => $viewCourse['difficulty'],
                'price' => $viewCourse['price'],
                'duration_hours' => $viewCourse['duration_hours'],
            ])) ?>"
          >Edit course</button>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

<?php
$GLOBALS['inlineFooterScripts'] = <<<'JS'
<script>
(function () {
  const form = document.getElementById('courseForm');
  const modalEl = document.getElementById('courseModal');
  const titleEl = document.getElementById('courseModalLabel');

  function resetForm() {
    if (!form) return;
    form.reset();
    document.getElementById('courseId').value = '0';
    if (titleEl) titleEl.textContent = 'New Course';
  }

  document.getElementById('btnNewCourse')?.addEventListener('click', resetForm);

  document.querySelectorAll('.btn-edit-course').forEach((btn) => {
    btn.addEventListener('click', () => {
      let data = {};
      try { data = JSON.parse(btn.getAttribute('data-course') || '{}'); } catch (e) {}
      document.getElementById('courseId').value = data.id || 0;
      document.getElementById('courseTitle').value = data.title || '';
      document.getElementById('courseSlug').value = data.slug || '';
      document.getElementById('courseDescription').value = data.description || '';
      document.getElementById('courseCategory').value = data.category_id || '';
      document.getElementById('courseInstructor').value = data.instructor_id || '';
      document.getElementById('courseStatus').value = data.status || 'draft';
      document.getElementById('courseFormat').value = data.format || 'hybrid';
      document.getElementById('courseDifficulty').value = data.difficulty || 'beginner';
      document.getElementById('coursePrice').value = data.price || 0;
      document.getElementById('courseDuration').value = data.duration_hours || 0;
      if (titleEl) titleEl.textContent = 'Edit Course';
    });
  });

  const viewModal = document.getElementById('courseViewModal');
  if (viewModal && window.bootstrap) {
    bootstrap.Modal.getOrCreateInstance(viewModal).show();
    viewModal.addEventListener('hidden.bs.modal', () => {
      const url = new URL(window.location.href);
      url.searchParams.delete('view');
      window.history.replaceState({}, '', url.pathname + url.search);
    });
  }
})();
</script>
JS;
iga_portal_end($extraJs);
?>
