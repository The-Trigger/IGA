<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'certificates.php';
$uid = (int) $user['id'];

$certificates = iga_fetch_all(
    'SELECT cert.*, c.title AS course_title
     FROM certificates cert
     JOIN courses c ON c.id = cert.course_id
     WHERE cert.user_id = ? AND cert.status = ?
     ORDER BY cert.issued_at DESC',
    [$uid, 'issued']
);

$inProgress = iga_fetch_all(
    'SELECT e.progress_percent, c.title
     FROM enrollments e
     JOIN courses c ON c.id = e.course_id
     WHERE e.user_id = ? AND e.status != ? AND e.progress_percent < 100
     ORDER BY e.progress_percent DESC',
    [$uid, 'completed']
);

$pageTitle = 'Certificates — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Certificates</span>
      </nav>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-aos="fade-up">
        <div><h2 class="h4 mb-1">Certificates</h2><p class="text-muted mb-0">Download credentials and verify with QR</p></div>
      </div>
      <div class="row g-4">
        <?php foreach ($certificates as $i => $cert): ?>
        <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-delay="<?= $i * 50 ?>">
          <div class="iga-card h-100 text-center">
            <div class="mb-3 py-4 rounded" style="background:linear-gradient(135deg,#06b117,#048a12);color:#fff;">
              <i class="fas fa-certificate fa-3x text-warning mb-2"></i>
              <h6 class="mb-0"><?= e($cert['course_title']) ?></h6>
              <p class="small opacity-75 mb-0">Issued <?= e(date('M Y', strtotime((string) $cert['issued_at']))) ?></p>
            </div>
            <p class="small text-muted font-monospace"><?= e($cert['code']) ?></p>
            <div class="border rounded d-inline-block p-2 mb-3" style="width:80px;height:80px;background:#f8faf9;"><i class="fas fa-qrcode fa-3x text-muted"></i></div>
            <p class="small text-muted">QR verify placeholder</p>
            <div class="d-flex gap-2 justify-content-center">
              <button class="btn btn-iga btn-sm" onclick="IGA.toast('PDF download started (demo)')"><i class="fas fa-download me-1"></i>PDF</button>
              <button class="btn btn-outline-success btn-sm" onclick="IGA.toast('Verification link copied (demo)')"><i class="fas fa-shield-check me-1"></i>Verify</button>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if (!$certificates): ?>
        <div class="col-12"><?php iga_empty_state('No certificates issued yet. Complete a course to earn one.'); ?></div>
        <?php endif; ?>
      </div>
      <?php if ($inProgress): ?>
      <div class="iga-card iga-card-static mt-2" data-aos="fade-up">
        <h6 class="mb-2">In progress</h6>
        <?php foreach ($inProgress as $ip): ?>
        <p class="small mb-2"><?= e($ip['title']) ?> — <?= (int) $ip['progress_percent'] ?>% complete</p>
        <div class="progress mb-3" style="height:8px;"><div class="progress-bar bg-warning" style="width:<?= (int) $ip['progress_percent'] ?>%"></div></div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
<?php iga_portal_end(); ?>
