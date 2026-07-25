<?php
/**
 * Admin sidebar — same markup/classes as original HTML.
 */
$igaCurrent = $igaCurrent ?? basename($_SERVER['PHP_SELF'] ?? 'dashboard.php');
if (!function_exists('iga_nav_active')) {
    function iga_nav_active(string $file, string $current): string
    {
        return $file === $current ? ' active' : '';
    }
}
?>
<aside class="iga-sidebar" id="igaSidebar" aria-label="Admin navigation">
  <a href="<?= e(iga_url('pages/admin/dashboard.php')) ?>" class="sidebar-brand">
    <span class="iga-logo">IGA</span>
    <span class="brand-text">Admin Portal</span>
  </a>
  <nav class="sidebar-nav">
    <div class="nav-section">Overview</div>
    <a href="<?= e(iga_url('pages/admin/dashboard.php')) ?>" class="nav-link<?= iga_nav_active('dashboard.php', $igaCurrent) ?>"><i class="fas fa-gauge-high"></i><span>Dashboard</span></a>

    <div class="nav-section">Manage</div>
    <a href="<?= e(iga_url('pages/admin/users.php')) ?>" class="nav-link<?= iga_nav_active('users.php', $igaCurrent) ?>"><i class="fas fa-users"></i><span>Users</span></a>
    <a href="<?= e(iga_url('pages/admin/courses.php')) ?>" class="nav-link<?= iga_nav_active('courses.php', $igaCurrent) ?>"><i class="fas fa-book-open"></i><span>Courses</span></a>
    <a href="<?= e(iga_url('pages/admin/categories.php')) ?>" class="nav-link<?= iga_nav_active('categories.php', $igaCurrent) ?>"><i class="fas fa-folder-tree"></i><span>Categories</span></a>
    <a href="<?= e(iga_url('pages/admin/certificates.php')) ?>" class="nav-link<?= iga_nav_active('certificates.php', $igaCurrent) ?>"><i class="fas fa-certificate"></i><span>Certificates</span></a>
    <a href="<?= e(iga_url('pages/admin/moderation.php')) ?>" class="nav-link<?= iga_nav_active('moderation.php', $igaCurrent) ?>"><i class="fas fa-shield-halved"></i><span>Moderation</span></a>

    <div class="nav-section">Finance</div>
    <a href="<?= e(iga_url('pages/admin/payments.php')) ?>" class="nav-link<?= iga_nav_active('payments.php', $igaCurrent) ?>"><i class="fas fa-credit-card"></i><span>Payments</span></a>
    <a href="<?= e(iga_url('pages/admin/reports.php')) ?>" class="nav-link<?= iga_nav_active('reports.php', $igaCurrent) ?>"><i class="fas fa-chart-pie"></i><span>Reports</span></a>

    <div class="nav-section">System</div>
    <a href="<?= e(iga_url('pages/admin/notifications.php')) ?>" class="nav-link<?= iga_nav_active('notifications.php', $igaCurrent) ?>"><i class="fas fa-bell"></i><span>Notifications</span></a>
    <a href="<?= e(iga_url('pages/admin/audit-logs.php')) ?>" class="nav-link<?= iga_nav_active('audit-logs.php', $igaCurrent) ?>"><i class="fas fa-list-check"></i><span>Audit Logs</span></a>
    <a href="<?= e(iga_url('pages/admin/settings.php')) ?>" class="nav-link<?= iga_nav_active('settings.php', $igaCurrent) ?>"><i class="fas fa-gear"></i><span>Settings</span></a>
    <a href="<?= e(iga_url('pages/admin/roles.php')) ?>" class="nav-link<?= iga_nav_active('roles.php', $igaCurrent) ?>"><i class="fas fa-user-lock"></i><span>Roles</span></a>
    <a href="<?= e(iga_url('pages/admin/email-templates.php')) ?>" class="nav-link<?= iga_nav_active('email-templates.php', $igaCurrent) ?>"><i class="fas fa-envelope-open-text"></i><span>Email Templates</span></a>
    <a href="<?= e(iga_url('pages/admin/storage.php')) ?>" class="nav-link<?= iga_nav_active('storage.php', $igaCurrent) ?>"><i class="fas fa-hard-drive"></i><span>Storage</span></a>
    <a href="<?= e(iga_url('pages/admin/backups.php')) ?>" class="nav-link<?= iga_nav_active('backups.php', $igaCurrent) ?>"><i class="fas fa-cloud-arrow-up"></i><span>Backups</span></a>
    <a href="<?= e(iga_url('pages/admin/security-dashboard.php')) ?>" class="nav-link<?= iga_nav_active('security-dashboard.php', $igaCurrent) ?>"><i class="fas fa-shield-virus"></i><span>Security</span></a>

    <div class="nav-section">AI</div>
    <a href="<?= e(iga_url('pages/admin/ai-settings.php')) ?>" class="nav-link<?= iga_nav_active('ai-settings.php', $igaCurrent) ?>"><i class="fas fa-robot"></i><span>AI Settings</span></a>
  </nav>
  <div class="p-3 border-top border-secondary-subtle">
    <a href="<?= e(iga_url('pages/auth/logout.php')) ?>" class="nav-link text-danger"><i class="fas fa-right-from-bracket"></i><span>Logout</span></a>
  </div>
</aside>
