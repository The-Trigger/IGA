<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'assignments.php';
$uid = (int) $user['id'];

$assignments = iga_fetch_all(
    'SELECT a.*, c.title AS course_title,
            s.id AS submission_id, s.score, s.plagiarism_pct, s.ai_estimate_pct,
            s.status AS sub_status, s.feedback, s.submitted_at, s.file_path
     FROM assignments a
     JOIN courses c ON c.id = a.course_id
     JOIN enrollments e ON e.course_id = a.course_id AND e.user_id = ?
     LEFT JOIN assignment_submissions s ON s.id = (
         SELECT id FROM assignment_submissions
         WHERE assignment_id = a.id AND user_id = ?
         ORDER BY submitted_at DESC LIMIT 1
     )
     ORDER BY a.due_at IS NULL, a.due_at ASC',
    [$uid, $uid]
);

$subHistory = iga_fetch_all(
    'SELECT s.*, a.title AS assignment_title
     FROM assignment_submissions s
     JOIN assignments a ON a.id = s.assignment_id
     WHERE s.user_id = ?
     ORDER BY s.submitted_at DESC LIMIT 10',
    [$uid]
);

$feedbackItems = array_filter($assignments, fn($a) => !empty($a['feedback']));

$pageTitle = 'Assignments — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Assignments</span>
      </nav>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-aos="fade-up">
        <div><h2 class="h4 mb-1">Assignments</h2><p class="text-muted mb-0">Submit work, track grades, and review AI integrity checks</p></div>
        <button class="btn btn-iga" type="button" data-bs-toggle="modal" data-bs-target="#uploadModal"><i class="fas fa-upload me-1"></i> Upload submission</button>
      </div>
      <div class="alert alert-warning border-0 small mb-4" data-aos="fade-up"><i class="fas fa-robot me-2"></i><strong>AI-content estimate:</strong> Submissions are scanned for AI-generated text patterns. Keep citations clear and add your own analysis.</div>
      <div class="iga-card iga-card-static mb-4" data-aos="fade-up">
        <h6 class="mb-3">Submit assignment</h6>
        <div class="row g-3">
          <div class="col-md-4"><select class="form-select" id="assignmentSelect"><?php foreach ($assignments as $a): ?><option value="<?= (int) $a['id'] ?>"><?= e($a['title']) ?> — <?= e($a['course_title']) ?></option><?php endforeach; ?><?php if (!$assignments): ?><option>No open assignments</option><?php endif; ?></select></div>
          <div class="col-md-5"><input type="file" class="form-control" id="assignmentUpload" accept=".pdf,.doc,.docx,.zip" /></div>
          <div class="col-md-3"><button class="btn btn-iga w-100" id="submitAssignment">Submit</button></div>
        </div>
      </div>
      <div class="iga-card iga-card-static" data-aos="fade-up">
        <h6 class="mb-3">All assignments</h6>
        <div class="table-responsive">
          <table class="table table-iga datatable w-100">
            <thead><tr><th>Assignment</th><th>Course</th><th>Due</th><th>Status</th><th>Grade</th><th>Plagiarism</th><th>AI %</th></tr></thead>
            <tbody>
              <?php foreach ($assignments as $a):
                  $status = $a['sub_status'] ?? ($a['status'] === 'open' ? 'submitted' : (string) $a['status']);
                  $badgeClass = match ($status) {
                      'graded' => 'bg-success',
                      'submitted', 'returned' => 'bg-warning text-dark',
                      'late' => 'bg-danger',
                      default => 'bg-secondary',
                  };
                  $plag = $a['plagiarism_pct'] !== null ? (float) $a['plagiarism_pct'] : null;
                  $plagBar = $plag === null ? 'bg-secondary' : ($plag <= 15 ? 'bg-success' : ($plag <= 30 ? 'bg-warning' : 'bg-danger'));
                  $plagW = $plag !== null ? min(100, $plag) : 0;
              ?>
              <tr>
                <td><?= e($a['title']) ?></td>
                <td><?= e($a['course_title']) ?></td>
                <td><?= $a['due_at'] ? e(date('M j', strtotime((string) $a['due_at']))) : '—' ?></td>
                <td><span class="badge <?= $badgeClass ?>"><?= e(ucfirst(str_replace('_', ' ', $status))) ?></span></td>
                <td><?= $a['score'] !== null ? '<strong>' . e((string) round((float) $a['score'])) . '%</strong>' : '—' ?></td>
                <td><?php if ($plag !== null): ?><div class="similarity-bar" style="width:100px"><div class="fill <?= $plagBar ?>" style="width:<?= $plagW ?>%"></div></div><small><?= e((string) round($plag)) ?>%</small><?php else: ?>—<?php endif; ?></td>
                <td><small><?= $a['ai_estimate_pct'] !== null ? e((string) round((float) $a['ai_estimate_pct'])) . ' est.' : '—' ?></small></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php if (!$assignments): iga_empty_state('No assignments for your enrolled courses.'); endif; ?>
      </div>
      <div class="row g-4 mt-2">
        <div class="col-lg-6" data-aos="fade-up"><div class="iga-card iga-card-static"><h6 class="mb-3">Submission history</h6><ul class="list-unstyled small mb-0">
          <?php foreach ($subHistory as $sh): ?>
          <li class="py-2 border-bottom"><?= e(date('M j', strtotime((string) $sh['submitted_at']))) ?> — <?= e($sh['assignment_title']) ?> <?php if ($sh['file_path']): ?><span class="text-muted">(<?= e(basename((string) $sh['file_path'])) ?>)</span><?php endif; ?> <?php if ($sh['status'] === 'graded'): ?><span class="badge bg-success">Graded</span><?php endif; ?></li>
          <?php endforeach; ?>
          <?php if (!$subHistory): ?><li class="text-muted">No submissions yet</li><?php endif; ?>
        </ul></div></div>
        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="50"><div class="iga-card iga-card-static"><h6 class="mb-3">Instructor feedback</h6>
          <?php foreach ($feedbackItems as $fb): ?>
          <p class="small"><strong><?= e($fb['course_title']) ?>:</strong> <?= e((string) $fb['feedback']) ?></p>
          <?php endforeach; ?>
          <?php if (!$feedbackItems): ?><p class="small text-muted mb-0">No feedback yet.</p><?php endif; ?>
        </div></div>
      </div>
<?php
iga_portal_end([
    'https://code.jquery.com/jquery-3.7.1.min.js',
    'https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js',
    'https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js',
]);
