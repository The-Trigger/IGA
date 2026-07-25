<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'ai-hub.php';
$uid = (int) $user['id'];

$aiTotal = iga_count('SELECT COUNT(*) FROM ai_usage_logs WHERE user_id = ?', [$uid]);
$aiTokens = (int) iga_fetch_one('SELECT COALESCE(SUM(tokens_used),0) AS t FROM ai_usage_logs WHERE user_id = ?', [$uid])['t'];
$aiRecent = iga_fetch_all('SELECT * FROM ai_usage_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 8', [$uid]);
$creditsLeft = max(0, 1000 - $aiTokens);

$pageTitle = 'AI Hub — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
<style>#aiOutput { min-height: 160px; } #aiOutput:empty::before { content: "Select a tool below to generate content. AI output will appear here."; color: var(--iga-text-muted); font-style: italic; } .tool-tile button { all: unset; display: block; width: 100%; cursor: pointer; }</style>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>AI Hub</span>
      </nav>

      <div class="welcome-card mb-4" data-aos="fade-up">
        <div class="row align-items-center position-relative" style="z-index:1;">
          <div class="col-lg-8">
            <span class="ai-badge mb-2"><i class="fas fa-sparkles"></i> Premium AI Suite</span>
            <h2 class="mb-2">Advanced AI Learning Tools</h2>
            <p class="mb-0 opacity-90">19 intelligent assistants to accelerate your studies — from code debugging to exam readiness.</p>
          </div>
          <div class="col-lg-4 mt-3 mt-lg-0 text-lg-end">
            <span class="xp-chip"><i class="fas fa-bolt text-warning"></i> <?= number_format($creditsLeft) ?> AI credits left</span>
            <span class="xp-chip d-block mt-2"><i class="fas fa-chart-line text-success"></i> <?= $aiTotal ?> sessions · <?= number_format($aiTokens) ?> tokens</span>
          </div>
        </div>
      </div>

      <?php if ($aiRecent): ?>
      <div class="iga-card iga-card-static mb-4" data-aos="fade-up">
        <h6 class="mb-3">Recent AI usage</h6>
        <ul class="list-unstyled small mb-0">
          <?php foreach ($aiRecent as $log): ?>
          <li class="py-1 border-bottom"><strong><?= e($log['tool_name']) ?></strong> · <?= (int) $log['tokens_used'] ?> tokens · <?= e(date('M j, g:i A', strtotime((string) $log['created_at']))) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>

      <div class="iga-card iga-card-static mb-4" data-aos="fade-up">
        <h5 class="mb-3"><i class="fas fa-file-export text-success me-2"></i>AI Output</h5>
        <div id="aiOutput" class="ai-panel" role="region" aria-live="polite"></div>
      </div>

      <h5 class="mb-3 text-muted text-uppercase small" style="letter-spacing:.06em" data-aos="fade-up">Mentoring &amp; Study</h5>
      <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up"><a href="<?= e(iga_url('pages/student/ai-tutor.php')) ?>" class="tool-tile"><i class="fas fa-user-graduate"></i><h6>AI Mentor</h6><p class="small text-muted mb-0">Personal guidance</p></a></div>
        <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up"><div class="tool-tile"><button type="button" data-ai-generate="Study Companion"><i class="fas fa-book-reader"></i><h6>Study Companion</h6><p class="small text-muted mb-0">Guided study sessions</p></button></div></div>
        <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up"><div class="tool-tile"><button type="button" data-ai-generate="Homework Assistant"><i class="fas fa-pencil"></i><h6>Homework Assistant</h6><p class="small text-muted mb-0">Step-by-step help</p></button></div></div>
        <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up"><div class="tool-tile"><button type="button" data-ai-generate="Research Assistant"><i class="fas fa-magnifying-glass"></i><h6>Research Assistant</h6><p class="small text-muted mb-0">Source discovery</p></button></div></div>
        <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up"><a href="<?= e(iga_url('pages/student/ai-citation.php')) ?>" class="tool-tile"><i class="fas fa-quote-right"></i><h6>Citation Generator</h6><p class="small text-muted mb-0">APA / MLA / IEEE / Chicago</p></a></div>
        <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up"><div class="tool-tile"><button type="button" data-bs-toggle="modal" data-bs-target="#mindMapModal"><i class="fas fa-sitemap"></i><h6>Mind Map Generator</h6><p class="small text-muted mb-0">Visual concept maps</p></button></div></div>
        <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up"><div class="tool-tile"><button type="button" data-ai-generate="Diagram"><i class="fas fa-diagram-project"></i><h6>Diagram Generator</h6><p class="small text-muted mb-0">Flowcharts &amp; UML</p></button></div></div>
        <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up"><a href="<?= e(iga_url('pages/student/library.php')) ?>" class="tool-tile"><i class="fas fa-glasses"></i><h6>Reading Assistant</h6><p class="small text-muted mb-0">Summarize &amp; explain</p></a></div>
      </div>

      <h5 class="mb-3 text-muted text-uppercase small" style="letter-spacing:.06em" data-aos="fade-up">Code Tools</h5>
      <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up"><a href="<?= e(iga_url('pages/student/ai-code.php#debugger')) ?>" class="tool-tile"><i class="fas fa-bug"></i><h6>Code Debugger</h6><p class="small text-muted mb-0">Find &amp; fix bugs</p></a></div>
        <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up"><a href="<?= e(iga_url('pages/student/ai-code.php#explainer')) ?>" class="tool-tile"><i class="fas fa-code"></i><h6>Code Explainer</h6><p class="small text-muted mb-0">Line-by-line breakdown</p></a></div>
        <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up"><a href="<?= e(iga_url('pages/student/ai-code.php#generator')) ?>" class="tool-tile"><i class="fas fa-wand-magic-sparkles"></i><h6>Code Generator</h6><p class="small text-muted mb-0">Scaffold solutions</p></a></div>
      </div>

      <h5 class="mb-3 text-muted text-uppercase small" style="letter-spacing:.06em" data-aos="fade-up">Writing &amp; Language</h5>
      <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up"><a href="<?= e(iga_url('pages/student/ai-writing.php#essay')) ?>" class="tool-tile"><i class="fas fa-file-pen"></i><h6>Essay Reviewer</h6><p class="small text-muted mb-0">Structure &amp; clarity</p></a></div>
        <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up"><a href="<?= e(iga_url('pages/student/ai-writing.php#grammar')) ?>" class="tool-tile"><i class="fas fa-spell-check"></i><h6>Grammar Checker</h6><p class="small text-muted mb-0">Fix errors instantly</p></a></div>
        <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up"><a href="<?= e(iga_url('pages/student/ai-writing.php#style')) ?>" class="tool-tile"><i class="fas fa-feather"></i><h6>Writing Style</h6><p class="small text-muted mb-0">Tone &amp; voice polish</p></a></div>
        <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up"><a href="<?= e(iga_url('pages/student/ai-language.php#pronunciation')) ?>" class="tool-tile"><i class="fas fa-volume-high"></i><h6>Pronunciation Coach</h6><p class="small text-muted mb-0">Phonetic feedback</p></a></div>
        <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up"><a href="<?= e(iga_url('pages/student/ai-language.php#speaking')) ?>" class="tool-tile"><i class="fas fa-microphone"></i><h6>Speaking Practice</h6><p class="small text-muted mb-0">Conversation drills</p></a></div>
        <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up"><a href="<?= e(iga_url('pages/student/ai-language.php#vocabulary')) ?>" class="tool-tile"><i class="fas fa-book"></i><h6>Vocabulary Builder</h6><p class="small text-muted mb-0">Flashcards &amp; quizzes</p></a></div>
      </div>

      <h5 class="mb-3 text-muted text-uppercase small" style="letter-spacing:.06em" data-aos="fade-up">Exam Intelligence</h5>
      <div class="row g-3" data-aos="fade-up">
        <div class="col-6 col-md-4 col-lg-3"><a href="<?= e(iga_url('pages/student/ai-exam-readiness.php#score')) ?>" class="tool-tile"><i class="fas fa-gauge-high"></i><h6>Exam Readiness Score</h6><p class="small text-muted mb-0">Predicted performance</p></a></div>
        <div class="col-6 col-md-4 col-lg-3"><a href="<?= e(iga_url('pages/student/ai-exam-readiness.php#gaps')) ?>" class="tool-tile"><i class="fas fa-chart-pie"></i><h6>Knowledge Gap Detection</h6><p class="small text-muted mb-0">Weak topic analysis</p></a></div>
      </div>

      <div class="modal fade" id="mindMapModal" tabindex="-1" aria-labelledby="mindMapModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="mindMapModalLabel"><i class="fas fa-sitemap text-success me-2"></i>Mind Map Generator</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <input type="text" class="form-control mb-3" placeholder="Topic, e.g. React Hooks" />
              <button class="btn btn-iga" data-ai-generate="Mind Map" data-bs-dismiss="modal">Generate mind map</button>
            </div>
          </div>
        </div>
      </div>
<?php iga_portal_end(); ?>
