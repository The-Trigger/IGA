<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('instructor');
$igaCurrent = 'assignments.php';
$iid = (int) $user['id'];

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
        <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabAll" type="button" role="tab">All Assignments</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabReview" type="button" role="tab">Review Queue <?php if ($pendingReviews > 0): ?><span class="badge bg-warning text-dark ms-1"><?= $pendingReviews ?></span><?php endif; ?></button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabRubrics" type="button" role="tab">Rubrics</button></li>
      </ul>

      <div class="tab-content">
        <div class="tab-pane fade show active" id="tabAll" role="tabpanel">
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

        <div class="tab-pane fade" id="tabReview" role="tabpanel">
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
                <div class="d-flex justify-content-between align-items-start mb-3">
                  <div>
                    <h3 class="h6 fw-bold mb-1"><?= e(trim($firstQueue['first_name'] . ' ' . $firstQueue['last_name'])) ?> — <?= e($firstQueue['assignment_title']) ?></h3>
                    <small class="text-muted"><?= e(mb_strimwidth(strip_tags((string) ($firstQueue['content'] ?? '')), 0, 80, '…')) ?><?php if ($firstQueue['file_path']): ?> · <?= e(basename((string) $firstQueue['file_path'])) ?><?php endif; ?></small>
                  </div>
                  <div class="d-flex gap-2">
                    <button class="btn btn-iga-outline btn-sm" data-ai-generate="AI Grading"><i class="fas fa-robot me-1"></i> AI Grade</button>
                    <button class="btn btn-iga-outline btn-sm" data-ai-generate="Feedback"><i class="fas fa-comment-dots me-1"></i> AI Feedback</button>
                  </div>
                </div>
                <div class="grade-panel mb-4">
                  <label class="form-label fw-semibold" for="gradeScore">Score (out of 100)</label>
                  <input type="range" class="form-range" id="gradeScore" min="0" max="100" value="<?= (int) ($firstQueue['score'] ?? 88) ?>" />
                  <div class="d-flex justify-content-between small text-muted"><span>0</span><span id="scoreDisplay" class="fw-bold text-success"><?= (int) ($firstQueue['score'] ?? 88) ?></span><span>100</span></div>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-semibold" for="gradeFeedback">Instructor Feedback</label>
                  <textarea class="form-control" id="gradeFeedback" rows="4"><?= e((string) ($firstQueue['feedback'] ?? 'Review the submission and provide constructive feedback.')) ?></textarea>
                </div>
                <?php else: ?>
                <?php iga_empty_state('No submissions in the review queue.'); ?>
                <?php endif; ?>
                <div id="aiOutput" class="ai-panel mb-3 d-none"></div>
                <div class="d-flex gap-2">
                  <button class="btn btn-iga">Submit Grade</button>
                  <button class="btn btn-iga-outline">Request Resubmission</button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="tab-pane fade" id="tabRubrics" role="tabpanel">
          <div class="iga-card iga-card-static">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h3 class="h6 fw-bold mb-0">Grading Rubric<?php if ($assignments): ?> — <?= e($assignments[0]['title']) ?><?php endif; ?></h3>
              <button class="btn btn-iga-outline btn-sm" data-ai-generate="Rubric">AI Generate Rubric</button>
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
        <div class="modal-header">
          <h2 class="modal-title h5" id="createAssignLabel">Create Assignment</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form>
            <div class="row g-3">
              <div class="col-md-8">
                <label class="form-label" for="assignTitle">Title</label>
                <input type="text" class="form-control" id="assignTitle" required />
              </div>
              <div class="col-md-4">
                <label class="form-label" for="assignCourse">Course</label>
                <select class="form-select" id="assignCourse" required>
                  <?php foreach ($instructorCourses as $c): ?>
                  <option value="<?= (int) $c['id'] ?>"><?= e($c['title']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label" for="assignDesc">Instructions</label>
                <textarea class="form-control" id="assignDesc" rows="4" required></textarea>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="assignDue">Due Date</label>
                <input type="datetime-local" class="form-control" id="assignDue" required />
              </div>
              <div class="col-md-4">
                <label class="form-label" for="assignPoints">Max Points</label>
                <input type="number" class="form-control" id="assignPoints" value="100" min="1" />
              </div>
              <div class="col-md-4">
                <label class="form-label" for="assignType">Submission Type</label>
                <select class="form-select" id="assignType">
                  <option>File Upload</option>
                  <option>Text Entry</option>
                  <option>URL Link</option>
                  <option>Code Repository</option>
                </select>
              </div>
              <div class="col-12">
                <button type="button" class="btn btn-iga-outline btn-sm" data-ai-generate="Assignment Instructions"><i class="fas fa-robot me-1"></i> AI Generate Instructions</button>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-iga" id="createAssignBtn">Create</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="gradeModal" tabindex="-1" aria-labelledby="gradeLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
      <div class="modal-content">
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
                  <td><input type="number" class="form-control form-control-sm" style="width:70px" value="<?= $s['score'] !== null ? (int) round((float) $s['score']) : '' ?>" placeholder="—" min="0" max="100" /></td>
                  <td><button class="btn btn-sm btn-iga-outline" data-ai-generate="Feedback">AI Feedback</button></td>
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
          <button type="button" class="btn btn-iga-outline btn-sm" data-ai-generate="Bulk Grading">AI Grade All</button>
          <button type="button" class="btn btn-iga" data-bs-dismiss="modal">Save Grades</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.getElementById("gradeScore")?.addEventListener("input", (e) => {
      document.getElementById("scoreDisplay").textContent = e.target.value;
    });
    document.getElementById("createAssignBtn")?.addEventListener("click", () => {
      bootstrap.Modal.getInstance(document.getElementById("createAssignmentModal"))?.hide();
      IGA.toast("Assignment created!", "success");
    });
    document.querySelectorAll("[data-ai-generate]").forEach((btn) => {
      btn.addEventListener("click", () => document.getElementById("aiOutput")?.classList.remove("d-none"));
    });
    document.addEventListener("DOMContentLoaded", () => {
      if (window.jQuery && $.fn.DataTable) $(".datatable").DataTable({ pageLength: 10 });
    });
  </script>
<?php iga_portal_end($extraJs); ?>
