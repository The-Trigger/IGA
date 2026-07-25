<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'career.php';
$uid = (int) $user['id'];

$recommended = iga_published_courses(4);
$enrolledIds = array_column(iga_student_enrollments($uid), 'course_id');
$recommended = array_values(array_filter($recommended, fn($c) => !in_array((int) $c['id'], array_map('intval', $enrolledIds), true)));

$avgQuiz = (int) round((float) (iga_fetch_one('SELECT AVG(score) AS a FROM quiz_attempts WHERE user_id = ? AND score IS NOT NULL', [$uid])['a'] ?? 0));

$careerTiles = [
    ['icon' => 'fa-laptop-code', 'title' => 'Full-Stack Developer', 'match' => min(98, 70 + $avgQuiz / 5)],
    ['icon' => 'fa-database', 'title' => 'Data Engineer', 'match' => min(90, 55 + count($recommended) * 5)],
    ['icon' => 'fa-shield-alt', 'title' => 'DevOps Specialist', 'match' => min(85, 50 + (int) $user['level'] * 3)],
];

$pageTitle = 'Career Center — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Career Center</span>
      </nav>

      <div class="mb-4" data-aos="fade-up"><h2 class="h4 mb-1">Career center</h2><p class="text-muted mb-0">AI career coach, resume builder, jobs & interview prep</p></div>
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="iga-card iga-card-static mb-4" data-aos="fade-up">
            <h5 class="mb-3"><i class="fas fa-robot text-success me-2"></i>AI career coach</h5>
            <p class="small text-muted">Based on your courses (Level <?= (int) $user['level'] ?>, <?= number_format((int) $user['xp']) ?> XP<?= $avgQuiz ? ', avg quiz ' . $avgQuiz . '%' : '' ?>), you're building strong technical foundations.</p>
            <button class="btn btn-iga btn-sm" data-ai-generate="Career plan">Generate career plan</button>
            <div id="aiOutput" class="ai-panel mt-3 mb-0"><p class="small mb-0">Focus next: complete recommended courses, build a portfolio project, and practice mock interviews.</p></div>
          </div>
          <div class="iga-card iga-card-static" data-aos="fade-up">
            <h5 class="mb-3">Resume builder</h5>
            <form class="row g-2">
              <div class="col-12"><input class="form-control form-control-sm" placeholder="Full name" value="<?= e(iga_full_name($user)) ?>" readonly /></div>
              <div class="col-md-6"><input class="form-control form-control-sm" placeholder="Target role" value="Junior Full-Stack Developer" /></div>
              <div class="col-md-6"><input class="form-control form-control-sm" placeholder="Location" value="Kigali, Rwanda" /></div>
              <div class="col-12"><textarea class="form-control form-control-sm" rows="3" placeholder="Skills"><?= e((string) ($user['bio'] ?? 'React, Node.js, SQL, REST APIs, Git')) ?></textarea></div>
              <div class="col-12"><button type="button" class="btn btn-iga-gold btn-sm" data-ai-generate="Resume">AI polish resume</button></div>
            </form>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="iga-card iga-card-static mb-4" data-aos="fade-up">
            <h5 class="mb-3">Recommended courses</h5>
            <div class="row g-2">
              <?php foreach (array_slice($recommended, 0, 2) as $course): ?>
              <div class="col-6">
                <div class="border rounded p-3 text-center small">
                  <i class="fas <?= e($course['thumbnail_icon'] ?: 'fa-book') ?> fa-2x text-success mb-2"></i><br><?= e($course['title']) ?>
                </div>
              </div>
              <?php endforeach; ?>
              <?php if (count($recommended) < 2): ?><div class="col-12"><p class="small text-muted mb-0">Explore more in the course catalog.</p></div><?php endif; ?>
            </div>
          </div>
          <div class="iga-card iga-card-static mb-4" data-aos="fade-up">
            <h5 class="mb-3">Career matches</h5>
            <div class="row g-3">
              <?php foreach ($careerTiles as $tile): ?>
              <div class="col-md-4"><div class="tool-tile"><i class="fas <?= e($tile['icon']) ?>"></i><h6><?= e($tile['title']) ?></h6><p class="small text-muted mb-0"><?= (int) $tile['match'] ?>% skill match</p></div></div>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="iga-card iga-card-static mb-4" data-aos="fade-up">
            <h5 class="mb-3">Internships & jobs</h5>
            <div class="d-flex justify-content-between py-2 border-bottom small"><div><strong>Frontend Intern — TechHub RW</strong><br><span class="text-muted">Remote · 3 months</span></div><button class="btn btn-sm btn-outline-success">Apply</button></div>
            <div class="d-flex justify-content-between py-2 border-bottom small"><div><strong>Junior Developer — Ikigugu Labs</strong><br><span class="text-muted">Kigali · Full-time</span></div><button class="btn btn-sm btn-outline-success">Apply</button></div>
            <div class="d-flex justify-content-between py-2 small"><div><strong>Data Analyst Trainee</strong><br><span class="text-muted">Hybrid</span></div><button class="btn btn-sm btn-outline-success">Apply</button></div>
          </div>
          <div class="iga-card iga-card-static" data-aos="fade-up">
            <h5 class="mb-3">Interview prep</h5>
            <div class="row g-2">
              <div class="col-4"><div class="tool-tile py-3"><i class="fas fa-comments"></i><span class="small d-block">Mock interview</span></div></div>
              <div class="col-4"><div class="tool-tile py-3"><i class="fas fa-code"></i><span class="small d-block">Coding drills</span></div></div>
              <div class="col-4"><div class="tool-tile py-3"><i class="fas fa-building"></i><span class="small d-block">Company research</span></div></div>
            </div>
          </div>
        </div>
      </div>
<?php iga_portal_end(); ?>
