<?php
/**
 * Portal head CSS — identical CDN + asset stack as original HTML.
 * Vars: $pageTitle, $pageDescription (optional), $extraCss (optional array)
 */
$pageTitle = $pageTitle ?? 'IGA';
$pageDescription = $pageDescription ?? 'Ikigugu Group Academy';
$extraCss = $extraCss ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="<?= e($pageDescription) ?>" />
  <meta name="theme-color" content="#198754" />
  <title><?= e($pageTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
  <link rel="stylesheet" href="<?= e(iga_asset('css/variables.css')) ?>" />
  <link rel="stylesheet" href="<?= e(iga_asset('css/main.css')) ?>" />
  <link rel="stylesheet" href="<?= e(iga_asset('css/dashboard.css')) ?>" />
  <link rel="stylesheet" href="<?= e(iga_asset('css/dark-mode.css')) ?>" />
  <?php foreach ($extraCss as $href): ?>
  <link rel="stylesheet" href="<?= e($href) ?>" />
  <?php endforeach; ?>
</head>
