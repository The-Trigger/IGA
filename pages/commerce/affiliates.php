<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login();
$userId = (int) $user['id'];

$affiliate = iga_fetch_one('SELECT * FROM affiliates WHERE user_id = ? LIMIT 1', [$userId]);

if (!$affiliate) {
    $referralCode = strtoupper(substr($user['first_name'], 0, 4)) . '-IGA';
    $affiliate = [
        'referral_code' => $referralCode,
        'clicks' => 0,
        'conversions' => 0,
        'earnings' => 0.00,
        'status' => 'inactive',
    ];
}

$refCourses = iga_fetch_all(
    "SELECT title, slug FROM courses WHERE status = 'published' ORDER BY students_count DESC LIMIT 3"
);

$baseUrl = iga_url('');
$mainLink = rtrim($baseUrl, '/') . '/?ref=' . urlencode($affiliate['referral_code']);
$clicks = (int) $affiliate['clicks'];
$conversions = (int) $affiliate['conversions'];
$earnings = (float) $affiliate['earnings'];
$pendingPayout = round($earnings * 0.88, 2);
$conversionRate = $clicks > 0 ? round(($conversions / $clicks) * 100, 1) : 0;
$nextTier = 50;
$tierProgress = min(100, $conversions > 0 ? (int) round(($conversions / $nextTier) * 100) : 0);

$recentPayments = iga_fetch_all(
    'SELECT description, amount, created_at, status FROM payments WHERE user_id != ? AND status = ? ORDER BY created_at DESC LIMIT 4',
    [$userId, 'completed']
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="IGA affiliate dashboard — track referrals, earnings, and share your unique links." />
  <title>Affiliate Program | IGA — Ikigugu Group Academy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
  <link rel="stylesheet" href="../../assets/css/main.css" />
  <link rel="stylesheet" href="../../assets/css/dark-mode.css" />
  <style>
    .affiliate-link-box {
      font-family: ui-monospace, monospace;
      font-size: 0.85rem;
      background: var(--iga-bg-soft);
      border: 1px dashed var(--iga-border);
      border-radius: var(--iga-radius-sm);
      padding: 0.75rem 1rem;
      word-break: break-all;
    }
    .earnings-chart {
      height: 180px;
      display: flex;
      align-items: flex-end;
      gap: 0.5rem;
      padding-top: 1rem;
    }
    .earnings-chart .bar {
      flex: 1;
      background: linear-gradient(180deg, var(--iga-primary), var(--iga-primary-dark));
      border-radius: 6px 6px 0 0;
      min-height: 12px;
      transition: height 0.4s ease;
    }
    .earnings-chart .bar.highlight { background: linear-gradient(180deg, var(--iga-secondary), var(--iga-secondary-dark)); }
    .tier-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      padding: 0.35rem 0.85rem;
      border-radius: 999px;
      background: var(--iga-secondary-light);
      color: var(--iga-secondary-dark);
      font-weight: 700;
      font-size: 0.85rem;
    }
  </style>
