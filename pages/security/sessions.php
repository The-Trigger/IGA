<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login();
$userId = (int) $user['id'];

$sessions = iga_fetch_all(
    'SELECT * FROM user_sessions WHERE user_id = ? ORDER BY is_current DESC, last_active DESC',
    [$userId]
);

$activeCount = count($sessions);
$twoFactor = (int) ($user['two_factor_enabled'] ?? 0) === 1 ? 'Enabled' : 'Disabled';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sessions — IGA Security</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="../../assets/css/variables.css" />
  <link rel="stylesheet" href="../../assets/css/main.css" />
  <link rel="stylesheet" href="../../assets/css/dashboard.css" />
  <link rel="stylesheet" href="../../assets/css/dark-mode.css" />
</head>
<body class="dashboard-body">
  <a class="visually-hidden-focusable" href="#mainContent">Skip to content</a>
  <aside id="igaSidebar" class="iga-sidebar">
    <a href="devices.php" class="sidebar-brand"><span class="iga-logo">IGA</span><span class="brand-text">Security</span></a>
    <nav class="sidebar-nav" aria-label="Security navigation">
      <div class="nav-section">Account Security</div>
      <a href="devices.php" class="nav-link"><i class="fas fa-laptop"></i><span>Devices</span></a>
      <a href="login-history.php" class="nav-link"><i class="fas fa-clock-rotate-left"></i><span>Login History</span></a>
      <a href="sessions.php" class="nav-link active"><i class="fas fa-key"></i><span>Sessions</span></a>
      <div class="nav-section">Portal</div>
      <a href="../student/dashboard.php" class="nav-link"><i class="fas fa-gauge-high"></i><span>Student Portal</span></a>
      <a href="../student/profile.php" class="nav-link"><i class="fas fa-user-gear"></i><span>Profile</span></a>
      <a href="../auth/two-factor.php" class="nav-link"><i class="fas fa-shield-halved"></i><span>Two-Factor Auth</span></a>
    </nav>
    <div class="p-3 border-top"><a href="../../index.php" class="nav-link"><i class="fas fa-arrow-left"></i><span>Back to site</span></a></div>
  </aside>
  <div id="sidebarBackdrop" class="sidebar-backdrop" aria-hidden="true"></div>

  <div class="iga-main">
    <header class="iga-topbar">
      <div class="d-flex align-items-center gap-2">
        <button id="sidebarToggle" class="btn btn-iga-ghost" type="button" aria-label="Toggle sidebar"><i class="fas fa-bars"></i></button>
        <nav class="breadcrumb-dash mb-0"><a href="../student/dashboard.php">Student</a> / <strong>Sessions</strong></nav>
      </div>
      <button class="btn btn-iga-ghost theme-toggle" type="button" data-theme-toggle aria-label="Toggle theme"><i class="fas fa-moon"></i></button>
    </header>

    <main id="mainContent" class="iga-content">
      <div class="mb-4">
        <h2 class="h4 mb-1">Active Sessions</h2>
        <p class="text-muted mb-0">Manage your current login sessions and security preferences.</p>
      </div>

      <div class="alert alert-warning iga-card-static mb-4" role="alert">
        <div class="d-flex align-items-start gap-2">
          <i class="fas fa-hourglass-half mt-1"></i>
          <div>
            <strong>Session timeout:</strong> Your session expires after <strong>30 minutes</strong> of inactivity. JWT access tokens refresh automatically; idle timeout triggers re-authentication.
          </div>
        </div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-md-4">
          <div class="stat-card iga-card-static h-100">
            <div class="stat-icon"><i class="fas fa-key"></i></div>
            <p class="stat-value"><?= $activeCount ?></p>
            <p class="stat-label">Active sessions</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-card iga-card-static h-100">
            <div class="stat-icon gold"><i class="fas fa-shield-halved"></i></div>
            <p class="stat-value"><?= e($twoFactor) ?></p>
            <p class="stat-label">Two-factor auth</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-card iga-card-static h-100">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <p class="stat-value">30m</p>
            <p class="stat-label">Until timeout</p>
          </div>
        </div>
      </div>

      <div class="iga-card iga-card-static mb-4">
        <h5 class="mb-3">Current Sessions</h5>
        <div class="list-group list-group-flush">
          <?php foreach ($sessions as $i => $sess):
            $isCurrent = (int) $sess['is_current'] === 1;
            $deviceIcon = str_contains(strtolower((string) $sess['device_name']), 'iphone') || str_contains(strtolower((string) $sess['device_name']), 'mobile') ? 'fa-mobile-screen' : 'fa-laptop';
            $started = date('g:i A', strtotime((string) $sess['last_active']));
          ?>
          <div class="list-group-item px-0 d-flex justify-content-between align-items-center border-0<?= $i < count($sessions) - 1 ? ' border-bottom' : '' ?>">
            <div>
              <div class="fw-semibold"><i class="fas <?= $deviceIcon ?><?= $isCurrent ? ' text-success' : '' ?> me-2"></i><?= e($sess['device_name'] ?? 'Device') ?> — <?= e(explode('/', (string) ($sess['browser_os'] ?? 'Browser'))[0] ?? 'Browser') ?><?php if ($isCurrent): ?> <span class="badge bg-success ms-1">Current</span><?php endif; ?></div>
              <small class="text-muted"><?= e(ucfirst((string) ($sess['auth_method'] ?? 'password'))) ?> · <?= e($sess['location'] ?? 'Unknown') ?> · Started <?= e($started) ?></small>
            </div>
            <?php if ($isCurrent): ?>
            <span class="badge bg-success">Active</span>
            <?php else: ?>
            <button class="btn btn-sm btn-outline-danger" onclick="IGA.toast('Session terminated (demo)', 'success')">End session</button>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="iga-card iga-card-static">
        <h5 class="mb-3"><i class="fas fa-plug text-success me-2"></i>Backend Integration Notes</h5>
        <ul class="small mb-0">
          <li class="mb-2"><strong>JWT:</strong> Short-lived access tokens (15 min) with refresh token rotation stored in httpOnly cookies.</li>
          <li class="mb-2"><strong>OAuth 2.0:</strong> Google, GitHub, and Microsoft identity providers supported via PKCE flow.</li>
          <li class="mb-2"><strong>2FA:</strong> TOTP (authenticator app) and SMS backup codes — enforce on sensitive actions.</li>
          <li><strong>Session store:</strong> Redis-backed session registry for instant revocation across devices.</li>
        </ul>
      </div>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../../assets/js/main.js"></script>
  <script src="../../assets/js/components.js"></script>
  <script src="../../assets/js/dashboard.js"></script>
</body>
</html>
