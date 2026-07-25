<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('instructor');
$igaCurrent = 'courses.php';
$iid = (int) $user['id'];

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
          <table class="table table-iga datatable align-middle w-100" id="coursesTable">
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
                    <button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#overviewModal" title="Overview"><i class="fas fa-list"></i></button>
                    <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteCourseModal" title="Delete"><i class="fas fa-trash"></i></button>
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
        <div class="modal-header">
          <h2 class="modal-title h5" id="createCourseLabel">Create New Course</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="createCourseForm">
            <div class="row g-3">
              <div class="col-md-8">
                <label class="form-label" for="newCourseTitle">Course Title</label>
                <input type="text" class="form-control" id="newCourseTitle" required placeholder="e.g. Introduction to Python" />
              </div>
              <div class="col-md-4">
                <label class="form-label" for="newCourseCategory">Category</label>
                <select class="form-select" id="newCourseCategory" required>
                  <option value="">Select…</option>
                  <?php foreach ($categories as $cat): ?>
                  <option value="<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label" for="newCourseDesc">Short Description</label>
                <textarea class="form-control" id="newCourseDesc" rows="3" required></textarea>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="newCoursePrice">Price ($)</label>
                <input type="number" class="form-control" id="newCoursePrice" min="0" value="49" />
              </div>
              <div class="col-md-4">
                <label class="form-label" for="newCourseLevel">Level</label>
                <select class="form-select" id="newCourseLevel">
                  <option>Beginner</option>
                  <option>Intermediate</option>
                  <option>Advanced</option>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="newCourseLang">Language</label>
                <select class="form-select" id="newCourseLang">
                  <option>English</option>
                  <option>French</option>
                  <option>Swahili</option>
                </select>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <a href="<?= e(iga_url('pages/instructor/course-edit.php')) ?>" class="btn btn-iga">Create &amp; Edit Content</a>
        </div>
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
          <a href="<?= e(iga_url('pages/instructor/course-edit.php')) ?>" class="btn btn-iga">Edit Course Content</a>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="deleteCourseModal" tabindex="-1" aria-labelledby="deleteLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title h5 text-danger" id="deleteLabel">Delete Course</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p>Are you sure you want to delete this course? Enrolled students will lose access. This action cannot be undone.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" id="confirmDeleteCourse">Delete Course</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.getElementById("confirmDeleteCourse")?.addEventListener("click", () => {
      bootstrap.Modal.getInstance(document.getElementById("deleteCourseModal"))?.hide();
      IGA.toast("Course deleted (demo)", "success");
    });
    document.addEventListener("DOMContentLoaded", () => {
      if (!window.jQuery || !$.fn.DataTable) return;
      let statusFilter = "all";
      const table = $("#coursesTable").DataTable({ pageLength: 10, order: [[0, "asc"]] });
      $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        if (settings.nTable.id !== "coursesTable" || statusFilter === "all") return true;
        return table.row(dataIndex).node().dataset.status === statusFilter;
      });
      document.getElementById("statusFilter")?.addEventListener("change", (e) => {
        statusFilter = e.target.value;
        table.draw();
      });
    });
  </script>
<?php iga_portal_end($extraJs); ?>
