<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('instructor');
$igaCurrent = 'quizzes.php';
$iid = (int) $user['id'];
$pdo = iga_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'create') {
        $title = trim((string) ($_POST['title'] ?? ''));
        $courseId = (int) ($_POST['course_id'] ?? 0);
        $timeLimit = max(5, (int) ($_POST['time_limit_minutes'] ?? 30));
        if ($title === '' || !iga_instructor_owns_course($courseId, $iid)) {
            iga_flash('error', 'Title and a valid course are required.');
            iga_redirect_instructor('pages/instructor/quizzes.php');
        }
        $pdo->prepare(
            'INSERT INTO quizzes (course_id, title, time_limit_minutes, total_questions) VALUES (?, ?, ?, 0)'
        )->execute([$courseId, $title, $timeLimit]);
        iga_flash('success', 'Quiz created.');
        iga_redirect_instructor('pages/instructor/quizzes.php');
    }
    iga_flash('error', 'Unknown action.');
    iga_redirect_instructor('pages/instructor/quizzes.php');
}

$activeQuizzes = iga_count(
    'SELECT COUNT(*) FROM quizzes q JOIN courses c ON c.id = q.course_id WHERE c.instructor_id = ?',
    [$iid]
);
$questionBank = iga_count(
    'SELECT COUNT(*) FROM quiz_questions qq
     JOIN quizzes q ON q.id = qq.quiz_id
     JOIN courses c ON c.id = q.course_id
     WHERE c.instructor_id = ?',
    [$iid]
);
$passRow = iga_fetch_one(
    'SELECT AVG(CASE WHEN qa.passed = 1 THEN 100 ELSE 0 END) AS pass_rate
     FROM quiz_attempts qa
     JOIN quizzes q ON q.id = qa.quiz_id
     JOIN courses c ON c.id = q.course_id
     WHERE c.instructor_id = ? AND qa.finished_at IS NOT NULL',
    [$iid]
);
$avgPassRate = $passRow && $passRow['pass_rate'] !== null ? (int) round((float) $passRow['pass_rate']) : 0;

$quizzes = iga_fetch_all(
    'SELECT q.*, c.title AS course_title, c.students_count,
            COUNT(DISTINCT qa.id) AS attempt_count,
            AVG(qa.score) AS avg_score
     FROM quizzes q
     JOIN courses c ON c.id = q.course_id
     LEFT JOIN quiz_attempts qa ON qa.quiz_id = q.id
     WHERE c.instructor_id = ?
     GROUP BY q.id
     ORDER BY q.created_at DESC',
    [$iid]
);

$questions = iga_fetch_all(
    'SELECT qq.*, q.title AS quiz_title
     FROM quiz_questions qq
     JOIN quizzes q ON q.id = qq.quiz_id
     JOIN courses c ON c.id = q.course_id
     WHERE c.instructor_id = ?
     ORDER BY qq.id DESC LIMIT 20',
    [$iid]
);

$instructorCourses = iga_fetch_all('SELECT id, title FROM courses WHERE instructor_id = ? ORDER BY title', [$iid]);
$firstQuiz = $quizzes[0] ?? null;
$firstQuizQuestions = $firstQuiz ? iga_fetch_all(
    'SELECT * FROM quiz_questions WHERE quiz_id = ? ORDER BY sort_order LIMIT 10',
    [(int) $firstQuiz['id']]
) : [];

$flashSuccess = iga_flash('success');
$flashError = iga_flash('error');

