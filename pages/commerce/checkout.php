<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login();
$userId = (int) $user['id'];

$cartItems = iga_fetch_all(
    'SELECT ci.*, c.title, c.price
     FROM cart_items ci
     JOIN courses c ON c.id = ci.course_id
     WHERE ci.user_id = ?
     ORDER BY ci.created_at DESC',
    [$userId]
);

$cartCount = (int) iga_count(
    'SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE user_id = ?',
    [$userId]
);

$subtotal = 0.0;
foreach ($cartItems as $item) {
    $subtotal += (float) $item['price'] * (int) $item['quantity'];
}
$tax = round($subtotal * 0.08, 2);
$total = round($subtotal + $tax, 2);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="IGA checkout — complete your purchase securely." />
  <title>Checkout | IGA — Ikigugu Group Academy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
  <link rel="stylesheet" href="../../assets/css/main.css" />
  <link rel="stylesheet" href="../../assets/css/dark-mode.css" />
  <style>
    .payment-option { cursor: pointer; transition: border-color var(--iga-transition), box-shadow var(--iga-transition); }
    .payment-option:has(input:checked) { border-color: var(--iga-primary) !important; box-shadow: 0 0 0 3px rgba(25,135,84,0.15); }
    .payment-option input { position: absolute; opacity: 0; }
    .checkout-steps { display: flex; gap: 0.5rem; flex-wrap: wrap; }
    .checkout-steps .step { display: flex; align-items: center; gap: 0.4rem; font-size: 0.85rem; font-weight: 600; color: var(--iga-text-muted); }
    .checkout-steps .step.active { color: var(--iga-primary); }
    .checkout-steps .step.done { color: var(--iga-primary); }
    .step-num { width: 24px; height: 24px; border-radius: 50%; background: var(--iga-bg-muted); display: grid; place-items: center; font-size: 0.75rem; }
    .step.active .step-num, .step.done .step-num { background: var(--iga-primary); color: #fff; }
    .order-summary { position: sticky; top: 88px; }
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
            <a href="cart.php" class="btn btn-iga-ghost position-relative" aria-label="Shopping cart, <?= $cartCount ?> items">
              <i class="fas fa-cart-shopping"></i>
              <?php if ($cartCount > 0): ?><span class="cart-badge"><?= $cartCount ?></span><?php endif; ?>
            </a>
          </li>
          <li class="nav-item"><button class="theme-toggle" type="button" data-theme-toggle aria-label="Toggle dark mode"><i class="fas fa-moon"></i></button></li>
        </ul>
      </div>
    </div>
  </nav>

  <header class="page-hero py-4">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="cart.php">Cart</a></li>
          <li class="breadcrumb-item active" aria-current="page">Checkout</li>
        </ol>
      </nav>
      <div class="checkout-steps mb-3" aria-label="Checkout progress">
        <span class="step done"><span class="step-num"><i class="fas fa-check" style="font-size:0.65rem"></i></span> Cart</span>
        <i class="fas fa-chevron-right text-muted small align-self-center" aria-hidden="true"></i>
        <span class="step active"><span class="step-num">2</span> Billing</span>
        <i class="fas fa-chevron-right text-muted small align-self-center" aria-hidden="true"></i>
        <span class="step"><span class="step-num">3</span> Confirm</span>
      </div>
      <h1 class="h3 mb-0">Secure checkout</h1>
    </div>
  </header>

  <main id="main" class="section pt-0">
    <div class="container">
      <form id="checkoutForm" class="row g-4 needs-validation" novalidate>
        <div class="col-lg-7">
          <section class="iga-card iga-card-static p-4 mb-4" aria-labelledby="billingHeading">
            <h2 id="billingHeading" class="h5 mb-4"><i class="fas fa-user text-iga me-2" aria-hidden="true"></i>Billing details</h2>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label" for="firstName">First name</label>
                <input type="text" class="form-control" id="firstName" required autocomplete="given-name" value="<?= e($user['first_name']) ?>" />
                <div class="invalid-feedback">Required.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="lastName">Last name</label>
                <input type="text" class="form-control" id="lastName" required autocomplete="family-name" value="<?= e($user['last_name']) ?>" />
                <div class="invalid-feedback">Required.</div>
              </div>
              <div class="col-12">
                <label class="form-label" for="email">Email</label>
                <input type="email" class="form-control" id="email" required autocomplete="email" value="<?= e($user['email']) ?>" />
                <div class="invalid-feedback">Valid email required.</div>
              </div>
              <div class="col-12">
                <label class="form-label" for="address">Street address</label>
                <input type="text" class="form-control" id="address" required autocomplete="street-address" />
                <div class="invalid-feedback">Required.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="city">City</label>
                <input type="text" class="form-control" id="city" required autocomplete="address-level2" />
              </div>
              <div class="col-md-4">
                <label class="form-label" for="country">Country</label>
                <select class="form-select" id="country" required autocomplete="country-name">
                  <option value="">Select…</option>
                  <option value="RW" selected>Rwanda</option>
                  <option value="KE">Kenya</option>
                  <option value="UG">Uganda</option>
                  <option value="US">United States</option>
                </select>
              </div>
              <div class="col-md-2">
                <label class="form-label" for="zip">ZIP</label>
                <input type="text" class="form-control" id="zip" autocomplete="postal-code" />
              </div>
            </div>
          </section>

          <section class="iga-card iga-card-static p-4" aria-labelledby="paymentHeading">
            <h2 id="paymentHeading" class="h5 mb-4"><i class="fas fa-credit-card text-iga me-2" aria-hidden="true"></i>Payment method</h2>
            <div class="row g-3" role="radiogroup" aria-label="Payment method">
              <div class="col-md-6">
                <label class="payment-option iga-card iga-card-static p-3 d-flex align-items-center gap-3 border w-100 mb-0">
                  <input type="radio" name="payment" value="card" checked />
                  <i class="fas fa-credit-card fa-lg text-iga" aria-hidden="true"></i>
                  <span><strong>Card</strong><br><small class="text-muted">Visa, Mastercard</small></span>
                </label>
              </div>
              <div class="col-md-6">
                <label class="payment-option iga-card iga-card-static p-3 d-flex align-items-center gap-3 border w-100 mb-0">
                  <input type="radio" name="payment" value="momo" />
                  <i class="fas fa-mobile-screen fa-lg text-iga" aria-hidden="true"></i>
                  <span><strong>Mobile Money</strong><br><small class="text-muted">MTN, Airtel</small></span>
                </label>
              </div>
              <div class="col-md-6">
                <label class="payment-option iga-card iga-card-static p-3 d-flex align-items-center gap-3 border w-100 mb-0">
                  <input type="radio" name="payment" value="paypal" />
                  <i class="fab fa-paypal fa-lg text-primary" aria-hidden="true"></i>
                  <span><strong>PayPal</strong><br><small class="text-muted">Redirect to PayPal</small></span>
                </label>
              </div>
              <div class="col-md-6">
                <label class="payment-option iga-card iga-card-static p-3 d-flex align-items-center gap-3 border w-100 mb-0">
                  <input type="radio" name="payment" value="gift" />
                  <i class="fas fa-gift fa-lg text-gold" aria-hidden="true"></i>
                  <span><strong>Gift card</strong><br><small class="text-muted">Redeem balance</small></span>
                </label>
              </div>
            </div>

            <div id="cardFields" class="mt-4">
              <div class="row g-3">
                <div class="col-12">
                  <label class="form-label" for="cardNumber">Card number</label>
                  <input type="text" class="form-control" id="cardNumber" placeholder="4242 4242 4242 4242" inputmode="numeric" autocomplete="cc-number" />
                </div>
                <div class="col-md-6">
                  <label class="form-label" for="cardExpiry">Expiry</label>
                  <input type="text" class="form-control" id="cardExpiry" placeholder="MM / YY" autocomplete="cc-exp" />
                </div>
                <div class="col-md-6">
                  <label class="form-label" for="cardCvc">CVC</label>
                  <input type="text" class="form-control" id="cardCvc" placeholder="123" inputmode="numeric" autocomplete="cc-csc" />
                </div>
              </div>
            </div>
          </section>
        </div>

        <div class="col-lg-5">
          <aside class="iga-card iga-card-static p-4 order-summary" aria-labelledby="summaryHeading">
            <h2 id="summaryHeading" class="h5 mb-4">Order summary</h2>
            <ul class="list-unstyled mb-3">
              <?php if ($cartItems === []): ?>
              <li class="small text-muted">Your cart is empty. <a href="cart.php">Return to cart</a></li>
              <?php else: ?>
              <?php foreach ($cartItems as $item):
                $lineTotal = (float) $item['price'] * (int) $item['quantity'];
              ?>
              <li class="d-flex justify-content-between mb-2 small">
                <span><?= e($item['title']) ?></span>
                <span class="fw-semibold">$<?= number_format($lineTotal, 2) ?></span>
              </li>
              <?php endforeach; ?>
              <?php endif; ?>
            </ul>
            <hr />
            <div class="d-flex justify-content-between mb-2"><span class="text-muted">Subtotal</span><span>$<?= number_format($subtotal, 2) ?></span></div>
            <div class="d-flex justify-content-between mb-2"><span class="text-muted">Tax</span><span>$<?= number_format($tax, 2) ?></span></div>
            <div class="d-flex justify-content-between fw-bold fs-5 text-iga mb-4"><span>Total</span><span>$<?= number_format($total, 2) ?></span></div>
            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" id="terms" required />
              <label class="form-check-label small" for="terms">I agree to the <a href="#">Terms</a> and <a href="#">Refund Policy</a></label>
              <div class="invalid-feedback">You must agree to continue.</div>
            </div>
            <button type="submit" class="btn btn-iga w-100 btn-lg"<?= $cartItems === [] ? ' disabled' : '' ?>>Place order — $<?= number_format($total, 2) ?></button>
            <p class="small text-muted text-center mt-3 mb-0"><i class="fas fa-shield-halved me-1"></i>256-bit SSL encryption</p>
          </aside>
        </div>
      </form>
    </div>
  </main>

  <footer class="iga-footer">
    <div class="container">
      <div class="footer-bottom text-center">
        <span>&copy; 2026 Ikigugu Group Academy · <a href="../contact.php">Need help?</a></span>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../../assets/js/main.js"></script>
  <script src="../../assets/js/components.js"></script>
  <script>
    document.getElementById("checkoutForm")?.addEventListener("submit", (e) => {
      e.preventDefault();
      const form = e.target;
      if (!form.checkValidity()) { form.classList.add("was-validated"); return; }
      Swal.fire({
        title: "Order placed!",
        html: "Thank you for your purchase.<br><small class='text-muted'>Invoice will appear in your account (demo)</small>",
        icon: "success",
        confirmButtonColor: "#198754"
      }).then(() => { window.location.href = "invoices.php"; });
    });
    document.querySelectorAll('input[name="payment"]').forEach((r) => {
      r.addEventListener("change", () => {
        document.getElementById("cardFields").style.display = r.value === "card" && r.checked ? "block" : "none";
      });
    });
  </script>
</body>
</html>
