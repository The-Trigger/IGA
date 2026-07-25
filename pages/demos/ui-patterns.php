<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
?>
# empty-states.html — Component showcase (skeletons & empty states)
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>UI Patterns — IGA</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="../../assets/css/main.css" />
  <link rel="stylesheet" href="../../assets/css/dark-mode.css" />
</head>
<body class="bg-iga-soft">
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h1 class="h3 mb-1">UI patterns</h1>
        <p class="text-muted mb-0">Skeletons, empty states, and glass cards</p>
      </div>
      <div class="d-flex gap-2">
        <button class="theme-toggle" type="button" data-theme-toggle aria-label="Toggle theme"><i class="fas fa-moon"></i></button>
        <a href="../../index.php" class="btn btn-iga-outline btn-sm">Home</a>
      </div>
    </div>
    <div class="row g-4">
      <div class="col-md-6">
        <h2 class="h5">Loading skeletons</h2>
        <div class="iga-card iga-card-static mb-3">
          <div class="skeleton skeleton-title"></div>
          <div class="skeleton skeleton-line"></div>
          <div class="skeleton skeleton-line w-75"></div>
          <div class="skeleton skeleton-card mt-3"></div>
        </div>
      </div>
      <div class="col-md-6">
        <h2 class="h5">Empty state</h2>
        <div class="empty-state">
          <div class="empty-icon"><i class="fas fa-inbox"></i></div>
          <h3>No items yet</h3>
          <p>When you enroll or save favorites, they’ll show up here.</p>
          <a href="../courses.php" class="btn btn-iga">Browse courses</a>
        </div>
      </div>
      <div class="col-12">
        <div class="glass-card">
          <h2 class="h5 mb-2">Glassmorphism card</h2>
          <p class="text-muted mb-0">Press <span class="cmdk-kbd">Ctrl</span> <span class="cmdk-kbd">K</span> for the command palette, or use the floating action button.</p>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../../assets/js/main.js"></script>
  <script src="../../assets/js/components.js"></script>
</body>
</html>
