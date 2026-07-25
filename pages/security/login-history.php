<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login();
$userId = (int) $user['id'];

$loginHistory = iga_fetch_all(
    'SELECT * FROM login_history WHERE user_id = ? ORDER BY created_at DESC',
    [$userId]
);

function iga_auth_method_badge(string $method): string
{
    return match ($method) {
        '2fa' => 'bg-primary',
        'oauth', 'oauth_google', 'oauth_github' => 'bg-info',
        'jwt', 'jwt_refresh' => 'bg-secondary',
        default => 'bg-primary',
    };
}

function iga_auth_method_label(string $method): string
{
    return match ($method) {
        '2fa' => 'Password + 2FA',
        'oauth_google' => 'OAuth Google',
        'oauth_github' => 'OAuth GitHub',
        'jwt_refresh' => 'JWT Refresh',
        default => ucfirst($method),
    };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login History — IGA Security</title>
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
      <a href="devices.php" class="nav-link"><i class="fas fa-laptop"></i><span>Devices</span></a>
      <a href="login-history.php" class="nav-link active"><i class="fas fa-clock-rotate-left"></i><span>Login History</span></a>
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
        <nav class="breadcrumb-dash mb-0"><a href="../student/dashboard.php">Student</a> / <strong>Login History</strong></nav>
      </div>
      <button class="btn btn-iga-ghost theme-toggle" type="button" data-theme-toggle aria-label="Toggle theme"><i class="fas fa-moon"></i></button>
    </header>

    <main id="mainContent" class="iga-content">
      <div class="mb-4">
        <h2 class="h4 mb-1">Login History</h2>
        <p class="text-muted mb-0">Recent sign-in attempts and authentication methods used.</p>
      </div>

      <div class="iga-card iga-card-static">
        <div class="table-responsive">
          <table class="table table-iga datatable w-100" id="loginHistoryTable">
            <thead>
              <tr><th>Date &amp; Time</th><th>Method</th><th>IP Address</th><th>Location</th><th>Device</th><th>Status</th></tr>
            </thead>
            <tbody>
              <?php foreach ($loginHistory as $row):
                $method = (string) ($row['auth_method'] ?? 'password');
                $status = (string) ($row['status'] ?? 'success');
                $statusBadge = match ($status) {
                    'success' => 'bg-success',
                    'blocked' => 'bg-danger',
                    default => 'bg-danger',
                };
              ?>
              <tr>
                <td><?= e(date('Y-m-d H:i:s', strtotime((string) $row['created_at']))) ?></td>
                <td><span class="badge <?= iga_auth_method_badge($method) ?>"><?= e(iga_auth_method_label($method)) ?></span></td>
                <td><?= e($row['ip_address'] ?? '—') ?></td>
                <td><?= e($row['location'] ?? 'Unknown') ?></td>
                <td><?= e($row['user_agent'] ?? ($row['device_label'] ?? 'Unknown')) ?></td>
                <td><span class="badge <?= $statusBadge ?>"><?= e(ucfirst($status)) ?></span></td>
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
  <script>$('#loginHistoryTable').DataTable({ order: [[0, 'desc']], pageLength: 10 });</script>
</body>
</html>
