<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login();

$polls = iga_fetch_all(
    'SELECT p.*,
            (SELECT SUM(votes_count) FROM poll_options po WHERE po.poll_id = p.id) AS total_votes
     FROM polls p
     ORDER BY p.status ASC, p.created_at DESC'
);

$pollOptions = [];
foreach ($polls as $poll) {
    $pollOptions[(int) $poll['id']] = iga_fetch_all(
        'SELECT * FROM poll_options WHERE poll_id = ? ORDER BY votes_count DESC',
        [(int) $poll['id']]
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Polls — IGA Community</title>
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
      <a href="announcements.php" class="nav-link"><i class="fas fa-bullhorn"></i><span>Announcements</span></a>
      <a href="events.php" class="nav-link"><i class="fas fa-calendar-days"></i><span>Events</span></a>
      <a href="polls.php" class="nav-link active"><i class="fas fa-square-poll-vertical"></i><span>Polls</span></a>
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
        <nav class="breadcrumb-dash mb-0"><a href="index.php">Community</a> / <strong>Polls</strong></nav>
      </div>
      <button class="btn btn-iga-ghost theme-toggle" type="button" data-theme-toggle aria-label="Toggle theme"><i class="fas fa-moon"></i></button>
    </header>

    <main id="mainContent" class="iga-content">
      <div class="mb-4">
        <h2 class="h4 mb-1">Community Polls</h2>
        <p class="text-muted mb-0">Vote on topics that shape study sessions and platform features.</p>
      </div>

      <div class="row g-4">
        <?php foreach ($polls as $poll):
          $pollId = (int) $poll['id'];
          $options = $pollOptions[$pollId] ?? [];
          $totalVotes = max(1, (int) ($poll['total_votes'] ?? 0));
          $isOpen = ($poll['status'] ?? '') === 'open';
        ?>
        <div class="col-lg-6">
          <div class="iga-card iga-card-static h-100<?= !$isOpen ? ' opacity-75' : '' ?>">
            <div class="d-flex justify-content-between mb-2">
              <span class="badge <?= $isOpen ? 'bg-success' : 'bg-secondary' ?>"><?= $isOpen ? 'Active' : 'Closed' ?></span>
              <small class="text-muted"><?= $isOpen ? 'Open poll' : 'Ended ' . e(date('M j', strtotime((string) $poll['created_at']))) ?></small>
            </div>
            <h5 class="mb-3"><?= e($poll['question']) ?></h5>
            <?php if ($isOpen): ?>
            <div class="d-grid gap-2">
              <?php foreach ($options as $opt):
                $pct = round(((int) $opt['votes_count'] / $totalVotes) * 100);
              ?>
              <button class="btn btn-outline-secondary text-start vote-btn" data-poll="<?= e($poll['question']) ?>" data-option="<?= e($opt['option_text']) ?>"><?= e($opt['option_text']) ?> — <?= $pct ?>%</button>
              <?php endforeach; ?>
            </div>
            <?php else: ?>
            <?php foreach ($options as $opt):
              $pct = round(((int) $opt['votes_count'] / $totalVotes) * 100);
            ?>
            <div class="mb-2">
              <div class="d-flex justify-content-between small"><span><?= e($opt['option_text']) ?></span><span><?= $pct ?>%</span></div>
              <div class="progress" style="height:8px"><div class="progress-bar bg-success" style="width:<?= $pct ?>%"></div></div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
            <p class="small text-muted mt-3 mb-0"><i class="fas fa-users me-1"></i><?= (int) $poll['total_votes'] ?> votes · Platform-wide</p>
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
    document.querySelectorAll('.vote-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const option = btn.dataset.option;
        Swal.fire({
          title: 'Confirm your vote',
          html: 'You selected: <strong>' + option + '</strong>',
          icon: 'question',
          showCancelButton: true,
          confirmButtonText: 'Submit vote',
          confirmButtonColor: '#198754',
          cancelButtonText: 'Cancel'
        }).then(r => {
          if (r.isConfirmed) {
            Swal.fire({ title: 'Vote recorded!', text: 'Thanks for participating.', icon: 'success', timer: 2000, showConfirmButton: false });
            btn.closest('.d-grid').querySelectorAll('.vote-btn').forEach(b => { b.disabled = true; b.classList.add('active'); });
          }
        });
      });
    });
  </script>
</body>
</html>
