<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('admin');
$igaCurrent = 'storage.php';

$usedGb = (float) iga_setting('storage_used_gb', '128');
$totalGb = (float) iga_setting('storage_total_gb', '500');
$availableGb = max(0, $totalGb - $usedGb);
$utilization = $totalGb > 0 ? round(($usedGb / $totalGb) * 100, 1) : 0;

$topbarTitle = 'Storage';
$pageTitle = 'Storage | IGA Admin';
$pageDescription = 'Monitor disk usage across course assets, uploads, and media.';
iga_portal_begin('admin', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="mb-4"><h4 class="mb-1">Storage Management</h4><p class="text-muted mb-0">Monitor disk usage across course assets, uploads, and media.</p></div>

      <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="stat-card iga-card-static"><div class="stat-value"><?= number_format($usedGb, 0) ?> GB</div><div class="stat-label">Total used</div><small class="text-muted">of <?= number_format($totalGb, 0) ?> GB quota</small></div></div>
        <div class="col-md-4"><div class="stat-card iga-card-static"><div class="stat-value"><?= $utilization ?>%</div><div class="stat-label">Utilization</div><small class="<?= $utilization > 80 ? 'text-warning' : 'text-success' ?>"><?= $utilization > 80 ? 'Approaching limit' : 'Healthy' ?></small></div></div>
        <div class="col-md-4"><div class="stat-card iga-card-static"><div class="stat-value"><?= number_format($availableGb, 0) ?> GB</div><div class="stat-label">Available</div></div></div>
      </div>

      <div class="iga-card iga-card-static mb-4">
        <h5 class="mb-3">Usage by category</h5>
        <?php
        $categories = [
            ['Video lectures', 'fa-video', 'text-success', 'bg-success', 48],
            ['Documents & PDFs', 'fa-file-pdf', 'text-danger', 'bg-danger', 22],
            ['Images & thumbnails', 'fa-image', 'text-primary', 'bg-primary', 15],
            ['Student uploads', 'fa-file-arrow-up', 'text-warning', 'bg-warning', 12],
            ['Other / backups', 'fa-database', 'text-secondary', 'bg-secondary', 3],
        ];
        foreach ($categories as $cat):
            $gb = round($usedGb * ($cat[4] / 100), 1);
        ?>
        <div class="mb-3">
          <div class="d-flex justify-content-between small mb-1"><span><i class="fas <?= $cat[1] ?> me-1 <?= $cat[2] ?>"></i> <?= $cat[0] ?></span><span><?= $gb ?> GB (<?= $cat[4] ?>%)</span></div>
          <div class="progress mb-3" style="height:12px"><div class="progress-bar <?= $cat[3] ?>" style="width:<?= $cat[4] ?>%"></div></div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="d-flex gap-2">
        <button class="btn btn-iga-outline btn-sm" onclick="IGA.toast('Cleanup queued (demo)', 'info')"><i class="fas fa-broom me-1"></i> Run cleanup</button>
        <button class="btn btn-iga btn-sm" onclick="IGA.toast('Quota increase request sent (demo)', 'success')"><i class="fas fa-arrow-up me-1"></i> Request quota increase</button>
      </div>
<?php iga_portal_end(); ?>
