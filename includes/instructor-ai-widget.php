<?php
/**
 * Reusable AI assist chrome for instructor pages: tool picker offcanvas + generate modal.
 * Rendered once per page by iga_portal_end() for the instructor portal.
 * Optional global: $GLOBALS['aiWidgetTopic'] seeds the default topic field.
 */
require_once IGA_ROOT . '/includes/instructor-ai-catalog.php';

$aiWidgetTopic = (string) ($GLOBALS['aiWidgetTopic'] ?? '');
$aiCats = iga_instructor_ai_categories();
$aiTools = iga_instructor_ai_tools();

$aiToolsJson = json_encode(
    array_map(static fn(array $t): array => [
        'id' => $t['id'],
        'label' => $t['label'],
        'blurb' => $t['blurb'],
        'icon' => $t['icon'],
        'category' => $t['category'],
        'features' => $t['features'],
        'fields' => $t['fields'],
        'link' => $t['link'],
    ], $aiTools),
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE
);
?>
<style>
  .ai-picker-item { display:flex; gap:.75rem; align-items:flex-start; width:100%; text-align:left; border:1px solid var(--iga-border); border-radius:var(--iga-radius-sm,8px); background:var(--iga-surface); padding:.6rem .75rem; margin-bottom:.5rem; color:var(--iga-text); cursor:pointer; transition:all var(--iga-transition); }
  .ai-picker-item:hover { border-color:var(--iga-primary); transform:translateX(2px); }
  .ai-picker-item i { color:var(--iga-primary); width:1.2rem; text-align:center; margin-top:.15rem; }
  #aiModalFeatures { max-height:170px; overflow:auto; border:1px solid var(--iga-border); border-radius:8px; padding:.75rem; }
  #aiModalResult { border:1px solid var(--iga-border); border-radius:var(--iga-radius,12px); padding:1rem; background:var(--iga-bg-soft); }
  .ai-assist-chip { border:1px dashed var(--iga-primary); color:var(--iga-primary); background:transparent; border-radius:999px; padding:.15rem .6rem; font-size:.75rem; font-weight:600; }
</style>

<div id="aiAssistRoot"
     data-endpoint="<?= e(iga_url('pages/instructor/api/ai-generate.php')) ?>"
     data-hub="<?= e(iga_url('pages/instructor/ai-tools.php')) ?>"
     data-default-topic="<?= e($aiWidgetTopic) ?>"
     data-tools='<?= $aiToolsJson ?>'></div>

<!-- Tool picker -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="aiToolPicker" aria-labelledby="aiToolPickerLabel">
  <div class="offcanvas-header">
    <div>
      <h5 class="offcanvas-title mb-0" id="aiToolPickerLabel"><i class="fas fa-wand-magic-sparkles text-success me-1"></i> AI Assist</h5>
      <small class="text-muted"><?= count($aiTools) ?> lecturer tools — use them right here</small>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <div class="input-group input-group-sm mb-3">
      <span class="input-group-text"><i class="fas fa-search"></i></span>
      <input type="search" class="form-control" id="aiPickerSearch" placeholder="Search tools…" aria-label="Search AI tools" />
    </div>
    <?php foreach ($aiCats as $catKey => $cat): ?>
    <div data-picker-section="<?= e($catKey) ?>">
      <div class="text-muted text-uppercase fw-bold mb-2" style="font-size:.7rem;letter-spacing:.06em">
        <i class="fas <?= e($cat['icon']) ?> me-1"></i><?= e($cat['label']) ?>
      </div>
      <?php foreach ($aiTools as $tool):
        if ($tool['category'] !== $catKey) {
            continue;
        }
        $hay = strtolower($tool['label'] . ' ' . $tool['blurb'] . ' ' . implode(' ', $tool['features']));
      ?>
      <button type="button" class="ai-picker-item" data-ai-tool="<?= e($tool['id']) ?>" data-picker-item data-search="<?= e($hay) ?>">
        <i class="fas <?= e($tool['icon']) ?>"></i>
        <span>
          <span class="fw-semibold small d-block"><?= e($tool['label']) ?></span>
          <small class="text-muted"><?= e($tool['blurb']) ?></small>
        </span>
      </button>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
    <a class="btn btn-iga-outline btn-sm w-100 mt-2" href="<?= e(iga_url('pages/instructor/ai-tools.php')) ?>">Open full AI Lecturer Suite</a>
  </div>
</div>

