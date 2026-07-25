<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login();
$userId = (int) $user['id'];

$events = iga_fetch_all(
    'SELECT ce.*,
            (SELECT COUNT(*) FROM event_rsvps er WHERE er.event_id = ce.id AND er.status = \'going\') AS rsvp_count,
            (SELECT er.status FROM event_rsvps er WHERE er.event_id = ce.id AND er.user_id = ? LIMIT 1) AS user_rsvp
     FROM community_events ce
     ORDER BY ce.starts_at ASC',
    [$userId]
);

$dateColors = ['bg-success', 'bg-warning text-dark', 'bg-primary', 'bg-info', 'bg-secondary'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Events — IGA Community</title>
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
      <a href="events.php" class="nav-link active"><i class="fas fa-calendar-days"></i><span>Events</span></a>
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
        <nav class="breadcrumb-dash mb-0"><a href="index.php">Community</a> / <strong>Events</strong></nav>
      </div>
      <div class="d-flex align-items-center gap-2">
        <div class="btn-group btn-group-sm" role="group" aria-label="View mode">
          <button type="button" class="btn btn-iga active" id="viewList"><i class="fas fa-list"></i></button>
          <button type="button" class="btn btn-iga-outline" id="viewGrid"><i class="fas fa-grip"></i></button>
        </div>
        <button class="btn btn-iga-ghost theme-toggle" type="button" data-theme-toggle aria-label="Toggle theme"><i class="fas fa-moon"></i></button>
      </div>
    </header>

    <main id="mainContent" class="iga-content">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h2 class="h4 mb-1">Community Events</h2><p class="text-muted mb-0">Workshops, hack nights, and live sessions.</p></div>
        <button class="btn btn-iga btn-sm" onclick="IGA.toast('Add to calendar (demo)', 'success')"><i class="fas fa-calendar-plus me-1"></i> Sync calendar</button>
      </div>

      <div id="eventsListView">
        <?php foreach ($events as $i => $event):
          $start = strtotime((string) $event['starts_at']);
          $dayNum = date('j', $start);
          $month = date('M', $start);
          $color = $dateColors[$i % count($dateColors)];
          $location = (int) $event['is_online'] === 1 ? 'Virtual' : ($event['location'] ?? 'In person');
          $registered = ($event['user_rsvp'] ?? '') === 'going';
        ?>
        <div class="iga-card iga-card-static mb-3">
          <div class="row align-items-center g-3">
            <div class="col-auto text-center">
              <div class="rounded <?= $color ?> px-3 py-2"><div class="fw-bold fs-4"><?= e($dayNum) ?></div><div class="small text-uppercase"><?= e($month) ?></div></div>
            </div>
            <div class="col">
              <h5 class="mb-1"><?= e($event['title']) ?></h5>
              <p class="small text-muted mb-1"><i class="fas fa-clock me-1"></i><?= e(date('g:i A', $start)) ?> · <?= e($location) ?> · <?= (int) $event['rsvp_count'] ?> going</p>
              <p class="small mb-0"><?= e(mb_strimwidth(strip_tags((string) ($event['description'] ?? '')), 0, 120, '…')) ?></p>
            </div>
            <div class="col-auto">
              <?php if ($registered): ?>
              <button class="btn btn-iga-outline btn-sm" disabled>Registered</button>
              <?php else: ?>
              <button class="btn btn-iga btn-sm" data-rsvp>RSVP</button>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div id="eventsGridView" class="row g-4 d-none">
        <?php foreach ($events as $i => $event):
          $start = strtotime((string) $event['starts_at']);
          $colorClass = ['text-success', 'text-warning', 'text-primary'][$i % 3];
          $registered = ($event['user_rsvp'] ?? '') === 'going';
        ?>
        <div class="col-md-6 col-lg-4">
          <div class="iga-card h-100 text-center p-4">
            <div class="display-6 <?= $colorClass ?> fw-bold"><?= e(date('j', $start)) ?></div>
            <div class="text-muted small mb-2"><?= e(date('F Y', $start)) ?></div>
            <h6><?= e($event['title']) ?></h6>
            <p class="small text-muted"><?= e(date('g A', $start)) ?> · <?= (int) $event['is_online'] === 1 ? 'Virtual' : 'In person' ?></p>
            <?php if ($registered): ?>
            <span class="badge bg-success">Registered</span>
            <?php else: ?>
            <button class="btn btn-sm btn-iga" data-rsvp>RSVP</button>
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
    document.getElementById('viewList').addEventListener('click', () => {
      document.getElementById('eventsListView').classList.remove('d-none');
      document.getElementById('eventsGridView').classList.add('d-none');
      document.getElementById('viewList').classList.replace('btn-iga-outline', 'btn-iga');
      document.getElementById('viewGrid').classList.replace('btn-iga', 'btn-iga-outline');
    });
    document.getElementById('viewGrid').addEventListener('click', () => {
      document.getElementById('eventsGridView').classList.remove('d-none');
      document.getElementById('eventsListView').classList.add('d-none');
      document.getElementById('viewGrid').classList.replace('btn-iga-outline', 'btn-iga');
      document.getElementById('viewList').classList.replace('btn-iga', 'btn-iga-outline');
    });
    document.querySelectorAll('[data-rsvp]').forEach(btn => {
      btn.addEventListener('click', () => IGA.confirm('RSVP to this event?', 'You will receive a calendar invite.').then(r => {
        if (r.isConfirmed) { btn.textContent = 'Registered'; btn.disabled = true; btn.classList.replace('btn-iga', 'btn-iga-outline'); IGA.toast('RSVP confirmed!', 'success'); }
      }));
    });
  </script>
</body>
</html>
