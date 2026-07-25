<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('admin');
$igaCurrent = 'payments.php';

$revenueMtd = (float) iga_fetch_one(
    "SELECT COALESCE(SUM(amount), 0) AS t FROM payments WHERE status = 'completed' AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())"
)['t'];
$activeSubs = iga_count("SELECT COUNT(*) FROM subscriptions WHERE status = 'active'");
$pendingRefunds = iga_count("SELECT COUNT(*) FROM payments WHERE status = 'refunded'");
$activeCoupons = iga_count("SELECT COUNT(*) FROM coupons WHERE status = 'active'");

$payments = iga_fetch_all(
    'SELECT p.*, u.email FROM payments p JOIN users u ON u.id = p.user_id ORDER BY p.created_at DESC'
);
$subscriptions = iga_fetch_all(
    'SELECT s.*, u.email FROM subscriptions s JOIN users u ON u.id = s.user_id ORDER BY s.starts_at DESC'
);
$coupons = iga_fetch_all('SELECT * FROM coupons ORDER BY code ASC');
$invoices = iga_fetch_all(
    'SELECT i.*, u.email FROM invoices i JOIN users u ON u.id = i.user_id ORDER BY i.issued_at DESC'
);
$refunds = iga_fetch_all(
    "SELECT p.reference, p.amount, p.description, p.status, p.created_at FROM payments p WHERE p.status IN ('refunded','pending') ORDER BY p.created_at DESC"
);

$topbarTitle = 'Payments';
$pageTitle = 'Payments | IGA Admin';
$pageDescription = 'Manage transactions, subscriptions, coupons, invoices, and refunds.';
$extraCss = ['https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css'];
$extraJs = [
    'https://code.jquery.com/jquery-3.7.1.min.js',
    'https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js',
    'https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js',
];
iga_portal_begin('admin', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="mb-4"><h4 class="mb-1">Payments &amp; Billing</h4><p class="text-muted mb-0">Manage transactions, subscriptions, coupons, invoices, and refunds.</p></div>

      <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="stat-card"><p class="stat-label">Revenue (MTD)</p><p class="stat-value">$<?= number_format($revenueMtd / 1000, 1) ?>k</p></div></div>
        <div class="col-md-3"><div class="stat-card"><p class="stat-label">Active Subscriptions</p><p class="stat-value"><?= number_format($activeSubs) ?></p></div></div>
        <div class="col-md-3"><div class="stat-card"><p class="stat-label">Refunded</p><p class="stat-value"><?= $pendingRefunds ?></p></div></div>
        <div class="col-md-3"><div class="stat-card"><p class="stat-label">Active Coupons</p><p class="stat-value"><?= $activeCoupons ?></p></div></div>
      </div>

      <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabPayments" type="button">Payments</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabSubscriptions" type="button">Subscriptions</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabCoupons" type="button">Coupons</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabInvoices" type="button">Invoices</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabRefunds" type="button">Refunds</button></li>
      </ul>

      <div class="tab-content">
        <div class="tab-pane fade show active" id="tabPayments">
          <div class="iga-card iga-card-static">
            <div class="table-responsive">
              <table class="table table-iga datatable w-100">
                <thead><tr><th>ID</th><th>User</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                  <?php foreach ($payments as $p): ?>
                  <tr>
                    <td><?= e($p['reference'] ?? ('PAY-' . $p['id'])) ?></td>
                    <td><?= e($p['email']) ?></td>
                    <td>$<?= number_format((float) $p['amount'], 2) ?></td>
                    <td><?= e(ucfirst((string) $p['method'])) ?></td>
                    <td><span class="badge <?= iga_status_badge_class((string) $p['status']) ?>"><?= e(ucfirst((string) $p['status'])) ?></span></td>
                    <td><?= e(date('Y-m-d', strtotime((string) $p['created_at']))) ?></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="tabSubscriptions">
          <div class="iga-card iga-card-static">
            <div class="table-responsive">
              <table class="table table-iga datatable w-100">
                <thead><tr><th>User</th><th>Plan</th><th>Amount</th><th>Renewal</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                  <?php foreach ($subscriptions as $s): ?>
                  <tr>
                    <td><?= e($s['email']) ?></td>
                    <td><?= e($s['plan_name']) ?></td>
                    <td>$<?= number_format((float) $s['amount'], 2) ?></td>
                    <td><?= e($s['ends_at'] ?? '—') ?></td>
                    <td><span class="badge <?= iga_status_badge_class((string) $s['status']) ?>"><?= e(ucfirst((string) $s['status'])) ?></span></td>
                    <td><button class="btn btn-sm btn-iga-ghost" onclick="IGA.toast('Subscription cancelled (demo)', 'warning')">Cancel</button></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="tabCoupons">
          <div class="iga-card iga-card-static">
            <div class="table-responsive">
              <table class="table table-iga datatable w-100">
                <thead><tr><th>Code</th><th>Discount</th><th>Uses</th><th>Expires</th><th>Status</th></tr></thead>
                <tbody>
                  <?php foreach ($coupons as $cp):
                      $discount = $cp['discount_percent'] ? ((float) $cp['discount_percent'] . '% off') : ('$' . number_format((float) $cp['discount_amount'], 0) . ' off');
                      $uses = (int) $cp['uses_count'] . ($cp['max_uses'] ? ' / ' . (int) $cp['max_uses'] : '');
                  ?>
                  <tr>
                    <td><code><?= e($cp['code']) ?></code></td>
                    <td><?= e($discount) ?></td>
                    <td><?= e($uses) ?></td>
                    <td><?= e($cp['expires_at'] ?? '—') ?></td>
                    <td><span class="badge <?= iga_status_badge_class((string) $cp['status']) ?>"><?= e(ucfirst((string) $cp['status'])) ?></span></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="tabInvoices">
          <div class="iga-card iga-card-static">
            <div class="table-responsive">
              <table class="table table-iga datatable w-100">
                <thead><tr><th>Invoice #</th><th>Customer</th><th>Amount</th><th>Issued</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                  <?php foreach ($invoices as $inv): ?>
                  <tr>
                    <td><?= e($inv['invoice_number']) ?></td>
                    <td><?= e($inv['email']) ?></td>
                    <td>$<?= number_format((float) $inv['amount'], 2) ?></td>
                    <td><?= e($inv['issued_at']) ?></td>
                    <td><span class="badge <?= iga_status_badge_class((string) $inv['status']) ?>"><?= e(ucfirst((string) $inv['status'])) ?></span></td>
                    <td><button class="btn btn-sm btn-iga-outline" onclick="IGA.toast('Invoice downloaded (demo)')"><i class="fas fa-download"></i></button></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="tabRefunds">
          <div class="iga-card iga-card-static">
            <div class="table-responsive">
              <table class="table table-iga datatable w-100">
                <thead><tr><th>Payment</th><th>Amount</th><th>Description</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                  <?php foreach ($refunds as $r): ?>
                  <tr>
                    <td><?= e($r['reference'] ?? '—') ?></td>
                    <td>$<?= number_format((float) $r['amount'], 2) ?></td>
                    <td><?= e((string) ($r['description'] ?? '')) ?></td>
                    <td><span class="badge <?= iga_status_badge_class((string) $r['status']) ?>"><?= e(ucfirst((string) $r['status'])) ?></span></td>
                    <td><?= e(date('Y-m-d', strtotime((string) $r['created_at']))) ?></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
<?php iga_portal_end($extraJs); ?>
