<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login();
$userId = (int) $user['id'];

$activeSub = iga_fetch_one(
    'SELECT s.*, p.slug AS plan_slug, p.billing_period, p.features_json
     FROM subscriptions s
     LEFT JOIN plans p ON p.id = s.plan_id
     WHERE s.user_id = ? AND s.status IN (\'active\', \'trial\')
     ORDER BY s.starts_at DESC
     LIMIT 1',
    [$userId]
);

$plans = iga_fetch_all(
    "SELECT * FROM plans WHERE status = 'active' ORDER BY price ASC"
);

$billingHistory = iga_fetch_all(
    'SELECT p.description, p.amount, p.created_at, p.status
     FROM payments p
     WHERE p.user_id = ? AND p.course_id IS NULL
     ORDER BY p.created_at DESC
     LIMIT 10',
    [$userId]
);

$renewDate = $activeSub['ends_at'] ?? null;
$renewFormatted = $renewDate ? date('F j, Y', strtotime((string) $renewDate)) : 'N/A';
$renewIso = $renewDate ? date('Y-m-d', strtotime((string) $renewDate)) : '';
$currentPlanName = $activeSub['plan_name'] ?? 'Free';
$currentPlanSlug = $activeSub['plan_slug'] ?? 'free';
$autoRenew = (int) ($activeSub['auto_renew'] ?? 0) === 1;
$paymentMethod = $activeSub['payment_method'] ?? 'card';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="Manage your IGA subscription — Free, Premium Monthly, or Premium Annual." />
  <title>Subscriptions | IGA — Ikigugu Group Academy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
  <link rel="stylesheet" href="../../assets/css/main.css" />
  <link rel="stylesheet" href="../../assets/css/dark-mode.css" />
  <style>
    .plan-current { border: 2px solid var(--iga-primary) !important; position: relative; }
    .plan-current::before {
      content: "Current plan";
      position: absolute;
      top: 0;
      right: 0;
      background: var(--iga-primary);
      color: #fff;
      font-size: 0.7rem;
      font-weight: 700;
      padding: 0.25rem 0.75rem;
      border-radius: 0 var(--iga-radius) 0 var(--iga-radius-sm);
    }
    .billing-history li { padding: 0.75rem 0; border-bottom: 1px solid var(--iga-border); }
    .billing-history li:last-child { border-bottom: none; }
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
          <li class="breadcrumb-item active" aria-current="page">Subscriptions</li>
        </ol>
      </nav>
      <h1 class="display-brand mb-2">Manage subscription</h1>
      <p class="mb-0 opacity-90">You're on <strong><?= e($currentPlanName) ?></strong><?php if ($renewDate): ?> · Renews <time datetime="<?= e($renewIso) ?>"><?= e($renewFormatted) ?></time><?php endif; ?></p>
    </div>
  </header>

  <main id="main" class="section">
    <div class="container">
      <?php if ($activeSub && ($activeSub['status'] ?? '') === 'active'): ?>
      <div class="alert alert-success d-flex align-items-start gap-3 mb-4" role="status" data-aos="fade-up">
        <i class="fas fa-circle-check fa-lg mt-1" aria-hidden="true"></i>
        <div>
          <strong>Active subscription</strong>
          <p class="mb-0 small"><?= e($currentPlanName) ?> — $<?= number_format((float) $activeSub['amount'], 2) ?>/<?= e($activeSub['billing_period'] ?? 'month') ?>. Payment method: <?= e(ucfirst(str_replace('_', ' ', $paymentMethod))) ?>. <a href="invoices.php">View invoices</a></p>
        </div>
      </div>
      <?php endif; ?>

      <div class="row g-4 mb-5">
        <?php foreach ($plans as $i => $plan):
          $features = json_decode((string) ($plan['features_json'] ?? '[]'), true) ?: [];
          $isCurrent = ($plan['slug'] === $currentPlanSlug) || ($plan['name'] === $currentPlanName);
          $periodLabel = match ($plan['billing_period']) {
              'yearly' => 'per year',
              'lifetime' => 'one-time',
              default => 'per month',
          };
          $cardClass = 'iga-card pricing-card h-100';
          if ((int) $plan['is_featured'] === 1) {
              $cardClass .= ' featured';
          }
          if ($isCurrent) {
              $cardClass .= ' plan-current';
          }
        ?>
        <div class="col-md-4" data-aos="fade-up"<?= $i > 0 ? ' data-aos-delay="' . ($i * 80) . '"' : '' ?>>
          <div class="<?= $cardClass ?>">
            <h2 class="h5"><?= e($plan['name']) ?></h2>
            <div class="plan-price">$<?= number_format((float) $plan['price'], 0) ?></div>
            <p class="text-muted"><?= e($periodLabel) ?></p>
            <ul>
              <?php foreach ($features as $feat): ?>
              <li><i class="fas fa-check"></i> <?= e((string) $feat) ?></li>
              <?php endforeach; ?>
            </ul>
            <?php if ($isCurrent): ?>
            <button type="button" class="btn btn-iga w-100" disabled aria-disabled="true">Current plan</button>
            <?php else: ?>
            <button type="button" class="btn btn-iga-outline w-100 plan-switch-btn" data-plan="<?= e($plan['name']) ?>">Switch to <?= e($plan['name']) ?></button>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="row g-4">
        <div class="col-lg-6" data-aos="fade-up">
          <div class="iga-card iga-card-static p-4">
            <h2 class="h5 mb-4"><i class="fas fa-sliders text-iga me-2" aria-hidden="true"></i>Subscription settings</h2>
            <div class="mb-4">
              <label class="form-label" for="autoRenew">Auto-renewal</label>
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="autoRenew"<?= $autoRenew ? ' checked' : '' ?> />
                <label class="form-check-label" for="autoRenew">Renew automatically<?= $renewDate ? ' on ' . e($renewFormatted) : '' ?></label>
              </div>
            </div>
            <div class="mb-4">
              <label class="form-label" for="paymentMethod">Payment method</label>
              <select class="form-select" id="paymentMethod">
                <option selected><?= e(ucfirst(str_replace('_', ' ', $paymentMethod))) ?> (default)</option>
                <option>MTN Mobile Money</option>
                <option>Add new method…</option>
              </select>
            </div>
            <button type="button" class="btn btn-iga-gold" id="upgradeLifetime"><i class="fas fa-arrow-up me-2"></i>Upgrade to Lifetime ($399)</button>
          </div>
        </div>
        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="80">
          <div class="iga-card iga-card-static p-4">
            <h2 class="h5 mb-3">Billing history</h2>
            <ul class="list-unstyled billing-history mb-4">
              <?php if ($billingHistory === []): ?>
              <li class="text-muted small">No subscription payments yet.</li>
              <?php else: ?>
              <?php foreach ($billingHistory as $bill): ?>
              <li class="d-flex justify-content-between align-items-center">
                <div>
                  <strong><?= e($bill['description'] ?? 'Subscription payment') ?></strong>
                  <p class="small text-muted mb-0"><time datetime="<?= e(date('Y-m-d', strtotime((string) $bill['created_at']))) ?>"><?= e(date('M j, Y', strtotime((string) $bill['created_at']))) ?></time></p>
                </div>
                <span class="fw-semibold">$<?= number_format((float) $bill['amount'], 2) ?></span>
              </li>
              <?php endforeach; ?>
              <?php endif; ?>
            </ul>
            <hr />
            <h3 class="h6 text-danger mb-3">Danger zone</h3>
            <p class="small text-muted">Canceling ends Premium access at the end of your billing period. You can re-subscribe anytime.</p>
            <button type="button" class="btn btn-outline-danger" id="cancelSub"><i class="fas fa-ban me-2"></i>Cancel subscription</button>
          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="iga-footer">
    <div class="container">
      <div class="footer-bottom d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; 2026 Ikigugu Group Academy</span>
        <span><a href="../pricing.php">Compare plans</a> · <a href="../contact.php">Billing help</a></span>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../../assets/js/main.js"></script>
  <script src="../../assets/js/components.js"></script>
  <script>
    const confirm = (title, text, cb) => Swal.fire({ title, text, icon: "warning", showCancelButton: true, confirmButtonColor: "#198754", cancelButtonColor: "#6c757d" }).then((r) => { if (r.isConfirmed) cb(); });
    document.getElementById("cancelSub")?.addEventListener("click", () => confirm("Cancel subscription?", "You'll keep access until your billing period ends.", () => window.IGA?.toast?.("Subscription canceled (demo)")));
    document.querySelectorAll(".plan-switch-btn").forEach(btn => btn.addEventListener("click", () => confirm("Switch plan?", "Prorated credit will apply to your next bill.", () => window.IGA?.toast?.("Plan change scheduled (demo)"))));
    document.getElementById("upgradeLifetime")?.addEventListener("click", () => Swal.fire({ title: "Lifetime access", text: "One-time $399 — never pay again (demo).", icon: "info", showCancelButton: true, confirmButtonColor: "#198754" }).then((r) => { if (r.isConfirmed) window.IGA?.toast?.("Upgrade initiated (demo)"); }));
  </script>
</body>
</html>
