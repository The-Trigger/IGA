<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'ai-language.php';
$uid = (int) $user['id'];
$tool = 'ai-language';

$aiCount = iga_count('SELECT COUNT(*) FROM ai_usage_logs WHERE user_id = ? AND tool_name = ?', [$uid, $tool]);
$aiLogs = iga_fetch_all('SELECT * FROM ai_usage_logs WHERE user_id = ? AND tool_name = ? ORDER BY created_at DESC LIMIT 5', [$uid, $tool]);

$pageTitle = 'AI Language — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>AI Language</span>
      </nav>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-aos="fade-up">
        <div><h2 class="h4 mb-1"><i class="fas fa-language text-success me-2"></i>AI Language Tools</h2><p class="text-muted mb-0">Pronunciation, speaking, and vocabulary · <?= $aiCount ?> sessions</p></div>
        <a href="<?= e(iga_url('pages/student/ai-hub.php')) ?>" class="btn btn-outline-success btn-sm"><i class="fas fa-arrow-left me-1"></i>Back to AI Hub</a>
      </div>

      <div class="row g-4">
        <div class="col-lg-4" id="pronunciation" data-aos="fade-up">
          <div class="iga-card iga-card-static h-100">
            <h5 class="mb-3"><i class="fas fa-volume-high text-success me-2"></i>Pronunciation Coach</h5>
            <input type="text" class="form-control mb-3" placeholder="Word or phrase…" />
            <button class="btn btn-iga w-100" data-ai-generate="Pronunciation">Get feedback</button>
          </div>
        </div>
        <div class="col-lg-4" id="speaking" data-aos="fade-up" data-aos-delay="50">
          <div class="iga-card iga-card-static h-100">
            <h5 class="mb-3"><i class="fas fa-microphone text-warning me-2"></i>Speaking Practice</h5>
            <select class="form-select mb-3"><option>Job interview</option><option>Class presentation</option><option>Casual conversation</option></select>
            <button class="btn btn-iga w-100" data-ai-generate="Speaking Practice">Start drill</button>
          </div>
        </div>
        <div class="col-lg-4" id="vocabulary" data-aos="fade-up" data-aos-delay="100">
          <div class="iga-card iga-card-static h-100">
            <h5 class="mb-3"><i class="fas fa-book text-success me-2"></i>Vocabulary Builder</h5>
            <input type="text" class="form-control mb-3" placeholder="Topic, e.g. Web Development" />
            <button class="btn btn-iga w-100" data-ai-generate="Vocabulary">Generate flashcards</button>
          </div>
        </div>
      </div>

      <div class="iga-card iga-card-static mt-4" data-aos="fade-up">
        <h5 class="mb-3">AI Output</h5>
        <div id="aiOutput" class="ai-panel">
          <?php if ($aiLogs): ?><ul class="small mb-0"><?php foreach ($aiLogs as $log): ?><li><?= e(date('M j', strtotime((string) $log['created_at']))) ?> — <?= (int) $log['tokens_used'] ?> tokens</li><?php endforeach; ?></ul><?php else: ?><p class="small text-muted mb-0">Select a language tool above to see results.</p><?php endif; ?>
        </div>
      </div>
<?php
iga_portal_end();
?>
<script>document.addEventListener("DOMContentLoaded", () => { const el = document.getElementById(location.hash.replace("#", "")); if (el) el.scrollIntoView({ behavior: "smooth", block: "start" }); });</script>
