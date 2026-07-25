<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login();

$channelCount = iga_count('SELECT COUNT(*) FROM chat_channels');
$groupCount = iga_count('SELECT COUNT(*) FROM study_groups');
$eventCount = iga_count('SELECT COUNT(*) FROM community_events WHERE starts_at >= NOW()');
$pollCount = iga_count("SELECT COUNT(*) FROM polls WHERE status = 'open'");

$channels = iga_fetch_all(
    'SELECT cc.*,
            (SELECT COUNT(*) FROM chat_messages cm WHERE cm.channel_id = cc.id) AS msg_count,
            (SELECT COUNT(DISTINCT cm.user_id) FROM chat_messages cm WHERE cm.channel_id = cc.id AND cm.created_at >= DATE_SUB(NOW(), INTERVAL 1 DAY)) AS online_est
     FROM chat_channels cc
     ORDER BY msg_count DESC
     LIMIT 4'
);

$announcements = iga_fetch_all(
    'SELECT a.*, u.first_name, u.last_name
     FROM announcements a
     LEFT JOIN users u ON u.id = a.author_id
     ORDER BY a.pinned DESC, a.created_at DESC
     LIMIT 2'
);

$nextEvent = iga_fetch_one(
    'SELECT * FROM community_events WHERE starts_at >= NOW() ORDER BY starts_at ASC LIMIT 1'
);

$forumThreads = iga_fetch_all(
    'SELECT ft.*, c.title AS course_title
     FROM forum_threads ft
     LEFT JOIN courses c ON c.id = ft.course_id
     ORDER BY ft.created_at DESC
     LIMIT 3'
);

