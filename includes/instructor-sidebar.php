<?php
/**
 * Instructor sidebar — same markup/classes as original HTML.
 */
$user = $user ?? iga_user();
$igaCurrent = $igaCurrent ?? basename($_SERVER['PHP_SELF'] ?? 'dashboard.php');
if (!function_exists('iga_nav_active')) {
    function iga_nav_active(string $file, string $current): string
    {
        return $file === $current ? ' active' : '';
    }
}
?>
<aside id="igaSidebar" class="iga-sidebar" aria-label="Instructor navigation">
  <a href="<?= e(iga_url('pages/instructor/dashboard.php')) ?>" class="sidebar-brand">
    <span class="iga-logo">IGA</span>
    <span class="brand-text">Instructor</span>
  </a>
  <nav class="sidebar-nav">
    <div class="nav-section">Teaching</div>
    <a href="<?= e(iga_url('pages/instructor/dashboard.php')) ?>" class="nav-link<?= iga_nav_active('dashboard.php', $igaCurrent) ?>"<?= $igaCurrent === 'dashboard.php' ? ' aria-current="page"' : '' ?>><i class="fas fa-gauge-high"></i><span>Dashboard</span></a>
    <a href="<?= e(iga_url('pages/instructor/courses.php')) ?>" class="nav-link<?= iga_nav_active('courses.php', $igaCurrent) ?>"><i class="fas fa-book-open"></i><span>Courses</span></a>
    <a href="<?= e(iga_url('pages/instructor/live.php')) ?>" class="nav-link<?= iga_nav_active('live.php', $igaCurrent) ?>"><i class="fas fa-video"></i><span>Live Classroom</span></a>
    <a href="<?= e(iga_url('pages/instructor/assignments.php')) ?>" class="nav-link<?= iga_nav_active('assignments.php', $igaCurrent) ?>"><i class="fas fa-file-pen"></i><span>Assignments</span></a>
    <a href="<?= e(iga_url('pages/instructor/quizzes.php')) ?>" class="nav-link<?= iga_nav_active('quizzes.php', $igaCurrent) ?>"><i class="fas fa-circle-question"></i><span>Quizzes</span></a>
    <div class="nav-section">Insights</div>
    <a href="<?= e(iga_url('pages/instructor/ai-tools.php')) ?>" class="nav-link<?= iga_nav_active('ai-tools.php', $igaCurrent) ?>"><i class="fas fa-wand-magic-sparkles"></i><span>AI Lecturer Suite</span></a>
    <a href="<?= e(iga_url('pages/instructor/analytics.php')) ?>" class="nav-link<?= iga_nav_active('analytics.php', $igaCurrent) ?>"><i class="fas fa-chart-line"></i><span>Analytics</span></a>
    <a href="<?= e(iga_url('pages/instructor/revenue.php')) ?>" class="nav-link<?= iga_nav_active('revenue.php', $igaCurrent) ?>"><i class="fas fa-sack-dollar"></i><span>Revenue</span></a>
    <a href="<?= e(iga_url('pages/instructor/reviews.php')) ?>" class="nav-link<?= iga_nav_active('reviews.php', $igaCurrent) ?>"><i class="fas fa-star"></i><span>Reviews</span></a>
    <div class="nav-section">Professional</div>
    <a href="<?= e(iga_url('pages/instructor/profile.php')) ?>" class="nav-link<?= iga_nav_active('profile.php', $igaCurrent) ?>"><i class="fas fa-id-card"></i><span>Public Profile</span></a>
    <a href="<?= e(iga_url('pages/instructor/approvals.php')) ?>" class="nav-link<?= iga_nav_active('approvals.php', $igaCurrent) ?>"><i class="fas fa-clipboard-check"></i><span>Approvals</span></a>
    <a href="<?= e(iga_url('pages/instructor/bulk-upload.php')) ?>" class="nav-link<?= iga_nav_active('bulk-upload.php', $igaCurrent) ?>"><i class="fas fa-cloud-arrow-up"></i><span>Bulk Upload</span></a>
    <div class="nav-section">Portal</div>
    <a href="<?= e(iga_url('index.php')) ?>" class="nav-link"><i class="fas fa-globe"></i><span>Public Site</span></a>
    <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>" class="nav-link"><i class="fas fa-user-graduate"></i><span>Student Portal</span></a>
  </nav>
  <div class="p-3 border-top border-secondary-subtle">
    <div class="d-flex align-items-center gap-2">
      <div class="iga-logo" style="width:36px;height:36px;font-size:.75rem"><?= e(iga_initials($user)) ?></div>
      <div class="small brand-text">
        <div class="fw-bold"><?= e($user ? iga_full_name($user) : 'Instructor') ?></div>
        <div class="text-muted">Senior Instructor</div>
      </div>
    </div>
  </div>
</aside>
