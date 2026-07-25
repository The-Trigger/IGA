<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login();
$userId = (int) $user['id'];

$myGiftCards = iga_fetch_all(
    'SELECT * FROM gift_cards WHERE purchased_by = ? ORDER BY created_at DESC',
    [$userId]
);

$activeDemoCards = iga_fetch_all(
    "SELECT * FROM gift_cards WHERE status = 'active' AND purchased_by IS NULL ORDER BY created_at DESC LIMIT 5"
);

$displayCards = $myGiftCards !== [] ? $myGiftCards : $activeDemoCards;

$accountBalance = (float) iga_fetch_one(
    "SELECT COALESCE(SUM(balance), 0) AS total FROM gift_cards WHERE purchased_by = ? AND status = 'active'",
    [$userId]
)['total'];

$sampleCode = $displayCards[0]['code'] ?? 'GIFT-IGA-XXXX';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="Purchase or redeem IGA gift cards for courses and subscriptions." />
  <title>Gift Cards | IGA — Ikigugu Group Academy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
  <link rel="stylesheet" href="../../assets/css/main.css" />
  <link rel="stylesheet" href="../../assets/css/dark-mode.css" />
  <style>
    .gift-card-preview {
      aspect-ratio: 1.6;
      border-radius: var(--iga-radius-lg);
      background: linear-gradient(135deg, var(--iga-primary) 0%, var(--iga-primary-dark) 55%, #0a3d24 100%);
      color: #fff;
      padding: 1.75rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      box-shadow: var(--iga-shadow-lg);
      position: relative;
      overflow: hidden;
    }
    .gift-card-preview::after {
      content: "";
      position: absolute;
      top: -40%;
      right: -20%;
      width: 60%;
      height: 120%;
      background: radial-gradient(circle, rgba(255,193,7,0.35), transparent 70%);
      pointer-events: none;
    }
    .gift-amount-btn.active { border-color: var(--iga-primary) !important; background: var(--iga-primary-light); }
    .balance-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.5rem 1rem;
      border-radius: 999px;
      background: var(--iga-secondary-light);
      font-weight: 700;
      color: var(--iga-secondary-dark);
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
    <div class="container text-center">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3 justify-content-center">
          <li class="breadcrumb-item"><a href="../../index.php">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Gift Cards</li>
        </ol>
      </nav>
      <h1 class="display-brand mb-2">Gift the joy of learning</h1>
      <p class="mb-0 opacity-90 mx-auto" style="max-width:520px">Purchase gift cards for friends and family, or redeem a code to add balance to your account.</p>
    </div>
  </header>

  <main id="main" class="section">
    <div class="container">
      <?php if ($displayCards !== []): ?>
      <div class="iga-card iga-card-static p-4 mb-4" data-aos="fade-up">
        <h2 class="h6 mb-3">Your gift cards</h2>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Code</th><th>Balance</th><th>Initial</th><th>Status</th></tr></thead>
            <tbody>
              <?php foreach ($displayCards as $gc): ?>
              <tr>
                <td class="font-monospace"><?= e($gc['code']) ?></td>
                <td>$<?= number_format((float) $gc['balance'], 2) ?></td>
                <td>$<?= number_format((float) $gc['initial_amount'], 2) ?></td>
                <td><span class="badge <?= iga_status_badge_class((string) $gc['status']) ?>"><?= e(ucfirst((string) $gc['status'])) ?></span></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php endif; ?>

      <ul class="nav nav-pills justify-content-center mb-4 gap-2" role="tablist" aria-label="Gift card actions">
        <li class="nav-item" role="presentation">
          <button class="nav-link active btn btn-iga" id="purchase-tab" data-bs-toggle="pill" data-bs-target="#purchase" type="button" role="tab" aria-controls="purchase" aria-selected="true">Purchase</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link btn btn-iga-outline" id="redeem-tab" data-bs-toggle="pill" data-bs-target="#redeem" type="button" role="tab" aria-controls="redeem" aria-selected="false">Redeem</button>
        </li>
      </ul>

      <div class="tab-content">
        <div class="tab-pane fade show active" id="purchase" role="tabpanel" aria-labelledby="purchase-tab">
          <div class="row g-4 align-items-start">
            <div class="col-lg-5" data-aos="fade-up">
              <div class="gift-card-preview" aria-hidden="true">
                <div class="d-flex justify-content-between align-items-start position-relative" style="z-index:1">
                  <img src="../../assets/images/logo.svg" alt="" width="40" height="40" class="rounded" />
                  <span class="badge bg-warning text-dark">GIFT</span>
                </div>
                <div class="position-relative" style="z-index:1">
                  <p class="small opacity-75 mb-1">Ikigugu Group Academy</p>
                  <p class="display-6 fw-bold mb-0" id="previewAmount">$50</p>
                </div>
                <p class="small opacity-75 mb-0 position-relative" style="z-index:1;font-family:monospace"><?= e($sampleCode) ?></p>
              </div>
            </div>
            <div class="col-lg-7" data-aos="fade-up" data-aos-delay="80">
              <div class="iga-card iga-card-static p-4">
                <h2 class="h5 mb-4">Choose amount</h2>
                <div class="d-flex flex-wrap gap-2 mb-4" role="group" aria-label="Gift card amount">
                  <button type="button" class="btn btn-outline-secondary gift-amount-btn" data-amount="25">$25</button>
                  <button type="button" class="btn btn-outline-secondary gift-amount-btn active" data-amount="50">$50</button>
                  <button type="button" class="btn btn-outline-secondary gift-amount-btn" data-amount="100">$100</button>
                  <button type="button" class="btn btn-outline-secondary gift-amount-btn" data-amount="150">$150</button>
                </div>
                <form id="purchaseForm" class="needs-validation" novalidate>
                  <div class="mb-3">
                    <label class="form-label" for="recipientEmail">Recipient email</label>
                    <input type="email" class="form-control" id="recipientEmail" required placeholder="friend@email.com" />
                    <div class="invalid-feedback">Valid email required.</div>
                  </div>
                  <div class="mb-3">
                    <label class="form-label" for="giftMessage">Personal message (optional)</label>
                    <textarea class="form-control" id="giftMessage" rows="3" placeholder="Happy learning!"></textarea>
                  </div>
                  <div class="mb-4">
                    <label class="form-label" for="deliveryDate">Delivery date</label>
                    <input type="date" class="form-control" id="deliveryDate" />
                  </div>
                  <button type="submit" class="btn btn-iga w-100">Purchase gift card — <span id="purchaseTotal">$50.00</span></button>
                </form>
              </div>
            </div>
          </div>
        </div>

        <div class="tab-pane fade" id="redeem" role="tabpanel" aria-labelledby="redeem-tab">
          <div class="row g-4 justify-content-center">
            <div class="col-lg-6" data-aos="fade-up">
              <div class="iga-card iga-card-static p-4 text-center">
                <div class="balance-pill mb-4"><i class="fas fa-wallet" aria-hidden="true"></i> Current balance: $<?= number_format($accountBalance, 2) ?></div>
                <h2 class="h5 mb-3">Redeem a gift card</h2>
                <form id="redeemForm" class="needs-validation" novalidate>
                  <div class="mb-3">
                    <label class="form-label" for="giftCode">Gift card code</label>
                    <input type="text" class="form-control form-control-lg text-center font-monospace" id="giftCode" required placeholder="<?= e($sampleCode) ?>" autocomplete="off" style="letter-spacing:0.1em" />
                    <div class="invalid-feedback">Enter a valid gift card code.</div>
                  </div>
                  <button type="submit" class="btn btn-iga-gold w-100">Redeem to account</button>
                </form>
                <p class="small text-muted mt-3 mb-0">Codes are case-insensitive. Try: <code><?= e($sampleCode) ?></code></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="iga-footer">
    <div class="container">
      <div class="footer-bottom text-center">
        <span>&copy; 2026 Ikigugu Group Academy · Gift cards never expire</span>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../../assets/js/main.js"></script>
  <script src="../../assets/js/components.js"></script>
  <script>
    let selectedAmount = 50;
    const validCodes = <?= json_encode(array_column($displayCards, 'code')) ?>;
    document.querySelectorAll(".gift-amount-btn").forEach((btn) => {
      btn.addEventListener("click", () => {
        document.querySelectorAll(".gift-amount-btn").forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");
        selectedAmount = +btn.dataset.amount;
        document.getElementById("previewAmount").textContent = "$" + selectedAmount;
        document.getElementById("purchaseTotal").textContent = "$" + selectedAmount + ".00";
      });
    });
    document.getElementById("purchaseForm")?.addEventListener("submit", (e) => {
      e.preventDefault();
      const form = e.target;
      if (!form.checkValidity()) { form.classList.add("was-validated"); return; }
      Swal.fire({ title: "Gift card sent!", text: "$" + selectedAmount + " gift card queued for delivery (demo).", icon: "success", confirmButtonColor: "#198754" });
    });
    document.getElementById("redeemForm")?.addEventListener("submit", (e) => {
      e.preventDefault();
      const code = document.getElementById("giftCode").value.trim().toUpperCase();
      if (validCodes.map(c => c.toUpperCase()).includes(code)) {
        Swal.fire({ title: "Redeemed!", text: "Gift card balance added to your account (demo).", icon: "success", confirmButtonColor: "#198754" });
      } else {
        window.IGA?.toast?.("Invalid or already redeemed code", "error");
      }
    });
  </script>
</body>
</html>
