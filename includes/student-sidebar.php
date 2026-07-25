<?php
/**
 * Student sidebar — same markup/classes as original HTML.
 * Expects: $igaCurrent (filename without path, e.g. dashboard.php), $user
 */
$user = $user ?? iga_user();
$igaCurrent = $igaCurrent ?? basename($_SERVER['PHP_SELF'] ?? 'dashboard.php');

function iga_nav_active(string $file, string $current): string
{
    return $file === $current ? ' active' : '';
}
?>
<aside id="igaSidebar" class="iga-sidebar">
  <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>" class="sidebar-brand">
    <span class="iga-logo">IGA</span>
    <span class="brand-text">Student Portal</span>
  </a>
  <nav class="sidebar-nav" aria-label="Student navigation">

  <div class="nav-section">Learn</div>
  <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>" class="nav-link<?= iga_nav_active('dashboard.php', $igaCurrent) ?>"><i class="fas fa-gauge-high"></i><span>Dashboard</span></a>
  <a href="<?= e(iga_url('pages/student/courses.php')) ?>" class="nav-link<?= iga_nav_active('courses.php', $igaCurrent) ?>"><i class="fas fa-book-open"></i><span>Courses</span></a>
  <a href="<?= e(iga_url('pages/student/player.php')) ?>" class="nav-link<?= iga_nav_active('player.php', $igaCurrent) ?>"><i class="fas fa-circle-play"></i><span>Course Player</span></a>
  <a href="<?= e(iga_url('pages/student/roadmap.php')) ?>" class="nav-link<?= iga_nav_active('roadmap.php', $igaCurrent) ?>"><i class="fas fa-route"></i><span>Roadmap</span></a>
  <a href="<?= e(iga_url('pages/student/library.php')) ?>" class="nav-link<?= iga_nav_active('library.php', $igaCurrent) ?>"><i class="fas fa-bookmark"></i><span>Library</span></a>
  <a href="<?= e(iga_url('pages/student/favorites.php')) ?>" class="nav-link<?= iga_nav_active('favorites.php', $igaCurrent) ?>"><i class="fas fa-heart"></i><span>Favorites</span></a>
  <a href="<?= e(iga_url('pages/student/bookmarks.php')) ?>" class="nav-link<?= iga_nav_active('bookmarks.php', $igaCurrent) ?>"><i class="fas fa-map-pin"></i><span>Bookmarks</span></a>
  <a href="<?= e(iga_url('pages/student/downloads.php')) ?>" class="nav-link<?= iga_nav_active('downloads.php', $igaCurrent) ?>"><i class="fas fa-download"></i><span>Downloads</span></a>

  <div class="nav-section">Assess</div>
  <a href="<?= e(iga_url('pages/student/assignments.php')) ?>" class="nav-link<?= iga_nav_active('assignments.php', $igaCurrent) ?>"><i class="fas fa-file-lines"></i><span>Assignments</span></a>
  <a href="<?= e(iga_url('pages/student/quizzes.php')) ?>" class="nav-link<?= iga_nav_active('quizzes.php', $igaCurrent) ?>"><i class="fas fa-clipboard-question"></i><span>Quizzes</span></a>
  <a href="<?= e(iga_url('pages/student/past-exams.php')) ?>" class="nav-link<?= iga_nav_active('past-exams.php', $igaCurrent) ?>"><i class="fas fa-scroll"></i><span>Past Exams</span></a>
  <a href="<?= e(iga_url('pages/student/plagiarism.php')) ?>" class="nav-link<?= iga_nav_active('plagiarism.php', $igaCurrent) ?>"><i class="fas fa-magnifying-glass-chart"></i><span>Plagiarism</span></a>
  <a href="<?= e(iga_url('pages/student/proctoring.php')) ?>" class="nav-link<?= iga_nav_active('proctoring.php', $igaCurrent) ?>"><i class="fas fa-shield-halved"></i><span>Proctoring</span></a>

  <div class="nav-section">AI Tools</div>
  <a href="<?= e(iga_url('pages/student/ai-tutor.php')) ?>" class="nav-link<?= iga_nav_active('ai-tutor.php', $igaCurrent) ?>"><i class="fas fa-robot"></i><span>AI Tutor</span></a>
  <a href="<?= e(iga_url('pages/student/ai-hub.php')) ?>" class="nav-link<?= iga_nav_active('ai-hub.php', $igaCurrent) ?>"><i class="fas fa-wand-magic-sparkles"></i><span>AI Hub</span></a>
  <a href="<?= e(iga_url('pages/student/analytics.php')) ?>" class="nav-link<?= iga_nav_active('analytics.php', $igaCurrent) ?>"><i class="fas fa-chart-line"></i><span>Analytics</span></a>
  <a href="<?= e(iga_url('pages/student/gamification.php')) ?>" class="nav-link<?= iga_nav_active('gamification.php', $igaCurrent) ?>"><i class="fas fa-trophy"></i><span>Rewards</span></a>

  <div class="nav-section">Community</div>
  <a href="<?= e(iga_url('pages/student/forums.php')) ?>" class="nav-link<?= iga_nav_active('forums.php', $igaCurrent) ?>"><i class="fas fa-comments"></i><span>Forums</span></a>
  <a href="<?= e(iga_url('pages/student/messaging.php')) ?>" class="nav-link<?= iga_nav_active('messaging.php', $igaCurrent) ?>"><i class="fas fa-envelope"></i><span>Messages</span></a>
  <a href="<?= e(iga_url('pages/community/index.php')) ?>" class="nav-link"><i class="fas fa-users"></i><span>Community Hub</span></a>

  <div class="nav-section">Career</div>
  <a href="<?= e(iga_url('pages/student/career.php')) ?>" class="nav-link<?= iga_nav_active('career.php', $igaCurrent) ?>"><i class="fas fa-briefcase"></i><span>Career Center</span></a>
  <a href="<?= e(iga_url('pages/student/certificates.php')) ?>" class="nav-link<?= iga_nav_active('certificates.php', $igaCurrent) ?>"><i class="fas fa-certificate"></i><span>Certificates</span></a>

  <div class="nav-section">Account</div>
  <a href="<?= e(iga_url('pages/student/profile.php')) ?>" class="nav-link<?= iga_nav_active('profile.php', $igaCurrent) ?>"><i class="fas fa-user-gear"></i><span>Profile</span></a>
  <a href="<?= e(iga_url('pages/security/devices.php')) ?>" class="nav-link"><i class="fas fa-shield"></i><span>Security</span></a>
  <a href="<?= e(iga_url('pages/commerce/cart.php')) ?>" class="nav-link"><i class="fas fa-cart-shopping"></i><span>Cart</span></a>

  </nav>
  <div class="p-3 border-top">
    <a href="<?= e(iga_url('index.php')) ?>" class="nav-link"><i class="fas fa-arrow-left"></i><span>Back to site</span></a>
  </div>
</aside>
