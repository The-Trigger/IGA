<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('instructor');
$igaCurrent = 'live.php';
$iid = (int) $user['id'];
$pdo = iga_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'schedule') {
        $title = trim((string) ($_POST['title'] ?? ''));
        $courseId = (int) ($_POST['course_id'] ?? 0) ?: null;
        $date = trim((string) ($_POST['date'] ?? ''));
        $time = trim((string) ($_POST['time'] ?? ''));
        if ($title === '' || $date === '' || $time === '') {
            iga_flash('error', 'Title, date, and time are required.');
            iga_redirect_instructor('pages/instructor/live.php');
        }
        if ($courseId && !iga_instructor_owns_course($courseId, $iid)) {
            iga_flash('error', 'Invalid course.');
            iga_redirect_instructor('pages/instructor/live.php');
        }
        $startsAt = date('Y-m-d H:i:s', strtotime($date . ' ' . $time));
        $pdo->prepare(
            'INSERT INTO live_sessions (instructor_id, course_id, title, starts_at, status) VALUES (?, ?, ?, ?, ?)'
        )->execute([$iid, $courseId, $title, $startsAt, 'scheduled']);
        iga_flash('success', 'Live class scheduled.');
        iga_redirect_instructor('pages/instructor/live.php');
    }
    iga_flash('error', 'Unknown action.');
    iga_redirect_instructor('pages/instructor/live.php');
}

$sessions = iga_fetch_all(
    'SELECT ls.*, c.title AS course_title
     FROM live_sessions ls
     LEFT JOIN courses c ON c.id = ls.course_id
     WHERE ls.instructor_id = ?
     ORDER BY ls.starts_at ASC',
    [$iid]
);

$liveSession = null;
foreach ($sessions as $s) {
    if ($s['status'] === 'live') {
        $liveSession = $s;
        break;
    }
}
if (!$liveSession) {
    foreach ($sessions as $s) {
        if ($s['status'] === 'scheduled' && strtotime((string) $s['starts_at']) <= time() + 3600) {
            $liveSession = $s;
            break;
        }
    }
}
if (!$liveSession && $sessions) {
    $liveSession = $sessions[0];
}

$upcoming = array_values(array_filter($sessions, fn($s) => $s['status'] === 'scheduled'));
$ended = array_values(array_filter($sessions, fn($s) => $s['status'] === 'ended' || $s['status'] === 'live'));

$instructorCourses = iga_fetch_all(
    'SELECT id, title FROM courses WHERE instructor_id = ? ORDER BY title',
    [$iid]
);

$enrolledSample = iga_fetch_all(
    'SELECT u.first_name, u.last_name, e.enrolled_at
     FROM enrollments e
     JOIN users u ON u.id = e.user_id
     WHERE e.course_id = ?
     ORDER BY e.enrolled_at DESC
     LIMIT 6',
    [$liveSession ? (int) ($liveSession['course_id'] ?? 0) : 0]
);

$flashSuccess = iga_flash('success');
$flashError = iga_flash('error');

