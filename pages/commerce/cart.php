<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login();
$userId = (int) $user['id'];

$cartItems = iga_fetch_all(
    'SELECT ci.*, c.title, c.slug, c.price, c.thumbnail_icon, c.format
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
$discount = 0.0;
$tax = round($subtotal * 0.08, 2);
$total = round($subtotal - $discount + $tax, 2);
$itemCount = count($cartItems);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="Your IGA shopping cart — review courses and subscriptions before checkout." />
  <title>Shopping Cart | IGA — Ikigugu Group Academy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
  <link rel="stylesheet" href="../../assets/css/main.css" />
  <link rel="stylesheet" href="../../assets/css/dark-mode.css" />
  <style>
    .cart-thumb {
      width: 72px;
      height: 48px;
      border-radius: 8px;
      object-fit: cover;
      background: linear-gradient(135deg, var(--iga-primary-light), var(--iga-bg-muted));
    }
    .cart-table th { font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.03em; color: var(--iga-text-muted); }
    .qty-input { width: 64px; text-align: center; }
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
            <a href="cart.php" class="btn btn-iga-ghost position-relative active" aria-label="Shopping cart, <?= $cartCount ?> items" aria-current="page">
              <i class="fas fa-cart-shopping"></i>
              <?php if ($cartCount > 0): ?><span class="cart-badge"><?= $cartCount ?></span><?php endif; ?>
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
          <li class="breadcrumb-item active" aria-current="page">Cart</li>
        </ol>
      </nav>
      <h1 class="display-brand mb-2">Shopping cart</h1>
      <p class="mb-0 opacity-90"><?= $itemCount ?> item<?= $itemCount === 1 ? '' : 's' ?> · Review your selections before checkout.</p>
    </div>
  </header>

  <main id="main" class="section">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-8">
          <div class="iga-card iga-card-static p-0 overflow-hidden" data-aos="fade-up">
            <?php if ($cartItems === []): ?>
            <div class="text-center text-muted py-5">
              <i class="fas fa-cart-shopping fa-2x mb-2 d-block"></i>
              <p class="mb-3">Your cart is empty.</p>
              <a href="../courses.php" class="btn btn-iga btn-sm">Browse courses</a>
            </div>
            <?php else: ?>
            <div class="table-responsive">
              <table class="table cart-table align-middle mb-0">
                <caption class="visually-hidden">Items in your shopping cart</caption>
                <thead>
                  <tr>
                    <th scope="col">Course</th>
                    <th scope="col" class="text-center">Qty</th>
                    <th scope="col" class="text-end">Price</th>
                    <th scope="col"><span class="visually-hidden">Remove</span></th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($cartItems as $idx => $item):
                    $lineTotal = (float) $item['price'] * (int) $item['quantity'];
                    $icon = $item['thumbnail_icon'] ?: 'fa-book';
                  ?>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-3 py-2">
                        <div class="cart-thumb d-grid place-items-center text-iga" aria-hidden="true"><i class="fas <?= e($icon) ?>"></i></div>
                        <div>
                          <a href="../courses.php" class="fw-semibold text-decoration-none"><?= e($item['title']) ?></a>
                          <p class="small text-muted mb-0">Lifetime access · Certificate included</p>
                        </div>
                      </div>
                    </td>
                    <td class="text-center">
                      <label class="visually-hidden" for="qty<?= (int) $item['id'] ?>">Quantity for <?= e($item['title']) ?></label>
                      <input type="number" class="form-control form-control-sm qty-input mx-auto" id="qty<?= (int) $item['id'] ?>" value="<?= (int) $item['quantity'] ?>" min="1" max="1" aria-label="Quantity" readonly />
                    </td>
                    <td class="text-end fw-semibold">$<?= number_format($lineTotal, 2) ?></td>
                    <td class="text-end">
                      <button type="button" class="btn btn-sm btn-iga-ghost text-danger" aria-label="Remove <?= e($item['title']) ?>"><i class="fas fa-trash-can"></i></button>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <?php endif; ?>
            <div class="p-3 border-top d-flex flex-wrap gap-2 justify-content-between align-items-center">
              <a href="../courses.php" class="btn btn-iga-ghost btn-sm"><i class="fas fa-arrow-left me-1"></i>Continue shopping</a>
              <button type="button" class="btn btn-iga-ghost btn-sm" id="clearCart">Clear cart</button>
            </div>
          </div>

          <div class="iga-card iga-card-static p-4 mt-4" data-aos="fade-up" data-aos-delay="80">
            <h2 class="h6 mb-3"><i class="fas fa-tag text-iga me-2" aria-hidden="true"></i>Promo code</h2>
            <form class="row g-2" id="promoForm" aria-label="Apply promo code">
              <div class="col-sm-8">
                <label class="visually-hidden" for="promoCode">Promo code</label>
                <input type="text" class="form-control" id="promoCode" placeholder="Enter code (e.g. IGA20)" autocomplete="off" />
              </div>
              <div class="col-sm-4">
                <button type="submit" class="btn btn-iga-outline w-100">Apply</button>
              </div>
            </form>
            <p class="small text-muted mb-0 mt-2"><i class="fas fa-circle-info me-1"></i>Try <code>IGA20</code> for 20% off courses.</p>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="iga-card iga-card-static p-4 order-summary" data-aos="fade-up" data-aos-delay="120">
            <h2 class="h5 mb-4">Order summary</h2>
            <dl class="mb-0">
              <div class="d-flex justify-content-between mb-2">
                <dt class="text-muted fw-normal">Subtotal</dt>
                <dd class="mb-0 fw-semibold" id="subtotal">$<?= number_format($subtotal, 2) ?></dd>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <dt class="text-muted fw-normal">Discount</dt>
                <dd class="mb-0 text-iga" id="discount">−$<?= number_format($discount, 2) ?></dd>
              </div>
              <div class="d-flex justify-content-between mb-3">
                <dt class="text-muted fw-normal">Tax (est.)</dt>
                <dd class="mb-0" id="tax">$<?= number_format($tax, 2) ?></dd>
              </div>
              <div class="d-flex justify-content-between border-top pt-3 mb-4">
                <dt class="fw-bold">Total</dt>
                <dd class="mb-0 fw-bold fs-5 text-iga" id="total">$<?= number_format($total, 2) ?></dd>
              </div>
            </dl>
            <a href="checkout.php" class="btn btn-iga w-100 btn-lg mb-2<?= $cartItems === [] ? ' disabled' : '' ?>">Proceed to checkout</a>
            <p class="small text-muted text-center mb-0"><i class="fas fa-lock me-1"></i>Secure checkout · 30-day refund policy</p>
          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="iga-footer">
    <div class="container">
      <div class="footer-bottom d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; 2026 Ikigugu Group Academy</span>
        <span><a href="../contact.php">Contact</a> · <a href="invoices.php">Invoices</a></span>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../../assets/js/main.js"></script>
  <script src="../../assets/js/components.js"></script>
  <script>
    document.getElementById("promoForm")?.addEventListener("submit", (e) => {
      e.preventDefault();
      const code = document.getElementById("promoCode").value.trim().toUpperCase();
      if (code === "IGA20") {
        const sub = <?= json_encode($subtotal) ?>;
        const disc = Math.round(sub * 0.2 * 100) / 100;
        const tax = Math.round((sub - disc) * 0.08 * 100) / 100;
        document.getElementById("discount").textContent = "−$" + disc.toFixed(2);
        document.getElementById("tax").textContent = "$" + tax.toFixed(2);
        document.getElementById("total").textContent = "$" + (sub - disc + tax).toFixed(2);
        window.IGA?.toast?.("Promo code applied — 20% off courses!");
      } else {
        window.IGA?.toast?.("Invalid promo code", "error");
      }
    });
    document.getElementById("clearCart")?.addEventListener("click", () => {
      Swal.fire({ title: "Clear cart?", text: "Remove all items from your cart?", icon: "warning", showCancelButton: true, confirmButtonColor: "#198754" })
        .then((r) => { if (r.isConfirmed) window.IGA?.toast?.("Cart cleared (demo)"); });
    });
  </script>
</body>
</html>
