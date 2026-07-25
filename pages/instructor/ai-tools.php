<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('instructor');
$igaCurrent = 'ai-tools.php';
$iid = (int) $user['id'];

$aiLogs = iga_fetch_all(
    'SELECT * FROM ai_usage_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 20',
    [$iid]
);
$monthRequests = iga_count(
    'SELECT COUNT(*) FROM ai_usage_logs WHERE user_id = ? AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())',
    [$iid]
);
$monthTokens = (int) iga_fetch_one(
    'SELECT COALESCE(SUM(tokens_used), 0) AS t FROM ai_usage_logs WHERE user_id = ? AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())',
    [$iid]
)['t'];

$instructorCourses = iga_fetch_all(
    'SELECT id, title FROM courses WHERE instructor_id = ? ORDER BY title',
    [$iid]
);
$selectedCourse = isset($_GET['course_id']) ? (int) $_GET['course_id'] : 0;

$topbarTitle = 'AI Instructor Tools';
$pageTitle = 'AI Tools | IGA Instructor';
$pageDescription = 'IGA AI instructor tools — lesson plans, rubrics, grading, and content generation.';
iga_portal_begin('instructor', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
<style>
  #aiOutput { min-height:180px; }
  #aiOutput:empty::before { content:"Select a tool above to generate content. AI output will appear here."; color:var(--iga-text-muted); font-style:italic; }
  .tool-tile button { all:unset; display:block; width:100%; }
</style>

      <section class="welcome-card mb-4">
        <div class="row align-items-center">
          <div class="col-lg-8">
            <h2 class="h5 mb-2">AI-Powered Teaching Assistant</h2>
            <p class="mb-0 opacity-90">Generate lesson plans, rubrics, study materials, and analytics insights in seconds. Connect your LLM API for live generation.</p>
          </div>
          <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
            <span class="ai-badge" style="background:rgba(255,255,255,.2);color:#fff"><i class="fas fa-bolt"></i> <?= number_format($monthRequests) ?> AI requests this month</span>
          </div>
        </div>
      </section>

      <div class="d-flex justify-content-end mb-3">
        <select class="form-select form-select-sm" style="width:auto" aria-label="Select course context" onchange="location.href='?course_id='+this.value">
          <option value="0">All Courses</option>
          <?php foreach ($instructorCourses as $c): ?>
          <option value="<?= (int) $c['id'] ?>"<?= $selectedCourse === (int) $c['id'] ? ' selected' : '' ?>><?= e($c['title']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="iga-card iga-card-static mb-4">
        <h2 class="h6 fw-bold mb-3"><i class="fas fa-file-export text-success me-2"></i>AI Output</h2>
        <div id="aiOutput" class="ai-panel" role="region" aria-live="polite" aria-label="AI generated content"></div>
        <div class="d-flex flex-wrap gap-2 mt-3">
          <button class="btn btn-iga-outline btn-sm" type="button" id="copyAiOutput"><i class="fas fa-copy me-1"></i> Copy</button>
          <button class="btn btn-iga-outline btn-sm" type="button" id="clearAiOutput"><i class="fas fa-eraser me-1"></i> Clear</button>
          <button class="btn btn-iga btn-sm" type="button"><i class="fas fa-download me-1"></i> Export PDF</button>
        </div>
      </div>

      <?php if ($aiLogs): ?>
      <div class="iga-card iga-card-static mb-4">
        <h2 class="h6 fw-bold mb-3">Recent AI usage</h2>
        <div class="table-responsive">
          <table class="table table-iga table-sm mb-0">
            <thead><tr><th>Tool</th><th>Tokens</th><th>Date</th></tr></thead>
            <tbody>
              <?php foreach ($aiLogs as $log): ?>
              <tr>
                <td><?= e($log['tool_name']) ?></td>
                <td><?= number_format((int) $log['tokens_used']) ?></td>
                <td><?= e(date('M j, H:i', strtotime((string) $log['created_at']))) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <p class="small text-muted mt-2 mb-0"><?= number_format($monthTokens) ?> tokens used this month</p>
      </div>
      <?php endif; ?>

      <h2 class="h6 fw-bold text-muted text-uppercase mb-3" style="letter-spacing:.06em">Planning &amp; Curriculum</h2>
      <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-3"><div class="tool-tile"><button type="button" data-ai-generate="Lesson Plan"><i class="fas fa-calendar-day"></i><div class="fw-semibold small">Lesson Plan</div><small class="text-muted">Structured daily plans</small></button></div></div>
        <div class="col-6 col-md-4 col-lg-3"><div class="tool-tile"><button type="button" data-ai-generate="Syllabus"><i class="fas fa-list-check"></i><div class="fw-semibold small">Syllabus</div><small class="text-muted">Full course syllabus</small></button></div></div>
        <div class="col-6 col-md-4 col-lg-3"><div class="tool-tile"><button type="button" data-ai-generate="Course Outline"><i class="fas fa-sitemap"></i><div class="fw-semibold small">Course Outline</div><small class="text-muted">Chapters &amp; topics</small></button></div></div>
        <div class="col-6 col-md-4 col-lg-3"><div class="tool-tile"><button type="button" data-ai-generate="Rubric"><i class="fas fa-table-list"></i><div class="fw-semibold small">Rubric</div><small class="text-muted">Grading criteria</small></button></div></div>
      </div>

      <h2 class="h6 fw-bold text-muted text-uppercase mb-3" style="letter-spacing:.06em">Grading &amp; Feedback</h2>
      <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-3"><div class="tool-tile"><button type="button" data-ai-generate="Grading Assistant"><i class="fas fa-clipboard-check"></i><div class="fw-semibold small">Grading Assistant</div><small class="text-muted">Auto-score submissions</small></button></div></div>
        <div class="col-6 col-md-4 col-lg-3"><div class="tool-tile"><button type="button" data-ai-generate="Feedback"><i class="fas fa-comment-dots"></i><div class="fw-semibold small">Feedback</div><small class="text-muted">Personalized comments</small></button></div></div>
        <div class="col-6 col-md-4 col-lg-3"><div class="tool-tile"><button type="button" data-ai-generate="Discussion Summary"><i class="fas fa-comments"></i><div class="fw-semibold small">Discussion Summary</div><small class="text-muted">Forum thread digest</small></button></div></div>
        <div class="col-6 col-md-4 col-lg-3"><div class="tool-tile"><button type="button" data-ai-generate="Struggling Student Recommendations"><i class="fas fa-user-clock"></i><div class="fw-semibold small">At-Risk Students</div><small class="text-muted">Intervention tips</small></button></div></div>
      </div>

      <h2 class="h6 fw-bold text-muted text-uppercase mb-3" style="letter-spacing:.06em">Content Creation</h2>
      <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-3"><div class="tool-tile"><button type="button" data-ai-generate="Slides"><i class="fas fa-presentation-screen"></i><div class="fw-semibold small">Slides</div><small class="text-muted">Presentation decks</small></button></div></div>
        <div class="col-6 col-md-4 col-lg-3"><div class="tool-tile"><button type="button" data-ai-generate="Lecture Notes"><i class="fas fa-file-lines"></i><div class="fw-semibold small">Lecture Notes</div><small class="text-muted">Detailed class notes</small></button></div></div>
        <div class="col-6 col-md-4 col-lg-3"><div class="tool-tile"><button type="button" data-ai-generate="Workbook"><i class="fas fa-book"></i><div class="fw-semibold small">Workbook</div><small class="text-muted">Practice exercises</small></button></div></div>
        <div class="col-6 col-md-4 col-lg-3"><div class="tool-tile"><button type="button" data-ai-generate="Study Guide"><i class="fas fa-graduation-cap"></i><div class="fw-semibold small">Study Guide</div><small class="text-muted">Exam prep material</small></button></div></div>
        <div class="col-6 col-md-4 col-lg-3"><div class="tool-tile"><button type="button" data-ai-generate="Flashcards"><i class="fas fa-clone"></i><div class="fw-semibold small">Flashcards</div><small class="text-muted">Q&amp;A card sets</small></button></div></div>
        <div class="col-6 col-md-4 col-lg-3"><div class="tool-tile"><button type="button" data-ai-generate="Translation"><i class="fas fa-language"></i><div class="fw-semibold small">Translation</div><small class="text-muted">Multilingual content</small></button></div></div>
      </div>

      <h2 class="h6 fw-bold text-muted text-uppercase mb-3" style="letter-spacing:.06em">Analytics</h2>
      <div class="row g-3">
        <div class="col-6 col-md-4 col-lg-3"><div class="tool-tile"><button type="button" data-ai-generate="Analytics Report"><i class="fas fa-chart-pie"></i><div class="fw-semibold small">Analytics Report</div><small class="text-muted">Performance insights</small></button></div></div>
        <div class="col-6 col-md-4 col-lg-3">
          <a href="<?= e(iga_url('pages/instructor/analytics.php')) ?>" class="tool-tile">
            <i class="fas fa-chart-line"></i>
            <div class="fw-semibold small">Full Analytics</div>
            <small class="text-muted">Open dashboard</small>
          </a>
        </div>
      </div>

  <script>
    document.getElementById("copyAiOutput")?.addEventListener("click", () => {
      const text = document.getElementById("aiOutput")?.innerText;
      if (text) { navigator.clipboard?.writeText(text); IGA.toast("Copied to clipboard", "success"); }
    });
    document.getElementById("clearAiOutput")?.addEventListener("click", () => {
      const out = document.getElementById("aiOutput");
      if (out) out.innerHTML = "";
    });
  </script>
<?php iga_portal_end(); ?>
