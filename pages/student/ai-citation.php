<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'ai-citation.php';
$uid = (int) $user['id'];
$tool = 'ai-citation';

$aiCount = iga_count('SELECT COUNT(*) FROM ai_usage_logs WHERE user_id = ? AND tool_name = ?', [$uid, $tool]);
$aiLogs = iga_fetch_all('SELECT * FROM ai_usage_logs WHERE user_id = ? AND tool_name = ? ORDER BY created_at DESC LIMIT 8', [$uid, $tool]);

$pageTitle = 'AI Citation — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Citation Generator</span>
      </nav>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-aos="fade-up">
        <div><h2 class="h4 mb-1"><i class="fas fa-quote-right text-success me-2"></i>Citation Generator</h2><p class="text-muted mb-0">APA, MLA, IEEE, Chicago · <?= $aiCount ?> generations</p></div>
        <a href="<?= e(iga_url('pages/student/ai-hub.php')) ?>" class="btn btn-outline-success btn-sm"><i class="fas fa-arrow-left me-1"></i>Back to AI Hub</a>
      </div>

      <div class="iga-card iga-card-static mb-4" data-aos="fade-up">
        <div class="row g-3">
          <div class="col-md-3"><label class="form-label small">Style</label><select class="form-select"><option>APA 7</option><option>MLA 9</option><option>IEEE</option><option>Chicago</option></select></div>
          <div class="col-md-5"><label class="form-label small">Source URL or DOI</label><input type="url" class="form-control" placeholder="https://…" /></div>
          <div class="col-md-4 d-flex align-items-end"><button class="btn btn-iga w-100" data-ai-generate="Citation">Generate citation</button></div>
        </div>
      </div>

      <div class="iga-card iga-card-static" data-aos="fade-up">
        <h5 class="mb-3">AI Output</h5>
        <div id="aiOutput" class="ai-panel">
          <?php if ($aiLogs): ?>
          <h6 class="small text-muted">Recent citations</h6>
          <ul class="small mb-0"><?php foreach ($aiLogs as $log): ?><li><?= e(date('M j, Y', strtotime((string) $log['created_at']))) ?> — <?= (int) $log['tokens_used'] ?> tokens used</li><?php endforeach; ?></ul>
          <?php else: ?>
          <p class="small text-muted mb-0">Enter a source above to generate a formatted citation.</p>
          <?php endif; ?>
        </div>
      </div>
<?php iga_portal_end(); ?>
