<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_once IGA_ROOT . '/includes/instructor-ai-catalog.php';

$user = iga_require_login('instructor');
$igaCurrent = 'ai-tools.php';
$iid = (int) $user['id'];

$aiLogs = iga_fetch_all(
    'SELECT * FROM ai_usage_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 12',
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
$selectedTitle = '';
foreach ($instructorCourses as $c) {
    if ((int) $c['id'] === $selectedCourse) {
        $selectedTitle = (string) $c['title'];
        break;
    }
}

$categories = iga_instructor_ai_categories();
$tools = iga_instructor_ai_tools();
$toolCount = count($tools);

$topbarTitle = 'AI Lecturer Suite';
$pageTitle = 'AI Tools for Lecturers | IGA Instructor';
$pageDescription = 'Complete AI teaching suite — course builder, lessons, assessments, grading, analytics, and teaching assistant.';
$extraJs = [];
$GLOBALS['aiWidgetTopic'] = $selectedTitle !== '' ? $selectedTitle : 'Introduction to Data Structures';

iga_portal_begin('instructor', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
<style>
  #aiOutput { min-height: 200px; }
  #aiOutput:empty::before {
    content: "Open a tool, configure options, and generate. Structured academic output appears here.";
    color: var(--iga-text-muted);
    font-style: italic;
  }
  .tool-tile button, .tool-tile .tool-open { all: unset; display: block; width: 100%; cursor: pointer; }
  .ai-cat-pill.active { background: var(--iga-primary) !important; color: #fff !important; border-color: var(--iga-primary) !important; }
  #aiModalFeatures { max-height: 180px; overflow: auto; border: 1px solid var(--iga-border); border-radius: 8px; padding: .75rem; }
  .ai-feature-count { font-size: .7rem; }
</style>

      <section class="welcome-card mb-4">
        <div class="row align-items-center">
          <div class="col-lg-8">
            <span class="ai-badge mb-2" style="background:rgba(255,255,255,.2);color:#fff"><i class="fas fa-wand-magic-sparkles"></i> Lecturer AI Suite</span>
            <h2 class="h4 mb-2">AI Tools for Lecturers</h2>
            <p class="mb-0 opacity-90">Reduce preparation time and raise course quality with <?= $toolCount ?> AI teaching assistants — from course design to grading, integrity checks, and student analytics.</p>
          </div>
          <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
            <span class="ai-badge d-inline-block mb-2" id="aiMonthBadge" data-count="<?= (int) $monthRequests ?>" style="background:rgba(255,255,255,.2);color:#fff">
              <i class="fas fa-bolt"></i> <?= number_format($monthRequests) ?> AI requests this month
            </span>
            <div class="small opacity-75"><?= number_format($monthTokens) ?> tokens · demo engine ready for live LLM</div>
          </div>
        </div>
      </section>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="input-group" style="max-width:320px">
          <span class="input-group-text"><i class="fas fa-search"></i></span>
          <input type="search" class="form-control" id="aiToolSearch" placeholder="Search AI tools…" aria-label="Search AI tools" />
        </div>
        <select class="form-select form-select-sm" style="width:auto" aria-label="Course context" onchange="location.href='?course_id='+this.value">
          <option value="0">All courses (generic topic)</option>
          <?php foreach ($instructorCourses as $c): ?>
          <option value="<?= (int) $c['id'] ?>"<?= $selectedCourse === (int) $c['id'] ? ' selected' : '' ?>><?= e($c['title']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="d-flex flex-wrap gap-2 mb-4">
        <button type="button" class="btn btn-sm btn-iga-outline ai-cat-pill active" data-ai-cat="all">All</button>
        <?php foreach ($categories as $key => $cat): ?>
        <button type="button" class="btn btn-sm btn-iga-outline ai-cat-pill" data-ai-cat="<?= e($key) ?>">
          <i class="fas <?= e($cat['icon']) ?> me-1"></i><?= e($cat['label']) ?>
        </button>
        <?php endforeach; ?>
      </div>

      <div class="iga-card iga-card-static mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <h2 class="h6 fw-bold mb-0"><i class="fas fa-file-export text-success me-2"></i>AI Output</h2>
          <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-iga-outline btn-sm" type="button" id="copyAiOutput"><i class="fas fa-copy me-1"></i> Copy</button>
            <button class="btn btn-iga-outline btn-sm" type="button" id="clearAiOutput"><i class="fas fa-eraser me-1"></i> Clear</button>
            <button class="btn btn-iga btn-sm" type="button" id="exportAiOutput"><i class="fas fa-print me-1"></i> Export / Print</button>
          </div>
        </div>
        <div id="aiOutput" class="ai-panel" role="region" aria-live="polite" aria-label="AI generated content"></div>
      </div>

      <div id="aiToolsCatalog" data-endpoint="<?= e(iga_url('pages/instructor/api/ai-generate.php')) ?>">
        <?php foreach ($categories as $catKey => $cat): ?>
        <div data-cat-section="<?= e($catKey) ?>">
          <h2 class="h6 fw-bold text-muted text-uppercase mb-3" style="letter-spacing:.06em">
            <i class="fas <?= e($cat['icon']) ?> me-2"></i><?= e($cat['label']) ?>
          </h2>
          <div class="row g-3 mb-4">
            <?php foreach ($tools as $tool):
              if ($tool['category'] !== $catKey) {
                  continue;
              }
              $search = strtolower($tool['label'] . ' ' . $tool['blurb'] . ' ' . implode(' ', $tool['features']));
            ?>
            <div class="col-6 col-md-4 col-lg-3" data-tool-card
                 data-category="<?= e($tool['category']) ?>"
                 data-search="<?= e($search) ?>">
              <div class="tool-tile h-100">
                <button type="button" class="tool-open" data-ai-tool="<?= e($tool['id']) ?>">
                  <i class="fas <?= e($tool['icon']) ?>"></i>
                  <div class="fw-semibold small"><?= e($tool['label']) ?></div>
                  <small class="text-muted d-block mb-1"><?= e($tool['blurb']) ?></small>
                  <span class="badge text-bg-light text-muted ai-feature-count"><?= count($tool['features']) ?> features</span>
                </button>
                <?php if (!empty($tool['link'])): ?>
                <a class="small d-inline-block mt-2" href="<?= e(iga_url($tool['link'])) ?>">Open related page →</a>
                <?php endif; ?>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <?php if ($aiLogs): ?>
      <div class="iga-card iga-card-static mb-2">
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
      </div>
      <?php endif; ?>

<?php
$GLOBALS['inlineFooterScripts'] = '';
iga_portal_end($extraJs);
?>
