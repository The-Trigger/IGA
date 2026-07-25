<?php
require_once __DIR__ . '/../../includes/bootstrap.php';

$error = null;

// Allow account switching: process login POST even if already signed in
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = (string) ($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $result = iga_login($email, $password);
    if ($result['ok']) {
        $role = (string) ($result['user']['role'] ?? 'student');
        header('Location: ' . iga_portal_for_role($role));
        exit;
    }
    $error = $result['error'] ?? 'Login failed.';
} elseif (iga_logged_in()) {
    header('Location: ' . iga_portal_for_role((string) (iga_user()['role'] ?? 'student')));
    exit;
}

$flashError = iga_flash('error');
if ($flashError && !$error) {
    $error = $flashError;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="Sign in to IGA — Ikigugu Group Academy." />
  <title>Login | IGA — Ikigugu Group Academy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <link rel="stylesheet" href="<?= e(iga_asset('css/main.css')) ?>" />
  <link rel="stylesheet" href="<?= e(iga_asset('css/dark-mode.css')) ?>" />
</head>
<body class="auth-page">
  <a class="visually-hidden-focusable" href="#main">Skip to content</a>

  <div class="position-fixed top-0 end-0 p-3 d-flex gap-2" style="z-index:1050">
    <button class="theme-toggle" type="button" data-theme-toggle aria-label="Toggle dark mode"><i class="fas fa-moon"></i></button>
    <a href="<?= e(iga_url('index.php')) ?>" class="btn btn-iga-ghost btn-sm"><i class="fas fa-home me-1"></i> Home</a>
  </div>

  <main id="main" class="container">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-5 d-none d-lg-flex">
        <div class="auth-side w-100 animate__animated animate__fadeInLeft">
          <a href="<?= e(iga_url('index.php')) ?>" class="d-flex align-items-center gap-2 text-white text-decoration-none mb-4">
            <img src="<?= e(iga_asset('images/logo.svg')) ?>" alt="" width="48" height="48" class="rounded" />
            <span class="fw-bold fs-5">Ikigugu Academy</span>
          </a>
          <h1 class="display-brand mb-3">Welcome back</h1>
          <p class="opacity-90 mb-4">Sign in to continue learning with your AI tutor, courses, and community.</p>
          <div class="gold-line mb-4"></div>
          <ul class="list-unstyled opacity-90 small">
            <li class="mb-2"><i class="fas fa-check text-warning me-2"></i> Personalized AI study paths</li>
            <li class="mb-2"><i class="fas fa-check text-warning me-2"></i> Track progress across devices</li>
            <li><i class="fas fa-check text-warning me-2"></i> Certificates &amp; career tools</li>
          </ul>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="auth-card iga-card iga-card-static animate__animated animate__fadeInRight">
          <div class="text-center mb-4 d-lg-none">
            <a href="<?= e(iga_url('index.php')) ?>" class="d-inline-flex align-items-center gap-2 text-decoration-none">
              <span class="iga-logo">IGA</span>
              <span class="fw-bold text-iga">Ikigugu Academy</span>
            </a>
          </div>
          <h2 class="h4 mb-1">Sign in</h2>
          <p class="text-muted mb-4">Enter your credentials to access your portal.</p>

          <?php if ($error): ?>
          <div class="alert alert-danger py-2 small" role="alert"><?= e($error) ?></div>
          <?php endif; ?>

          <form id="loginForm" class="needs-validation" method="post" action="" data-server-auth novalidate>
            <div class="mb-3">
              <label class="form-label" for="loginEmail">Email address</label>
              <input type="email" class="form-control" id="loginEmail" name="email" required placeholder="you@email.com" autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>" />
              <div class="invalid-feedback">Please enter a valid email.</div>
            </div>
            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center">
                <label class="form-label mb-0" for="loginPassword">Password</label>
                <a href="<?= e(iga_url('pages/auth/forgot-password.php')) ?>" class="small">Forgot password?</a>
              </div>
              <input type="password" class="form-control" id="loginPassword" name="password" required minlength="6" placeholder="••••••••" autocomplete="current-password" />
              <div class="invalid-feedback">Password is required (min. 6 characters).</div>
            </div>
            <div class="mb-4 form-check">
              <input class="form-check-input" type="checkbox" id="rememberMe" name="remember" value="1" />
              <label class="form-check-label" for="rememberMe">Remember me</label>
            </div>
            <button type="submit" class="btn btn-iga w-100 mb-3">Sign in</button>
          </form>

          <div class="text-center text-muted small mb-2">Quick demo — click to auto login</div>
          <div class="d-grid gap-2 mb-4">
            <a class="btn btn-outline-success btn-sm text-start" href="<?= e(iga_url('pages/auth/demo-login.php?as=student')) ?>">
              <i class="fas fa-user-graduate me-2"></i><strong>Student</strong> — aline@iga.academy
            </a>
            <a class="btn btn-outline-warning btn-sm text-start" href="<?= e(iga_url('pages/auth/demo-login.php?as=instructor')) ?>">
              <i class="fas fa-chalkboard-user me-2"></i><strong>Instructor</strong> — sarah@iga.academy
            </a>
            <a class="btn btn-outline-danger btn-sm text-start" href="<?= e(iga_url('pages/auth/demo-login.php?as=admin')) ?>">
              <i class="fas fa-user-shield me-2"></i><strong>Admin</strong> — admin@iga.academy
            </a>
          </div>

          <div class="text-center text-muted small mb-3">or continue with</div>
          <div class="d-grid gap-2 mb-4">
            <button type="button" class="btn btn-outline-secondary" data-social-login="google"><i class="fab fa-google me-2"></i> Google</button>
            <button type="button" class="btn btn-outline-secondary" data-social-login="github"><i class="fab fa-github me-2"></i> GitHub</button>
            <button type="button" class="btn btn-outline-secondary" data-social-login="microsoft"><i class="fab fa-microsoft me-2"></i> Microsoft</button>
          </div>

          <p class="text-center text-muted mb-0">
            Don't have an account? <a href="<?= e(iga_url('pages/auth/register.php')) ?>" class="fw-semibold">Create one free</a>
          </p>
        </div>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="<?= e(iga_asset('js/main.js')) ?>"></script>
  <script src="<?= e(iga_asset('js/components.js')) ?>"></script>
  <script src="<?= e(iga_asset('js/auth.js')) ?>"></script>
</body>
</html>
