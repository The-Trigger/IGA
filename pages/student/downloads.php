<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'downloads.php';
$uid = (int) $user['id'];

$downloads = iga_fetch_all(
    'SELECT d.*, c.title AS course_title
     FROM downloads d
     LEFT JOIN courses c ON c.id = d.course_id
     WHERE d.user_id = ?
     ORDER BY d.created_at DESC',
    [$uid]
);

$syncedCount = count(array_filter($downloads, fn($d) => $d['sync_status'] === 'synced'));
$pdfCount = count(array_filter($downloads, fn($d) => ($d['file_type'] ?? '') === 'pdf'));

$pageTitle = 'Downloads — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Downloads</span>
      </nav>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-aos="fade-up">
        <div>
          <h2 class="h4 mb-1"><i class="fas fa-download text-success me-2"></i>Offline Downloads</h2>
          <p class="text-muted mb-0">Synced materials for offline study</p>
        </div>
        <button class="btn btn-iga btn-sm" type="button"><i class="fas fa-sync me-1"></i>Sync all</button>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-md-4" data-aos="fade-up">
          <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-cloud-arrow-down"></i></div>
            <p class="stat-value"><?= count($downloads) ?></p>
            <p class="stat-label">Total downloads</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="50">
          <div class="stat-card">
            <div class="stat-icon gold"><i class="fas fa-file-pdf"></i></div>
            <p class="stat-value"><?= $pdfCount ?></p>
            <p class="stat-label">PDFs &amp; slides</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
          <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-hard-drive"></i></div>
            <p class="stat-value"><?= $syncedCount ?></p>
            <p class="stat-label">Synced items</p>
          </div>
        </div>
      </div>

      <div class="iga-card iga-card-static" data-aos="fade-up">
        <div class="table-responsive">
          <table class="table table-iga mb-0">
            <thead>
              <tr>
                <th>Title</th>
                <th>Type</th>
                <th>Course</th>
                <th>Size</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($downloads as $dl):
                  $type = strtolower((string) ($dl['file_type'] ?? 'pdf'));
                  $typeIcon = match ($type) {
                      'pdf' => 'fa-file-pdf text-danger',
                      'ipynb', 'code' => 'fa-code text-primary',
                      'video', 'mp4' => 'fa-film text-success',
                      default => 'fa-file-lines text-primary',
                  };
                  $statusClass = iga_status_badge_class((string) $dl['sync_status']);
                  $statusLabel = $dl['sync_status'] === 'pending' ? 'Pending sync' : ucfirst((string) $dl['sync_status']);
              ?>
              <tr>
                <td><?= e($dl['title']) ?></td>
                <td><i class="fas <?= $typeIcon ?> me-1"></i><?= e(strtoupper($type)) ?></td>
                <td><?= e($dl['course_title'] ?? '—') ?></td>
                <td><?= e($dl['file_size'] ?? '—') ?></td>
                <td><span class="badge <?= $statusClass ?>"><?= e($statusLabel) ?></span></td>
                <td><button class="btn btn-sm btn-outline-success"><i class="fas fa-eye"></i></button> <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php if (!$downloads): iga_empty_state('No downloads yet.'); endif; ?>
      </div>
<?php iga_portal_end(); ?>