$memberOnline = iga_count("SELECT COUNT(*) FROM users WHERE status = 'active'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Community — IGA</title>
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
    <a href="index.php" class="sidebar-brand">
      <span class="iga-logo">IGA</span>
      <span class="brand-text">Community</span>
    </a>
    <nav class="sidebar-nav" aria-label="Community navigation">
      <div class="nav-section">Explore</div>
      <a href="index.php" class="nav-link active"><i class="fas fa-house"></i><span>Home</span></a>
      <a href="study-groups.php" class="nav-link"><i class="fas fa-people-group"></i><span>Study Groups</span></a>
      <a href="live-chat.php" class="nav-link"><i class="fas fa-comments"></i><span>Live Chat</span></a>
      <a href="announcements.php" class="nav-link"><i class="fas fa-bullhorn"></i><span>Announcements</span></a>
      <a href="events.php" class="nav-link"><i class="fas fa-calendar-days"></i><span>Events</span></a>
      <a href="polls.php" class="nav-link"><i class="fas fa-square-poll-vertical"></i><span>Polls</span></a>
      <div class="nav-section">Portal</div>
      <a href="../student/dashboard.php" class="nav-link"><i class="fas fa-gauge-high"></i><span>Student Portal</span></a>
      <a href="../student/forums.php" class="nav-link"><i class="fas fa-message"></i><span>Forums</span></a>
    </nav>
    <div class="p-3 border-top">
      <a href="../../index.php" class="nav-link"><i class="fas fa-arrow-left"></i><span>Back to site</span></a>
    </div>
  </aside>
  <div id="sidebarBackdrop" class="sidebar-backdrop" aria-hidden="true"></div>

  <div class="iga-main">
    <header class="iga-topbar">
      <div class="d-flex align-items-center gap-2">
        <button id="sidebarToggle" class="btn btn-iga-ghost" type="button" aria-label="Toggle sidebar"><i class="fas fa-bars"></i></button>
        <nav class="breadcrumb-dash mb-0"><a href="../student/dashboard.php">Student</a> / <strong>Community</strong></nav>
      </div>
      <div class="d-flex align-items-center gap-2">
        <button class="btn btn-iga-ghost theme-toggle" type="button" data-theme-toggle aria-label="Toggle theme"><i class="fas fa-moon"></i></button>
        <a href="live-chat.php" class="btn btn-iga btn-sm"><i class="fas fa-comment-dots me-1"></i> Join chat</a>
      </div>
    </header>

    <main id="mainContent" class="iga-content">
      <div class="welcome-card mb-4">
        <div class="row align-items-center">
          <div class="col-lg-8">
            <h2 class="mb-2">IGA Community Hub</h2>
            <p class="mb-0 opacity-90">Connect with peers, join study groups, and stay updated on course announcements and events.</p>
          </div>
          <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
            <span class="xp-chip"><i class="fas fa-users"></i> <?= number_format($memberOnline) ?> members active</span>
          </div>
        </div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card"><div class="stat-icon"><i class="fas fa-hashtag"></i></div><p class="stat-value"><?= $channelCount ?></p><p class="stat-label">Active channels</p></div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card"><div class="stat-icon gold"><i class="fas fa-people-group"></i></div><p class="stat-value"><?= $groupCount ?></p><p class="stat-label">Study groups</p></div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card"><div class="stat-icon"><i class="fas fa-calendar-check"></i></div><p class="stat-value"><?= $eventCount ?></p><p class="stat-label">Upcoming events</p></div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card"><div class="stat-icon gold"><i class="fas fa-square-poll-vertical"></i></div><p class="stat-value"><?= $pollCount ?></p><p class="stat-label">Active polls</p></div>
        </div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-8">
          <div class="iga-card iga-card-static">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="mb-0"><i class="fas fa-hashtag text-success me-2"></i>Popular Channels</h5>
              <a href="live-chat.php" class="btn btn-sm btn-iga-outline">View all</a>
            </div>
            <div class="row g-3">
              <?php foreach ($channels as $ch):
                $online = (int) ($ch['online_est'] ?? 0);
                $isLive = $online >= 2;
              ?>
              <div class="col-md-6">
                <div class="tool-tile text-start h-100">
                  <div class="d-flex justify-content-between"><h6 class="mb-1">#<?= e($ch['slug']) ?></h6><?php if ($isLive): ?><span class="badge bg-success">Live</span><?php else: ?><span class="badge bg-secondary">Quiet</span><?php endif; ?></div>
                  <p class="small text-muted mb-2"><?= e($ch['description'] ?? $ch['name']) ?></p>
                  <span class="small text-muted"><i class="fas fa-user me-1"></i><?= max(1, $online) ?> online</span>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="iga-card iga-card-static mb-4">
            <h5 class="mb-3"><i class="fas fa-bullhorn text-warning me-2"></i>Latest Announcements</h5>
            <?php foreach ($announcements as $i => $ann):
              $ago = time() - strtotime((string) $ann['created_at']);
              $agoLabel = $ago < 86400 ? max(1, (int) floor($ago / 3600)) . 'h ago' : (int) floor($ago / 86400) . 'd ago';
            ?>
            <div class="notif-item"><span class="notif-dot<?= $i > 0 ? ' read' : '' ?>"></span><div><strong class="small"><?= e($ann['title']) ?></strong><p class="small text-muted mb-0"><?= e(mb_strimwidth(strip_tags((string) $ann['body']), 0, 40, '…')) ?> · <?= e($agoLabel) ?></p></div></div>
            <?php endforeach; ?>
            <a href="announcements.php" class="btn btn-sm btn-iga-outline mt-2">All announcements</a>
          </div>
          <div class="iga-card iga-card-static">
            <h5 class="mb-3"><i class="fas fa-calendar text-success me-2"></i>Next Event</h5>
            <?php if ($nextEvent): ?>
            <p class="fw-semibold mb-1"><?= e($nextEvent['title']) ?></p>
            <p class="small text-muted mb-3"><?= e(date('M j', strtotime((string) $nextEvent['starts_at']))) ?> · <?= e(date('g:i A', strtotime((string) $nextEvent['starts_at']))) ?> · <?= (int) $nextEvent['is_online'] === 1 ? 'Virtual' : e($nextEvent['location'] ?? 'In person') ?></p>
            <?php else: ?>
            <p class="text-muted small mb-3">No upcoming events scheduled.</p>
            <?php endif; ?>
            <a href="events.php" class="btn btn-sm btn-iga">View events</a>
          </div>
        </div>
      </div>

      <div class="iga-card iga-card-static">
        <h5 class="mb-3"><i class="fas fa-table-columns text-success me-2"></i>Discussion Boards Overview</h5>
        <div class="table-responsive">
          <table class="table table-iga align-middle mb-0">
            <thead><tr><th>Board</th><th>Course</th><th>Topics</th><th>Last activity</th><th></th></tr></thead>
            <tbody>
              <?php foreach ($forumThreads as $thread):
                $ago = time() - strtotime((string) $thread['created_at']);
                $activity = $ago < 3600 ? max(1, (int) floor($ago / 60)) . ' min ago' : (int) floor($ago / 3600) . ' hr ago';
              ?>
              <tr>
                <td><strong><?= e($thread['title']) ?></strong></td>
                <td><?= e($thread['course_title'] ?? 'General') ?></td>
                <td><?= (int) $thread['replies_count'] + 1 ?></td>
                <td><?= e($activity) ?></td>
                <td><a href="../student/forums.php" class="btn btn-sm btn-iga-outline">Open</a></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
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
