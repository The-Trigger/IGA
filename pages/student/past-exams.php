<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'past-exams.php';
$uid = (int) $user['id'];

$attempts = iga_fetch_all(
    'SELECT qa.*, q.title AS quiz_title, c.id AS course_id, c.title AS course_title, c.slug AS course_slug
     FROM quiz_attempts qa
     JOIN quizzes q ON q.id = qa.quiz_id
     JOIN courses c ON c.id = q.course_id
     WHERE qa.user_id = ? AND qa.finished_at IS NOT NULL
     ORDER BY qa.finished_at DESC',
    [$uid]
);

$courses = iga_fetch_all(
    'SELECT DISTINCT c.id, c.title FROM courses c
     JOIN quizzes q ON q.course_id = c.id
     JOIN quiz_attempts qa ON qa.quiz_id = q.id
     WHERE qa.user_id = ? ORDER BY c.title',
    [$uid]
);

$years = array_unique(array_map(fn($a) => date('Y', strtotime((string) $a['finished_at'])), $attempts));
rsort($years);

$pageTitle = 'Past Exams — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Past Exams</span>
      </nav>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-aos="fade-up">
        <div><h2 class="h4 mb-1">Past exams</h2><p class="text-muted mb-0">Review papers, AI study aids, and topic breakdowns</p></div>
      </div>
      <div class="iga-card iga-card-static mb-4" data-aos="fade-up">
        <div class="row g-3">
          <div class="col-md-3"><label class="form-label small">Year</label><select class="form-select" id="yearFilter"><option value="all">All</option><?php foreach ($years as $y): ?><option value="<?= e($y) ?>"><?= e($y) ?></option><?php endforeach; ?></select></div>
          <div class="col-md-4"><label class="form-label small">Course</label><select class="form-select" id="courseFilter"><option value="all">All courses</option><?php foreach ($courses as $c): ?><option value="<?= (int) $c['id'] ?>"><?= e($c['title']) ?></option><?php endforeach; ?></select></div>
          <div class="col-md-3"><label class="form-label small">Exam type</label><select class="form-select"><option>All</option><option>Mid-term</option><option>Final</option></select></div>
          <div class="col-md-2 d-flex align-items-end"><button class="btn btn-iga w-100" type="button">Apply</button></div>
        </div>
      </div>
      <div class="iga-card iga-card-static" data-aos="fade-up">
        <table class="table table-iga datatable w-100">
          <thead><tr><th>Exam</th><th>Course</th><th>Year</th><th>Score</th><th>AI tools</th></tr></thead>
          <tbody>
            <?php foreach ($attempts as $a):
                $year = date('Y', strtotime((string) $a['finished_at']));
                $score = $a['score'] !== null ? round((float) $a['score']) . '%' : '—';
            ?>
            <tr data-year="<?= e($year) ?>" data-course="<?= (int) ($a['course_id'] ?? 0) ?>">
              <td><?= e($a['quiz_title']) ?></td>
              <td><?= e($a['course_title']) ?></td>
              <td><?= e($year) ?></td>
              <td><?= e($score) ?></td>
              <td><div class="btn-group btn-group-sm"><button class="btn btn-outline-success" data-ai-generate="Summary">Summary</button><button class="btn btn-outline-success" data-ai-generate="Explanation">Explain</button><button class="btn btn-outline-success" data-ai-generate="Practice">Practice</button><button class="btn btn-outline-success" data-ai-generate="Flashcards">Cards</button><button class="btn btn-outline-warning" data-ai-generate="Topic analysis">Topics</button></div></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php if (!$attempts): iga_empty_state('No past exam attempts yet.'); endif; ?>
      </div>
      <div class="ai-panel mt-4" data-aos="fade-up" id="aiOutput"><p class="small mb-0 text-muted">Select an AI tool above to generate study content from past exam papers.</p></div>
<?php
iga_portal_end([
    'https://code.jquery.com/jquery-3.7.1.min.js',
    'https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js',
    'https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js',
]);
