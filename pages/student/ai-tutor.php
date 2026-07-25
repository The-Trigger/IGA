<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'ai-tutor.php';
$uid = (int) $user['id'];
$tool = 'ai-tutor';

$aiCount = iga_count('SELECT COUNT(*) FROM ai_usage_logs WHERE user_id = ? AND tool_name = ?', [$uid, $tool]);
$aiTokens = (int) iga_fetch_one('SELECT COALESCE(SUM(tokens_used),0) AS t FROM ai_usage_logs WHERE user_id = ? AND tool_name = ?', [$uid, $tool])['t'];
$aiLogs = iga_fetch_all('SELECT * FROM ai_usage_logs WHERE user_id = ? AND tool_name = ? ORDER BY created_at DESC LIMIT 5', [$uid, $tool]);

$pageTitle = 'AI Tutor — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>AI Tutor</span>
      </nav>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-aos="fade-up">
        <div><h2 class="h4 mb-1"><i class="fas fa-robot text-success me-2"></i>AI Tutor</h2><p class="text-muted mb-0">Ask anything about your courses — text or voice</p></div>
        <span class="ai-badge"><i class="fas fa-sparkles"></i> <?= $aiCount ?> sessions · <?= number_format($aiTokens) ?> tokens</span>
      </div>
      <div class="iga-card iga-card-static p-0 overflow-hidden" data-aos="fade-up">
        <div class="chat-container">
          <div id="chatMessages" class="chat-messages">
            <div class="msg ai">Hi <?= e($user['first_name']) ?>! I'm your IGA tutor. What would you like to learn today?</div>
            <?php if ($aiLogs): ?><div class="msg ai small text-muted">You've used AI Tutor <?= $aiCount ?> time<?= $aiCount === 1 ? '' : 's' ?>. Last session: <?= e(date('M j', strtotime((string) $aiLogs[0]['created_at']))) ?>.</div><?php endif; ?>
          </div>
          <form id="aiTutorForm" class="chat-input-bar">
            <button type="button" class="btn btn-outline-secondary" id="voiceInputBtn" aria-label="Voice input"><i class="fas fa-microphone"></i></button>
            <input type="text" class="form-control" id="chatInput" placeholder="Ask a question…" autocomplete="off" />
            <button type="button" class="btn btn-outline-secondary" id="voiceOutputBtn" aria-label="Voice output"><i class="fas fa-volume-up"></i></button>
            <button type="submit" class="btn btn-iga"><i class="fas fa-paper-plane"></i></button>
          </form>
        </div>
      </div>
      <?php if ($aiLogs): ?>
      <div class="iga-card iga-card-static mt-3" data-aos="fade-up">
        <h6 class="mb-2">Usage history</h6>
        <ul class="list-unstyled small mb-0"><?php foreach ($aiLogs as $log): ?><li class="py-1"><?= e(date('M j, g:i A', strtotime((string) $log['created_at']))) ?> · <?= (int) $log['tokens_used'] ?> tokens</li><?php endforeach; ?></ul>
      </div>
      <?php endif; ?>
      <div class="row g-3 mt-3">
        <div class="col-md-4"><div class="tool-tile"><i class="fas fa-lightbulb"></i><h6>Hint mode</h6><p class="small text-muted mb-0">Socratic hints, not full answers</p></div></div>
        <div class="col-md-4"><div class="tool-tile"><i class="fas fa-code"></i><h6>Code review</h6><p class="small text-muted mb-0">Paste snippets for feedback</p></div></div>
        <div class="col-md-4"><div class="tool-tile"><i class="fas fa-language"></i><h6>Multilingual</h6><p class="small text-muted mb-0">EN, FR, Kinyarwanda</p></div></div>
      </div>
<?php iga_portal_end(); ?>
