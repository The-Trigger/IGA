<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login();
$userId = (int) $user['id'];

$channels = iga_fetch_all('SELECT * FROM chat_channels ORDER BY name ASC');
$activeChannelId = isset($_GET['channel']) ? (int) $_GET['channel'] : ((int) ($channels[0]['id'] ?? 0));
$activeChannel = null;
foreach ($channels as $ch) {
    if ((int) $ch['id'] === $activeChannelId) {
        $activeChannel = $ch;
        break;
    }
}
if (!$activeChannel && $channels !== []) {
    $activeChannel = $channels[0];
    $activeChannelId = (int) $activeChannel['id'];
}

$messages = $activeChannelId > 0 ? iga_fetch_all(
    'SELECT cm.*, u.first_name, u.last_name, u.avatar_initials
     FROM chat_messages cm
     JOIN users u ON u.id = cm.user_id
     WHERE cm.channel_id = ?
     ORDER BY cm.created_at DESC
     LIMIT 20',
    [$activeChannelId]
) : [];
$messages = array_reverse($messages);

$onlineCount = iga_count(
    'SELECT COUNT(DISTINCT user_id) FROM chat_messages WHERE channel_id = ? AND created_at >= DATE_SUB(NOW(), INTERVAL 1 DAY)',
    [$activeChannelId > 0 ? $activeChannelId : 0]
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Live Chat — IGA Community</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="../../assets/css/variables.css" />
  <link rel="stylesheet" href="../../assets/css/main.css" />
  <link rel="stylesheet" href="../../assets/css/dashboard.css" />
  <link rel="stylesheet" href="../../assets/css/dark-mode.css" />
  <style>
    .chat-channels { max-height: calc(100vh - 220px); overflow-y: auto; }
    .chat-messages { height: 420px; overflow-y: auto; background: var(--iga-surface-alt, #f8faf9); border-radius: 12px; padding: 1rem; }
    .chat-msg { margin-bottom: .75rem; }
    .chat-msg .sender { font-weight: 600; font-size: .85rem; }
    .chat-msg .time { font-size: .7rem; color: var(--bs-secondary); margin-left: .5rem; }
    .chat-msg .body { font-size: .9rem; margin-top: .15rem; }
    .chat-msg.self { text-align: right; }
    .chat-msg.self .body { background: rgba(25,135,84,.12); display: inline-block; padding: .5rem .75rem; border-radius: 12px 12px 0 12px; }
  </style>
</head>
<body class="dashboard-body">
  <a class="visually-hidden-focusable" href="#mainContent">Skip to content</a>
  <aside id="igaSidebar" class="iga-sidebar">
    <a href="index.php" class="sidebar-brand"><span class="iga-logo">IGA</span><span class="brand-text">Community</span></a>
    <nav class="sidebar-nav" aria-label="Community navigation">
      <div class="nav-section">Explore</div>
      <a href="index.php" class="nav-link"><i class="fas fa-house"></i><span>Home</span></a>
      <a href="study-groups.php" class="nav-link"><i class="fas fa-people-group"></i><span>Study Groups</span></a>
      <a href="live-chat.php" class="nav-link active"><i class="fas fa-comments"></i><span>Live Chat</span></a>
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
        <nav class="breadcrumb-dash mb-0"><a href="index.php">Community</a> / <strong>Live Chat</strong></nav>
      </div>
      <div class="d-flex align-items-center gap-2">
        <span class="badge bg-success"><i class="fas fa-circle" style="font-size:.4rem"></i> <?= max(1, $onlineCount) ?> online</span>
        <button class="btn btn-iga-ghost theme-toggle" type="button" data-theme-toggle aria-label="Toggle theme"><i class="fas fa-moon"></i></button>
      </div>
    </header>

    <main id="mainContent" class="iga-content">
      <div class="row g-4">
        <div class="col-lg-3">
          <div class="iga-card iga-card-static h-100">
            <h6 class="mb-3">Channels</h6>
            <div class="chat-channels list-group list-group-flush">
              <?php foreach ($channels as $ch):
                $isActive = (int) $ch['id'] === $activeChannelId;
              ?>
              <a href="live-chat.php?channel=<?= (int) $ch['id'] ?>" class="list-group-item list-group-item-action border-0 px-0<?= $isActive ? ' active' : '' ?>"><i class="fas fa-hashtag me-2<?= $isActive ? ' text-success' : ' text-muted' ?>"></i><?= e($ch['slug']) ?></a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <div class="col-lg-9">
          <div class="iga-card iga-card-static">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="mb-0"><i class="fas fa-hashtag text-success me-1"></i> <?= e($activeChannel['slug'] ?? 'general') ?></h5>
              <button class="btn btn-sm btn-iga-outline" onclick="IGA.toast('Channel info (demo)', 'info')"><i class="fas fa-info-circle"></i></button>
            </div>
            <div class="chat-messages" id="communityChat">
              <?php foreach ($messages as $msg):
                $isSelf = (int) $msg['user_id'] === $userId;
                $sender = trim(($msg['first_name'] ?? '') . ' ' . mb_substr((string) ($msg['last_name'] ?? ''), 0, 1) . '.');
                if ($sender === '.') {
                    $sender = $msg['avatar_initials'] ?? 'User';
                }
              ?>
              <div class="chat-msg<?= $isSelf ? ' self' : '' ?>">
                <span class="sender"><?= $isSelf ? 'You' : e($sender) ?></span>
                <span class="time"><?= e(date('g:i A', strtotime((string) $msg['created_at']))) ?></span>
                <div class="body"><?= e($msg['body']) ?></div>
              </div>
              <?php endforeach; ?>
            </div>
            <form class="mt-3 d-flex gap-2" id="communityChatForm">
              <input type="text" class="form-control" id="communityChatInput" placeholder="Message #<?= e($activeChannel['slug'] ?? 'general') ?>…" autocomplete="off" />
              <button type="submit" class="btn btn-iga"><i class="fas fa-paper-plane"></i></button>
            </form>
            <p class="small text-muted mt-2 mb-0"><i class="fas fa-plug me-1"></i>WebSocket backend-ready — connect to your real-time service for live messaging.</p>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../../assets/js/main.js"></script>
  <script src="../../assets/js/components.js"></script>
  <script src="../../assets/js/dashboard.js"></script>
  <script>
    document.getElementById('communityChatForm').addEventListener('submit', e => {
      e.preventDefault();
      const input = document.getElementById('communityChatInput');
      const text = input.value.trim();
      if (!text) return;
      const box = document.getElementById('communityChat');
      const div = document.createElement('div');
      div.className = 'chat-msg self';
      div.innerHTML = '<span class="sender">You</span><span class="time">Now</span><div class="body"></div>';
      div.querySelector('.body').textContent = text;
      box.appendChild(div);
      box.scrollTop = box.scrollHeight;
      input.value = '';
    });
  </script>
</body>
</html>
