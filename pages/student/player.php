<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'player.php';
$uid = (int) $user['id'];

$courseId = isset($_GET['course']) ? (int) $_GET['course'] : 0;
$lessonId = isset($_GET['lesson']) ? (int) $_GET['lesson'] : 0;

if (!$courseId) {
    $enroll = iga_fetch_one(
        'SELECT e.*, c.title, c.format, c.thumbnail_icon FROM enrollments e JOIN courses c ON c.id = e.course_id WHERE e.user_id = ? ORDER BY e.progress_percent DESC LIMIT 1',
        [$uid]
    );
    $courseId = $enroll ? (int) $enroll['course_id'] : 0;
} else {
    $enroll = iga_fetch_one(
        'SELECT e.*, c.title, c.format, c.thumbnail_icon FROM enrollments e JOIN courses c ON c.id = e.course_id WHERE e.user_id = ? AND e.course_id = ?',
        [$uid, $courseId]
    );
}

if (!$enroll) {
    iga_flash('error', 'Enroll in a course to use the player.');
    header('Location: ' . iga_url('pages/student/courses.php'));
    exit;
}

$chapters = iga_fetch_all(
    'SELECT * FROM chapters WHERE course_id = ? ORDER BY sort_order ASC',
    [$courseId]
);
$lessons = iga_fetch_all(
    'SELECT l.*, ch.title AS chapter_title,
            COALESCE(lp.completed, 0) AS is_done,
            COALESCE(lp.watched_seconds, 0) AS watched_seconds
     FROM lessons l
     LEFT JOIN chapters ch ON ch.id = l.chapter_id
     LEFT JOIN lesson_progress lp ON lp.lesson_id = l.id AND lp.user_id = ?
     WHERE l.course_id = ?
     ORDER BY l.sort_order ASC, l.id ASC',
    [$uid, $courseId]
);

if (!$lessonId) {
    $lessonId = (int) ($enroll['current_lesson_id'] ?? 0);
}
$current = null;
foreach ($lessons as $l) {
    if ((int) $l['id'] === $lessonId) {
        $current = $l;
        break;
    }
}
if (!$current && $lessons) {
    $current = $lessons[0];
    $lessonId = (int) $current['id'];
}

$totalLessons = count($lessons);
$doneLessons = count(array_filter($lessons, fn($l) => (int) $l['is_done'] === 1));
$totalMinutes = array_sum(array_map(fn($l) => (int) $l['duration_minutes'], $lessons));
$progressPct = (int) $enroll['progress_percent'];

$format = (string) $enroll['format'];
$formatIcons = ['video' => 'fa-video', 'units' => 'fa-book-open', 'hybrid' => 'fa-layer-group', 'live' => 'fa-broadcast-tower'];
$formatLabels = ['video' => 'Video', 'units' => 'Learning units', 'hybrid' => 'Hybrid', 'live' => 'Live'];
$isVideo = $current && in_array($current['content_type'], ['video', 'live'], true);

$bookmarks = iga_fetch_all(
    'SELECT b.* FROM bookmarks b JOIN lessons l ON l.id = b.lesson_id WHERE b.user_id = ? AND l.course_id = ? ORDER BY b.created_at DESC LIMIT 5',
    [$uid, $courseId]
);