$topbarTitle = 'Quizzes & Exams';
$pageTitle = 'Quizzes | IGA Instructor';
$pageDescription = 'IGA Quiz builder — question bank, AI generators for quizzes and exams.';
$extraCss = ['https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css'];
$extraJs = [
    'https://code.jquery.com/jquery-3.7.1.min.js',
    'https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js',
    'https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js',
];
iga_portal_begin('instructor', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
<style>
  .question-card { border:1px solid var(--iga-border); border-radius:var(--iga-radius-sm); padding:1rem; margin-bottom:.75rem; }
  .question-type-badge { font-size:.7rem; }
  .ai-gen-card { border:2px dashed var(--iga-primary); border-radius:var(--iga-radius); padding:1.25rem; text-align:center; background:var(--iga-primary-light); }
</style>
      <?php if ($flashSuccess): ?><div class="alert alert-success border-0"><?= e($flashSuccess) ?></div><?php endif; ?>
      <?php if ($flashError): ?><div class="alert alert-danger border-0"><?= e($flashError) ?></div><?php endif; ?>

      <div class="row g-4 mb-4">
        <div class="col-lg-8">
          <div class="row g-3">
            <div class="col-sm-4">
              <div class="stat-card iga-card-static">
                <div class="stat-value"><?= $activeQuizzes ?></div>
                <div class="stat-label">Active Quizzes</div>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="stat-card iga-card-static">
                <div class="stat-value"><?= $questionBank ?></div>
                <div class="stat-label">Question Bank</div>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="stat-card iga-card-static">
                <div class="stat-value"><?= $avgPassRate ?>%</div>
                <div class="stat-label">Avg. Pass Rate</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="ai-gen-card h-100 d-flex flex-column justify-content-center">
            <i class="fas fa-wand-magic-sparkles fa-2x text-success mb-2"></i>
            <h3 class="h6 fw-bold">AI Quiz Generators</h3>
            <p class="small text-muted mb-3">Create quizzes, mock exams, and answer keys instantly</p>
            <div class="d-flex flex-wrap gap-2 justify-content-center">
              <button class="btn btn-iga btn-sm" data-ai-tool="quiz-generator">AI Quiz</button>
              <button class="btn btn-iga-outline btn-sm" data-ai-tool="exam-paper" data-ai-preset='{"examType":"Midterm"}'>Mock Exam</button>
              <button class="btn btn-iga-outline btn-sm" data-ai-tool="exam-paper" data-ai-preset='{"examType":"Final"}'>Exam Paper</button>
              <button class="btn btn-iga-outline btn-sm" data-ai-tool="answer-key">Answer Key</button>
              <button class="btn btn-iga-outline btn-sm" data-ai-tool="question-bank">Question Bank</button>
            </div>
          </div>
        </div>
      </div>

      <div id="aiOutput" class="ai-panel mb-4"></div>

      <div class="d-flex flex-wrap justify-content-end gap-2 mb-3">
        <button class="btn btn-iga btn-sm" data-bs-toggle="modal" data-bs-target="#createQuizModal"><i class="fas fa-plus me-1"></i> New Quiz</button>
      </div>

      <ul class="nav nav-tabs player-tabs mb-4" role="tablist">
        <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabQuizzes" type="button" role="tab">Quizzes</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabBank" type="button" role="tab">Question Bank</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabExams" type="button" role="tab">Exams</button></li>
      </ul>

      <div class="tab-content">
        <div class="tab-pane fade show active" id="tabQuizzes" role="tabpanel">
          <div class="iga-card iga-card-static">
            <div class="table-responsive">
              <table class="table table-iga datatable align-middle w-100">
                <thead>
                  <tr>
                    <th>Quiz</th>
                    <th>Course</th>
                    <th>Questions</th>
                    <th>Attempts</th>
                    <th>Avg. Score</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($quizzes as $q):
                    $attempts = (int) $q['attempt_count'];
                    $students = (int) $q['students_count'];
                    $avg = $q['avg_score'] !== null ? (int) round((float) $q['avg_score']) . '%' : '—';
                    $closed = $q['due_at'] && strtotime((string) $q['due_at']) < time();
                  ?>
                  <tr>
                    <td class="fw-semibold"><?= e($q['title']) ?></td>
                    <td><?= e($q['course_title']) ?></td>
                    <td><?= (int) $q['total_questions'] ?></td>
                    <td><?= $attempts ?><?= $students ? ' / ' . $students : '' ?></td>
                    <td><?= e($avg) ?></td>
                    <td><span class="badge <?= $closed ? 'bg-primary' : 'bg-success' ?>"><?= $closed ? 'Closed' : 'Active' ?></span></td>
                    <td>
                      <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#editQuizModal"><i class="fas fa-pen"></i></button>
                        <button class="btn btn-outline-secondary"><i class="fas fa-chart-bar"></i></button>
                      </div>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                  <?php if (!$quizzes): ?>
                  <tr><td colspan="7"><?php iga_empty_state('No quizzes yet.'); ?></td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="tab-pane fade" id="tabBank" role="tabpanel">
          <div class="row g-4">
            <div class="col-lg-8">
              <div class="iga-card iga-card-static">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h3 class="h6 fw-bold mb-0">Question Bank</h3>
                  <div class="d-flex gap-2">
                    <button class="btn btn-iga btn-sm" data-bs-toggle="modal" data-bs-target="#addQuestionModal"><i class="fas fa-plus"></i></button>
                  </div>
                </div>
                <?php foreach ($questions as $qq):
                  $typeBadge = match ($qq['question_type']) {
                      'mcq' => 'bg-success',
                      'essay' => 'bg-secondary',
                      default => 'bg-warning text-dark',
                  };
                  $typeLabel = match ($qq['question_type']) {
                      'mcq' => 'Multiple Choice',
                      'essay' => 'Essay',
                      'coding' => 'Coding',
                      default => ucfirst((string) $qq['question_type']),
                  };
                  $opts = $qq['options_json'] ? json_decode((string) $qq['options_json'], true) : [];
                ?>
                <div class="question-card">
                  <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="badge <?= $typeBadge ?> question-type-badge"><?= e($typeLabel) ?></span>
                    <small class="text-muted"><?= e($qq['quiz_title']) ?></small>
                  </div>
                  <p class="mb-2 fw-semibold"><?= e($qq['question_text']) ?></p>
                  <?php if ($opts): ?>
                  <ul class="small text-muted mb-0">
                    <?php foreach ($opts as $opt): ?>
                    <li><?= e($opt) ?><?= ($qq['correct_answer'] && $opt === $qq['correct_answer']) ? ' ✓' : '' ?></li>
                    <?php endforeach; ?>
                  </ul>
                  <?php endif; ?>
                </div>
                <?php endforeach; ?>
                <?php if (!$questions): ?>
                <?php iga_empty_state('Question bank is empty.'); ?>
                <?php endif; ?>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="iga-card iga-card-static">
                <h3 class="h6 fw-bold mb-3">AI Question Generators</h3>
                <div class="d-grid gap-2">
                  <button class="btn btn-iga-outline btn-sm text-start" data-ai-tool="quiz-generator" data-ai-preset='{"qtype":"Multiple Choice"}'><i class="fas fa-list-check me-2"></i>Generate MCQs</button>
                  <button class="btn btn-iga-outline btn-sm text-start" data-ai-tool="quiz-generator" data-ai-preset='{"qtype":"True/False"}'><i class="fas fa-toggle-on me-2"></i>Generate True/False</button>
                  <button class="btn btn-iga-outline btn-sm text-start" data-ai-tool="quiz-generator" data-ai-preset='{"qtype":"Scenario-based"}'><i class="fas fa-align-left me-2"></i>Generate Short Answer</button>
                  <button class="btn btn-iga-outline btn-sm text-start" data-ai-tool="quiz-generator" data-ai-preset='{"qtype":"Essay"}'><i class="fas fa-file-lines me-2"></i>Generate Essay Questions</button>
                  <button class="btn btn-iga-outline btn-sm text-start" data-ai-tool="quiz-generator" data-ai-preset='{"qtype":"Coding"}'><i class="fas fa-code me-2"></i>Generate Coding Questions</button>
                  <button class="btn btn-iga btn-sm text-start" data-ai-tool="question-bank"><i class="fas fa-database me-2"></i>Populate Question Bank</button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="tab-pane fade" id="tabExams" role="tabpanel">
          <div class="iga-card iga-card-static">
            <div class="table-responsive">
              <table class="table table-iga align-middle">
                <thead>
                  <tr><th>Exam</th><th>Course</th><th>Duration</th><th>Questions</th><th>Proctored</th><th>Date</th><th>Actions</th></tr>
                </thead>
                <tbody>
                  <?php foreach ($quizzes as $q): ?>
                  <tr>
                    <td class="fw-semibold"><?= e($q['title']) ?></td>
                    <td><?= e($q['course_title']) ?></td>
                    <td><?= (int) $q['time_limit_minutes'] ?> min</td>
                    <td><?= (int) $q['total_questions'] ?></td>
                    <td><i class="fas fa-shield-halved text-muted"></i> No</td>
                    <td><?= $q['due_at'] ? e(date('M j, Y', strtotime((string) $q['due_at']))) : '—' ?></td>
                    <td>
                      <button class="btn btn-iga-outline btn-sm" data-ai-tool="exam-paper" data-ai-topic="<?= e($q['title']) ?>">AI Paper</button>
                      <button class="btn btn-iga-outline btn-sm" data-ai-tool="answer-key" data-ai-topic="<?= e($q['title']) ?>">Answer Key</button>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                  <?php if (!$quizzes): ?>
                  <tr><td colspan="7" class="text-muted">No exams scheduled.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

  <div class="modal fade" id="createQuizModal" tabindex="-1" aria-labelledby="createQuizLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form method="post">
          <input type="hidden" name="action" value="create" />
          <div class="modal-header">
            <h2 class="modal-title h5" id="createQuizLabel">Create Quiz</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-8">
                <label class="form-label" for="quizTitle">Quiz Title</label>
                <input type="text" class="form-control" id="quizTitle" name="title" required />
              </div>
              <div class="col-md-4">
                <label class="form-label" for="quizCourse">Course</label>
                <select class="form-select" id="quizCourse" name="course_id" required>
                  <?php foreach ($instructorCourses as $c): ?>
                  <option value="<?= (int) $c['id'] ?>"><?= e($c['title']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="quizTime">Time Limit (min)</label>
                <input type="number" class="form-control" id="quizTime" name="time_limit_minutes" value="30" min="5" />
              </div>
              <div class="col-12">
                <button type="button" class="btn btn-iga btn-sm" data-ai-tool="quiz-generator" data-ai-topic-from="#quizTitle"><i class="fas fa-robot me-1"></i> AI Generate Quiz from Course Content</button>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-iga">Create Quiz</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="editQuizModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header"><h2 class="modal-title h5">Edit Quiz<?php if ($firstQuiz): ?> — <?= e($firstQuiz['title']) ?><?php endif; ?></h2><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <?php if ($firstQuiz): ?>
          <p class="text-muted small"><?= (int) $firstQuiz['total_questions'] ?> questions</p>
          <?php foreach ($firstQuizQuestions as $qq): ?>
          <div class="question-card"><span class="badge bg-success question-type-badge me-2"><?= e(strtoupper(substr((string) $qq['question_type'], 0, 4))) ?></span> <?= e(mb_strimwidth((string) $qq['question_text'], 0, 120, '…')) ?></div>
          <?php endforeach; ?>
          <?php else: ?>
          <p class="text-muted">No quiz selected.</p>
          <?php endif; ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-iga-outline btn-sm" data-ai-tool="question-bank"<?php if ($firstQuiz): ?> data-ai-topic="<?= e($firstQuiz['title']) ?>"<?php endif; ?>>Add AI Questions</button>
          <button type="button" class="btn btn-iga" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
<?php iga_portal_end($extraJs); ?>
