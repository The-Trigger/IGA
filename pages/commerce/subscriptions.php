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

$subHeroSubtitle = "You're on <strong>" . e($currentPlanName) . '</strong>'
    . ($renewDate ? ' · Renews <time datetime="' . e($renewIso) . '">' . e((string) $renewFormatted) . '</time>' : '');

iga_public_begin('Subscriptions | IGA — Ikigugu Group Academy', 'courses', [
    'description' => 'Manage your IGA subscription — Free, Premium Monthly, or Premium Annual.',
    'mainClass' => 'section',
    'inlineCss' => '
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
  ',
    'hero' => [
        'title' => 'Manage subscription',
        'subtitleHtml' => $subHeroSubtitle,
        'breadcrumb' => ['Home' => iga_url('index.php'), 'Subscriptions' => null],
    ],
]);
?>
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
<?php ob_start(); ?>
  <script>
    const confirm = (title, text, cb) => Swal.fire({ title, text, icon: "warning", showCancelButton: true, confirmButtonColor: "#198754", cancelButtonColor: "#6c757d" }).then((r) => { if (r.isConfirmed) cb(); });
    document.getElementById("cancelSub")?.addEventListener("click", () => confirm("Cancel subscription?", "You'll keep access until your billing period ends.", () => window.IGA?.toast?.("Subscription canceled (demo)")));
    document.querySelectorAll(".plan-switch-btn").forEach(btn => btn.addEventListener("click", () => confirm("Switch plan?", "Prorated credit will apply to your next bill.", () => window.IGA?.toast?.("Plan change scheduled (demo)"))));
    document.getElementById("upgradeLifetime")?.addEventListener("click", () => Swal.fire({ title: "Lifetime access", text: "One-time $399 — never pay again (demo).", icon: "info", showCancelButton: true, confirmButtonColor: "#198754" }).then((r) => { if (r.isConfirmed) window.IGA?.toast?.("Upgrade initiated (demo)"); }));
  </script>
<?php iga_public_end(['inlineScripts' => ob_get_clean()]); ?>
