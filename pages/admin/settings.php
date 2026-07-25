<?php
require_once __DIR__ . '/../../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = iga_require_login('admin');
    $keys = [
        'site_name' => trim((string) ($_POST['site_name'] ?? '')),
        'primary_color' => trim((string) ($_POST['primary_color'] ?? '')),
        'secondary_color' => trim((string) ($_POST['secondary_color'] ?? '')),
        'maintenance_mode' => isset($_POST['maintenance_mode']) ? '1' : '0',
    ];
    $stmt = iga_db()->prepare(
        'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = NOW()'
    );
    foreach ($keys as $key => $val) {
        if ($val !== '') {
            $stmt->execute([$key, $val]);
        }
    }
    iga_flash('success', 'Settings saved successfully.');
    header('Location: ' . iga_url('pages/admin/settings.php'));
    exit;
}

$user = iga_require_login('admin');
$igaCurrent = 'settings.php';
$flashSuccess = iga_flash('success');

$siteName = iga_setting('site_name', 'Ikigugu Group Academy');
$primaryColor = iga_setting('primary_color', '#198754');
$secondaryColor = iga_setting('secondary_color', '#FFC107');
$maintenanceMode = iga_setting('maintenance_mode', '0') === '1';

$topbarTitle = 'Settings';
$pageTitle = 'Settings | IGA Admin';
$pageDescription = 'Configure branding, email, payments, and localization.';
iga_portal_begin('admin', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="mb-4"><h4 class="mb-1">Platform Settings</h4><p class="text-muted mb-0">Configure branding, email, payments, and localization.</p></div>
      <?php if ($flashSuccess): ?><div class="alert alert-success border-0"><?= e($flashSuccess) ?></div><?php endif; ?>

      <form id="settingsForm" method="post">
        <div class="row g-4">
          <div class="col-lg-8">
            <div class="iga-card iga-card-static mb-4">
              <h5 class="mb-3"><i class="fas fa-palette text-success me-2"></i>Branding</h5>
              <div class="row g-3">
                <div class="col-md-6"><label for="siteName" class="form-label">Site name</label><input type="text" class="form-control" id="siteName" name="site_name" value="<?= e($siteName) ?>" required /></div>
                <div class="col-md-6"><label for="siteTagline" class="form-label">Tagline</label><input type="text" class="form-control" id="siteTagline" value="Learn smarter with AI" /></div>
                <div class="col-md-4"><label for="primaryColor" class="form-label">Primary color</label><input type="color" class="form-control form-control-color w-100" id="primaryColor" name="primary_color" value="<?= e($primaryColor) ?>" /></div>
                <div class="col-md-4"><label for="secondaryColor" class="form-label">Secondary color</label><input type="color" class="form-control form-control-color w-100" id="secondaryColor" name="secondary_color" value="<?= e($secondaryColor) ?>" /></div>
                <div class="col-md-4"><div class="form-check form-switch mt-4"><input class="form-check-input" type="checkbox" id="maintenanceMode" name="maintenance_mode"<?= $maintenanceMode ? ' checked' : '' ?> /><label class="form-check-label" for="maintenanceMode">Maintenance mode</label></div></div>
              </div>
            </div>
            <div class="iga-card iga-card-static mb-4">
              <h5 class="mb-3"><i class="fas fa-envelope text-success me-2"></i>Email</h5>
              <div class="row g-3">
                <div class="col-md-6"><label class="form-label">SMTP host</label><input type="text" class="form-control" placeholder="smtp.example.com" /></div>
                <div class="col-md-3"><label class="form-label">Port</label><input type="number" class="form-control" value="587" /></div>
                <div class="col-md-3"><label class="form-label">From email</label><input type="email" class="form-control" value="noreply@iga.academy" /></div>
              </div>
            </div>
            <div class="iga-card iga-card-static">
              <h5 class="mb-3"><i class="fas fa-credit-card text-success me-2"></i>Payments</h5>
              <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Payment provider</label><select class="form-select"><option>Stripe</option><option>PayPal</option><option>Flutterwave</option></select></div>
                <div class="col-md-6"><label class="form-label">Default currency</label><select class="form-select"><option>USD</option><option>RWF</option></select></div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="iga-card iga-card-static sticky-top" style="top:calc(var(--iga-topbar-height) + 1rem)">
              <h5 class="mb-3">Save Changes</h5>
              <p class="text-muted small">Branding settings are stored in the database.</p>
              <button type="submit" class="btn btn-iga w-100 mb-2"><i class="fas fa-save me-1"></i> Save Settings</button>
              <button type="reset" class="btn btn-iga-outline w-100">Reset form</button>
            </div>
          </div>
        </div>
      </form>
<?php iga_portal_end(); ?>
