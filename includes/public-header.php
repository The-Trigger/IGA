<?php
/**
 * Public site navbar — same markup/classes as index.php.
 * Vars: $igaCurrent (home|about|courses|pricing|contact|community)
 */
$igaCurrent = $igaCurrent ?? '';

$cartCount = 0;
if (iga_logged_in()) {
    $cartCount = iga_count(
        'SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE user_id = ?',
        [(int) iga_user()['id']]
    );
}
$currentUser = iga_user();
?>
<nav class="navbar navbar-expand-lg iga-navbar sticky-top glass">
  <div class="container">
    <a class="navbar-brand" href="<?= e(iga_url('index.php')) ?>">
      <span class="iga-logo">IGA</span>
      <span>Ikigugu Academy</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
        <li class="nav-item"><a class="nav-link<?= $igaCurrent === 'home' ? ' active' : '' ?>" href="<?= e(iga_url('index.php')) ?>">Home</a></li>
        <li class="nav-item"><a class="nav-link<?= $igaCurrent === 'about' ? ' active' : '' ?>" href="<?= e(iga_url('pages/about.php')) ?>">About</a></li>
        <li class="nav-item dropdown mega-parent position-static">
          <a class="nav-link dropdown-toggle<?= in_array($igaCurrent, ['courses', 'community'], true) ? ' active' : '' ?>" href="<?= e(iga_url('pages/courses.php')) ?>" id="learnMega" role="button" data-bs-toggle="dropdown" aria-expanded="false">Learn</a>
          <div class="mega-menu dropdown-menu border-0 p-0 m-0" aria-labelledby="learnMega">
            <div class="p-4">
              <div class="row g-4">
                <div class="col-md-4">
                  <div class="mega-title">Courses</div>
                  <a class="mega-link" href="<?= e(iga_url('pages/courses.php')) ?>"><i class="fas fa-book-open"></i><span><strong>Course catalog</strong><br><small class="text-muted">Browse all programs</small></span></a>
                  <a class="mega-link" href="<?= e(iga_url('pages/pricing.php')) ?>"><i class="fas fa-tags"></i><span><strong>Pricing</strong><br><small class="text-muted">Free &amp; Premium plans</small></span></a>
                  <a class="mega-link" href="<?= e(iga_url('pages/certificates/verify.php')) ?>"><i class="fas fa-certificate"></i><span><strong>Verify certificate</strong><br><small class="text-muted">QR &amp; code check</small></span></a>
                </div>
                <div class="col-md-4">
                  <div class="mega-title">AI &amp; Career</div>
                  <a class="mega-link" href="<?= e(iga_url('pages/student/ai-hub.php')) ?>"><i class="fas fa-wand-magic-sparkles"></i><span><strong>AI Tools Hub</strong><br><small class="text-muted">Mentor, writing, code</small></span></a>
                  <a class="mega-link" href="<?= e(iga_url('pages/student/career.php')) ?>"><i class="fas fa-briefcase"></i><span><strong>Career Center</strong><br><small class="text-muted">Jobs &amp; resume AI</small></span></a>
                  <a class="mega-link" href="<?= e(iga_url('pages/student/roadmap.php')) ?>"><i class="fas fa-route"></i><span><strong>Learning roadmap</strong><br><small class="text-muted">Paths &amp; outcomes</small></span></a>
                </div>
                <div class="col-md-4">
                  <div class="mega-title">Community</div>
                  <a class="mega-link" href="<?= e(iga_url('pages/community/index.php')) ?>"><i class="fas fa-users"></i><span><strong>Community hub</strong><br><small class="text-muted">Groups &amp; channels</small></span></a>
                  <a class="mega-link" href="<?= e(iga_url('pages/commerce/cart.php')) ?>"><i class="fas fa-cart-shopping"></i><span><strong>Cart &amp; checkout</strong><br><small class="text-muted">Promo codes &amp; invoices</small></span></a>
                  <a class="mega-link" href="<?= e(iga_url('pages/student/dashboard.php')) ?>"><i class="fas fa-gauge-high"></i><span><strong>Student demo</strong><br><small class="text-muted">Full portal preview</small></span></a>
                </div>
              </div>
            </div>
          </div>
        </li>
        <li class="nav-item"><a class="nav-link<?= $igaCurrent === 'pricing' ? ' active' : '' ?>" href="<?= e(iga_url('pages/pricing.php')) ?>">Pricing</a></li>
        <li class="nav-item"><a class="nav-link<?= $igaCurrent === 'contact' ? ' active' : '' ?>" href="<?= e(iga_url('pages/contact.php')) ?>">Contact</a></li>
        <li class="nav-item ms-lg-2">
          <button type="button" class="search-trigger" data-cmdk-open aria-label="Open global search">
            <i class="fas fa-search"></i>
            <span class="label">Search…</span>
            <span class="cmdk-kbd">Ctrl K</span>
          </button>
        </li>
        <li class="nav-item position-relative">
          <a class="theme-toggle d-grid" href="<?= e(iga_url('pages/commerce/cart.php')) ?>" aria-label="Shopping cart" style="text-decoration:none">
            <i class="fas fa-cart-shopping"></i>
            <?php if ($cartCount > 0): ?><span class="cart-badge"><?= (int) $cartCount ?></span><?php endif; ?>
          </a>
        </li>
        <li class="nav-item"><button class="theme-toggle" type="button" data-theme-toggle aria-label="Toggle dark mode"><i class="fas fa-moon"></i></button></li>
        <?php if ($currentUser): ?>
        <li class="nav-item ms-lg-1"><a class="btn btn-iga-outline btn-sm" href="<?= e(iga_portal_for_role((string) $currentUser['role'])) ?>">My portal</a></li>
        <li class="nav-item"><a class="btn btn-iga btn-sm" href="<?= e(iga_url('pages/auth/logout.php')) ?>">Logout</a></li>
        <?php else: ?>
        <li class="nav-item ms-lg-1"><a class="btn btn-iga-outline btn-sm" href="<?= e(iga_url('pages/auth/login.php')) ?>">Login</a></li>
        <li class="nav-item"><a class="btn btn-iga btn-sm" href="<?= e(iga_url('pages/auth/register.php')) ?>">Get Started</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
