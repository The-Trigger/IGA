<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login();
$userId = (int) $user['id'];

$sessions = iga_fetch_all(
    'SELECT * FROM user_sessions WHERE user_id = ? ORDER BY is_current DESC, last_active DESC',
    [$userId]
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Devices — IGA Security</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" />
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
      <a href="devices.php" class="nav-link active"><i class="fas fa-laptop"></i><span>Devices</span></a>
      <a href="login-history.php" class="nav-link"><i class="fas fa-clock-rotate-left"></i><span>Login History</span></a>
      <a href="sessions.php" class="nav-link"><i class="fas fa-key"></i><span>Sessions</span></a>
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
        <nav class="breadcrumb-dash mb-0"><a href="../student/dashboard.php">Student</a> / <strong>Devices</strong></nav>
      </div>
      <button class="btn btn-iga-ghost theme-toggle" type="button" data-theme-toggle aria-label="Toggle theme"><i class="fas fa-moon"></i></button>
    </header>

    <main id="mainContent" class="iga-content">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h2 class="h4 mb-1">Device Management</h2><p class="text-muted mb-0">Review trusted devices and revoke access from unknown sessions.</p></div>
        <button class="btn btn-iga-outline btn-sm" onclick="IGA.toast('All other sessions revoked (demo)', 'success')"><i class="fas fa-ban me-1"></i> Revoke all others</button>
      </div>

      <div class="alert alert-info iga-card-static mb-4" role="status">
        <i class="fas fa-shield-halved me-2"></i>
        <strong>Backend-ready:</strong> Device fingerprinting, JWT refresh tokens, and OAuth device grants integrate with your auth API.
      </div>

      <div class="iga-card iga-card-static">
        <div class="table-responsive">
          <table class="table table-iga datatable w-100" id="devicesTable">
            <thead>
              <tr><th>Device</th><th>Browser / OS</th><th>Location</th><th>Last active</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php foreach ($sessions as $sess):
                $isCurrent = (int) $sess['is_current'] === 1;
                $isTrusted = (int) $sess['trusted'] === 1;
                $deviceIcon = str_contains(strtolower((string) $sess['device_name']), 'iphone') || str_contains(strtolower((string) $sess['device_name']), 'mobile') ? 'fa-mobile-screen' : 'fa-laptop';
                $lastActive = strtotime((string) $sess['last_active']);
                $lastLabel = (time() - $lastActive) < 300 ? 'Just now' : date('M j, Y g:i A', $lastActive);
              ?>
              <tr>
                <td><i class="fas <?= $deviceIcon ?> me-2<?= $isTrusted ? ' text-success' : ' text-danger' ?>"></i><strong><?= e($sess['device_name'] ?? 'Unknown device') ?></strong><?php if ($isCurrent): ?> <span class="badge bg-success ms-1">This device</span><?php endif; ?></td>
                <td><?= e($sess['browser_os'] ?? '—') ?></td>
                <td><?= e($sess['location'] ?? '—') ?></td>
                <td><?= e($lastLabel) ?></td>
                <td><span class="badge <?= $isTrusted ? 'bg-success' : 'bg-danger' ?>"><?= $isTrusted ? 'Trusted' : 'Suspicious' ?></span></td>
                <td><?php if ($isCurrent): ?>—<?php else: ?><button class="btn btn-sm btn-outline-danger" data-revoke>Revoke</button><?php endif; ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
  <script src="../../assets/js/main.js"></script>
  <script src="../../assets/js/components.js"></script>
  <script src="../../assets/js/dashboard.js"></script>
  <script>
    $('#devicesTable').DataTable({ order: [[3, 'desc']], pageLength: 10 });
    document.querySelectorAll('[data-revoke]').forEach(btn => {
      btn.addEventListener('click', () => {
        IGA.confirm('Revoke this device session?', 'The device will need to sign in again.').then(r => {
          if (r.isConfirmed) { btn.closest('tr').remove(); IGA.toast('Session revoked', 'success'); }
        });
      });
    });
  </script>
</body>
</html>
