<?php
/**
 * Portal foot scripts — same stack as original dashboards.
 * Vars: $extraJs (optional array of script URLs)
 * Load $extraJs (jQuery/DataTables) BEFORE dashboard.js so auto-init works safely.
 */
$extraJs = $extraJs ?? [];
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="<?= e(iga_asset('js/main.js')) ?>"></script>
<script src="<?= e(iga_asset('js/components.js')) ?>"></script>
<script src="<?= e(iga_asset('js/charts.js')) ?>"></script>
<?php foreach ($extraJs as $src): ?>
<script src="<?= e($src) ?>"></script>
<?php endforeach; ?>
<script src="<?= e(iga_asset('js/dashboard.js')) ?>"></script>
<?php if (!empty($inlineFooterScripts)): ?>
<?= $inlineFooterScripts ?>
<?php endif; ?>
</body>
</html>
