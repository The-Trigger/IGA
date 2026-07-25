<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login();
$userId = (int) $user['id'];

$invoices = iga_fetch_all(
    'SELECT * FROM invoices WHERE user_id = ? ORDER BY issued_at DESC',
    [$userId]
);

$totalPaidYtd = (float) iga_fetch_one(
    'SELECT COALESCE(SUM(amount), 0) AS total FROM invoices WHERE user_id = ? AND status = ? AND YEAR(issued_at) = YEAR(CURDATE())',
    [$userId, 'paid']
)['total'];

$invoiceCount = count($invoices);

$nextRenewal = iga_fetch_one(
    'SELECT ends_at FROM subscriptions WHERE user_id = ? AND status = ? AND ends_at IS NOT NULL ORDER BY ends_at ASC LIMIT 1',
    [$userId, 'active']
);
$nextRenewalFormatted = $nextRenewal ? date('M j, Y', strtotime((string) $nextRenewal['ends_at'])) : '—';

$invoicesHeroHtml = <<<HTML
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
          <h1 class="display-brand mb-2">Invoices</h1>
          <p class="mb-0 opacity-90">Download receipts and track payment history.</p>
        </div>
        <button type="button" class="btn btn-iga-outline btn-sm" id="exportCsv"><i class="fas fa-file-csv me-1"></i>Export CSV</button>
      </div>
HTML;

iga_public_begin('Invoices | IGA — Ikigugu Group Academy', 'courses', [
    'description' => 'View and download your IGA invoices and payment history.',
    'mainClass' => 'section',
    'extraCss' => ['https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css'],
    'hero' => [
        'breadcrumb' => ['Home' => iga_url('index.php'), 'Invoices' => null],
        'html' => $invoicesHeroHtml,
    ],
]);
?>
    <div class="container">
      <div class="row g-3 mb-4">
        <div class="col-md-4" data-aos="fade-up">
          <div class="stat-card">
            <p class="stat-label">Total paid (YTD)</p>
            <p class="stat-value text-iga">$<?= number_format($totalPaidYtd, 2) ?></p>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="60">
          <div class="stat-card">
            <p class="stat-label">Invoices</p>
            <p class="stat-value"><?= $invoiceCount ?></p>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="120">
          <div class="stat-card">
            <p class="stat-label">Next renewal</p>
            <p class="stat-value small fs-5"><?= e($nextRenewalFormatted) ?></p>
          </div>
        </div>
      </div>

      <div class="iga-card iga-card-static p-0 overflow-hidden" data-aos="fade-up">
        <div class="p-4 border-bottom d-flex flex-wrap gap-2 justify-content-between align-items-center">
          <h2 class="h5 mb-0">Payment history</h2>
          <div class="d-flex gap-2">
            <select class="form-select form-select-sm" style="width:auto" aria-label="Filter by status">
              <option value="">All statuses</option>
              <option value="paid">Paid</option>
              <option value="pending">Pending</option>
              <option value="refunded">Refunded</option>
            </select>
          </div>
        </div>
        <div class="table-responsive p-3">
          <table class="table table-iga datatable align-middle w-100" id="invoicesTable">
            <caption class="visually-hidden">List of invoices</caption>
            <thead>
              <tr>
                <th scope="col">Invoice #</th>
                <th scope="col">Date</th>
                <th scope="col">Description</th>
                <th scope="col">Amount</th>
                <th scope="col">Status</th>
                <th scope="col">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($invoices as $inv):
                $issued = strtotime((string) $inv['issued_at']);
                $statusClass = match ($inv['status']) {
                    'paid' => 'bg-success',
                    'unpaid' => 'bg-warning text-dark',
                    default => 'bg-secondary',
                };
              ?>
              <tr>
                <td><strong><?= e($inv['invoice_number']) ?></strong></td>
                <td><time datetime="<?= e(date('Y-m-d', $issued)) ?>"><?= e(date('M j, Y', $issued)) ?></time></td>
                <td><?= e($inv['description'] ?? 'Payment') ?></td>
                <td>$<?= number_format((float) $inv['amount'], 2) ?></td>
                <td><span class="badge <?= $statusClass ?>"><?= e(ucfirst((string) $inv['status'])) ?></span></td>
                <td>
                  <button type="button" class="btn btn-sm btn-iga-ghost" data-download-invoice="<?= e($inv['invoice_number']) ?>" aria-label="Download invoice <?= e($inv['invoice_number']) ?>"><i class="fas fa-download"></i></button>
                  <button type="button" class="btn btn-sm btn-iga-ghost" aria-label="View invoice <?= e($inv['invoice_number']) ?>"><i class="fas fa-eye"></i></button>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
<?php ob_start(); ?>
  <script>
    $("#invoicesTable").DataTable({ order: [[1, "desc"]], pageLength: 10, language: { search: "Filter invoices:" } });
    document.querySelectorAll("[data-download-invoice]").forEach((btn) => {
      btn.addEventListener("click", () => {
        window.IGA?.toast?.("Downloading " + btn.dataset.downloadInvoice + ".pdf (demo)");
      });
    });
    document.getElementById("exportCsv")?.addEventListener("click", () => window.IGA?.toast?.("CSV export started (demo)"));
  </script>
<?php
iga_public_end([
    'extraJs' => [
        'https://code.jquery.com/jquery-3.7.1.min.js',
        'https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js',
        'https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js',
    ],
    'inlineScripts' => ob_get_clean(),
]);
?>