</head>
<body>
  <a class="visually-hidden-focusable" href="#main">Skip to content</a>

  <nav class="navbar navbar-expand-lg iga-navbar glass sticky-top">
    <div class="container">
      <a class="navbar-brand" href="../../index.php">
        <img src="../../assets/images/logo.svg" alt="" width="40" height="40" class="rounded" />
        <span>Ikigugu Academy</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMain">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
          <li class="nav-item"><a class="nav-link" href="../../index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="../courses.php">Courses</a></li>
          <li class="nav-item"><a class="nav-link" href="../pricing.php">Pricing</a></li>
          <li class="nav-item d-none d-lg-block">
            <button class="search-trigger" type="button" data-cmdk-open aria-label="Open search (Ctrl+K)">
              <i class="fas fa-search" aria-hidden="true"></i>
              <span class="label">Search…</span>
              <span class="cmdk-kbd">Ctrl K</span>
            </button>
          </li>
          <li class="nav-item">
            <a href="cart.php" class="btn btn-iga-ghost position-relative" aria-label="Shopping cart">
              <i class="fas fa-cart-shopping"></i>
            </a>
          </li>
          <li class="nav-item"><button class="theme-toggle" type="button" data-theme-toggle aria-label="Toggle dark mode"><i class="fas fa-moon"></i></button></li>
          <li class="nav-item"><a class="btn btn-iga-outline btn-sm" href="../auth/logout.php">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <header class="page-hero">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="../../index.php">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Affiliates</li>
        </ol>
      </nav>
      <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
          <h1 class="display-brand mb-2">Affiliate dashboard</h1>
          <p class="mb-2 opacity-90">Earn 20% commission on every referred sale. Payouts monthly via PayPal or bank transfer.</p>
          <span class="tier-badge"><i class="fas fa-star" aria-hidden="true"></i> <?= ($affiliate['status'] ?? '') === 'active' ? 'Gold Partner · 22% commission' : 'Starter · Join the program' ?></span>
        </div>
        <button type="button" class="btn btn-iga" id="requestPayout"><i class="fas fa-money-bill-transfer me-2"></i>Request payout ($<?= number_format($pendingPayout, 2) ?>)</button>
      </div>
    </div>
  </header>

  <main id="main" class="section pt-0">
    <div class="container">
      <div class="row g-3 mb-4">
        <div class="col-6 col-md-3" data-aos="fade-up">
          <div class="stat-card">
            <p class="stat-label">Clicks (30d)</p>
            <p class="stat-value"><?= number_format($clicks) ?></p>
          </div>
        </div>
        <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="50">
          <div class="stat-card">
            <p class="stat-label">Conversions</p>
            <p class="stat-value text-iga"><?= number_format($conversions) ?></p>
          </div>
        </div>
        <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
          <div class="stat-card">
            <p class="stat-label">Earnings (MTD)</p>
            <p class="stat-value text-gold">$<?= number_format($earnings, 2) ?></p>
          </div>
        </div>
        <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="150">
          <div class="stat-card">
            <p class="stat-label">Pending payout</p>
            <p class="stat-value">$<?= number_format($pendingPayout, 2) ?></p>
          </div>
        </div>
      </div>

      <div class="row g-4">
        <div class="col-lg-7">
          <div class="iga-card iga-card-static p-4 mb-4" data-aos="fade-up">
            <h2 class="h5 mb-4"><i class="fas fa-link text-iga me-2" aria-hidden="true"></i>Your referral links</h2>
            <div class="mb-4">
              <label class="form-label fw-semibold" for="mainLink">Main referral link</label>
              <div class="d-flex gap-2 flex-wrap">
                <div class="affiliate-link-box flex-grow-1" id="mainLink" role="textbox" aria-readonly="true"><?= e($mainLink) ?></div>
                <button type="button" class="btn btn-iga" data-copy="<?= e($mainLink) ?>" aria-label="Copy main referral link"><i class="fas fa-copy"></i></button>
              </div>
            </div>
            <div class="mb-4">
              <label class="form-label fw-semibold">Course-specific links</label>
              <ul class="list-group list-group-flush">
                <?php foreach ($refCourses as $course):
                  $courseLink = iga_url('pages/courses.php') . '?ref=' . urlencode($affiliate['referral_code']) . '&course=' . urlencode($course['slug']);
                ?>
                <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2 px-0">
                  <span class="small"><?= e($course['title']) ?></span>
                  <button type="button" class="btn btn-sm btn-iga-outline" data-copy="<?= e($courseLink) ?>"><i class="fas fa-copy me-1"></i>Copy</button>
                </li>
                <?php endforeach; ?>
                <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2 px-0">
                  <span class="small">Premium plans</span>
                  <button type="button" class="btn btn-sm btn-iga-outline" data-copy="<?= e(iga_url('pages/pricing.php') . '?ref=' . urlencode($affiliate['referral_code'])) ?>"><i class="fas fa-copy me-1"></i>Copy</button>
                </li>
              </ul>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <button type="button" class="btn btn-iga-outline btn-sm"><i class="fab fa-twitter me-1"></i>Share on X</button>
              <button type="button" class="btn btn-iga-outline btn-sm"><i class="fab fa-linkedin-in me-1"></i>Share on LinkedIn</button>
              <button type="button" class="btn btn-iga-outline btn-sm"><i class="fas fa-qrcode me-1"></i>QR code</button>
            </div>
          </div>

          <div class="iga-card iga-card-static p-4" data-aos="fade-up" data-aos-delay="80">
            <h2 class="h5 mb-4">Recent referrals</h2>
            <div class="table-responsive">
              <table class="table table-sm align-middle mb-0">
                <caption class="visually-hidden">Recent affiliate referrals</caption>
                <thead>
                  <tr>
                    <th scope="col">Date</th>
                    <th scope="col">Product</th>
                    <th scope="col">Commission</th>
                    <th scope="col">Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($recentPayments === []): ?>
                  <tr><td colspan="4" class="text-muted small">No referral activity yet — share your link to get started.</td></tr>
                  <?php else: ?>
                  <?php foreach ($recentPayments as $pay):
                    $commission = round((float) $pay['amount'] * 0.22, 2);
                    $payDate = date('M j', strtotime((string) $pay['created_at']));
                  ?>
                  <tr>
                    <td><time datetime="<?= e(date('Y-m-d', strtotime((string) $pay['created_at']))) ?>"><?= e($payDate) ?></time></td>
                    <td><?= e($pay['description'] ?? 'Course sale') ?></td>
                    <td class="text-iga fw-semibold">$<?= number_format($commission, 2) ?></td>
                    <td><span class="badge bg-success">Confirmed</span></td>
                  </tr>
                  <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="iga-card iga-card-static p-4 mb-4" data-aos="fade-up" data-aos-delay="100">
            <h2 class="h5 mb-3">Earnings overview</h2>
            <div class="earnings-chart" role="img" aria-label="Earnings chart">
              <?php
              $bars = [35, 42, 48, 55, 72, min(88, max(12, $tierProgress))];
              foreach ($bars as $i => $h):
              ?>
              <div class="bar<?= $i === 5 ? ' highlight' : '' ?>" style="height:<?= $h ?>%"></div>
              <?php endforeach; ?>
            </div>
            <div class="d-flex justify-content-between small text-muted mt-2">
              <span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span><span class="fw-bold text-iga">Jul</span>
            </div>
          </div>

          <div class="iga-card iga-card-static p-4" data-aos="fade-up" data-aos-delay="160">
            <h2 class="h5 mb-3"><i class="fas fa-chart-pie text-iga me-2" aria-hidden="true"></i>Performance</h2>
            <ul class="list-unstyled mb-0">
              <li class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Conversion rate</span><strong><?= $conversionRate ?>%</strong></li>
              <li class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Avg. order value</span><strong>$<?= $conversions > 0 ? number_format($earnings / $conversions, 2) : '0.00' ?></strong></li>
              <li class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Lifetime earnings</span><strong class="text-iga">$<?= number_format($earnings, 2) ?></strong></li>
              <li class="d-flex justify-content-between py-2"><span class="text-muted">Next tier at</span><strong><?= $nextTier ?> conversions</strong></li>
            </ul>
            <div class="progress mt-3" style="height:8px" role="progressbar" aria-valuenow="<?= $conversions ?>" aria-valuemin="0" aria-valuemax="<?= $nextTier ?>" aria-label="Progress to next tier">
              <div class="progress-bar bg-iga" style="width:<?= $tierProgress ?>%"></div>
            </div>
            <p class="small text-muted mt-2 mb-0"><?= max(0, $nextTier - $conversions) ?> more conversions to Platinum (25% commission)</p>
          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="iga-footer">
    <div class="container">
      <div class="footer-bottom d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; 2026 Ikigugu Group Academy</span>
        <span><a href="../contact.php">Affiliate support</a> · <a href="#">Program terms</a></span>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../../assets/js/main.js"></script>
  <script src="../../assets/js/components.js"></script>
  <script>
    document.querySelectorAll("[data-copy]").forEach((btn) => {
      btn.addEventListener("click", () => {
        navigator.clipboard?.writeText(btn.dataset.copy).then(() => window.IGA?.toast?.("Link copied!"));
      });
    });
    document.getElementById("requestPayout")?.addEventListener("click", () => {
      Swal.fire({ title: "Payout requested", text: "$<?= number_format($pendingPayout, 2) ?> will be sent within 3–5 business days (demo).", icon: "success", confirmButtonColor: "#198754" });
    });
  </script>
</body>
</html>
