<?php
/**
 * Public site footer + foot scripts — same markup/classes as index.php.
 * Vars: $extraJs (optional array), $inlineFooterScripts (optional HTML)
 */
$extraJs = $extraJs ?? [];
$inlineFooterScripts = $inlineFooterScripts ?? '';
?>
<footer class="iga-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="d-flex align-items-center gap-2 mb-3">
          <span class="iga-logo">IGA</span>
          <strong class="text-white">Ikigugu Group Academy</strong>
        </div>
        <p>AI-powered learning for the next generation of builders, leaders, and creators.</p>
        <div class="social-links mt-3">
          <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="#" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
          <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
          <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        </div>
      </div>
      <div class="col-6 col-md-3 col-lg-2">
        <h5>Explore</h5>
        <ul class="list-unstyled">
          <li class="mb-2"><a href="<?= e(iga_url('pages/courses.php')) ?>">Courses</a></li>
          <li class="mb-2"><a href="<?= e(iga_url('pages/pricing.php')) ?>">Pricing</a></li>
          <li class="mb-2"><a href="<?= e(iga_url('pages/about.php')) ?>">About</a></li>
          <li class="mb-2"><a href="<?= e(iga_url('pages/contact.php')) ?>">Contact</a></li>
        </ul>
      </div>
      <div class="col-6 col-md-3 col-lg-2">
        <h5>Portals</h5>
        <ul class="list-unstyled">
          <li class="mb-2"><a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a></li>
          <li class="mb-2"><a href="<?= e(iga_url('pages/instructor/dashboard.php')) ?>">Instructor</a></li>
          <li class="mb-2"><a href="<?= e(iga_url('pages/admin/dashboard.php')) ?>">Admin</a></li>
          <li class="mb-2"><a href="<?= e(iga_url('pages/auth/login.php')) ?>">Login</a></li>
        </ul>
      </div>
      <div class="col-md-6 col-lg-4">
        <h5>Contact</h5>
        <p class="mb-1"><i class="fas fa-envelope me-2"></i> hello@ikigugu.academy</p>
        <p class="mb-1"><i class="fas fa-phone me-2"></i> +250 788 000 000</p>
        <p class="mb-0"><i class="fas fa-location-dot me-2"></i> Kigali, Rwanda</p>
      </div>
    </div>
    <div class="footer-bottom d-flex flex-wrap justify-content-between gap-2">
      <span>&copy; <?= date('Y') ?> Ikigugu Group Academy. All rights reserved.</span>
      <span><a href="#">Privacy</a> · <a href="#">Terms</a></span>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= e(iga_asset('js/main.js')) ?>"></script>
<script src="<?= e(iga_asset('js/components.js')) ?>"></script>
<?php foreach ($extraJs as $src): ?>
<script src="<?= e($src) ?>"></script>
<?php endforeach; ?>
<?php if ($inlineFooterScripts !== ''): ?>
<?= $inlineFooterScripts ?>
<?php endif; ?>
</body>
</html>
