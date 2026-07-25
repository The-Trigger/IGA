<?php
/**
 * Instructor topbar — same classes as original dashboards.
 */
$user = $user ?? iga_user();
$topbarTitle = $topbarTitle ?? 'Instructor';
$pendingBadge = $pendingBadge ?? 0;
?>
<header class="iga-topbar">
  <div class="d-flex align-items-center gap-3">
    <button id="sidebarToggle" class="btn btn-iga-ghost" type="button" aria-label="Toggle sidebar"><i class="fas fa-bars"></i></button>
    <div>
      <h1 class="h5 mb-0 fw-bold"><?= e($topbarTitle) ?></h1>
      <nav class="breadcrumb-dash mb-0" aria-label="Breadcrumb"><a href="<?= e(iga_url('index.php')) ?>">IGA</a> / <?= e($topbarTitle) ?></nav>
    </div>
  </div>
  <div class="d-flex align-items-center gap-2">
    <button class="btn btn-iga btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#aiToolPicker" aria-controls="aiToolPicker">
      <i class="fas fa-wand-magic-sparkles"></i><span class="d-none d-md-inline ms-1">AI Assist</span>
    </button>
    <button class="btn btn-iga-ghost position-relative" type="button" aria-label="Notifications"><i class="fas fa-bell"></i><?php if ($pendingBadge > 0): ?><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem"><?= (int) min(9, $pendingBadge) ?></span><?php endif; ?></button>
    <button class="theme-toggle" type="button" data-theme-toggle aria-label="Toggle dark mode"><i class="fas fa-moon"></i></button>
    <span class="d-none d-md-inline small fw-semibold"><?= e($user ? iga_full_name($user) : '') ?></span>
    <a href="<?= e(iga_url('pages/auth/logout.php')) ?>" class="btn btn-iga-ghost btn-sm" title="Sign out"><i class="fas fa-right-from-bracket"></i></a>
  </div>
</header>
