<?php
require_once __DIR__ . '/../../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = iga_require_login('student');
    $uid = (int) $user['id'];
    $first = trim((string) ($_POST['first_name'] ?? ''));
    $last = trim((string) ($_POST['last_name'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $bio = trim((string) ($_POST['bio'] ?? ''));
    if ($first !== '' && $last !== '') {
        $stmt = iga_db()->prepare('UPDATE users SET first_name = ?, last_name = ?, phone = ?, bio = ? WHERE id = ?');
        $stmt->execute([$first, $last, $phone !== '' ? $phone : null, $bio !== '' ? $bio : null, $uid]);
        iga_flash('success', 'Profile updated successfully.');
    } else {
        iga_flash('error', 'First and last name are required.');
    }
    header('Location: ' . iga_url('pages/student/profile.php'));
    exit;
}

$user = iga_require_login('student');
$igaCurrent = 'profile.php';
$uid = (int) $user['id'];
$profile = iga_fetch_one('SELECT email, first_name, last_name, phone, bio, two_factor_enabled FROM users WHERE id = ?', [$uid]) ?: $user;
$flashSuccess = iga_flash('success');
$flashError = iga_flash('error');

$pageTitle = 'Profile & Settings — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Profile & Settings</span>
      </nav>

      <div class="mb-4" data-aos="fade-up"><h2 class="h4 mb-1">Profile & settings</h2><p class="text-muted mb-0">Manage your account preferences</p></div>
      <?php if ($flashSuccess): ?><div class="alert alert-success border-0"><?= e($flashSuccess) ?></div><?php endif; ?>
      <?php if ($flashError): ?><div class="alert alert-danger border-0"><?= e($flashError) ?></div><?php endif; ?>
      <div class="iga-card iga-card-static" data-aos="fade-up">
        <ul class="nav nav-tabs player-tabs" role="tablist">
          <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabPersonal">Personal</button></li>
          <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabSecurity">Security</button></li>
          <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabNotif">Notifications</button></li>
          <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabPrivacy">Privacy</button></li>
          <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabLanguage">Language</button></li>
          <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabTheme">Theme</button></li>
        </ul>
        <div class="tab-content pt-4">
          <div class="tab-pane fade show active" id="tabPersonal">
            <form method="post" class="row g-3">
              <div class="col-md-6"><label class="form-label small">First name</label><input class="form-control" name="first_name" value="<?= e($profile['first_name']) ?>" required /></div>
              <div class="col-md-6"><label class="form-label small">Last name</label><input class="form-control" name="last_name" value="<?= e($profile['last_name']) ?>" required /></div>
              <div class="col-md-6"><label class="form-label small">Email</label><input class="form-control" type="email" value="<?= e($profile['email'] ?? '') ?>" readonly disabled /></div>
              <div class="col-md-6"><label class="form-label small">Phone</label><input class="form-control" name="phone" value="<?= e((string) ($profile['phone'] ?? '')) ?>" /></div>
              <div class="col-12"><label class="form-label small">Bio</label><textarea class="form-control" name="bio" rows="3"><?= e((string) ($profile['bio'] ?? '')) ?></textarea></div>
              <div class="col-12"><button type="submit" class="btn btn-iga">Save changes</button></div>
            </form>
          </div>
          <div class="tab-pane fade" id="tabSecurity">
            <div class="row g-3 max-w-600">
              <div class="col-12"><label class="form-label small">Current password</label><input class="form-control" type="password" /></div>
              <div class="col-md-6"><label class="form-label small">New password</label><input class="form-control" type="password" /></div>
              <div class="col-md-6"><label class="form-label small">Confirm password</label><input class="form-control" type="password" /></div>
              <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" id="2fa" <?= !empty($user['two_factor_enabled']) ? 'checked' : '' ?> disabled /><label class="form-check-label" for="2fa">Two-factor authentication <?= !empty($user['two_factor_enabled']) ? 'enabled' : 'disabled' ?></label></div></div>
              <div class="col-12"><button class="btn btn-iga" type="button" disabled>Update security</button></div>
            </div>
          </div>
          <div class="tab-pane fade" id="tabNotif">
            <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" checked id="n1" /><label class="form-check-label" for="n1">Email: assignment deadlines</label></div>
            <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" checked id="n2" /><label class="form-check-label" for="n2">Push: live class reminders</label></div>
            <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="n3" /><label class="form-check-label" for="n3">Marketing updates</label></div>
          </div>
          <div class="tab-pane fade" id="tabPrivacy">
            <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" checked id="p1" /><label class="form-check-label" for="p1">Show profile on leaderboard</label></div>
            <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="p2" /><label class="form-check-label" for="p2">Allow instructors to see activity stats</label></div>
            <p class="small text-muted">Download your data or request deletion via support.</p>
          </div>
          <div class="tab-pane fade" id="tabLanguage">
            <label class="form-label small">Display language</label>
            <select class="form-select w-auto"><option>English</option><option>Français</option><option>Kinyarwanda</option></select>
          </div>
          <div class="tab-pane fade" id="tabTheme">
            <p class="small text-muted">Toggle light/dark mode. Preference is saved automatically.</p>
            <button class="btn btn-outline-secondary" type="button" data-theme-toggle><i class="fas fa-moon me-2"></i>Toggle theme</button>
          </div>
        </div>
      </div>
<?php iga_portal_end(); ?>
