<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="IGA is undergoing scheduled maintenance. We'll be back shortly." />
  <meta name="theme-color" content="#198754" />
  <title>Maintenance | IGA — Ikigugu Group Academy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="../../assets/css/main.css" />
  <link rel="stylesheet" href="../../assets/css/dark-mode.css" />
  <style>
    .maintenance-icon {
      width: 88px;
      height: 88px;
      border-radius: 50%;
      background: var(--iga-primary-light);
      color: var(--iga-primary);
      display: grid;
      place-items: center;
      font-size: 2.25rem;
      margin: 0 auto 1.5rem;
    }
    .eta-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.5rem 1rem;
      border-radius: 999px;
      background: var(--iga-secondary-light);
      color: var(--iga-secondary-dark);
      font-weight: 700;
      font-size: 0.9rem;
    }
    .progress-eta {
      height: 8px;
      border-radius: 999px;
      background: var(--iga-bg-muted);
      overflow: hidden;
      max-width: 320px;
      margin: 1rem auto 0;
    }
    .progress-eta .bar {
      height: 100%;
      width: 62%;
      background: linear-gradient(90deg, var(--iga-primary), var(--iga-secondary));
      border-radius: 999px;
      animation: pulse-bar 2s ease-in-out infinite;
    }
    @keyframes pulse-bar {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.7; }
    }
  </style>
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

    <div class="maintenance-icon" aria-hidden="true"><i class="fas fa-screwdriver-wrench"></i></div>
    <p class="error-code" style="font-size:clamp(2.5rem,8vw,4rem)">Maintenance</p>
    <h1 class="h2 mb-2">We'll be right back</h1>
    <p class="text-muted mb-3 mx-auto" style="max-width:460px">We're upgrading IGA with new AI features and performance improvements. Thank you for your patience.</p>

    <div class="eta-badge mb-2" role="status" aria-live="polite">
      <i class="fas fa-clock" aria-hidden="true"></i>
      <span>Estimated return: <time datetime="2026-07-14T14:00:00+02:00">Today, 2:00 PM CAT</time></span>
    </div>
    <div class="progress-eta" aria-hidden="true"><div class="bar"></div></div>
    <p class="small text-muted mt-2 mb-4">~62% complete · Started 10:00 AM</p>

    <div class="iga-card iga-card-static p-4 mx-auto mb-4 text-start" style="max-width:420px">
      <h2 class="h6 mb-2"><i class="fas fa-bell text-iga me-2" aria-hidden="true"></i>Get notified when we're live</h2>
      <p class="small text-muted mb-3">Optional — we'll send one email when maintenance ends.</p>
      <form class="d-flex gap-2" data-iga-newsletter role="form" aria-label="Maintenance newsletter signup">
        <label class="visually-hidden" for="maintEmail">Email address</label>
        <input type="email" class="form-control" id="maintEmail" placeholder="you@email.com" required autocomplete="email" />
        <button type="submit" class="btn btn-iga flex-shrink-0">Notify me</button>
      </form>
    </div>

    <div class="d-flex flex-wrap gap-2 justify-content-center" role="group" aria-label="Maintenance actions">
      <a href="../../index.php" class="btn btn-iga-outline"><i class="fas fa-home me-2" aria-hidden="true"></i>Home</a>
      <a href="../contact.php" class="btn btn-iga-ghost"><i class="fas fa-envelope me-2" aria-hidden="true"></i>Contact</a>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../../assets/js/main.js"></script>
  <script src="../../assets/js/components.js"></script>
</body>
</html>
