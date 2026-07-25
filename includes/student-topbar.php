<?php
/**
 * Student topbar — same markup/classes as original HTML.
 */
$user = $user ?? iga_user();
$notifCount = $notifCount ?? 0;
$notifications = $notifications ?? [];
?>
<header id="igaTopbar" class="iga-topbar">
  <div class="d-flex align-items-center gap-2">
    <button id="sidebarToggle" class="btn btn-iga-ghost" type="button" aria-label="Toggle sidebar"><i class="fas fa-bars"></i></button>
    <button type="button" class="search-trigger d-none d-md-inline-flex ms-2" data-cmdk-open aria-label="Open command palette">
      <i class="fas fa-search"></i>
      <span class="label">Search or jump to…</span>
      <span class="cmdk-kbd">Ctrl K</span>
    </button>
  </div>
  <div class="d-flex align-items-center gap-2 gap-md-3">
    <div class="dropdown">
      <button class="btn btn-iga-ghost position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
        <i class="fas fa-bell"></i>
        <?php if ($notifCount > 0): ?>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.6rem;"><?= (int) $notifCount ?></span>
        <?php endif; ?>
      </button>
      <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-0" style="min-width: 300px;">
        <li class="px-3 py-2 border-bottom fw-bold small">Notifications</li>
        <?php if ($notifications): foreach ($notifications as $n): ?>
        <li><a class="dropdown-item py-2 small" href="<?= e($n['link'] ? iga_url($n['link']) : '#') ?>"><i class="fas fa-circle text-success me-2" style="font-size:0.5rem;"></i><?= e($n['title']) ?></a></li>
        <?php endforeach; else: ?>
        <li class="px-3 py-3 small text-muted">No notifications</li>
        <?php endif; ?>
      </ul>
    </div>
    <button class="btn btn-iga-ghost theme-toggle" type="button" data-theme-toggle aria-label="Toggle theme"><i class="fas fa-moon"></i></button>
    <div class="dropdown">
      <button class="btn btn-iga-ghost d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <span class="rounded-circle bg-success text-white d-grid place-items-center" style="width:36px;height:36px;font-weight:700;"><?= e(iga_initials($user)) ?></span>
        <span class="d-none d-lg-inline small fw-semibold"><?= e($user ? ($user['first_name'] . ' ' . mb_substr((string)$user['last_name'], 0, 1) . '.') : 'Guest') ?></span>
      </button>
      <ul class="dropdown-menu dropdown-menu-end shadow border-0">
        <li><a class="dropdown-item" href="<?= e(iga_url('pages/student/profile.php')) ?>"><i class="fas fa-user me-2"></i>Profile</a></li>
        <li><a class="dropdown-item" href="<?= e(iga_url('pages/student/certificates.php')) ?>"><i class="fas fa-certificate me-2"></i>Certificates</a></li>
        <li><hr class="dropdown-divider" /></li>
        <li><a class="dropdown-item" href="<?= e(iga_url('pages/auth/logout.php')) ?>"><i class="fas fa-right-from-bracket me-2"></i>Sign out</a></li>
      </ul>
    </div>
  </div>
</header>
