<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('instructor');
$igaCurrent = 'assignments.php';
$iid = (int) $user['id'];
$pdo = iga_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'create') {
        $title = trim((string) ($_POST['title'] ?? ''));
        $courseId = (int) ($_POST['course_id'] ?? 0);
        $description = trim((string) ($_POST['description'] ?? ''));
        $dueRaw = trim((string) ($_POST['due_at'] ?? ''));
        $maxScore = max(1, (int) ($_POST['max_score'] ?? 100));
        if ($title === '' || !iga_instructor_owns_course($courseId, $iid)) {
            iga_flash('error', 'Title and a valid course are required.');
            iga_redirect_instructor('pages/instructor/assignments.php');
        }
        $dueAt = null;
        if ($dueRaw !== '') {
            $ts = strtotime(str_replace('T', ' ', $dueRaw));
            $dueAt = $ts ? date('Y-m-d H:i:s', $ts) : null;
        }
        $pdo->prepare(
            'INSERT INTO assignments (course_id, title, description, due_at, max_score, status) VALUES (?, ?, ?, ?, ?, ?)'
        )->execute([$courseId, $title, $description !== '' ? $description : null, $dueAt, $maxScore, 'open']);
        iga_flash('success', 'Assignment created.');
        iga_redirect_instructor('pages/instructor/assignments.php');
    }

    if ($action === 'grade') {
        $submissionId = (int) ($_POST['submission_id'] ?? 0);
        $score = (float) ($_POST['score'] ?? 0);
        $feedback = trim((string) ($_POST['feedback'] ?? ''));
        $status = (string) ($_POST['grade_status'] ?? 'graded');
        if (!in_array($status, ['graded', 'returned'], true)) {
            $status = 'graded';
        }
        $row = iga_fetch_one(
            'SELECT s.id FROM assignment_submissions s
             JOIN assignments a ON a.id = s.assignment_id
             JOIN courses c ON c.id = a.course_id
             WHERE s.id = ? AND c.instructor_id = ?',
            [$submissionId, $iid]
        );
        if (!$row) {
            iga_flash('error', 'Submission not found.');
            iga_redirect_instructor('pages/instructor/assignments.php');
        }
        $pdo->prepare(
            'UPDATE assignment_submissions SET score = ?, feedback = ?, status = ? WHERE id = ?'
        )->execute([$score, $feedback !== '' ? $feedback : null, $status, $submissionId]);
        iga_flash('success', $status === 'returned' ? 'Resubmission requested.' : 'Grade saved.');
        iga_redirect_instructor('pages/instructor/assignments.php', ['tab' => 'review']);
    }

    if ($action === 'bulk_grade') {
        $scores = $_POST['scores'] ?? [];
        $updated = 0;
        if (is_array($scores)) {
            foreach ($scores as $sid => $scoreVal) {
                $submissionId = (int) $sid;
                if ($scoreVal === '' || $scoreVal === null) {
                    continue;
                }
                $score = (float) $scoreVal;
                $row = iga_fetch_one(
                    'SELECT s.id FROM assignment_submissions s
                     JOIN assignments a ON a.id = s.assignment_id
                     JOIN courses c ON c.id = a.course_id
                     WHERE s.id = ? AND c.instructor_id = ?',
                    [$submissionId, $iid]
                );
                if ($row) {
                    $pdo->prepare(
                        'UPDATE assignment_submissions SET score = ?, status = ? WHERE id = ?'
                    )->execute([$score, 'graded', $submissionId]);
                    $updated++;
                }
            }
        }
        iga_flash('success', $updated > 0 ? "Saved {$updated} grade(s)." : 'No grades to save.');
        iga_redirect_instructor('pages/instructor/assignments.php');
    }

    iga_flash('error', 'Unknown action.');
    iga_redirect_instructor('pages/instructor/assignments.php');
}

