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
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="Verify IGA certificates by code or QR scan. Confirm authenticity of earned credentials." />
  <title>Verify Certificate | IGA — Ikigugu Group Academy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
  <link rel="stylesheet" href="../../assets/css/main.css" />
  <link rel="stylesheet" href="../../assets/css/dark-mode.css" />
  <style>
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
          <li class="nav-item"><button class="theme-toggle" type="button" data-theme-toggle aria-label="Toggle dark mode"><i class="fas fa-moon"></i></button></li>
          <li class="nav-item"><a class="btn btn-iga-outline btn-sm" href="../auth/login.php">Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <header class="page-hero">
    <div class="container text-center">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3 justify-content-center">
          <li class="breadcrumb-item"><a href="../../index.php">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Verify Certificate</li>
        </ol>
      </nav>
      <h1 class="display-brand mb-2">Certificate verification</h1>
      <p class="mb-0 opacity-90 mx-auto" style="max-width:520px">Enter a certificate ID or scan the QR code on the credential to confirm its authenticity.</p>
    </div>
  </header>

  <main id="main" class="section">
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
  </main>

  <footer class="iga-footer">
    <div class="container">
      <div class="footer-bottom d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; 2026 Ikigugu Group Academy</span>
        <span><a href="../student/certificates.php">My certificates</a> · <a href="../contact.php">Report issue</a></span>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../../assets/js/main.js"></script>
  <script src="../../assets/js/components.js"></script>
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
</body>
</html>
