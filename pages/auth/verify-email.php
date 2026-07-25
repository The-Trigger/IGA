<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="Verify your email to activate your IGA account." />
  <title>Verify Email | IGA — Ikigugu Group Academy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <link rel="stylesheet" href="../../assets/css/main.css" />
  <link rel="stylesheet" href="../../assets/css/dark-mode.css" />
  <style>
    .verify-icon {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background: var(--iga-primary-light);
      color: var(--iga-primary);
      display: grid;
      place-items: center;
      font-size: 2rem;
      margin: 0 auto 1.5rem;
      animation: pulse-verify 2s ease infinite;
    }
    @keyframes pulse-verify {
      0%, 100% { box-shadow: 0 0 0 0 rgba(6, 177, 23, 0.3); }
      50% { box-shadow: 0 0 0 12px rgba(6, 177, 23, 0); }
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

          <div class="verify-icon"><i class="fas fa-envelope-open-text"></i></div>
          <h1 class="h4 mb-2">Verify your email</h1>
          <p class="text-muted mb-1">We've sent a verification link to</p>
          <p class="fw-semibold text-iga mb-4" id="verifyEmailDisplay">you@email.com</p>

          <div class="iga-card bg-iga-soft text-start mb-4 p-3 iga-card-static" style="box-shadow:none">
            <p class="small text-muted mb-2"><i class="fas fa-info-circle me-1"></i> Next steps:</p>
            <ol class="small text-muted mb-0 ps-3">
              <li>Check your inbox (and spam folder)</li>
              <li>Click the verification link in the email</li>
              <li>Return here or go to <a href="login.php">sign in</a></li>
            </ol>
          </div>

          <p class="text-muted small mb-3">Didn't receive the email?</p>
          <button type="button" class="btn btn-iga w-100 mb-2" id="resendVerification">
            <i class="fas fa-paper-plane me-2"></i>Resend verification email
          </button>
          <button type="button" class="btn btn-iga-outline w-100" id="changeEmailBtn">
            Use a different email
          </button>

          <p class="text-muted small mt-4 mb-0">
            Wrong account? <a href="register.php">Register again</a> · <a href="login.php">Sign in</a>
          </p>
        </div>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../../assets/js/main.js"></script>
  <script src="../../assets/js/components.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const stored = sessionStorage.getItem("iga-reg-email");
      if (stored) document.getElementById("verifyEmailDisplay").textContent = stored;

      document.getElementById("resendVerification").addEventListener("click", () => {
        IGA.showLoading();
        setTimeout(() => {
          IGA.hideLoading();
          Swal.fire({
            icon: "success",
            title: "Email resent",
            text: "Check your inbox for a new verification link.",
            confirmButtonColor: "#06b117",
          });
        }, 800);
      });

      document.getElementById("changeEmailBtn").addEventListener("click", () => {
        window.location.href = "register.html";
      });
    });
  </script>
</body>
</html>