$activeAssignments = iga_count(
    'SELECT COUNT(*) FROM assignments a JOIN courses c ON c.id = a.course_id WHERE c.instructor_id = ? AND a.status = ?',
    [$iid, 'open']
);
$pendingReviews = iga_count(
    'SELECT COUNT(*) FROM assignment_submissions s
     JOIN assignments a ON a.id = s.assignment_id
     JOIN courses c ON c.id = a.course_id
     WHERE c.instructor_id = ? AND s.status = ?',
    [$iid, 'submitted']
);
$gradedThisWeek = iga_count(
    'SELECT COUNT(*) FROM assignment_submissions s
     JOIN assignments a ON a.id = s.assignment_id
     JOIN courses c ON c.id = a.course_id
     WHERE c.instructor_id = ? AND s.status = ? AND s.submitted_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)',
    [$iid, 'graded']
);
$enrolledTotal = iga_count(
    'SELECT COUNT(*) FROM enrollments e JOIN courses c ON c.id = e.course_id WHERE c.instructor_id = ?',
    [$iid]
);
$submissionTotal = iga_count(
    'SELECT COUNT(*) FROM assignment_submissions s
     JOIN assignments a ON a.id = s.assignment_id
     JOIN courses c ON c.id = a.course_id
     WHERE c.instructor_id = ?',
    [$iid]
);
$avgSubmissionRate = $enrolledTotal > 0 ? (int) round(($submissionTotal / max(1, $activeAssignments * max(1, $enrolledTotal))) * 100) : 0;
if ($avgSubmissionRate > 100) {
    $avgSubmissionRate = min(100, (int) round($submissionTotal / max(1, $enrolledTotal) * 100));
}

$assignments = iga_fetch_all(
    'SELECT a.*, c.title AS course_title, c.students_count,
            COUNT(s.id) AS submission_count,
            AVG(s.score) AS avg_score
     FROM assignments a
     JOIN courses c ON c.id = a.course_id
     LEFT JOIN assignment_submissions s ON s.assignment_id = a.id
     WHERE c.instructor_id = ?
     GROUP BY a.id
     ORDER BY a.due_at IS NULL, a.due_at ASC',
    [$iid]
);

$queue = iga_fetch_all(
    'SELECT s.*, a.title AS assignment_title, c.title AS course_title,
            u.first_name, u.last_name
     FROM assignment_submissions s
     JOIN assignments a ON a.id = s.assignment_id
     JOIN courses c ON c.id = a.course_id
     JOIN users u ON u.id = s.user_id
     WHERE c.instructor_id = ? AND s.status = ?
     ORDER BY s.submitted_at DESC
     LIMIT 10',
    [$iid, 'submitted']
);

$firstQueue = $queue[0] ?? null;
$instructorCourses = iga_fetch_all(
    'SELECT id, title FROM courses WHERE instructor_id = ? ORDER BY title',
    [$iid]
);

$flashSuccess = iga_flash('success');
$flashError = iga_flash('error');
$activeTab = (string) ($_GET['tab'] ?? '');

