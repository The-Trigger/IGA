<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login();

$announcements = iga_fetch_all(
    'SELECT a.*, u.first_name, u.last_name, u.title AS author_title
     FROM announcements a
     LEFT JOIN users u ON u.id = a.author_id
     ORDER BY a.pinned DESC, a.created_at DESC'
);

$badgeColors = ['bg-danger', 'bg-success', 'bg-primary', 'bg-secondary', 'bg-warning text-dark'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Announcements — IGA Community</title>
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
    <a href="index.php" class="sidebar-brand"><span class="iga-logo">IGA</span><span class="brand-text">Community</span></a>
    <nav class="sidebar-nav" aria-label="Community navigation">
      <div class="nav-section">Explore</div>
      <a href="index.php" class="nav-link"><i class="fas fa-house"></i><span>Home</span></a>
      <a href="study-groups.php" class="nav-link"><i class="fas fa-people-group"></i><span>Study Groups</span></a>
      <a href="live-chat.php" class="nav-link"><i class="fas fa-comments"></i><span>Live Chat</span></a>
      <a href="announcements.php" class="nav-link active"><i class="fas fa-bullhorn"></i><span>Announcements</span></a>
      <a href="events.php" class="nav-link"><i class="fas fa-calendar-days"></i><span>Events</span></a>
      <a href="polls.php" class="nav-link"><i class="fas fa-square-poll-vertical"></i><span>Polls</span></a>
      <div class="nav-section">Portal</div>
      <a href="../student/dashboard.php" class="nav-link"><i class="fas fa-gauge-high"></i><span>Student Portal</span></a>
    </nav>
    <div class="p-3 border-top"><a href="../../index.php" class="nav-link"><i class="fas fa-arrow-left"></i><span>Back to site</span></a></div>
  </aside>
  <div id="sidebarBackdrop" class="sidebar-backdrop" aria-hidden="true"></div>

  <div class="iga-main">
    <header class="iga-topbar">
      <div class="d-flex align-items-center gap-2">
        <button id="sidebarToggle" class="btn btn-iga-ghost" type="button" aria-label="Toggle sidebar"><i class="fas fa-bars"></i></button>
        <nav class="breadcrumb-dash mb-0"><a href="index.php">Community</a> / <strong>Announcements</strong></nav>
      </div>
      <button class="btn btn-iga-ghost theme-toggle" type="button" data-theme-toggle aria-label="Toggle theme"><i class="fas fa-moon"></i></button>
    </header>

    <main id="mainContent" class="iga-content">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h2 class="h4 mb-1">Course Announcements</h2><p class="text-muted mb-0">Updates from instructors and platform admins.</p></div>
        <select class="form-select form-select-sm w-auto" aria-label="Filter by course">
          <option>All courses</option>
        </select>
      </div>

      <?php foreach ($announcements as $i => $ann):
        $authorName = trim(($ann['author_title'] ?? '') . ' ' . ($ann['first_name'] ?? '') . ' ' . ($ann['last_name'] ?? ''));
        if ($authorName === '') {
            $authorName = 'IGA Admin';
        }
        $badge = $badgeColors[$i % count($badgeColors)];
        $borderClass = (int) $ann['pinned'] === 1 ? ' border-start border-4 border-danger' : '';
      ?>
      <div class="iga-card iga-card-static mb-3<?= $borderClass ?>">
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
          <div>
            <?php if ((int) $ann['pinned'] === 1): ?><span class="badge bg-danger me-2">Pinned</span><?php endif; ?>
            <span class="badge <?= $badge ?>">Platform</span>
          </div>
          <small class="text-muted"><?= e(date('M j, Y', strtotime((string) $ann['created_at']))) ?> · <?= e($authorName) ?></small>
        </div>
        <h5 class="mb-2"><?= e($ann['title']) ?></h5>
        <p class="mb-0"><?= e($ann['body']) ?></p>
      </div>
      <?php endforeach; ?>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../../assets/js/main.js"></script>
  <script src="../../assets/js/components.js"></script>
  <script src="../../assets/js/dashboard.js"></script>
</body>
</html>