$topbarTitle = 'Live Classroom';
$pageTitle = 'Live Classroom | IGA Instructor';
$pageDescription = 'IGA Live Classroom — schedule sessions, video meetings, whiteboard, and polls.';
iga_portal_begin('instructor', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
<style>
  .live-stage { background:#0d1510; border-radius:var(--iga-radius); min-height:420px; position:relative; overflow:hidden; }
  .live-stage .main-video { width:100%; height:100%; min-height:420px; display:grid; place-items:center; color:#fff; }
  .participant-tile { width:120px; height:90px; background:#1a2820; border-radius:10px; display:grid; place-items:center; color:#fff; font-size:.75rem; border:2px solid transparent; }
  .participant-tile.speaking { border-color:var(--iga-secondary); }
  .live-toolbar { display:flex; flex-wrap:wrap; gap:.5rem; justify-content:center; padding:1rem; background:var(--iga-surface); border-radius:var(--iga-radius); border:1px solid var(--iga-border); }
  .live-tool-btn { width:48px; height:48px; border-radius:50%; border:1px solid var(--iga-border); background:var(--iga-bg-soft); display:grid; place-items:center; cursor:pointer; transition:all .2s; }
  .live-tool-btn:hover, .live-tool-btn.active { background:var(--iga-primary); color:#fff; border-color:var(--iga-primary); }
  .live-tool-btn.danger:hover { background:var(--iga-danger); border-color:var(--iga-danger); }
  .whiteboard-area { background:#fff; border:2px dashed var(--iga-border); border-radius:var(--iga-radius); min-height:300px; display:grid; place-items:center; color:var(--iga-text-muted); }
  [data-theme="dark"] .whiteboard-area { background:#1a2820; }
  .attendance-badge { font-size:.7rem; }
  .poll-option { border:1px solid var(--iga-border); border-radius:10px; padding:.75rem; margin-bottom:.5rem; cursor:pointer; }
  .poll-option:hover { border-color:var(--iga-primary); background:var(--iga-primary-light); }
  .poll-bar { height:8px; border-radius:999px; background:var(--iga-bg-muted); overflow:hidden; margin-top:.35rem; }
  .poll-bar .fill { height:100%; background:var(--iga-primary); border-radius:999px; }
</style>
      <?php if ($flashSuccess): ?><div class="alert alert-success border-0"><?= e($flashSuccess) ?></div><?php endif; ?>
      <?php if ($flashError): ?><div class="alert alert-danger border-0"><?= e($flashError) ?></div><?php endif; ?>

      <ul class="nav nav-tabs player-tabs mb-4" role="tablist">
        <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabMeeting" type="button" role="tab">Meeting Room</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabSchedule" type="button" role="tab">Scheduled Classes</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabRecordings" type="button" role="tab">Recordings</button></li>
      </ul>

      <div class="tab-content">
        <div class="tab-pane fade show active" id="tabMeeting" role="tabpanel">
          <div class="row g-4">
            <div class="col-xl-8">
              <div class="live-stage mb-3">
                <div class="main-video">
                  <div class="text-center">
                    <i class="fas fa-chalkboard-user fa-4x mb-3 opacity-75"></i>
                    <h2 class="h5"><?= e($liveSession['title'] ?? 'No active session') ?></h2>
                    <p class="small opacity-75 mb-0"><?= e($liveSession['course_title'] ?? 'Select a session') ?> · <?= (int) ($liveSession['viewers_count'] ?? 0) ?> participants</p>
                  </div>
                </div>
                <div class="position-absolute bottom-0 start-0 end-0 p-3 d-flex gap-2 flex-wrap">
                  <div class="participant-tile speaking"><i class="fas fa-user mb-1"></i>You</div>
                  <?php foreach (array_slice($enrolledSample, 0, 3) as $p): ?>
                  <div class="participant-tile"><i class="fas fa-user mb-1"></i><?= e(trim($p['first_name'] . ' ' . mb_substr($p['last_name'], 0, 1) . '.')) ?></div>
                  <?php endforeach; ?>
                  <?php if (count($enrolledSample) > 3): ?>
                  <div class="participant-tile"><i class="fas fa-user mb-1"></i>+<?= count($enrolledSample) - 3 ?></div>
                  <?php endif; ?>
                </div>
              </div>

              <div class="live-toolbar mb-4">
                <button class="live-tool-btn active" id="micBtn" title="Microphone" aria-label="Toggle microphone"><i class="fas fa-microphone"></i></button>
                <button class="live-tool-btn active" id="camBtn" title="Camera" aria-label="Toggle camera"><i class="fas fa-video"></i></button>
                <button class="live-tool-btn" id="shareBtn" title="Screen share" aria-label="Share screen"><i class="fas fa-display"></i></button>
                <button class="live-tool-btn" data-bs-toggle="collapse" data-bs-target="#whiteboardPanel" title="Whiteboard" aria-label="Whiteboard"><i class="fas fa-pen-ruler"></i></button>
                <button class="live-tool-btn" data-bs-toggle="modal" data-bs-target="#pollModal" title="Polls" aria-label="Launch poll"><i class="fas fa-chart-bar"></i></button>
                <button class="live-tool-btn" id="recordBtn" title="Recording" aria-label="Toggle recording"><i class="fas fa-circle text-danger"></i></button>
                <button class="live-tool-btn" data-ai-tool="discussion-assistant" title="AI Summary" aria-label="AI meeting summary"><i class="fas fa-wand-magic-sparkles"></i></button>
                <button class="live-tool-btn danger ms-auto" title="End session" aria-label="End session"><i class="fas fa-phone-slash"></i></button>
              </div>

              <div class="collapse" id="whiteboardPanel">
                <div class="iga-card iga-card-static mb-4">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="h6 fw-bold mb-0"><i class="fas fa-pen-ruler me-2"></i>Collaborative Whiteboard</h3>
                    <div class="btn-group btn-group-sm">
                      <button class="btn btn-outline-secondary"><i class="fas fa-pen"></i></button>
                      <button class="btn btn-outline-secondary"><i class="fas fa-eraser"></i></button>
                      <button class="btn btn-outline-secondary"><i class="fas fa-shapes"></i></button>
                      <button class="btn btn-outline-danger"><i class="fas fa-trash"></i></button>
                    </div>
                  </div>
                  <div class="whiteboard-area">
                    <div class="text-center">
                      <i class="fas fa-draw-polygon fa-3x mb-2"></i>
                      <p class="mb-0">Whiteboard canvas — draw diagrams, equations, and annotations</p>
                    </div>
                  </div>
                </div>
              </div>

              <div id="aiOutput" class="ai-panel d-none"></div>
            </div>

            <div class="col-xl-4">
              <div class="iga-card iga-card-static mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h3 class="h6 fw-bold mb-0">Attendance</h3>
                  <span class="badge bg-success"><?= count($enrolledSample) ?> / <?= max(count($enrolledSample), (int) ($liveSession['viewers_count'] ?? 0)) ?> present</span>
                </div>
                <div class="table-responsive" style="max-height:220px">
                  <table class="table table-sm table-iga mb-0">
                    <thead><tr><th>Student</th><th>Status</th><th>Time</th></tr></thead>
                    <tbody>
                      <?php foreach ($enrolledSample as $i => $p):
                          $statusBadge = $i === 3 ? 'bg-warning text-dark' : 'bg-success';
                          $statusLabel = $i === 3 ? 'Late' : 'Present';
                      ?>
                      <tr>
                        <td><?= e(trim($p['first_name'] . ' ' . mb_substr($p['last_name'], 0, 1) . '.')) ?></td>
                        <td><span class="badge <?= $statusBadge ?> attendance-badge"><?= $statusLabel ?></span></td>
                        <td><?= e(date('g:i A', strtotime((string) $p['enrolled_at']))) ?></td>
                      </tr>
                      <?php endforeach; ?>
                      <?php if (!$enrolledSample): ?>
                      <tr><td colspan="3" class="text-muted small">No enrollments yet</td></tr>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
                <button class="btn btn-iga-outline btn-sm w-100 mt-3">Export Attendance</button>
              </div>

              <div class="iga-card iga-card-static">
                <h3 class="h6 fw-bold mb-3">Live Chat</h3>
                <div class="chat-messages" style="max-height:200px;min-height:200px;border-radius:var(--iga-radius-sm)">
                  <div class="msg user small">Can you explain backpropagation again?</div>
                  <div class="msg ai small">Great question! Backpropagation computes gradients layer by layer…</div>
                  <div class="msg user small">Thanks, that helps!</div>
                </div>
                <div class="input-group mt-2">
                  <input type="text" class="form-control form-control-sm" placeholder="Send message…" aria-label="Chat message" />
                  <button class="btn btn-iga btn-sm" type="button"><i class="fas fa-paper-plane"></i></button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="tab-pane fade" id="tabSchedule" role="tabpanel">
          <div class="iga-card iga-card-static">
            <h2 class="h6 fw-bold mb-3">Upcoming Live Classes</h2>
            <div class="table-responsive">
              <table class="table table-iga align-middle">
                <thead>
                  <tr><th>Title</th><th>Course</th><th>Date &amp; Time</th><th>Enrolled</th><th>Actions</th></tr>
                </thead>
                <tbody>
                  <?php foreach ($upcoming as $s): ?>
                  <tr>
                    <td class="fw-semibold"><?= e($s['title']) ?></td>
                    <td><?= e($s['course_title'] ?? '—') ?></td>
                    <td><?= e(date('D, M j · g:i A', strtotime((string) $s['starts_at']))) ?></td>
                    <td><?= (int) $s['viewers_count'] ?: 'Open' ?></td>
                    <td><button class="btn btn-iga btn-sm"><?= strtotime((string) $s['starts_at']) <= time() ? 'Start' : 'Edit' ?></button></td>
                  </tr>
                  <?php endforeach; ?>
                  <?php if (!$upcoming): ?>
                  <tr><td colspan="5"><?php iga_empty_state('No scheduled sessions.'); ?></td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="tab-pane fade" id="tabRecordings" role="tabpanel">
          <div class="row g-3">
            <?php foreach (array_slice($ended, 0, 2) as $rec): ?>
            <div class="col-md-4">
              <div class="iga-card h-100">
                <div class="video-stage mb-3" style="aspect-ratio:16/9"><i class="fas fa-play-circle"></i></div>
                <h3 class="h6 fw-bold"><?= e($rec['title']) ?></h3>
                <small class="text-muted"><?= e(date('M j', strtotime((string) $rec['starts_at']))) ?> · <?= (int) $rec['viewers_count'] ?> views</small>
                <div class="mt-2">
                  <button class="btn btn-iga-outline btn-sm" data-ai-tool="teaching-notes">AI Summary</button>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
            <?php if (count($ended) < 1): ?>
            <div class="col-12"><p class="text-muted">No recordings available yet.</p></div>
            <?php endif; ?>
          </div>
        </div>
      </div>

  <div class="modal fade" id="scheduleModal" tabindex="-1" aria-labelledby="scheduleLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="post">
          <input type="hidden" name="action" value="schedule" />
          <div class="modal-header">
            <h2 class="modal-title h5" id="scheduleLabel">Schedule Live Class</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label" for="liveTitle">Session Title</label>
              <input type="text" class="form-control" id="liveTitle" name="title" required placeholder="e.g. Chapter 5 Review" />
            </div>
            <div class="mb-3">
              <label class="form-label" for="liveCourse">Course</label>
              <select class="form-select" id="liveCourse" name="course_id">
                <option value="">— Optional —</option>
                <?php foreach ($instructorCourses as $c): ?>
                <option value="<?= (int) $c['id'] ?>"><?= e($c['title']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="row g-2 mb-3">
              <div class="col-6"><label class="form-label" for="liveDate">Date</label><input type="date" class="form-control" id="liveDate" name="date" required /></div>
              <div class="col-6"><label class="form-label" for="liveTime">Time</label><input type="time" class="form-control" id="liveTime" name="time" required /></div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-iga">Schedule</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="pollModal" tabindex="-1" aria-labelledby="pollLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title h5" id="pollLabel">Live Poll</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p class="fw-semibold mb-3">Which activation function works best for deep networks?</p>
          <div class="poll-option"><div class="d-flex justify-content-between"><span>ReLU</span><span>62%</span></div><div class="poll-bar"><div class="fill" style="width:62%"></div></div></div>
          <div class="poll-option"><div class="d-flex justify-content-between"><span>Sigmoid</span><span>12%</span></div><div class="poll-bar"><div class="fill" style="width:12%"></div></div></div>
          <div class="poll-option"><div class="d-flex justify-content-between"><span>Tanh</span><span>18%</span></div><div class="poll-bar"><div class="fill" style="width:18%"></div></div></div>
          <div class="poll-option"><div class="d-flex justify-content-between"><span>GELU</span><span>8%</span></div><div class="poll-bar"><div class="fill" style="width:8%"></div></div></div>
          <small class="text-muted">24 responses · Poll active</small>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-iga-outline btn-sm">New Poll</button>
          <button type="button" class="btn btn-iga btn-sm" data-bs-dismiss="modal">Close Poll</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.getElementById("shareBtn")?.addEventListener("click", () => IGA.toast("Screen sharing requires a live video provider", "info"));
    document.getElementById("recordBtn")?.addEventListener("click", function () {
      this.classList.toggle("active");
      IGA.toast(this.classList.contains("active") ? "Recording marked on" : "Recording marked off", "info");
    });
  </script>
<?php iga_portal_end(); ?>