<!-- Generate modal (shared by every instructor page) -->
<div class="modal fade" id="aiGenerateModal" tabindex="-1" aria-labelledby="aiModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title" id="aiModalTitle">AI Tool</h5>
          <p class="small text-muted mb-0" id="aiModalBlurb"></p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="aiModalToolId" value="" />

        <div id="aiModalForm">
          <div class="row g-3">
            <div class="col-md-6" data-ai-field="topic">
              <label class="form-label" for="aiFieldTopic">Topic / course title</label>
              <input type="text" class="form-control" id="aiFieldTopic" value="<?= e($aiWidgetTopic) ?>" placeholder="Introduction to Data Structures" />
            </div>
            <div class="col-md-6 d-none" data-ai-field="level">
              <label class="form-label" for="aiFieldLevel">Level</label>
              <select class="form-select" id="aiFieldLevel">
                <option>Certificate / CBET</option>
                <option selected>Undergraduate</option>
                <option>Postgraduate</option>
                <option>Professional short course</option>
              </select>
            </div>
            <div class="col-md-4 d-none" data-ai-field="duration">
              <label class="form-label" for="aiFieldDuration">Duration</label>
              <input type="text" class="form-control" id="aiFieldDuration" value="12 weeks / 90 min lesson" />
            </div>
            <div class="col-md-4 d-none" data-ai-field="standard">
              <label class="form-label" for="aiFieldStandard">Academic standard</label>
              <select class="form-select" id="aiFieldStandard">
                <option selected>OBE</option>
                <option>CBET</option>
                <option>Bloom's Taxonomy</option>
                <option>Mixed standards</option>
              </select>
            </div>
            <div class="col-md-4 d-none" data-ai-field="units">
              <label class="form-label" for="aiFieldUnits">Units / chapters</label>
              <input type="number" class="form-control" id="aiFieldUnits" value="6" min="3" max="12" />
            </div>
            <div class="col-md-4 d-none" data-ai-field="credits">
              <label class="form-label" for="aiFieldCredits">Credit hours</label>
              <input type="number" class="form-control" id="aiFieldCredits" value="3" min="1" max="6" />
            </div>
            <div class="col-md-4 d-none" data-ai-field="weeks">
              <label class="form-label" for="aiFieldWeeks">Weeks</label>
              <input type="number" class="form-control" id="aiFieldWeeks" value="12" min="4" max="16" />
            </div>
            <div class="col-md-4 d-none" data-ai-field="slides">
              <label class="form-label" for="aiFieldSlides">Slide count</label>
              <input type="number" class="form-control" id="aiFieldSlides" value="10" min="6" max="20" />
            </div>
            <div class="col-md-4 d-none" data-ai-field="contentType">
              <label class="form-label" for="aiFieldContentType">Content type</label>
              <select class="form-select" id="aiFieldContentType">
                <option>Tutorial</option><option>Article</option><option>Case study</option>
                <option>Manual</option><option>Guide</option><option>Coding examples</option>
              </select>
            </div>
            <div class="col-md-4 d-none" data-ai-field="assignType">
              <label class="form-label" for="aiFieldAssignType">Assignment type</label>
              <select class="form-select" id="aiFieldAssignType">
                <option>Individual</option><option>Group</option><option>Research</option>
                <option>Practical</option><option>Coding</option><option>Project-based</option>
              </select>
            </div>
            <div class="col-md-4 d-none" data-ai-field="qtype">
              <label class="form-label" for="aiFieldQtype">Question mix</label>
              <select class="form-select" id="aiFieldQtype">
                <option>Mixed</option><option>Multiple Choice</option><option>True/False</option>
                <option>Essay</option><option>Coding</option><option>Scenario-based</option>
              </select>
            </div>
            <div class="col-md-4 d-none" data-ai-field="count">
              <label class="form-label" for="aiFieldCount">Item count</label>
              <input type="number" class="form-control" id="aiFieldCount" value="12" min="5" max="100" />
            </div>
            <div class="col-md-4 d-none" data-ai-field="examType">
              <label class="form-label" for="aiFieldExamType">Exam type</label>
              <select class="form-select" id="aiFieldExamType">
                <option>Midterm</option><option>Final</option><option>Practical</option>
                <option>Oral</option><option>Semester</option>
              </select>
            </div>
            <div class="col-md-4 d-none" data-ai-field="student">
              <label class="form-label" for="aiFieldStudent">Student name</label>
              <input type="text" class="form-control" id="aiFieldStudent" value="Alex Mugisha" />
            </div>
            <div class="col-md-4 d-none" data-ai-field="lang">
              <label class="form-label" for="aiFieldLang">Target language</label>
              <select class="form-select" id="aiFieldLang">
                <option>Kinyarwanda</option><option>French</option><option>Swahili</option>
                <option>English (simplify)</option><option>Arabic</option>
              </select>
            </div>
            <div class="col-md-4 d-none" data-ai-field="assistTask">
              <label class="form-label" for="aiFieldAssistTask">Assistant task</label>
              <select class="form-select" id="aiFieldAssistTask">
                <option>Announcement</option><option>FAQ</option><option>Email</option>
                <option>Revision session</option><option>End-of-course review</option>
              </select>
            </div>
            <div class="col-12 d-none" data-ai-field="paste">
              <label class="form-label" for="aiFieldPaste">Paste text / discussion / submission</label>
              <textarea class="form-control" id="aiFieldPaste" rows="4" placeholder="Paste content to analyze…"></textarea>
            </div>
            <div class="col-12">
              <label class="form-label">Features to include</label>
              <div id="aiModalFeatures"></div>
            </div>
          </div>
        </div>

        <div id="aiModalResultWrap" class="d-none mt-3">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <strong class="small text-uppercase text-muted">Generated result</strong>
            <span class="ai-assist-chip" id="aiModalTargetChip"></span>
          </div>
          <div id="aiModalResult" role="region" aria-live="polite"></div>
        </div>
      </div>
      <div class="modal-footer flex-wrap gap-2">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-iga-outline btn-sm d-none" id="aiModalBack"><i class="fas fa-sliders me-1"></i> Options</button>
        <button type="button" class="btn btn-iga-outline btn-sm d-none" id="aiModalCopy"><i class="fas fa-copy me-1"></i> Copy</button>
        <button type="button" class="btn btn-iga-gold btn-sm d-none" id="aiModalInsert"><i class="fas fa-file-import me-1"></i> Insert into page</button>
        <button type="button" class="btn btn-iga btn-sm" id="aiGenerateBtn"><i class="fas fa-wand-magic-sparkles me-1"></i> Generate</button>
      </div>
    </div>
  </div>
</div>
