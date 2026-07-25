<?php
require_once __DIR__ . '/../../includes/bootstrap.php';

$certCode = strtoupper(trim((string) ($_GET['code'] ?? $_GET['id'] ?? '')));
$certificate = null;

if ($certCode !== '') {
    $certificate = iga_fetch_one(
        'SELECT cert.*, u.first_name, u.last_name, c.title AS course_title,
                ui.first_name AS instructor_first, ui.last_name AS instructor_last, ui.title AS instructor_title
         FROM certificates cert
         JOIN users u ON u.id = cert.user_id
         JOIN courses c ON c.id = cert.course_id
         JOIN users ui ON ui.id = c.instructor_id
         WHERE cert.code = ? AND cert.status = ?
         LIMIT 1',
        [$certCode, 'issued']
    );
}

$sampleCode = 'IGA-AI-2026-0001';

iga_public_begin('Verify Certificate | IGA — Ikigugu Group Academy', 'courses', [
    'description' => 'Verify IGA certificates by code or QR scan. Confirm authenticity of earned credentials.',
    'mainClass' => 'section',
    'inlineCss' => '
    .verify-form-card { max-width: 520px; margin: 0 auto; }
    .qr-scanner-mock {
      aspect-ratio: 1;
      max-width: 200px;
      border-radius: var(--iga-radius);
      border: 2px dashed var(--iga-border);
      background: var(--iga-bg-soft);
      display: grid;
      place-items: center;
      color: var(--iga-text-muted);
      margin: 0 auto;
    }
    .cert-result {
      border: 2px solid var(--iga-primary);
      border-radius: var(--iga-radius-lg);
      background: linear-gradient(180deg, var(--iga-bg-soft), var(--iga-surface));
      overflow: hidden;
    }
    .cert-result-header {
      background: linear-gradient(135deg, var(--iga-primary), var(--iga-primary-dark));
      color: #fff;
      padding: 1.5rem;
      text-align: center;
    }
    .cert-seal {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: var(--iga-secondary);
      color: #1a1d1e;
      display: grid;
      place-items: center;
      font-size: 1.75rem;
      margin: -32px auto 1rem;
      border: 4px solid var(--iga-surface);
      position: relative;
      z-index: 1;
    }
    .cert-meta dt { color: var(--iga-text-muted); font-weight: 500; font-size: 0.85rem; }
    .cert-meta dd { font-weight: 600; margin-bottom: 0.75rem; }
    .verified-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      padding: 0.35rem 0.85rem;
      border-radius: 999px;
      background: var(--iga-primary-light);
      color: var(--iga-primary-dark);
      font-weight: 700;
      font-size: 0.85rem;
    }
    [data-theme="dark"] .verified-badge { color: var(--iga-primary-light); }
  ',
    'hero' => [
        'title' => 'Certificate verification',
        'subtitle' => 'Enter a certificate ID or scan the QR code on the credential to confirm its authenticity.',
        'breadcrumb' => ['Home' => iga_url('index.php'), 'Verify Certificate' => null],
        'center' => true,
    ],
]);
?>
    <div class="container">
      <div class="row g-4 justify-content-center mb-5">
        <div class="col-lg-5" data-aos="fade-up">
          <div class="iga-card iga-card-static p-4 verify-form-card">
            <h2 class="h5 mb-4"><i class="fas fa-qrcode text-iga me-2" aria-hidden="true"></i>Verify by code</h2>
            <form id="verifyForm" class="needs-validation" method="get" novalidate aria-label="Certificate verification form">
              <div class="mb-3">
                <label class="form-label" for="certCode">Certificate ID</label>
                <input type="text" class="form-control form-control-lg font-monospace text-center" name="code" id="certCode" required placeholder="IGA-AI-2026-0001" autocomplete="off" style="letter-spacing:0.05em" aria-describedby="certHelp" value="<?= e($certCode) ?>" />
                <div id="certHelp" class="form-text">Found on the certificate PDF and verification URL.</div>
                <div class="invalid-feedback">Please enter a certificate ID.</div>
              </div>
              <button type="submit" class="btn btn-iga w-100 btn-lg mb-3">Verify certificate</button>
            </form>
            <div class="text-center">
              <p class="small text-muted mb-2">or scan QR code</p>
              <button type="button" class="qr-scanner-mock w-100 border-0" id="scanQr" aria-label="Open QR scanner (demo)">
                <div>
                  <i class="fas fa-camera fa-2x mb-2 d-block" aria-hidden="true"></i>
                  <span class="small">Tap to scan</span>
                </div>
              </button>
            </div>
            <p class="small text-muted text-center mt-3 mb-0">Try code: <code><?= e($sampleCode) ?></code></p>
          </div>
        </div>
      </div>

      <?php if ($certCode !== '' && !$certificate): ?>
      <div class="alert alert-danger text-center mx-auto" style="max-width:520px" role="alert">
        No certificate matches <strong><?= e($certCode) ?></strong>. Check the code and try again.
      </div>
      <?php endif; ?>

      <?php if ($certificate):
        $holder = trim(($certificate['first_name'] ?? '') . ' ' . ($certificate['last_name'] ?? ''));
        $instructor = iga_instructor_display_name([
            'first_name' => $certificate['instructor_first'],
            'last_name' => $certificate['instructor_last'],
            'instructor_title' => $certificate['instructor_title'],
        ]);
        $issued = date('M j, Y', strtotime((string) $certificate['issued_at']));
        $issuedIso = date('Y-m-d', strtotime((string) $certificate['issued_at']));
      ?>
      <div id="certResult" class="row justify-content-center" data-aos="fade-up" aria-live="polite">
        <div class="col-lg-8">
          <article class="cert-result" aria-labelledby="certResultHeading">
            <div class="cert-result-header">
              <img src="../../assets/images/logo.svg" alt="" width="48" height="48" class="rounded mb-2" />
              <h2 id="certResultHeading" class="h4 mb-1">Certificate of Completion</h2>
              <p class="mb-0 opacity-90 small">Ikigugu Group Academy</p>
            </div>
            <div class="p-4 pt-5 text-center position-relative">
              <div class="cert-seal" aria-hidden="true"><i class="fas fa-award"></i></div>
              <span class="verified-badge mb-3"><i class="fas fa-circle-check" aria-hidden="true"></i> Verified authentic</span>
              <p class="display-6 display-brand mb-1"><?= e($holder) ?></p>
              <p class="text-muted mb-4">has successfully completed</p>
              <h3 class="h4 text-iga mb-4"><?= e($certificate['course_title']) ?></h3>
              <dl class="cert-meta row text-start mx-auto" style="max-width:400px">
                <div class="col-6">
                  <dt>Certificate ID</dt>
                  <dd id="resultId"><?= e($certificate['code']) ?></dd>
                </div>
                <div class="col-6">
                  <dt>Issue date</dt>
                  <dd><time datetime="<?= e($issuedIso) ?>"><?= e($issued) ?></time></dd>
                </div>
                <div class="col-6">
                  <dt>Instructor</dt>
                  <dd><?= e($instructor) ?></dd>
                </div>
                <div class="col-6">
                  <dt>Status</dt>
                  <dd><?= e(ucfirst((string) $certificate['status'])) ?></dd>
                </div>
              </dl>
              <div class="d-flex flex-wrap gap-2 justify-content-center mt-4" role="group" aria-label="Certificate actions">
                <button type="button" class="btn btn-iga" id="downloadPdf"><i class="fas fa-file-pdf me-2" aria-hidden="true"></i>Download PDF</button>
                <button type="button" class="btn btn-iga-outline" id="shareLinkedIn"><i class="fab fa-linkedin-in me-2" aria-hidden="true"></i>Share on LinkedIn</button>
                <button type="button" class="btn btn-iga-ghost" id="copyVerifyLink"><i class="fas fa-link me-2" aria-hidden="true"></i>Copy link</button>
              </div>
            </div>
          </article>
        </div>
      </div>
      <?php else: ?>
      <div id="certResult" class="row justify-content-center d-none" data-aos="fade-up" aria-live="polite"></div>
      <?php endif; ?>
    </div>
<?php ob_start(); ?>
  <script>
    document.getElementById("scanQr")?.addEventListener("click", () => {
      window.location.href = "?code=<?= urlencode($sampleCode) ?>";
    });
    document.getElementById("downloadPdf")?.addEventListener("click", () => window.IGA?.toast?.("Downloading certificate PDF (demo)"));
    document.getElementById("shareLinkedIn")?.addEventListener("click", () => {
      const url = "https://www.linkedin.com/sharing/share-offsite/?url=" + encodeURIComponent(location.href);
      window.open(url, "_blank", "noopener,noreferrer,width=600,height=500");
      window.IGA?.toast?.("Opening LinkedIn share dialog (demo)");
    });
    document.getElementById("copyVerifyLink")?.addEventListener("click", () => {
      navigator.clipboard?.writeText(location.href).then(() => window.IGA?.toast?.("Verification link copied!"));
    });
  </script>
<?php iga_public_end(['inlineScripts' => ob_get_clean()]); ?>
