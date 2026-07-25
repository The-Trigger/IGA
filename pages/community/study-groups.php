<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login();
$userId = (int) $user['id'];

$groups = iga_fetch_all(
    'SELECT sg.*,
            (SELECT COUNT(*) FROM study_group_members sgm WHERE sgm.group_id = sg.id) AS member_count,
            EXISTS(SELECT 1 FROM study_group_members sgm WHERE sgm.group_id = sg.id AND sgm.user_id = ?) AS is_member
     FROM study_groups sg
     ORDER BY sg.created_at DESC',
    [$userId]
);

$badgeColors = ['bg-success', 'bg-primary', 'bg-warning text-dark', 'bg-info', 'bg-secondary', 'bg-success'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Study Groups — IGA Community</title>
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
      <a href="study-groups.php" class="nav-link active"><i class="fas fa-people-group"></i><span>Study Groups</span></a>
      <a href="live-chat.php" class="nav-link"><i class="fas fa-comments"></i><span>Live Chat</span></a>
      <a href="announcements.php" class="nav-link"><i class="fas fa-bullhorn"></i><span>Announcements</span></a>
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
        <nav class="breadcrumb-dash mb-0"><a href="index.php">Community</a> / <strong>Study Groups</strong></nav>
      </div>
      <button class="btn btn-iga-ghost theme-toggle" type="button" data-theme-toggle aria-label="Toggle theme"><i class="fas fa-moon"></i></button>
    </header>

    <main id="mainContent" class="iga-content">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h2 class="h4 mb-1">Study Groups</h2><p class="text-muted mb-0">Find peers studying the same courses and learn together.</p></div>
        <button class="btn btn-iga" onclick="IGA.toast('Create group form opens (demo)', 'info')"><i class="fas fa-plus me-1"></i> Create group</button>
      </div>

      <div class="row g-4">
        <?php foreach ($groups as $i => $group):
          $members = (int) $group['member_count'];
          $max = (int) $group['max_members'];
          $joined = (int) $group['is_member'] === 1;
          $badge = $badgeColors[$i % count($badgeColors)];
        ?>
        <div class="col-md-6 col-xl-4">
          <div class="iga-card h-100<?= $joined ? ' border-success' : '' ?>">
            <div class="d-flex justify-content-between mb-2">
              <span class="badge <?= $joined ? 'bg-success' : $badge ?>"><?= $joined ? 'Joined' : e($group['topic'] ?? 'Study') ?></span>
              <span class="small text-muted"><?= $members ?>/<?= $max ?> members</span>
            </div>
            <h5 class="mb-2"><?= e($group['name']) ?></h5>
            <p class="small text-muted"><?= e($group['topic'] ?? 'Peer learning group') ?></p>
            <?php if (!empty($group['schedule_info'])): ?>
            <div class="d-flex gap-2 mb-3"><span class="xp-chip small"><i class="fas fa-clock"></i> <?= e($group['schedule_info']) ?></span></div>
            <?php endif; ?>
            <?php if ($joined): ?>
            <button class="btn btn-iga-outline btn-sm w-100" disabled>Already joined</button>
            <?php else: ?>
            <button class="btn btn-iga btn-sm w-100" data-join-group>Join group</button>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../../assets/js/main.js"></script>
  <script src="../../assets/js/components.js"></script>
  <script src="../../assets/js/dashboard.js"></script>
  <script>
    document.querySelectorAll('[data-join-group]').forEach(btn => {
      btn.addEventListener('click', () => {
        IGA.confirm('Join this study group?', 'You will receive calendar invites and chat access.').then(r => {
          if (r.isConfirmed) { btn.textContent = 'Joined'; btn.disabled = true; btn.classList.replace('btn-iga', 'btn-iga-outline'); IGA.toast('Welcome to the group!', 'success'); }
        });
      });
    });
  </script>
</body>
</html>
