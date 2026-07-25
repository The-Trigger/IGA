<?php
require_once __DIR__ . '/../../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = iga_require_login('instructor');
    $uid = (int) $user['id'];
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $bio = trim((string) ($_POST['bio'] ?? ''));
    $title = trim((string) ($_POST['title'] ?? ''));
    $stmt = iga_db()->prepare('UPDATE users SET phone = ?, bio = ?, title = ? WHERE id = ?');
    $stmt->execute([
        $phone !== '' ? $phone : null,
        $bio !== '' ? $bio : null,
        $title !== '' ? $title : null,
        $uid,
    ]);
    iga_flash('success', 'Profile updated successfully.');
    header('Location: ' . iga_url('pages/instructor/profile.php'));
    exit;
}

$user = iga_require_login('instructor');
$igaCurrent = 'profile.php';
$iid = (int) $user['id'];
$flashSuccess = iga_flash('success');

$stats = iga_fetch_one(
    'SELECT COALESCE(AVG(cr.rating), 0) AS avg_rating, COUNT(cr.id) AS review_count,
            COALESCE(SUM(c.students_count), 0) AS total_students,
            SUM(CASE WHEN c.status = "published" THEN 1 ELSE 0 END) AS active_courses
     FROM courses c
     LEFT JOIN course_reviews cr ON cr.course_id = c.id
     WHERE c.instructor_id = ?',
    [$iid]
);
$avgRating = round((float) ($stats['avg_rating'] ?? 0), 1);
$reviewCount = (int) ($stats['review_count'] ?? 0);
$totalStudents = (int) ($stats['total_students'] ?? 0);
$activeCourses = (int) ($stats['active_courses'] ?? 0);
$displayName = iga_full_name($user);
if (!empty($user['title']) && stripos($displayName, (string) $user['title']) !== 0) {
    $displayName = trim($user['title'] . ' ' . $displayName);
}

$topbarTitle = 'Public Profile';
$pageTitle = 'Instructor Profile | IGA';
$pageDescription = 'Edit your public instructor profile.';
iga_portal_begin('instructor', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h4 mb-1">Public Profile Editor</h1><p class="text-muted mb-0">How students see you on the course catalog and instructor pages.</p></div>
        <button class="btn btn-iga btn-sm" onclick="IGA.toast('Profile published (demo)', 'success')"><i class="fas fa-eye me-1"></i> Preview public page</button>
      </div>
      <?php if ($flashSuccess): ?><div class="alert alert-success border-0"><?= e($flashSuccess) ?></div><?php endif; ?>

      <div class="row g-4">
        <div class="col-lg-4">
          <div class="iga-card iga-card-static text-center">
            <div class="iga-logo mx-auto mb-3" style="width:96px;height:96px;font-size:1.5rem"><?= e(iga_initials($user)) ?></div>
            <button class="btn btn-sm btn-iga-outline mb-3"><i class="fas fa-camera me-1"></i> Change photo</button>
            <div class="text-start">
              <p class="small mb-1"><i class="fas fa-star text-warning me-1"></i> <?= e((string) $avgRating) ?> rating · <?= number_format($totalStudents) ?> students</p>
              <p class="small mb-0"><i class="fas fa-book me-1 text-success"></i> <?= $activeCourses ?> active courses · <?= number_format($reviewCount) ?> reviews</p>
            </div>
          </div>
        </div>
        <div class="col-lg-8">
          <div class="iga-card iga-card-static">
            <form method="post">
              <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="displayName">Display name</label><input type="text" class="form-control" id="displayName" value="<?= e($displayName) ?>" readonly /></div>
                <div class="col-md-6"><label class="form-label" for="title">Professional title</label><input type="text" class="form-control" id="title" name="title" value="<?= e((string) ($user['title'] ?? '')) ?>" /></div>
                <div class="col-md-6"><label class="form-label" for="phone">Phone</label><input type="text" class="form-control" id="phone" name="phone" value="<?= e((string) ($user['phone'] ?? '')) ?>" /></div>
                <div class="col-12"><label class="form-label" for="bio">Bio</label><textarea class="form-control" id="bio" name="bio" rows="4"><?= e((string) ($user['bio'] ?? '')) ?></textarea></div>
                <div class="col-md-6"><label class="form-label" for="expertise">Areas of expertise</label><input type="text" class="form-control" id="expertise" value="Web Development, Machine Learning, Data Structures" readonly /></div>
                <div class="col-md-6"><label class="form-label" for="email">Email</label><input type="email" class="form-control" id="email" value="<?= e($user['email']) ?>" readonly /></div>
                <div class="col-12"><label class="form-label" for="slug">Public URL slug</label><div class="input-group"><span class="input-group-text">iga.academy/instructors/</span><input type="text" class="form-control" id="slug" value="<?= e(strtolower($user['first_name'] . '-' . $user['last_name'])) ?>" readonly /></div></div>
              </div>
              <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-iga">Save changes</button>
                <button type="reset" class="btn btn-iga-outline">Reset</button>
              </div>
            </form>
          </div>
        </div>
      </div>
<?php iga_portal_end(); ?>
