<?php
require_once __DIR__ . '/../../includes/bootstrap.php';

if (iga_logged_in()) {
    header('Location: ' . iga_portal_for_role((string) (iga_user()['role'] ?? 'student')));
    exit;
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pass = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['password_confirm'] ?? '');
    if ($pass !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $result = iga_register([
            'first_name' => $_POST['first_name'] ?? '',
            'last_name'  => $_POST['last_name'] ?? '',
            'email'      => $_POST['email'] ?? '',
            'password'   => $pass,
            'role'       => $_POST['role'] ?? 'student',
        ]);
        if ($result['ok']) {
            $_SESSION['iga-reg-email'] = $result['email'];
            header('Location: ' . iga_url('pages/auth/verify-email.php'));
            exit;
        }
        $error = $result['error'] ?? 'Registration failed.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register | IGA — Ikigugu Group Academy</title>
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

  <main id="main" class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="auth-card iga-card iga-card-static">
          <div class="text-center mb-4">
            <span class="iga-logo">IGA</span>
            <h2 class="h4 mt-3 mb-1">Create your account</h2>
            <p class="text-muted mb-0">Join Ikigugu Group Academy</p>
          </div>

          <?php if ($error): ?>
          <div class="alert alert-danger py-2 small"><?= e($error) ?></div>
          <?php endif; ?>

          <form id="registerForm" class="needs-validation" method="post" action="" data-server-auth novalidate>
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label" for="regFirst">First name</label>
                <input type="text" class="form-control" id="regFirst" name="first_name" required value="<?= e($_POST['first_name'] ?? '') ?>" />
              </div>
              <div class="col-md-6">
                <label class="form-label" for="regLast">Last name</label>
                <input type="text" class="form-control" id="regLast" name="last_name" required value="<?= e($_POST['last_name'] ?? '') ?>" />
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label" for="regEmail">Email</label>
              <input type="email" class="form-control" id="regEmail" name="email" required value="<?= e($_POST['email'] ?? '') ?>" />
            </div>
            <div class="mb-3">
              <label class="form-label" for="regRole">I am a</label>
              <select class="form-select" id="regRole" name="role">
                <option value="student" selected>Student</option>
                <option value="instructor">Instructor</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label" for="regPassword">Password</label>
              <input type="password" class="form-control" id="regPassword" name="password" required minlength="6" />
            </div>
            <div class="mb-4">
              <label class="form-label" for="regConfirm">Confirm password</label>
              <input type="password" class="form-control" id="regConfirm" name="password_confirm" required minlength="6" />
            </div>
            <button type="submit" class="btn btn-iga w-100 mb-3">Create account</button>
          </form>

          <p class="text-center text-muted mb-0">
            Already have an account? <a href="<?= e(iga_url('pages/auth/login.php')) ?>" class="fw-semibold">Sign in</a>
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
