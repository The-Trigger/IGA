<?php
/**
 * Admin topbar — same classes as original dashboards.
 */
$user = $user ?? iga_user();
$topbarTitle = $topbarTitle ?? 'Admin';
?>
<header class="iga-topbar">
  <div class="d-flex align-items-center gap-3">
    <button class="btn btn-iga-ghost" type="button" id="sidebarToggle" aria-label="Toggle sidebar"><i class="fas fa-bars"></i></button>
    <nav class="breadcrumb-dash mb-0" aria-label="Breadcrumb">
      <span class="text-muted">Admin</span> / <strong><?= e($topbarTitle) ?></strong>
    </nav>
  </div>
  <div class="d-flex align-items-center gap-2">
    <button class="theme-toggle" type="button" data-theme-toggle aria-label="Toggle dark mode"><i class="fas fa-moon"></i></button>
    <div class="dropdown">
      <button class="btn btn-iga-ghost dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-user-shield me-1"></i> <?= e($user['first_name'] ?? 'Admin') ?>
      </button>
      <ul class="dropdown-menu dropdown-menu-end">
        <li><a class="dropdown-item" href="<?= e(iga_url('pages/admin/settings.php')) ?>"><i class="fas fa-gear me-2"></i>Settings</a></li>
        <li><hr class="dropdown-divider" /></li>
        <li><a class="dropdown-item text-danger" href="<?= e(iga_url('pages/auth/logout.php')) ?>"><i class="fas fa-right-from-bracket me-2"></i>Logout</a></li>
      </ul>
    </div>
  </div>
</header>
