<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="403 Forbidden — You do not have permission to access this IGA resource." />
  <title>403 Forbidden | IGA — Ikigugu Group Academy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="../../assets/css/main.css" />
  <link rel="stylesheet" href="../../assets/css/dark-mode.css" />
</head>
<body class="error-page no-fab">
  <a class="visually-hidden-focusable" href="#main">Skip to content</a>

  <div class="position-fixed top-0 end-0 p-3" style="z-index:1050">
    <button class="theme-toggle" type="button" data-theme-toggle aria-label="Toggle dark mode"><i class="fas fa-moon"></i></button>
  </div>

  <main id="main" class="text-center" role="main">
    <a href="../../index.php" class="d-inline-flex align-items-center gap-2 text-decoration-none mb-4">
      <img src="../../assets/images/logo.svg" alt="" width="48" height="48" class="rounded" />
      <span class="fw-bold text-iga fs-5">Ikigugu Academy</span>
    </a>
    <p class="error-code" aria-hidden="true">403</p>
    <h1 class="h2 mb-2">Access forbidden</h1>
    <p class="text-muted mb-4 mx-auto" style="max-width:420px">You don't have permission to access this area. If you believe this is a mistake, contact support with your account details.</p>
    <div class="d-flex flex-wrap gap-2 justify-content-center" role="group" aria-label="Error actions">
      <a href="../../index.php" class="btn btn-iga"><i class="fas fa-home me-2" aria-hidden="true"></i>Home</a>
      <a href="../contact.php" class="btn btn-iga-outline"><i class="fas fa-envelope me-2" aria-hidden="true"></i>Contact support</a>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../../assets/js/main.js"></script>
  <script src="../../assets/js/components.js"></script>
</body>
</html>