$topbarTitle = 'Assignments';
$pageTitle = 'Assignments | IGA Instructor';
$pageDescription = 'Create, review, and grade IGA assignments with rubrics and AI assistance.';
$extraCss = ['https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css'];
$extraJs = [
    'https://code.jquery.com/jquery-3.7.1.min.js',
    'https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js',
    'https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js',
];
iga_portal_begin('instructor', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
<style>
  .rubric-row { display:grid; grid-template-columns:2fr 1fr 1fr 1fr; gap:.5rem; padding:.5rem 0; border-bottom:1px solid var(--iga-border); font-size:.9rem; }
  .rubric-row.header { font-weight:700; color:var(--iga-text-muted); font-size:.75rem; text-transform:uppercase; }
  .grade-panel { border-left:3px solid var(--iga-primary); padding-left:1rem; }
</style>

      <div class="d-flex flex-wrap justify-content-end gap-2 mb-4">
        <button class="btn btn-iga btn-sm" data-bs-toggle="modal" data-bs-target="#createAssignmentModal"><i class="fas fa-plus me-1"></i> Create Assignment</button>
      </div>
      <?php if ($flashSuccess): ?><div class="alert alert-success border-0"><?= e($flashSuccess) ?></div><?php endif; ?>
      <?php if ($flashError): ?><div class="alert alert-danger border-0"><?= e($flashError) ?></div><?php endif; ?>

      <div class="row g-3 mb-4">
        <div class="col-md-3">
          <div class="stat-card iga-card-static">
            <div class="stat-value"><?= $activeAssignments ?></div>
            <div class="stat-label">Active Assignments</div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="stat-card iga-card-static">
            <div class="stat-value"><?= $pendingReviews ?></div>
            <div class="stat-label">Pending Reviews</div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="stat-card iga-card-static">
            <div class="stat-value"><?= $gradedThisWeek ?></div>
            <div class="stat-label">Graded This Week</div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="stat-card iga-card-static">
            <div class="stat-value"><?= $avgSubmissionRate ?>%</div>
            <div class="stat-label">Avg. Submission Rate</div>
          </div>
        </div>
      </div>

      <ul class="nav nav-tabs player-tabs mb-4" role="tablist">
        <li class="nav-item" role="presentation"><button class="nav-link<?= $activeTab !== 'review' ? ' active' : '' ?>" data-bs-toggle="tab" data-bs-target="#tabAll" type="button" role="tab">All Assignments</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link<?= $activeTab === 'review' ? ' active' : '' ?>" data-bs-toggle="tab" data-bs-target="#tabReview" type="button" role="tab">Review Queue <?php if ($pendingReviews > 0): ?><span class="badge bg-warning text-dark ms-1"><?= $pendingReviews ?></span><?php endif; ?></button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabRubrics" type="button" role="tab">Rubrics</button></li>
      </ul>

      <div class="tab-content">
        <div class="tab-pane fade<?= $activeTab !== 'review' ? ' show active' : '' ?>" id="tabAll" role="tabpanel">
          <div class="iga-card iga-card-static">
            <div class="table-responsive">
              <table class="table table-iga datatable align-middle w-100">
                <thead>
                  <tr>
                    <th>Assignment</th>
                    <th>Course</th>
                    <th>Due Date</th>
                    <th>Submissions</th>
                    <th>Avg. Score</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($assignments as $a):
                    $subs = (int) $a['submission_count'];
                    $students = (int) $a['students_count'];
                    $avg = $a['avg_score'] !== null ? round((float) $a['avg_score']) . '%' : '—';
                    $status = (string) $a['status'];
                    $due = $a['due_at'] ? date('M j, Y', strtotime((string) $a['due_at'])) : '—';
                    $isOverdue = $a['due_at'] && strtotime((string) $a['due_at']) < time() && $status === 'open';
                    $statusBadge = $isOverdue ? 'bg-danger' : match ($status) {
                        'open' => $subs > 0 && $subs < $students ? 'bg-warning text-dark' : 'bg-success',
                        'closed' => 'bg-primary',
                        default => 'bg-secondary',
                    };
                    $statusLabel = $isOverdue ? 'Overdue' : ucfirst($status === 'open' && $subs > 0 ? ($subs >= $students ? 'Complete' : 'Active') : $status);
                    if (!$isOverdue && $status === 'open' && $subs > 0 && $subs < $students) {
                        $statusLabel = 'Grading';
                    }
                  ?>
                  <tr>
                    <td class="fw-semibold"><?= e($a['title']) ?></td>
                    <td><?= e($a['course_title']) ?></td>
                    <td><?= e($due) ?></td>
                    <td><?= $subs ?> / <?= $students ?></td>
                    <td><?= e($avg) ?></td>
                    <td><span class="badge <?= $statusBadge ?>"><?= e($statusLabel) ?></span></td>
                    <td><button class="btn btn-iga-outline btn-sm" data-bs-toggle="modal" data-bs-target="#gradeModal">Review</button></td>
                  </tr>
                  <?php endforeach; ?>
                  <?php if (!$assignments): ?>
                  <tr><td colspan="7"><?php iga_empty_state('No assignments yet.'); ?></td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="tab-pane fade<?= $activeTab === 'review' ? ' show active' : '' ?>" id="tabReview" role="tabpanel">
          <div class="row g-4">
            <div class="col-lg-4">
              <div class="iga-card iga-card-static">
                <h3 class="h6 fw-bold mb-3">Submission Queue</h3>
                <div class="list-group list-group-flush">
                  <?php foreach ($queue as $i => $q): ?>
                  <a href="#" class="list-group-item list-group-item-action border-0 px-0<?= $i === 0 ? ' active' : '' ?>">
                    <div class="fw-semibold"><?= e(trim($q['first_name'] . ' ' . $q['last_name'])) ?> — <?= e($q['assignment_title']) ?></div>
                    <small class="text-muted">Submitted <?= e(date('M j, g:i A', strtotime((string) $q['submitted_at']))) ?></small>
                  </a>
                  <?php endforeach; ?>
                  <?php if (!$queue): ?>
                  <div class="text-muted small py-2">No submissions awaiting review.</div>
                  <?php endif; ?>
                </div>
              </div>
            </div>
            <div class="col-lg-8">
              <div class="iga-card iga-card-static">
                <?php if ($firstQueue): ?>
                <form method="post">
                  <input type="hidden" name="action" value="grade" />
                  <input type="hidden" name="submission_id" value="<?= (int) $firstQueue['id'] ?>" />
                  <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                      <h3 class="h6 fw-bold mb-1"><?= e(trim($firstQueue['first_name'] . ' ' . $firstQueue['last_name'])) ?> — <?= e($firstQueue['assignment_title']) ?></h3>
                      <small class="text-muted"><?= e(mb_strimwidth(strip_tags((string) ($firstQueue['content'] ?? '')), 0, 80, '…')) ?><?php if ($firstQueue['file_path']): ?> · <?= e(basename((string) $firstQueue['file_path'])) ?><?php endif; ?></small>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                      <button type="button" class="btn btn-iga-outline btn-sm" data-ai-tool="grading" data-ai-topic="<?= e($firstQueue['assignment_title']) ?>"><i class="fas fa-robot me-1"></i> AI Grade</button>
                      <button type="button" class="btn btn-iga-outline btn-sm" data-ai-tool="feedback" data-ai-topic="<?= e($firstQueue['assignment_title']) ?>" data-ai-preset='{"student":"<?= e(trim($firstQueue['first_name'] . ' ' . $firstQueue['last_name'])) ?>"}' data-ai-target="#gradeFeedback"><i class="fas fa-comment-dots me-1"></i> AI Feedback</button>
                      <button type="button" class="btn btn-iga-outline btn-sm" data-ai-tool="plagiarism" data-ai-topic="<?= e($firstQueue['assignment_title']) ?>"><i class="fas fa-shield-halved me-1"></i> Plagiarism</button>
                      <button type="button" class="btn btn-iga-outline btn-sm" data-ai-tool="ai-content-estimate" data-ai-topic="<?= e($firstQueue['assignment_title']) ?>"><i class="fas fa-wand-magic-sparkles me-1"></i> AI check</button>
                    </div>
                  </div>
                  <div class="grade-panel mb-4">
                    <label class="form-label fw-semibold" for="gradeScore">Score (out of 100)</label>
                    <input type="range" class="form-range" id="gradeScore" name="score" min="0" max="100" value="<?= (int) ($firstQueue['score'] ?? 0) ?>" />
                    <div class="d-flex justify-content-between small text-muted"><span>0</span><span id="scoreDisplay" class="fw-bold text-success"><?= (int) ($firstQueue['score'] ?? 0) ?></span><span>100</span></div>
                  </div>
                  <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                      <label class="form-label fw-semibold mb-0" for="gradeFeedback">Instructor Feedback</label>
                      <button type="button" class="btn btn-iga-ghost btn-sm" data-ai-tool="feedback" data-ai-topic="<?= e($firstQueue['assignment_title']) ?>" data-ai-target="#gradeFeedback">
                        <i class="fas fa-wand-magic-sparkles me-1"></i>AI write feedback
                      </button>
                    </div>
                    <textarea class="form-control mt-1" id="gradeFeedback" name="feedback" rows="4"><?= e((string) ($firstQueue['feedback'] ?? '')) ?></textarea>
                  </div>
                  <div id="aiOutput" class="ai-panel mb-3 d-none"></div>
                  <div class="d-flex gap-2">
                    <button type="submit" name="grade_status" value="graded" class="btn btn-iga">Submit Grade</button>
                    <button type="submit" name="grade_status" value="returned" class="btn btn-iga-outline">Request Resubmission</button>
                  </div>
                </form>
                <?php else: ?>
                <?php iga_empty_state('No submissions in the review queue.'); ?>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>

        <div class="tab-pane fade" id="tabRubrics" role="tabpanel">
          <div class="iga-card iga-card-static">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h3 class="h6 fw-bold mb-0">Grading Rubric<?php if ($assignments): ?> — <?= e($assignments[0]['title']) ?><?php endif; ?></h3>
              <button class="btn btn-iga-outline btn-sm" data-ai-tool="rubric"<?php if ($assignments): ?> data-ai-topic="<?= e($assignments[0]['title']) ?>"<?php endif; ?>>AI Generate Rubric</button>
            </div>
            <div class="rubric-row header">
              <span>Criterion</span><span>Excellent (4)</span><span>Good (3)</span><span>Needs Work (1-2)</span>
            </div>
            <div class="rubric-row">
              <span class="fw-semibold">Completeness</span>
              <span>All requirements met</span>
              <span>Most requirements met</span>
              <span>Missing key parts</span>
            </div>
            <div class="rubric-row">
              <span class="fw-semibold">Code Quality</span>
              <span>Clean, documented, modular</span>
              <span>Readable with minor issues</span>
              <span>Hard to follow</span>
            </div>
            <div class="rubric-row">
              <span class="fw-semibold">Report Writing</span>
              <span>Clear methodology &amp; results</span>
              <span>Most sections complete</span>
              <span>Missing key sections</span>
            </div>
            <div class="rubric-row">
              <span class="fw-semibold">Innovation</span>
              <span>Novel approach or feature</span>
              <span>Standard implementation</span>
              <span>Copied template</span>
            </div>
          </div>
        </div>
      </div>

  <div class="modal fade" id="createAssignmentModal" tabindex="-1" aria-labelledby="createAssignLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form method="post">
          <input type="hidden" name="action" value="create" />
          <div class="modal-header">
            <h2 class="modal-title h5" id="createAssignLabel">Create Assignment</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-8">
                <label class="form-label" for="assignTitle">Title</label>
                <input type="text" class="form-control" id="assignTitle" name="title" required />
              </div>
              <div class="col-md-4">
                <label class="form-label" for="assignCourse">Course</label>
                <select class="form-select" id="assignCourse" name="course_id" required>
                  <?php foreach ($instructorCourses as $c): ?>
                  <option value="<?= (int) $c['id'] ?>"><?= e($c['title']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label" for="assignDesc">Instructions</label>
                <textarea class="form-control" id="assignDesc" name="description" rows="4" required></textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="assignDue">Due Date</label>
                <input type="datetime-local" class="form-control" id="assignDue" name="due_at" />
              </div>
              <div class="col-md-6">
                <label class="form-label" for="assignPoints">Max Points</label>
                <input type="number" class="form-control" id="assignPoints" name="max_score" value="100" min="1" />
              </div>
              <div class="col-12">
                <button type="button" class="btn btn-iga-outline btn-sm" data-ai-tool="assignment-generator" data-ai-topic-from="#assignTitle" data-ai-target="#assignDesc"><i class="fas fa-robot me-1"></i> AI Generate Instructions</button>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-iga">Create</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="gradeModal" tabindex="-1" aria-labelledby="gradeLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
      <div class="modal-content">
        <form method="post">
          <input type="hidden" name="action" value="bulk_grade" />
          <div class="modal-header">
            <h2 class="modal-title h5" id="gradeLabel">Grade Submissions</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="table-responsive">
              <table class="table table-iga table-sm">
                <thead><tr><th>Student</th><th>Submitted</th><th>File</th><th>AI Score</th><th>Your Grade</th><th>Actions</th></tr></thead>
                <tbody>
                  <?php
                  $allSubs = iga_fetch_all(
                      'SELECT s.*, u.first_name, u.last_name
                       FROM assignment_submissions s
                       JOIN assignments a ON a.id = s.assignment_id
                       JOIN courses c ON c.id = a.course_id
                       JOIN users u ON u.id = s.user_id
                       WHERE c.instructor_id = ?
                       ORDER BY s.submitted_at DESC LIMIT 20',
                      [$iid]
                  );
                  foreach ($allSubs as $s):
                    $aiScore = $s['ai_estimate_pct'] !== null ? (int) round((float) $s['ai_estimate_pct']) : null;
                  ?>
                  <tr>
                    <td><?= e(trim($s['first_name'] . ' ' . $s['last_name'])) ?></td>
                    <td><?= e(date('M j, g:i A', strtotime((string) $s['submitted_at']))) ?></td>
                    <td><?= e($s['file_path'] ? basename((string) $s['file_path']) : 'Text') ?></td>
                    <td><?php if ($aiScore !== null): ?><span class="badge bg-<?= $aiScore >= 80 ? 'success' : 'warning text-dark' ?>"><?= $aiScore ?></span><?php else: ?>—<?php endif; ?></td>
                    <td><input type="number" class="form-control form-control-sm" name="scores[<?= (int) $s['id'] ?>]" style="width:70px" value="<?= $s['score'] !== null ? (int) round((float) $s['score']) : '' ?>" placeholder="—" min="0" max="100" /></td>
                    <td><button type="button" class="btn btn-sm btn-iga-outline" data-ai-tool="feedback" data-ai-preset='{"student":"<?= e(trim($s['first_name'] . ' ' . $s['last_name'])) ?>"}'>AI Feedback</button></td>
                  </tr>
                  <?php endforeach; ?>
                  <?php if (!$allSubs): ?>
                  <tr><td colspan="6" class="text-muted">No submissions yet.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-iga-outline btn-sm" data-ai-tool="grading">AI Grade All</button>
            <button type="submit" class="btn btn-iga">Save Grades</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    document.getElementById("gradeScore")?.addEventListener("input", (e) => {
      document.getElementById("scoreDisplay").textContent = e.target.value;
    });
  </script>
<?php iga_portal_end($extraJs); ?>
