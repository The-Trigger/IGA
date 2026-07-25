<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="Reset your IGA — Ikigugu Group Academy password." />
  <title>Forgot Password | IGA — Ikigugu Group Academy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <link rel="stylesheet" href="../../assets/css/main.css" />
  <link rel="stylesheet" href="../../assets/css/dark-mode.css" />
</head>
<body class="auth-page">
  <a class="visually-hidden-focusable" href="#main">Skip to content</a>

  <div class="position-fixed top-0 end-0 p-3 d-flex gap-2" style="z-index:1050">
    <button class="theme-toggle" type="button" data-theme-toggle aria-label="Toggle dark mode"><i class="fas fa-moon"></i></button>
    <a href="../../index.php" class="btn btn-iga-ghost btn-sm"><i class="fas fa-home me-1"></i> Home</a>
  </div>

  <main id="main" class="container">
    <div class="row justify-content-center">
      <div class="col-lg-5 col-md-7">
        <div class="auth-card iga-card iga-card-static animate__animated animate__fadeInUp">
          <div class="text-center mb-4">
            <a href="../../index.php" class="d-inline-flex align-items-center gap-2 text-decoration-none">
              <span class="iga-logo">IGA</span>
              <span class="fw-bold text-iga">Ikigugu Academy</span>
            </a>
          </div>

          <div class="text-center mb-4">
            <div class="feature-icon mx-auto"><i class="fas fa-key"></i></div>
            <h1 class="h4 mb-1">Forgot password?</h1>
            <p class="text-muted mb-0">No worries. Enter your email and we'll send a reset link.</p>
          </div>

          <form id="forgotForm" class="needs-validation" novalidate>
            <div class="mb-4">
              <label class="form-label" for="forgotEmail">Email address</label>
              <input type="email" class="form-control" id="forgotEmail" required placeholder="you@email.com" autocomplete="email" />
              <div class="invalid-feedback">Please enter the email associated with your account.</div>
            </div>
            <button type="submit" class="btn btn-iga w-100 mb-3">Send reset link</button>
          </form>

          <p class="text-center text-muted mb-0">
            <a href="login.php"><i class="fas fa-arrow-left me-1"></i> Back to sign in</a>
          </p>
        </div>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../../assets/js/main.js"></script>
  <script src="../../assets/js/components.js"></script>
  <script src="../../assets/js/auth.js"></script>
</body>
</html>
