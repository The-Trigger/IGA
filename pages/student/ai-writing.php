<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'ai-writing.php';
$uid = (int) $user['id'];
$tool = 'ai-writing';

$aiCount = iga_count('SELECT COUNT(*) FROM ai_usage_logs WHERE user_id = ? AND tool_name = ?', [$uid, $tool]);
$aiTokens = (int) iga_fetch_one('SELECT COALESCE(SUM(tokens_used),0) AS t FROM ai_usage_logs WHERE user_id = ? AND tool_name = ?', [$uid, $tool])['t'];
$aiLogs = iga_fetch_all('SELECT * FROM ai_usage_logs WHERE user_id = ? AND tool_name = ? ORDER BY created_at DESC LIMIT 5', [$uid, $tool]);

$pageTitle = 'AI Writing — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>AI Writing</span>
      </nav>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-aos="fade-up">
        <div><h2 class="h4 mb-1"><i class="fas fa-file-pen text-success me-2"></i>AI Writing Tools</h2><p class="text-muted mb-0">Essay review, grammar, and style · <?= $aiCount ?> sessions</p></div>
        <a href="<?= e(iga_url('pages/student/ai-hub.php')) ?>" class="btn btn-outline-success btn-sm"><i class="fas fa-arrow-left me-1"></i>Back to AI Hub</a>
      </div>

      <div class="row g-4">
        <div class="col-lg-4" id="essay" data-aos="fade-up">
          <div class="iga-card iga-card-static h-100">
            <h5 class="mb-3"><i class="fas fa-file-pen text-success me-2"></i>Essay Reviewer</h5>
            <textarea class="form-control mb-3" rows="6" placeholder="Paste your essay…"></textarea>
            <button class="btn btn-iga w-100" data-ai-generate="Essay Review">Review essay</button>
          </div>
        </div>
        <div class="col-lg-4" id="grammar" data-aos="fade-up" data-aos-delay="50">
          <div class="iga-card iga-card-static h-100">
            <h5 class="mb-3"><i class="fas fa-spell-check text-warning me-2"></i>Grammar Checker</h5>
            <textarea class="form-control mb-3" rows="6" placeholder="Paste text to check…"></textarea>
            <button class="btn btn-iga w-100" data-ai-generate="Grammar Check">Check grammar</button>
          </div>
        </div>
        <div class="col-lg-4" id="style" data-aos="fade-up" data-aos-delay="100">
          <div class="iga-card iga-card-static h-100">
            <h5 class="mb-3"><i class="fas fa-pen-fancy text-success me-2"></i>Writing Style</h5>
            <textarea class="form-control mb-3" rows="6" placeholder="Paste text to improve…"></textarea>
            <select class="form-select mb-3"><option>Academic formal</option><option>Professional</option><option>Concise</option><option>Persuasive</option></select>
            <button class="btn btn-iga w-100" data-ai-generate="Style Improvement">Improve style</button>
          </div>
        </div>
      </div>

      <div class="iga-card iga-card-static mt-4" data-aos="fade-up">
        <h5 class="mb-3">AI Output</h5>
        <div id="aiOutput" class="ai-panel">
          <?php if ($aiLogs): ?><ul class="small mb-0"><?php foreach ($aiLogs as $log): ?><li><?= e(date('M j, g:i A', strtotime((string) $log['created_at']))) ?> — <?= (int) $log['tokens_used'] ?> tokens</li><?php endforeach; ?></ul><?php else: ?><p class="small text-muted mb-0">Select a writing tool above to see suggestions and revisions.</p><?php endif; ?>
        </div>
      </div>
<?php
iga_portal_end();
?>
<script>document.addEventListener("DOMContentLoaded", () => { const el = document.getElementById(location.hash.replace("#", "")); if (el) el.scrollIntoView({ behavior: "smooth", block: "start" }); });</script>
