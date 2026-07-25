<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('instructor');
$igaCurrent = 'approvals.php';
$iid = (int) $user['id'];
$pdo = iga_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'submit_review') {
        $courseId = (int) ($_POST['course_id'] ?? 0);
        if (!iga_instructor_owns_course($courseId, $iid)) {
            iga_flash('error', 'Course not found.');
            iga_redirect_instructor('pages/instructor/approvals.php');
        }
        $pdo->prepare(
            "UPDATE courses SET status = 'pending' WHERE id = ? AND instructor_id = ? AND status = 'draft'"
        )->execute([$courseId, $iid]);
        iga_flash('success', 'Course submitted for review.');
        iga_redirect_instructor('pages/instructor/approvals.php');
    }
    iga_flash('error', 'Unknown action.');
    iga_redirect_instructor('pages/instructor/approvals.php');
}

$draftCount = iga_count('SELECT COUNT(*) FROM courses WHERE instructor_id = ? AND status = ?', [$iid, 'draft']);
$pendingCourses = iga_fetch_all(
    'SELECT c.*, u.first_name, u.last_name,
            (SELECT COUNT(*) FROM lessons l WHERE l.course_id = c.id) AS lesson_count
     FROM courses c
     JOIN users u ON u.id = c.instructor_id
     WHERE c.instructor_id = ? AND c.status = ?
     ORDER BY c.updated_at DESC',
    [$iid, 'pending']
);
$pendingCount = count($pendingCourses);

$draftCourses = iga_fetch_all(
    'SELECT c.*,
            (SELECT COUNT(*) FROM lessons l WHERE l.course_id = c.id) AS lesson_count
     FROM courses c
     WHERE c.instructor_id = ? AND c.status = ?
     ORDER BY c.updated_at DESC',
    [$iid, 'draft']
);

$publishedCourses = iga_fetch_all(
    'SELECT c.* FROM courses c
     WHERE c.instructor_id = ? AND c.status = ?
     ORDER BY c.updated_at DESC
     LIMIT 5',
    [$iid, 'published']
);

$flashSuccess = iga_flash('success');
$flashError = iga_flash('error');

$topbarTitle = 'Approvals';
$pageTitle = 'Course Approvals | IGA Instructor';
$pageDescription = 'Track draft, pending review, and scheduled publish states.';
iga_portal_begin('instructor', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="mb-4">
        <h1 class="h4 mb-1">Course Approval Workflow</h1>
        <p class="text-muted mb-0">Track draft, pending review, and scheduled publish states.</p>
      </div>
      <?php if ($flashSuccess): ?><div class="alert alert-success border-0"><?= e($flashSuccess) ?></div><?php endif; ?>
      <?php if ($flashError): ?><div class="alert alert-danger border-0"><?= e($flashError) ?></div><?php endif; ?>

      <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="stat-card iga-card-static"><div class="stat-value"><?= $draftCount ?></div><div class="stat-label">Draft</div></div></div>
        <div class="col-md-4"><div class="stat-card iga-card-static"><div class="stat-value text-warning"><?= $pendingCount ?></div><div class="stat-label">Pending review</div></div></div>
        <div class="col-md-4"><div class="stat-card iga-card-static"><div class="stat-value text-success"><?= count($publishedCourses) ?></div><div class="stat-label">Published</div></div></div>
      </div>

      <ul class="nav nav-pills mb-4" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tabDraft">Draft</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabPending">Pending</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabScheduled">Published</button></li>
      </ul>

      <div class="tab-content">
        <div class="tab-pane fade show active" id="tabDraft">
          <?php foreach ($draftCourses as $c):
              $updated = $c['updated_at'] ?? $c['created_at'];
          ?>
          <div class="iga-card iga-card-static mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
              <div>
                <span class="badge bg-secondary mb-2">Draft</span>
                <h5 class="mb-1"><?= e($c['title']) ?></h5>
                <p class="small text-muted mb-0">Last edited <?= e(date('M j', strtotime((string) $updated))) ?> · <?= (int) $c['lesson_count'] ?> lessons</p>
              </div>
              <div class="d-flex gap-2">
                <a href="<?= e(iga_url('pages/instructor/course-edit.php?id=' . (int) $c['id'])) ?>" class="btn btn-sm btn-iga-outline">Edit</a>
                <form method="post" class="d-inline" onsubmit="return confirm('Submit this course for admin review?');">
                  <input type="hidden" name="action" value="submit_review" />
                  <input type="hidden" name="course_id" value="<?= (int) $c['id'] ?>" />
                  <button type="submit" class="btn btn-sm btn-iga">Submit for review</button>
                </form>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
          <?php if (!$draftCourses): ?>
          <div class="iga-card iga-card-static"><?php iga_empty_state('No draft courses.'); ?></div>
          <?php endif; ?>
        </div>
        <div class="tab-pane fade" id="tabPending">
          <?php foreach ($pendingCourses as $c):
              $instructorName = iga_instructor_display_name(['first_name' => $c['first_name'], 'last_name' => $c['last_name']]);
              $isMine = (int) $c['instructor_id'] === $iid;
              $updated = $c['updated_at'] ?? $c['created_at'];
          ?>
          <div class="iga-card iga-card-static mb-3 border-start border-4 border-warning">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
              <div>
                <span class="badge bg-warning text-dark mb-2">Pending review</span>
                <h5 class="mb-1"><?= e($c['title']) ?></h5>
                <p class="small text-muted mb-0">By <?= e($instructorName) ?> · Submitted <?= e(date('M j', strtotime((string) $updated))) ?> · Awaiting admin approval</p>
              </div>
              <?php if ($isMine): ?>
              <a href="<?= e(iga_url('pages/instructor/course-edit.php?id=' . (int) $c['id'])) ?>" class="btn btn-sm btn-iga">Address feedback</a>
              <?php else: ?>
              <button class="btn btn-sm btn-iga-outline" disabled>Awaiting admin</button>
              <?php endif; ?>
            </div>
          </div>
          <?php endforeach; ?>
          <?php if (!$pendingCourses): ?>
          <div class="iga-card iga-card-static"><?php iga_empty_state('No pending courses.'); ?></div>
          <?php endif; ?>
        </div>
        <div class="tab-pane fade" id="tabScheduled">
          <?php foreach ($publishedCourses as $c): ?>
          <div class="iga-card iga-card-static mb-3 border-start border-4 border-success">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
              <div>
                <span class="badge bg-success mb-2">Published</span>
                <h5 class="mb-1"><?= e($c['title']) ?></h5>
                <p class="small text-muted mb-0">Live on catalog · <?= (int) $c['students_count'] ?> students</p>
              </div>
              <a href="<?= e(iga_url('pages/instructor/course-edit.php?id=' . (int) $c['id'])) ?>" class="btn btn-sm btn-iga-outline">Edit</a>
            </div>
          </div>
          <?php endforeach; ?>
          <?php if (!$publishedCourses): ?>
          <div class="iga-card iga-card-static"><?php iga_empty_state('No published courses yet.'); ?></div>
          <?php endif; ?>
        </div>
      </div>
<?php iga_portal_end(); ?>
