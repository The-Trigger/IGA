<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="Enter your two-factor authentication code for IGA." />
  <title>Two-Factor Authentication | IGA — Ikigugu Group Academy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <link rel="stylesheet" href="../../assets/css/main.css" />
  <link rel="stylesheet" href="../../assets/css/dark-mode.css" />
  <style>
    .otp-input {
      width: 3rem;
      height: 3.25rem;
      font-size: 1.5rem;
      font-weight: 700;
      text-align: center;
      padding: 0;
    }
    @media (min-width: 576px) {
      .otp-input { width: 3.5rem; height: 3.5rem; }
    }
  </style>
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
        <div class="auth-card iga-card iga-card-static text-center animate__animated animate__fadeInUp">
          <a href="../../index.php" class="d-inline-flex align-items-center gap-2 text-decoration-none mb-4">
            <span class="iga-logo">IGA</span>
            <span class="fw-bold text-iga">Ikigugu Academy</span>
          </a>

          <div class="feature-icon mx-auto"><i class="fas fa-shield-halved"></i></div>
          <h1 class="h4 mb-2">Two-factor authentication</h1>
          <p class="text-muted mb-4">Enter the 6-digit code from your authenticator app or SMS.</p>

          <form id="twoFactorForm">
            <div class="d-flex justify-content-center gap-2 mb-4" role="group" aria-label="One-time password digits">
              <input type="text" class="form-control otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]" aria-label="Digit 1" autocomplete="one-time-code" />
              <input type="text" class="form-control otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]" aria-label="Digit 2" />
              <input type="text" class="form-control otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]" aria-label="Digit 3" />
              <input type="text" class="form-control otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]" aria-label="Digit 4" />
              <input type="text" class="form-control otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]" aria-label="Digit 5" />
              <input type="text" class="form-control otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]" aria-label="Digit 6" />
            </div>
            <button type="submit" class="btn btn-iga w-100 mb-3">Verify &amp; continue</button>
          </form>

          <p class="text-muted small mb-2">Didn't get a code?</p>
          <button type="button" class="btn btn-link btn-sm" id="resendOtp">Resend code</button>

          <p class="text-muted small mt-4 mb-0">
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
  <script>
    document.getElementById("resendOtp")?.addEventListener("click", () => {
      IGA.toast("New code sent (demo)", "success");
    });
    document.querySelector(".otp-input")?.focus();
  </script>
</body>
</html>
