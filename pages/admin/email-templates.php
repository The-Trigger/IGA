<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('admin');
$igaCurrent = 'email-templates.php';

$templates = iga_fetch_all('SELECT * FROM email_templates ORDER BY name ASC');
$firstTemplate = $templates[0] ?? null;

$topbarTitle = 'Email Templates';
$pageTitle = 'Email Templates | IGA Admin';
$pageDescription = 'Manage transactional email templates.';
iga_portal_begin('admin', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="iga-card iga-card-static">
            <h5 class="mb-3">Templates</h5>
            <div class="list-group list-group-flush">
              <?php foreach ($templates as $i => $tpl): ?>
              <button type="button" class="list-group-item list-group-item-action border-0 px-0<?= $i === 0 ? ' active' : '' ?>" data-template-id="<?= (int) $tpl['id'] ?>" data-name="<?= e($tpl['name']) ?>" data-subject="<?= e($tpl['subject']) ?>" data-body="<?= e($tpl['body']) ?>">
                <?= e($tpl['name']) ?>
                <span class="badge <?= ($tpl['status'] ?? '') === 'active' ? 'bg-success' : 'bg-secondary' ?> ms-1"><?= e(ucfirst((string) $tpl['status'])) ?></span>
              </button>
              <?php endforeach; ?>
              <?php if (!$templates): ?><p class="text-muted small mb-0">No templates in database.</p><?php endif; ?>
            </div>
          </div>
        </div>
        <div class="col-lg-8">
          <div class="iga-card iga-card-static">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="mb-0" id="templateTitle"><?= e($firstTemplate['name'] ?? 'Template') ?></h5>
              <div class="d-flex gap-2">
                <button class="btn btn-sm btn-iga-outline" onclick="IGA.toast('Test email sent (demo)', 'success')"><i class="fas fa-paper-plane me-1"></i> Send test</button>
                <button class="btn btn-sm btn-iga" onclick="IGA.toast('Template saved (demo)', 'success')"><i class="fas fa-save me-1"></i> Save</button>
              </div>
            </div>
            <div class="mb-3"><label class="form-label small" for="emailSubject">Subject</label><input type="text" class="form-control" id="emailSubject" value="<?= e($firstTemplate['subject'] ?? '') ?>" /></div>
            <div class="mb-3"><label class="form-label small" for="emailBody">Body (HTML)</label><textarea class="form-control font-monospace" id="emailBody" rows="12"><?= e($firstTemplate['body'] ?? '') ?></textarea></div>
            <p class="small text-muted mb-0"><i class="fas fa-code me-1"></i>Variables: <code>{{name}}</code>, <code>{{email}}</code>, <code>{{dashboard_url}}</code>, <code>{{course_name}}</code></p>
          </div>
        </div>
      </div>

  <script>
    document.querySelectorAll('[data-template-id]').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('[data-template-id]').forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('templateTitle').textContent = btn.dataset.name;
        document.getElementById('emailSubject').value = btn.dataset.subject;
        document.getElementById('emailBody').value = btn.dataset.body;
      });
    });
  </script>
<?php iga_portal_end(); ?>
