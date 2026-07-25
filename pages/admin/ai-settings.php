<?php
require_once __DIR__ . '/../../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = iga_require_login('admin');
    $keys = [
        'ai_enabled' => isset($_POST['ai_enabled']) ? '1' : '0',
        'ai_provider' => trim((string) ($_POST['ai_provider'] ?? 'openai')),
    ];
    $stmt = iga_db()->prepare(
        'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = NOW()'
    );
    foreach ($keys as $key => $val) {
        $stmt->execute([$key, $val]);
    }
    iga_flash('success', 'AI settings saved successfully.');
    header('Location: ' . iga_url('pages/admin/ai-settings.php'));
    exit;
}

$user = iga_require_login('admin');
$igaCurrent = 'ai-settings.php';
$flashSuccess = iga_flash('success');

$aiEnabled = iga_setting('ai_enabled', '1') === '1';
$aiProvider = iga_setting('ai_provider', 'openai');
$monthTokens = (int) iga_fetch_one(
    'SELECT COALESCE(SUM(tokens_used), 0) AS t FROM ai_usage_logs WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())'
)['t'];
$toolUsage = iga_fetch_all(
    'SELECT tool_name, SUM(tokens_used) AS tokens FROM ai_usage_logs
     WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())
     GROUP BY tool_name ORDER BY tokens DESC LIMIT 4'
);
$platformCap = 500000;

$topbarTitle = 'AI Settings';
$pageTitle = 'AI Settings | IGA Admin';
$pageDescription = 'Manage AI providers, features, usage limits, and model selection.';
iga_portal_begin('admin', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="mb-4"><h4 class="mb-1">AI Configuration</h4><p class="text-muted mb-0">Manage AI providers, features, usage limits, and model selection.</p></div>
      <?php if ($flashSuccess): ?><div class="alert alert-success border-0"><?= e($flashSuccess) ?></div><?php endif; ?>

      <form id="aiSettingsForm" method="post">
        <div class="row g-4">
          <div class="col-lg-8">
            <div class="iga-card iga-card-static mb-4">
              <h5 class="mb-3"><i class="fas fa-key text-success me-2"></i>Provider Settings</h5>
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="defaultProvider" class="form-label">Default provider</label>
                  <select class="form-select" id="defaultProvider" name="ai_provider">
                    <option value="openai"<?= $aiProvider === 'openai' ? ' selected' : '' ?>>OpenAI</option>
                    <option value="anthropic"<?= $aiProvider === 'anthropic' ? ' selected' : '' ?>>Anthropic</option>
                    <option value="google"<?= $aiProvider === 'google' ? ' selected' : '' ?>>Google</option>
                  </select>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                  <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="aiEnabled" name="ai_enabled"<?= $aiEnabled ? ' checked' : '' ?> />
                    <label class="form-check-label" for="aiEnabled">AI features enabled</label>
                  </div>
                </div>
              </div>
            </div>
            <div class="iga-card iga-card-static mb-4">
              <h5 class="mb-3"><i class="fas fa-toggle-on text-success me-2"></i>Feature Toggles</h5>
              <div class="row g-3">
                <div class="col-md-6"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="featTutor" checked /><label class="form-check-label" for="featTutor">AI Tutor chat</label></div></div>
                <div class="col-md-6"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="featSummary" checked /><label class="form-check-label" for="featSummary">Lesson summaries</label></div></div>
                <div class="col-md-6"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="featQuiz" checked /><label class="form-check-label" for="featQuiz">Quiz generator</label></div></div>
                <div class="col-md-6"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="featTranslate" checked /><label class="form-check-label" for="featTranslate">Auto-translation</label></div></div>
              </div>
            </div>
            <div class="iga-card iga-card-static">
              <h5 class="mb-3"><i class="fas fa-gauge-high text-success me-2"></i>Usage Limits</h5>
              <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Student daily limit</label><input type="number" class="form-control" value="50" /></div>
                <div class="col-md-4"><label class="form-label">Instructor daily limit</label><input type="number" class="form-control" value="200" /></div>
                <div class="col-md-4"><label class="form-label">Platform monthly cap</label><input type="number" class="form-control" value="<?= $platformCap ?>" /></div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="iga-card iga-card-static mb-4">
              <h5 class="mb-3">Usage This Month</h5>
              <div class="mb-3">
                <div class="d-flex justify-content-between small mb-1"><span>Platform cap</span><span><?= number_format($monthTokens / 1000, 0) ?>k / <?= number_format($platformCap / 1000) ?>k</span></div>
                <div class="progress" style="height:8px"><div class="progress-bar bg-success" style="width:<?= min(100, round(($monthTokens / max(1, $platformCap)) * 100)) ?>%"></div></div>
              </div>
              <ul class="list-unstyled small mb-0">
                <?php foreach ($toolUsage as $tu): ?>
                <li class="d-flex justify-content-between py-1"><span><?= e($tu['tool_name']) ?></span><strong><?= number_format((int) $tu['tokens']) ?></strong></li>
                <?php endforeach; ?>
                <?php if (!$toolUsage): ?><li class="text-muted">No AI usage logged this month.</li><?php endif; ?>
              </ul>
            </div>
            <div class="iga-card iga-card-static sticky-top" style="top:calc(var(--iga-topbar-height) + 1rem)">
              <button type="submit" class="btn btn-iga w-100 mb-2"><i class="fas fa-save me-1"></i> Save AI Settings</button>
              <a href="<?= e(iga_url('pages/admin/reports.php')) ?>" class="btn btn-iga-outline w-100"><i class="fas fa-chart-bar me-1"></i> View AI Report</a>
            </div>
          </div>
        </div>
      </form>

  <script>
    document.getElementById("testAiConnection")?.addEventListener("click", () => {
      IGA.showLoading();
      setTimeout(() => { IGA.hideLoading(); IGA.toast("AI provider connected (demo)", "success"); }, 1100);
    });
  </script>
<?php iga_portal_end(); ?>
