<?php
/**
 * Public site <head> — same CDN + asset stack as index.php.
 * Vars: $pageTitle, $pageDescription (optional), $extraCss (optional array)
 */
$pageTitle = $pageTitle ?? 'IGA — Ikigugu Group Academy';
$pageDescription = $pageDescription ?? 'IGA — Ikigugu Group Academy. AI-powered learning for students, instructors, and organizations.';
$extraCss = $extraCss ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="<?= e($pageDescription) ?>" />
  <meta name="theme-color" content="#198754" />
  <link rel="manifest" href="<?= e(iga_url('manifest.webmanifest')) ?>" />
  <link rel="icon" href="<?= e(iga_asset('images/logo.svg')) ?>" type="image/svg+xml" />
  <title><?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
  <link rel="stylesheet" href="<?= e(iga_asset('css/variables.css')) ?>" />
  <link rel="stylesheet" href="<?= e(iga_asset('css/main.css')) ?>" />
  <link rel="stylesheet" href="<?= e(iga_asset('css/dark-mode.css')) ?>" />
  <?php foreach ($extraCss as $href): ?>
  <link rel="stylesheet" href="<?= e($href) ?>" />
  <?php endforeach; ?>
  <?php if (!empty($inlineCss)): ?>
  <style><?= $inlineCss ?></style>
  <?php endif; ?>
</head>
