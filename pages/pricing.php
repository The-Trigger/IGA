<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$plans = iga_fetch_all("SELECT * FROM plans WHERE status = 'active' ORDER BY price ASC");
$courseCount = iga_count("SELECT COUNT(*) FROM courses WHERE status = 'published'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="IGA pricing — Free, Premium Monthly $19, Premium Annual $149. Compare features and choose your plan." />
  <title>Pricing | IGA — Ikigugu Group Academy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
  <link rel="stylesheet" href="../assets/css/main.css" />
  <link rel="stylesheet" href="../assets/css/dark-mode.css" />
  <style>
    .compare-table th, .compare-table td { vertical-align: middle; padding: 1rem; }
    .compare-table thead th { background: var(--iga-bg-soft); font-weight: 700; }
    .compare-table tbody tr { border-bottom: 1px solid var(--iga-border); }
    .compare-table .check { color: var(--iga-primary); }
    .compare-table .dash { color: var(--iga-text-muted); }
  </style>
</head>
<body>
  <a class="visually-hidden-focusable" href="#main">Skip to content</a>

  <nav class="navbar navbar-expand-lg iga-navbar sticky-top">
    <div class="container">
      <a class="navbar-brand" href="../index.php">
        <img src="../assets/images/logo.svg" alt="" width="40" height="40" class="rounded" />
        <span>Ikigugu Academy</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMain">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
          <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="courses.php">Courses</a></li>
          <li class="nav-item"><a class="nav-link active" href="pricing.php">Pricing</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
          <li class="nav-item"><button class="theme-toggle ms-lg-2" type="button" data-theme-toggle aria-label="Toggle dark mode"><i class="fas fa-moon"></i></button></li>
          <li class="nav-item ms-lg-2"><a class="btn btn-iga-outline btn-sm" href="auth/login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-iga btn-sm" href="auth/register.php">Get Started</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <header class="page-hero">
    <div class="container text-center">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3 justify-content-center">
          <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Pricing</li>
        </ol>
      </nav>
      <h1 class="display-brand mb-2" data-aos="fade-up">Simple, transparent pricing</h1>
      <p class="mb-0 opacity-90 mx-auto" style="max-width:520px" data-aos="fade-up" data-aos-delay="60">Start free. Upgrade when you're ready for unlimited AI tools and full course access.</p>
    </div>
  </header>

  <main id="main" class="section">
    <div class="container">
      <!-- Plan cards -->
      <div class="row g-4 justify-content-center mb-5">
        <?php foreach ($plans as $i => $plan):
          $features = json_decode((string) ($plan['features_json'] ?? '[]'), true) ?: [];
          $periodLabel = match ($plan['billing_period']) {
              'yearly' => 'per year',
              'lifetime' => 'one-time',
              default => $plan['price'] <= 0 ? 'Forever' : 'per month',
          };
          $cardClass = 'iga-card pricing-card h-100';
          if ((int) $plan['is_featured'] === 1) {
              $cardClass .= ' featured';
          }
          $btnClass = (int) $plan['is_featured'] === 1 ? 'btn btn-iga w-100' : 'btn btn-iga-outline w-100';
          $btnLabel = $plan['price'] <= 0 ? 'Join free' : ((int) $plan['is_featured'] === 1 ? 'Go Premium' : 'Choose plan');
        ?>
        <div class="col-md-4" data-aos="fade-up"<?= $i > 0 ? ' data-aos-delay="' . ($i * 80) . '"' : '' ?>>
          <div class="<?= $cardClass ?>">
            <?php if ((int) $plan['is_featured'] === 1): ?>
            <span class="badge-gold position-absolute top-0 start-50 translate-middle">Most popular</span>
            <?php elseif ($plan['billing_period'] === 'yearly'): ?>
            <span class="badge-iga position-absolute top-0 end-0 m-3">Best value</span>
            <?php endif; ?>
            <h2 class="h5"><?= e($plan['name']) ?></h2>
            <div class="plan-price">$<?= number_format((float) $plan['price'], 0) ?></div>
            <p class="text-muted"><?= e($periodLabel) ?></p>
            <ul>
              <?php foreach ($features as $feat): ?>
              <li><i class="fas fa-check"></i> <?= e((string) $feat) ?></li>
              <?php endforeach; ?>
              <?php if ((int) $plan['is_featured'] === 1): ?>
              <li><i class="fas fa-check"></i> All <?= number_format($courseCount) ?>+ courses</li>
              <?php endif; ?>
            </ul>
            <a href="auth/register.php" class="<?= $btnClass ?>"><?= e($btnLabel) ?></a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Feature comparison -->
      <div class="iga-card iga-card-static p-0 overflow-hidden" data-aos="fade-up">
        <div class="p-4 border-bottom">
          <h2 class="h4 mb-1">Feature comparison</h2>
          <p class="text-muted mb-0">See what's included in each plan.</p>
        </div>
        <div class="table-responsive">
          <table class="table compare-table mb-0">
            <thead>
              <tr>
                <th scope="col">Feature</th>
                <th scope="col" class="text-center">Free</th>
                <th scope="col" class="text-center text-iga">Premium Monthly</th>
                <th scope="col" class="text-center">Premium Annual</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Course library access</td>
                <td class="text-center">5 courses</td>
                <td class="text-center"><i class="fas fa-check check"></i> All</td>
                <td class="text-center"><i class="fas fa-check check"></i> All</td>
              </tr>
              <tr>
                <td>AI Tutor messages</td>
                <td class="text-center">10 / day</td>
                <td class="text-center">Unlimited</td>
                <td class="text-center">Unlimited</td>
              </tr>
              <tr>
                <td>AI flashcards &amp; quizzes</td>
                <td class="text-center"><i class="fas fa-minus dash"></i></td>
                <td class="text-center"><i class="fas fa-check check"></i></td>
                <td class="text-center"><i class="fas fa-check check"></i></td>
              </tr>
              <tr>
                <td>Certificates</td>
                <td class="text-center"><i class="fas fa-minus dash"></i></td>
                <td class="text-center"><i class="fas fa-check check"></i></td>
                <td class="text-center"><i class="fas fa-check check"></i></td>
              </tr>
              <tr>
                <td>Career coach</td>
                <td class="text-center"><i class="fas fa-minus dash"></i></td>
                <td class="text-center"><i class="fas fa-check check"></i></td>
                <td class="text-center"><i class="fas fa-check check"></i></td>
              </tr>
              <tr>
                <td>Live classroom access</td>
                <td class="text-center">Watch only</td>
                <td class="text-center"><i class="fas fa-check check"></i> Full</td>
                <td class="text-center"><i class="fas fa-check check"></i> Full</td>
              </tr>
              <tr>
                <td>Offline downloads</td>
                <td class="text-center"><i class="fas fa-minus dash"></i></td>
                <td class="text-center"><i class="fas fa-minus dash"></i></td>
                <td class="text-center"><i class="fas fa-check check"></i></td>
              </tr>
              <tr>
                <td>Priority support</td>
                <td class="text-center">Community</td>
                <td class="text-center">Email (48h)</td>
                <td class="text-center">24h priority</td>
              </tr>
              <tr>
                <td>AI proctoring (exams)</td>
                <td class="text-center"><i class="fas fa-minus dash"></i></td>
                <td class="text-center"><i class="fas fa-check check"></i></td>
                <td class="text-center"><i class="fas fa-check check"></i></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- FAQ teaser -->
      <div class="text-center mt-5" data-aos="fade-up">
        <h2 class="h5 mb-2">Questions about billing?</h2>
        <p class="text-muted mb-3">We accept cards, mobile money, and offer team discounts for 10+ seats.</p>
        <a href="contact.php" class="btn btn-iga-outline">Contact sales</a>
      </div>
    </div>
  </main>

  <footer class="iga-footer">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="d-flex align-items-center gap-2 mb-3">
            <span class="iga-logo">IGA</span>
            <strong class="text-white">Ikigugu Group Academy</strong>
          </div>
          <p>AI-powered learning for the next generation of builders, leaders, and creators.</p>
          <div class="social-links mt-3">
            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
            <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
          </div>
        </div>
        <div class="col-6 col-md-3 col-lg-2">
          <h5>Explore</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="courses.php">Courses</a></li>
            <li class="mb-2"><a href="pricing.php">Pricing</a></li>
            <li class="mb-2"><a href="about.php">About</a></li>
            <li class="mb-2"><a href="contact.php">Contact</a></li>
          </ul>
        </div>
        <div class="col-6 col-md-3 col-lg-2">
          <h5>Portals</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="student/dashboard.php">Student</a></li>
            <li class="mb-2"><a href="instructor/dashboard.php">Instructor</a></li>
            <li class="mb-2"><a href="admin/dashboard.php">Admin</a></li>
            <li class="mb-2"><a href="auth/login.php">Login</a></li>
          </ul>
        </div>
        <div class="col-md-6 col-lg-4">
          <h5>Contact</h5>
          <p class="mb-1"><i class="fas fa-envelope me-2"></i> hello@ikigugu.academy</p>
          <p class="mb-1"><i class="fas fa-phone me-2"></i> +250 788 000 000</p>
          <p class="mb-0"><i class="fas fa-location-dot me-2"></i> Kigali, Rwanda</p>
        </div>
      </div>
      <div class="footer-bottom d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; 2026 Ikigugu Group Academy. All rights reserved.</span>
        <span><a href="#">Privacy</a> · <a href="#">Terms</a></span>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../assets/js/main.js"></script>
  <script src="../assets/js/components.js"></script>
</body>
</html>