$pageTitle = 'Course Player — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
<script>document.body.classList.add('player-page','course-rail-open');</script>
<div id="courseRailBackdrop" class="course-rail-backdrop" aria-hidden="true"></div>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> /
        <a href="<?= e(iga_url('pages/student/courses.php')) ?>">Courses</a> /
        <span>Player</span>
      </nav>

      <div class="player-workspace">
        <div class="player-main">
          <div class="player-toolbar">
            <div>
              <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <h1 class="h4 mb-0" id="courseTitle"><?= e($enroll['title']) ?></h1>
                <span class="format-badge <?= e($format) ?>" id="courseFormatBadge"><i class="fas <?= e($formatIcons[$format] ?? 'fa-book') ?>"></i> <?= e($formatLabels[$format] ?? ucfirst($format)) ?></span>
              </div>
              <p class="course-meta-line mb-0" id="lessonSubtitle"><?= $current ? e(($current['chapter_title'] ? $current['chapter_title'] . ' · ' : '') . $current['title'] . ' (' . ucfirst((string) $current['content_type']) . ')') : 'Select a lesson' ?></p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
              <span class="progress-chip"><i class="fas fa-chart-pie"></i> <?= $progressPct ?>% complete</span>
              <button class="btn btn-outline-success btn-sm" type="button" data-focus-toggle><i class="fas fa-eye me-1"></i>Focus</button>
              <button class="btn btn-outline-success btn-sm" type="button" data-reading-toggle><i class="fas fa-book-open me-1"></i>Reading</button>
            </div>
          </div>

          <div id="contentVideo" class="content-stage"<?= !$isVideo ? ' hidden' : '' ?>>
            <div class="video-stage mb-3" role="img" aria-label="Video player">
              <span class="ai-badge video-badge"><i class="fas fa-circle-play"></i> Video lesson</span>
              <button type="button" class="play-orb" id="playDemo" aria-label="Play lesson"><i class="fas fa-play"></i></button>
              <?php if ($current): ?><span class="video-time"><?= (int) ($current['watched_seconds'] / 60) ?>:<?= str_pad((string) ($current['watched_seconds'] % 60), 2, '0', STR_PAD_LEFT) ?> / <?= (int) $current['duration_minutes'] ?>:00</span><?php endif; ?>
            </div>
            <div class="pip-controls mb-3 video-only-controls">
              <label class="small text-muted mb-0" for="playbackSpeed">Speed</label>
              <select class="form-select form-select-sm speed-select" id="playbackSpeed" aria-label="Playback speed">
                <option value="1" selected>1×</option><option value="1.25">1.25×</option><option value="1.5">1.5×</option>
              </select>
              <button class="btn btn-outline-secondary btn-sm" type="button" id="pipBtn"><i class="fas fa-clone me-1"></i>PiP</button>
              <button class="btn btn-outline-secondary btn-sm" type="button" id="prevLesson"><i class="fas fa-backward-step me-1"></i>Prev</button>
              <button class="btn btn-iga btn-sm" type="button" id="nextLesson">Next <i class="fas fa-forward-step ms-1"></i></button>
            </div>
          </div>

          <div id="contentUnit" class="content-stage"<?= $isVideo ? ' hidden' : '' ?>>
            <div class="unit-stage mb-3">
              <div class="unit-stage-header">
                <div>
                  <span class="format-badge units mb-1"><i class="fas fa-book-open"></i> Learning unit</span>
                  <div class="fw-bold" id="unitTitle"><?= $current ? e($current['title']) : 'Lesson' ?></div>
                  <div class="small text-muted"><?= $current ? 'Reading · ~' . (int) $current['duration_minutes'] . ' min' : '' ?></div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                  <button class="btn btn-outline-secondary btn-sm" type="button" id="prevUnit"><i class="fas fa-backward-step me-1"></i>Prev</button>
                  <button class="btn btn-iga btn-sm" type="button" id="markUnitComplete"><i class="fas fa-check me-1"></i>Mark complete</button>
                  <button class="btn btn-iga-outline btn-sm" type="button" id="nextUnit">Next <i class="fas fa-forward-step ms-1"></i></button>
                </div>
              </div>
              <div class="unit-stage-body reading-content" id="unitBody">
                <?php if ($current && !empty($current['body'])): ?>
                <?= nl2br(e((string) $current['body'])) ?>
                <?php else: ?>
                <p class="text-muted">No content available for this lesson yet.</p>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <div class="iga-card iga-card-static">
            <ul class="nav nav-tabs player-tabs flex-nowrap overflow-auto" role="tablist">
              <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabNotes">Notes</button></li>
              <li class="nav-item video-tab"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabTranscript">Transcript</button></li>
              <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabSummary">AI Summary</button></li>
              <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabTimestamps">Timestamp Notes</button></li>
            </ul>
            <div class="tab-content pt-3">
              <div class="tab-pane fade show active" id="tabNotes"><textarea class="form-control" rows="5" placeholder="Your notes for this lesson…"></textarea></div>
              <div class="tab-pane fade" id="tabTranscript"><p class="small text-muted mb-0"><?= $current ? e(mb_substr(strip_tags((string) ($current['body'] ?? 'Transcript not available.')), 0, 500)) : 'No transcript.' ?></p></div>
              <div class="tab-pane fade" id="tabSummary"><div class="ai-panel"><button class="btn btn-iga btn-sm mb-2" data-ai-generate="Summary">Generate summary</button><div id="aiOutput"></div></div></div>
              <div class="tab-pane fade" id="tabTimestamps">
                <?php foreach ($bookmarks as $bm): ?><div class="timestamp-note"><span class="ts"><?= e(mb_substr((string) ($bm['note'] ?? '00:00'), 0, 5)) ?></span> — <?= e($bm['note'] ?? 'Bookmark') ?></div><?php endforeach; ?>
                <?php if (!$bookmarks): ?><p class="small text-muted">No timestamp notes yet.</p><?php endif; ?>
              </div>
            </div>
          </div>
        </div>

        <aside id="courseRail" class="course-rail" aria-label="Course lessons and progress">
          <div class="course-rail-header">
            <div><h3>Course outline</h3><div class="small opacity-75"><?= $totalLessons ?> lessons · ~<?= (int) round($totalMinutes / 60) ?>h</div></div>
            <button type="button" class="btn-close-rail" id="courseRailClose" aria-label="Close lessons panel"><i class="fas fa-xmark"></i></button>
          </div>
          <div class="course-rail-tabs" role="tablist">
            <button type="button" class="active" data-rail-tab="lessons" role="tab" aria-selected="true"><i class="fas fa-list-ul me-1"></i>Lessons</button>
            <button type="button" data-rail-tab="progress" role="tab" aria-selected="false"><i class="fas fa-chart-line me-1"></i>Progress</button>
          </div>
          <div class="course-rail-body">
            <div class="course-rail-panel active" id="railLessons" role="tabpanel">
              <?php
              $grouped = [];
              foreach ($lessons as $l) {
                  $key = $l['chapter_id'] ? (int) $l['chapter_id'] : 0;
                  $grouped[$key][] = $l;
              }
              foreach ($chapters as $ch):
                  $chLessons = $grouped[(int) $ch['id']] ?? [];
                  $chDone = count(array_filter($chLessons, fn($l) => (int) $l['is_done'] === 1));
              ?>
              <details class="module-block" open>
                <summary><span><i class="fas fa-folder-open me-1 text-iga"></i> <?= e($ch['title']) ?></span><span class="mod-meta"><?= $chDone ?>/<?= count($chLessons) ?></span></summary>
                <div class="module-lessons lesson-list">
                  <?php foreach ($chLessons as $l):
                      $type = (string) $l['content_type'];
                      $typeMap = ['video' => 'video', 'text' => 'unit', 'quiz' => 'quiz', 'live' => 'video'];
                      $dataType = $typeMap[$type] ?? 'unit';
                      $active = (int) $l['id'] === $lessonId ? ' active' : '';
                      $icon = (int) $l['is_done'] ? 'fa-check-circle text-success' : 'fa-circle text-muted';
                  ?>
                  <a href="<?= e(iga_url('pages/student/player.php?course=' . $courseId . '&lesson=' . (int) $l['id'])) ?>" class="lesson-item<?= $active ?>" data-type="<?= e($dataType) ?>" data-title="<?= e($l['title']) ?>">
                    <span class="lesson-ico"><i class="fas <?= $icon ?>"></i></span>
                    <div><div class="small fw-semibold"><?= e($l['title']) ?></div><span class="unit-type-pill"><i class="fas fa-<?= $type === 'video' ? 'video' : ($type === 'quiz' ? 'clipboard-question' : 'book-open') ?>"></i> <?= e(ucfirst($type)) ?></span></div>
                    <span class="lesson-dur"><?= (int) $l['duration_minutes'] ?>m</span>
                  </a>
                  <?php endforeach; ?>
                </div>
              </details>
              <?php endforeach; ?>
              <?php if (isset($grouped[0])): ?>
              <details class="module-block" open>
                <summary><span><i class="fas fa-folder me-1 text-iga"></i> Other lessons</span></summary>
                <div class="module-lessons lesson-list">
                  <?php foreach ($grouped[0] as $l): ?>
                  <a href="<?= e(iga_url('pages/student/player.php?course=' . $courseId . '&lesson=' . (int) $l['id'])) ?>" class="lesson-item<?= (int) $l['id'] === $lessonId ? ' active' : '' ?>"><span class="lesson-ico"><i class="fas fa-circle text-muted"></i></span><div><div class="small fw-semibold"><?= e($l['title']) ?></div></div><span class="lesson-dur"><?= (int) $l['duration_minutes'] ?>m</span></a>
                  <?php endforeach; ?>
                </div>
              </details>
              <?php endif; ?>
            </div>
            <div class="course-rail-panel" id="railProgress" role="tabpanel" hidden>
              <div class="progress mb-3" style="height:10px;"><div class="progress-bar bg-success" style="width:<?= $progressPct ?>%"></div></div>
              <p class="small mb-2"><?= $doneLessons ?> of <?= $totalLessons ?> lessons completed</p>
              <p class="small text-muted mb-0">Course progress: <?= $progressPct ?>%</p>
            </div>
          </div>
        </aside>
      </div>
<?php
iga_portal_end();
?>
<script>
(function () {
  document.querySelectorAll("[data-rail-tab]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const tab = btn.getAttribute("data-rail-tab");
      document.querySelectorAll("[data-rail-tab]").forEach((b) => { b.classList.toggle("active", b === btn); b.setAttribute("aria-selected", b === btn ? "true" : "false"); });
      document.getElementById("railLessons").classList.toggle("active", tab === "lessons");
      document.getElementById("railLessons").hidden = tab !== "lessons";
      document.getElementById("railProgress").classList.toggle("active", tab === "progress");
      document.getElementById("railProgress").hidden = tab !== "progress";
    });
  });
  document.getElementById("courseRailToggle")?.addEventListener("click", () => document.body.classList.toggle("course-rail-open"));
  document.getElementById("courseRailClose")?.addEventListener("click", () => document.body.classList.remove("course-rail-open"));
  document.getElementById("playDemo")?.addEventListener("click", () => IGA?.toast?.("Playing lesson…", "success"));
})();
</script>
