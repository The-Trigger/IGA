<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'ai-code.php';
$uid = (int) $user['id'];
$tool = 'ai-code';

$aiCount = iga_count('SELECT COUNT(*) FROM ai_usage_logs WHERE user_id = ? AND tool_name = ?', [$uid, $tool]);
$aiTokens = (int) iga_fetch_one('SELECT COALESCE(SUM(tokens_used),0) AS t FROM ai_usage_logs WHERE user_id = ? AND tool_name = ?', [$uid, $tool])['t'];
$aiLogs = iga_fetch_all('SELECT * FROM ai_usage_logs WHERE user_id = ? AND tool_name = ? ORDER BY created_at DESC LIMIT 5', [$uid, $tool]);

$pageTitle = 'AI Code Tools — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>AI Code</span>
      </nav>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-aos="fade-up">
        <div>
          <h2 class="h4 mb-1"><i class="fas fa-code text-success me-2"></i>AI Code Tools</h2>
          <p class="text-muted mb-0">Debug, explain, and generate code with AI · <?= $aiCount ?> sessions</p>
        </div>
        <a href="<?= e(iga_url('pages/student/ai-hub.php')) ?>" class="btn btn-outline-success btn-sm"><i class="fas fa-arrow-left me-1"></i>Back to AI Hub</a>
      </div>

      <div class="iga-card iga-card-static" data-aos="fade-up">
        <ul class="nav nav-tabs player-tabs flex-nowrap overflow-auto" role="tablist">
          <li class="nav-item"><button class="nav-link active" id="debugger-tab" data-bs-toggle="tab" data-bs-target="#debugger" type="button">Debugger</button></li>
          <li class="nav-item"><button class="nav-link" id="explainer-tab" data-bs-toggle="tab" data-bs-target="#explainer" type="button">Explainer</button></li>
          <li class="nav-item"><button class="nav-link" id="generator-tab" data-bs-toggle="tab" data-bs-target="#generator" type="button">Generator</button></li>
        </ul>
        <div class="tab-content pt-4">
          <div class="tab-pane fade show active" id="debugger" role="tabpanel">
            <label class="form-label fw-semibold">Paste buggy code</label>
            <textarea class="form-control code-area mb-3" rows="8" placeholder="Paste code to debug…"></textarea>
            <button class="btn btn-iga" data-ai-generate="Code Debug"><i class="fas fa-bug me-1"></i>Debug code</button>
          </div>
          <div class="tab-pane fade" id="explainer" role="tabpanel">
            <label class="form-label fw-semibold">Code to explain</label>
            <textarea class="form-control code-area mb-3" rows="8" placeholder="Paste code to explain…"></textarea>
            <button class="btn btn-iga" data-ai-generate="Code Explanation"><i class="fas fa-lightbulb me-1"></i>Explain code</button>
          </div>
          <div class="tab-pane fade" id="generator" role="tabpanel">
            <label class="form-label fw-semibold">Describe what to build</label>
            <textarea class="form-control mb-3" rows="3" placeholder="e.g. React counter component with increment/decrement buttons"></textarea>
            <div class="mb-3">
              <label class="form-label">Language</label>
              <select class="form-select w-auto"><option>JavaScript / React</option><option>Python</option><option>Java</option><option>SQL</option></select>
            </div>
            <button class="btn btn-iga" data-ai-generate="Code Generation"><i class="fas fa-wand-magic-sparkles me-1"></i>Generate code</button>
          </div>
        </div>
      </div>

      <div class="iga-card iga-card-static mt-4" data-aos="fade-up">
        <h5 class="mb-3">AI Output</h5>
        <div id="aiOutput" class="ai-panel">
          <?php if ($aiLogs): ?><p class="small mb-2">Recent <?= e($tool) ?> usage (<?= number_format($aiTokens) ?> tokens total):</p><ul class="small mb-0"><?php foreach ($aiLogs as $log): ?><li><?= e(date('M j', strtotime((string) $log['created_at']))) ?> — <?= (int) $log['tokens_used'] ?> tokens</li><?php endforeach; ?></ul><?php else: ?><p class="small text-muted mb-0">Run a tool above to see AI-generated results here.</p><?php endif; ?>
        </div>
      </div>
<?php
iga_portal_end();
?>
<script>
document.addEventListener("DOMContentLoaded", () => {
  const hash = location.hash.replace("#", "");
  if (hash) {
    const tab = document.getElementById(hash + "-tab") || document.querySelector(`[data-bs-target="#${hash}"]`);
    if (tab) bootstrap.Tab.getOrCreateInstance(tab).show();
  }
});
</script>
