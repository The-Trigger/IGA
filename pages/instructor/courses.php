<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('instructor');
$igaCurrent = 'courses.php';
$iid = (int) $user['id'];
$pdo = iga_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'create') {
        $title = trim((string) ($_POST['title'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $categoryId = (int) ($_POST['category_id'] ?? 0) ?: null;
        $price = max(0, (float) ($_POST['price'] ?? 0));
        $difficulty = strtolower(trim((string) ($_POST['difficulty'] ?? 'beginner')));
        if (!in_array($difficulty, ['beginner', 'intermediate', 'advanced'], true)) {
            $difficulty = 'beginner';
        }
        if ($title === '') {
            iga_flash('error', 'Course title is required.');
            iga_redirect_instructor('pages/instructor/courses.php');
        }
        $slug = iga_unique_course_slug(iga_slugify($title));
        $pdo->prepare(
            'INSERT INTO courses (instructor_id, category_id, title, slug, description, format, difficulty, price, status, thumbnail_icon)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        )->execute([
            $iid,
            $categoryId,
            $title,
            $slug,
            $description !== '' ? $description : null,
            'hybrid',
            $difficulty,
            $price,
            'draft',
            'fa-book',
        ]);
        $newId = (int) $pdo->lastInsertId();
        // Seed first chapter so the editor is immediately usable
        $pdo->prepare('INSERT INTO chapters (course_id, title, sort_order) VALUES (?, ?, 1)')
            ->execute([$newId, 'Chapter 1']);
        iga_flash('success', 'Course created.');
        iga_redirect_instructor('pages/instructor/course-edit.php', ['id' => $newId]);
    }

    if ($action === 'delete') {
        $courseId = (int) ($_POST['course_id'] ?? 0);
        if (!iga_instructor_owns_course($courseId, $iid)) {
            iga_flash('error', 'Course not found.');
            iga_redirect_instructor('pages/instructor/courses.php');
        }
        $pdo->prepare('DELETE FROM courses WHERE id = ? AND instructor_id = ?')->execute([$courseId, $iid]);
        iga_flash('success', 'Course deleted.');
        iga_redirect_instructor('pages/instructor/courses.php');
    }

    iga_flash('error', 'Unknown action.');
    iga_redirect_instructor('pages/instructor/courses.php');
}

$courses = iga_fetch_all(
    'SELECT c.*, cat.name AS category_name,
            (SELECT COUNT(*) FROM chapters ch WHERE ch.course_id = c.id) AS chapter_count,
            (SELECT COUNT(*) FROM lessons l WHERE l.course_id = c.id) AS lesson_count
     FROM courses c
     LEFT JOIN categories cat ON cat.id = c.category_id
     WHERE c.instructor_id = ?
     ORDER BY c.updated_at DESC, c.id DESC',
    [$iid]
);

$publishedCount = iga_count('SELECT COUNT(*) FROM courses WHERE instructor_id = ? AND status = ?', [$iid, 'published']);
$draftCount = iga_count('SELECT COUNT(*) FROM courses WHERE instructor_id = ? AND status = ?', [$iid, 'draft']);
$totalLessons = (int) iga_fetch_one(
    'SELECT COUNT(*) AS cnt FROM lessons l JOIN courses c ON c.id = l.course_id WHERE c.instructor_id = ?',
    [$iid]
)['cnt'];

$categories = iga_fetch_all('SELECT id, name FROM categories WHERE status = ? ORDER BY name', ['active']);
$flashSuccess = iga_flash('success');
$flashError = iga_flash('error');

$topbarTitle = 'Course Management';
$pageTitle = 'Course Management | IGA Instructor';
$pageDescription = 'Manage IGA courses — create, edit, and organize chapters and lessons.';
$extraCss = ['https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css'];
$extraJs = [
    'https://code.jquery.com/jquery-3.7.1.min.js',
    'https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js',
    'https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js',
];
iga_portal_begin('instructor', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div></div>
        <button class="btn btn-iga btn-sm" data-bs-toggle="modal" data-bs-target="#createCourseModal"><i class="fas fa-plus me-1"></i> New Course</button>
      </div>
      <?php if ($flashSuccess): ?><div class="alert alert-success border-0"><?= e($flashSuccess) ?></div><?php endif; ?>
      <?php if ($flashError): ?><div class="alert alert-danger border-0"><?= e($flashError) ?></div><?php endif; ?>

      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <div class="stat-card iga-card-static">
            <div class="stat-value"><?= $publishedCount ?></div>
            <div class="stat-label">Published Courses</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-card iga-card-static">
            <div class="stat-value"><?= $draftCount ?></div>
            <div class="stat-label">Draft Courses</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-card iga-card-static">
            <div class="stat-value"><?= $totalLessons ?></div>
            <div class="stat-label">Total Lessons</div>
          </div>
        </div>
      </div>

      <div class="iga-card iga-card-static mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <h2 class="h6 fw-bold mb-0">All Courses</h2>
          <div class="d-flex gap-2">
            <select class="form-select form-select-sm" style="width:auto" aria-label="Filter status" id="statusFilter">
              <option value="all">All statuses</option>
              <option value="published">Published</option>
              <option value="draft">Draft</option>
              <option value="pending">Pending</option>
              <option value="archived">Archived</option>
            </select>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-iga align-middle w-100" id="coursesTable" data-dt-manual="1">
            <thead>
              <tr>
                <th>Course</th>
                <th>Category</th>
                <th>Students</th>
                <th>Chapters</th>
                <th>Lessons</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($courses as $c):
                $status = (string) $c['status'];
                $statusBadge = match ($status) {
                    'published' => 'bg-success',
                    'draft', 'pending' => 'bg-warning text-dark',
                    'archived' => 'bg-secondary',
                    default => 'bg-secondary-subtle text-secondary',
                };
                $updated = $c['updated_at'] ?? $c['created_at'];
              ?>
              <tr data-status="<?= e($status) ?>">
                <td>
                  <div class="fw-semibold"><?= e($c['title']) ?></div>
                  <small class="text-muted">Updated <?= e(date('M j, Y', strtotime((string) $updated))) ?></small>
                </td>
                <td><?= e($c['category_name'] ?? '—') ?></td>
                <td><?= (int) $c['students_count'] ?></td>
                <td><?= (int) $c['chapter_count'] ?></td>
                <td><?= (int) $c['lesson_count'] ?></td>
                <td><span class="badge <?= $statusBadge ?>"><?= e(ucfirst($status)) ?></span></td>
                <td>
                  <div class="btn-group btn-group-sm">
                    <a href="<?= e(iga_url('pages/instructor/course-edit.php?id=' . (int) $c['id'])) ?>" class="btn btn-outline-success" title="Edit"><i class="fas fa-pen"></i></a>
                    <button class="btn btn-outline-success" data-ai-tool="course-improvement" data-ai-topic="<?= e($c['title']) ?>" title="AI improve this course"><i class="fas fa-wand-magic-sparkles"></i></button>
                    <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#overviewModal" title="Overview"><i class="fas fa-list"></i></button>
                    <button class="btn btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#deleteCourseModal" data-course-id="<?= (int) $c['id'] ?>" data-course-title="<?= e($c['title']) ?>" title="Delete"><i class="fas fa-trash"></i></button>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
              <?php if (!$courses): ?>
              <tr><td colspan="7"><?php iga_empty_state('No courses yet. Create your first course.'); ?></td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

  <div class="modal fade" id="createCourseModal" tabindex="-1" aria-labelledby="createCourseLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form method="post" action="">
          <input type="hidden" name="action" value="create" />
          <div class="modal-header">
            <h2 class="modal-title h5" id="createCourseLabel">Create New Course</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-8">
                <label class="form-label" for="newCourseTitle">Course Title</label>
                <input type="text" class="form-control" id="newCourseTitle" name="title" required placeholder="e.g. Introduction to Python" />
              </div>
              <div class="col-md-4">
                <label class="form-label" for="newCourseCategory">Category</label>
                <select class="form-select" id="newCourseCategory" name="category_id" required>
                  <option value="">Select…</option>
                  <?php foreach ($categories as $cat): ?>
                  <option value="<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label" for="newCourseDesc">Short Description</label>
                <textarea class="form-control" id="newCourseDesc" name="description" rows="3" required></textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="newCoursePrice">Price ($)</label>
                <input type="number" class="form-control" id="newCoursePrice" name="price" min="0" step="0.01" value="49" />
              </div>
              <div class="col-md-6">
                <label class="form-label" for="newCourseLevel">Level</label>
                <select class="form-select" id="newCourseLevel" name="difficulty">
                  <option value="beginner">Beginner</option>
                  <option value="intermediate">Intermediate</option>
                  <option value="advanced">Advanced</option>
                </select>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-iga">Create &amp; Edit Content</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="overviewModal" tabindex="-1" aria-labelledby="overviewLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title h5" id="overviewLabel">Chapters &amp; Lessons Overview</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p class="text-muted small mb-3">Select a course from the table and use Edit to manage chapters and lessons.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="deleteCourseModal" tabindex="-1" aria-labelledby="deleteLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="post" action="">
          <input type="hidden" name="action" value="delete" />
          <input type="hidden" name="course_id" id="deleteCourseId" value="" />
          <div class="modal-header">
            <h2 class="modal-title h5 text-danger" id="deleteLabel">Delete Course</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p>Are you sure you want to delete <strong id="deleteCourseTitle">this course</strong>? Enrolled students will lose access. This action cannot be undone.</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-danger">Delete Course</button>
          </div>
        </form>
      </div>
    </div>
  </div>

<?php
ob_start();
?>
<script>
(function () {
  var deleteModal = document.getElementById("deleteCourseModal");
  deleteModal?.addEventListener("show.bs.modal", function (ev) {
    var btn = ev.relatedTarget;
    if (!btn) return;
    document.getElementById("deleteCourseId").value = btn.getAttribute("data-course-id") || "";
    document.getElementById("deleteCourseTitle").textContent = btn.getAttribute("data-course-title") || "this course";
  });

  if (typeof jQuery === "undefined" || !jQuery.fn.DataTable) return;
  var $ = jQuery;
  var $table = $("#coursesTable");
  if (!$table.length || $.fn.DataTable.isDataTable($table)) return;

  var statusFilter = "all";
  var table = $table.DataTable({ pageLength: 10, order: [[0, "asc"]] });
  $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
    if (settings.nTable.id !== "coursesTable" || statusFilter === "all") return true;
    var node = table.row(dataIndex).node();
    return node && node.dataset.status === statusFilter;
  });
  document.getElementById("statusFilter")?.addEventListener("change", function (e) {
    statusFilter = e.target.value;
    table.draw();
  });
})();
</script>
<?php
$inlineFooterScripts = ob_get_clean();
$GLOBALS['inlineFooterScripts'] = $inlineFooterScripts;
iga_portal_end($extraJs);
?>
