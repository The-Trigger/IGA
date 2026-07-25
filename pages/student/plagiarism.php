<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'plagiarism.php';
$uid = (int) $user['id'];

$submissions = iga_fetch_all(
    'SELECT s.*, a.title AS assignment_title, c.title AS course_title
     FROM assignment_submissions s
     JOIN assignments a ON a.id = s.assignment_id
     JOIN courses c ON c.id = a.course_id
     WHERE s.user_id = ? AND s.plagiarism_pct IS NOT NULL
     ORDER BY s.submitted_at DESC',
    [$uid]
);

$featured = $submissions[0] ?? null;
$avgPlag = $submissions
    ? round(array_sum(array_map(fn($s) => (float) $s['plagiarism_pct'], $submissions)) / count($submissions), 1)
    : 0;
$passCount = count(array_filter($submissions, fn($s) => (float) $s['plagiarism_pct'] <= 15));

$pageTitle = 'Plagiarism Report — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Plagiarism Report</span>
      </nav>

      <div class="mb-4" data-aos="fade-up"><h2 class="h4 mb-1">Plagiarism report</h2><p class="text-muted mb-0"><?php if ($featured): ?>Similarity analysis for: <strong><?= e($featured['assignment_title']) ?></strong><?php else: ?>Your submission integrity reports<?php endif; ?></p></div>
      <div class="row g-4 mb-4">
        <div class="col-md-4"><div class="stat-card text-center"><p class="stat-value text-success"><?= $featured ? e((string) round((float) $featured['plagiarism_pct'])) . '%' : '—' ?></p><p class="stat-label">Overall similarity</p></div></div>
        <div class="col-md-4"><div class="stat-card text-center"><p class="stat-value"><?= count($submissions) ?></p><p class="stat-label">Submissions checked</p></div></div>
        <div class="col-md-4"><div class="stat-card text-center"><p class="stat-value text-success"><?= $featured && (float) $featured['plagiarism_pct'] <= 15 ? 'Pass' : ($submissions ? 'Review' : '—') ?></p><p class="stat-label">Integrity status</p></div></div>
      </div>
      <?php if ($featured):
          $plag = (float) $featured['plagiarism_pct'];
          $barClass = $plag <= 15 ? 'bg-success' : ($plag <= 30 ? 'bg-warning' : 'bg-danger');
      ?>
      <div class="iga-card iga-card-static mb-4" data-aos="fade-up">
        <h6 class="mb-3">Similarity overview — <?= e($featured['assignment_title']) ?></h6>
        <div class="similarity-bar mb-2" style="height:20px;"><div class="fill <?= $barClass ?>" style="width:<?= min(100, $plag) ?>%"></div></div>
        <p class="small text-muted mb-0"><?= e((string) round($plag)) ?>% matched content — <?= $plag <= 15 ? 'within acceptable threshold (15%)' : 'above recommended threshold (15%)' ?></p>
      </div>
      <?php endif; ?>
      <div class="iga-card iga-card-static" data-aos="fade-up">
        <h6 class="mb-3">All submissions</h6>
        <div class="table-responsive">
          <table class="table table-iga datatable w-100">
            <thead><tr><th>Assignment</th><th>Course</th><th>Submitted</th><th>Plagiarism %</th><th>AI %</th><th>Status</th></tr></thead>
            <tbody>
              <?php foreach ($submissions as $s):
                  $plag = (float) $s['plagiarism_pct'];
                  $barClass = $plag <= 15 ? 'bg-success' : ($plag <= 30 ? 'bg-warning' : 'bg-danger');
              ?>
              <tr>
                <td><?= e($s['assignment_title']) ?></td>
                <td><?= e($s['course_title']) ?></td>
                <td><?= e(date('M j, Y', strtotime((string) $s['submitted_at']))) ?></td>
                <td><div class="similarity-bar d-inline-block" style="width:80px;vertical-align:middle"><div class="fill <?= $barClass ?>" style="width:<?= min(100, $plag) ?>%"></div></div> <?= e((string) round($plag)) ?>%</td>
                <td><?= $s['ai_estimate_pct'] !== null ? e((string) round((float) $s['ai_estimate_pct'])) . '%' : '—' ?></td>
                <td><span class="badge <?= $plag <= 15 ? 'bg-success' : 'bg-warning text-dark' ?>"><?= $plag <= 15 ? 'Pass' : 'Review' ?></span></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php if (!$submissions): iga_empty_state('No plagiarism reports yet.'); endif; ?>
      </div>
      <?php if ($featured && !empty($featured['content'])): ?>
      <div class="iga-card iga-card-static mt-4" data-aos="fade-up">
        <h6 class="mb-2">Submission excerpt</h6>
        <p class="small"><?= e(mb_substr((string) $featured['content'], 0, 400)) ?></p>
      </div>
      <?php endif; ?>
<?php
iga_portal_end([
    'https://code.jquery.com/jquery-3.7.1.min.js',
    'https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js',
    'https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js',
]);
