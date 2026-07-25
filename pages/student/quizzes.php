<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'quizzes.php';
$uid = (int) $user['id'];

$quizzes = iga_fetch_all(
    'SELECT q.*, c.title AS course_title,
            (SELECT qa.score FROM quiz_attempts qa WHERE qa.quiz_id = q.id AND qa.user_id = ? ORDER BY qa.finished_at DESC LIMIT 1) AS best_score,
            (SELECT qa.finished_at FROM quiz_attempts qa WHERE qa.quiz_id = q.id AND qa.user_id = ? ORDER BY qa.finished_at DESC LIMIT 1) AS last_attempt
     FROM quizzes q
     JOIN courses c ON c.id = q.course_id
     JOIN enrollments e ON e.course_id = q.course_id AND e.user_id = ?
     ORDER BY q.due_at IS NULL, q.due_at ASC',
    [$uid, $uid, $uid]
);

$featured = $quizzes[0] ?? null;
$featuredQuestion = null;
if ($featured) {
    $featuredQuestion = iga_fetch_one(
        'SELECT * FROM quiz_questions WHERE quiz_id = ? ORDER BY sort_order ASC LIMIT 1',
        [(int) $featured['id']]
    );
}

$recentScores = iga_fetch_all(
    'SELECT qa.score, q.title AS quiz_title, c.title AS course_title
     FROM quiz_attempts qa
     JOIN quizzes q ON q.id = qa.quiz_id
     JOIN courses c ON c.id = q.course_id
     WHERE qa.user_id = ? AND qa.score IS NOT NULL
     ORDER BY qa.finished_at DESC LIMIT 5',
    [$uid]
);

$timeLimit = $featured ? (int) ($featured['time_limit_minutes'] ?? 30) : 30;

$pageTitle = 'Quizzes — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Quizzes</span>
      </nav>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-aos="fade-up">
        <div><h2 class="h4 mb-1">Quizzes & practice</h2><p class="text-muted mb-0">MCQ, essay, and coding challenges</p></div>
        <div class="iga-card iga-card-static py-2 px-3 d-flex align-items-center gap-2 mb-0"><i class="fas fa-hourglass-half text-danger"></i><span class="fw-bold" id="quizTimer" data-seconds="<?= $timeLimit * 60 ?>"><?= sprintf('%d:00', $timeLimit) ?></span><span class="small text-muted">Timed quiz</span></div>
      </div>
      <div class="row g-4">
        <div class="col-lg-8">
          <?php if ($featured && $featuredQuestion):
              $opts = $featuredQuestion['options_json'] ? json_decode((string) $featuredQuestion['options_json'], true) : [];
              $qType = (string) $featuredQuestion['question_type'];
              $typeBadge = match ($qType) {
                  'essay' => 'bg-warning text-dark',
                  'coding' => 'bg-info text-dark',
                  default => 'bg-success',
              };
              $typeLabel = match ($qType) {
                  'essay' => 'Essay',
                  'coding' => 'Coding',
                  default => 'MCQ',
              };
          ?>
          <div class="iga-card iga-card-static mb-4" data-aos="fade-up">
            <span class="badge <?= $typeBadge ?> mb-2"><?= e($typeLabel) ?> · <?= e($featured['title']) ?></span>
            <h5 class="mb-3"><?= e($featuredQuestion['question_text']) ?></h5>
            <?php if ($qType === 'mcq' && is_array($opts)): ?>
            <div class="list-group list-group-flush">
              <?php foreach ($opts as $i => $opt): ?>
              <label class="list-group-item"><input class="form-check-input me-2" type="radio" name="mcq" <?= $i === 1 ? 'checked' : '' ?> /> <?= e(is_string($opt) ? $opt : (string) ($opt['text'] ?? '')) ?></label>
              <?php endforeach; ?>
            </div>
            <div class="d-flex gap-2 mt-3"><button class="btn btn-outline-secondary btn-sm">Previous</button><button class="btn btn-iga btn-sm">Next</button></div>
            <?php elseif ($qType === 'essay'): ?>
            <textarea class="form-control" rows="5" placeholder="Your answer…"></textarea>
            <?php else: ?>
            <textarea class="form-control font-monospace small" rows="6" placeholder="Your code…"></textarea>
            <button class="btn btn-iga btn-sm mt-2">Run tests (demo)</button>
            <?php endif; ?>
          </div>
          <?php else: ?>
          <div class="iga-card iga-card-static mb-4" data-aos="fade-up"><?php iga_empty_state('No quizzes available for your courses.'); ?></div>
          <?php endif; ?>
        </div>
        <div class="col-lg-4">
          <div class="iga-card iga-card-static mb-4" data-aos="fade-left"><h6 class="mb-3">Available quizzes</h6>
            <?php foreach ($quizzes as $q):
                $score = $q['best_score'];
                $rightBadge = $score !== null
                    ? '<span class="badge bg-success">' . e((string) round((float) $score)) . '%</span>'
                    : ($q['due_at'] ? '<span class="badge bg-warning text-dark">Due ' . e(date('D', strtotime((string) $q['due_at']))) . '</span>' : '<span class="badge bg-secondary">' . (int) $q['total_questions'] . ' Q</span>');
            ?>
            <div class="d-flex justify-content-between py-2 border-bottom small"><span><?= e($q['title']) ?></span><?= $rightBadge ?></div>
            <?php endforeach; ?>
            <?php if (!$quizzes): ?><p class="small text-muted mb-0">No quizzes yet</p><?php endif; ?>
          </div>
          <div class="iga-card iga-card-static" data-aos="fade-left"><h6 class="mb-3">Recent scores</h6>
            <?php foreach ($recentScores as $rs): ?>
            <p class="small mb-1"><?= e($rs['course_title']) ?> — <strong><?= e((string) round((float) $rs['score'])) ?>%</strong></p>
            <?php endforeach; ?>
            <?php if (!$recentScores): ?><p class="small text-muted mb-0">No attempts yet</p><?php endif; ?>
          </div>
        </div>
      </div>
<?php iga_portal_end(); ?>
