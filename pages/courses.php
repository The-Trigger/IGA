<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$dbCourses = iga_db()->query(
    "SELECT c.*, cat.name AS category_name, cat.slug AS category_slug,
            u.first_name, u.last_name, u.avatar_initials
     FROM courses c
     LEFT JOIN categories cat ON cat.id = c.category_id
     JOIN users u ON u.id = c.instructor_id
     WHERE c.status = 'published'
     ORDER BY c.students_count DESC"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="Browse IGA courses — filter by category, difficulty, price, and ratings. Enroll or save to wishlist." />
  <title>Courses | IGA — Ikigugu Group Academy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
  <link rel="stylesheet" href="../assets/css/main.css" />
  <link rel="stylesheet" href="../assets/css/dark-mode.css" />
</head>
<body>
  <a class="visually-hidden-focusable" href="#main">Skip to content</a>

  <nav class="navbar navbar-expand-lg iga-navbar sticky-top">
    <div class="container">
      <a class="navbar-brand" href="../index.php">
        <img src="../assets/images/logo.svg" alt="" width="40" height="40" class="rounded" />
        <span>Ikigugu Academy</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMain">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
          <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
          <li class="nav-item"><a class="nav-link active" href="courses.php">Courses</a></li>
          <li class="nav-item"><a class="nav-link" href="pricing.php">Pricing</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
          <li class="nav-item"><button class="theme-toggle ms-lg-2" type="button" data-theme-toggle aria-label="Toggle dark mode"><i class="fas fa-moon"></i></button></li>
          <li class="nav-item ms-lg-2"><a class="btn btn-iga-outline btn-sm" href="auth/login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-iga btn-sm" href="auth/register.php">Get Started</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <header class="page-hero">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Courses</li>
        </ol>
      </nav>
      <h1 class="display-brand mb-2" data-aos="fade-up">Explore courses</h1>
      <p class="mb-4 opacity-90" data-aos="fade-up" data-aos-delay="60">480+ expert-led paths with AI study tools built in.</p>
      <form class="hero-search mx-0" data-iga-search="courses.html" role="search" data-aos="fade-up" data-aos-delay="100">
        <input type="search" id="courseSearch" placeholder="Search courses, skills, topics…" aria-label="Search courses" />
        <button class="btn btn-iga" type="submit"><i class="fas fa-search"></i></button>
      </form>
    </div>
  </header>

  <main id="main" class="section pt-4">
    <div class="container">
      <!-- Filters -->
      <div class="filter-bar" data-aos="fade-up">
        <div class="row g-3 align-items-end">
          <div class="col-md-6 col-lg-3">
            <label class="form-label" for="filterCategory">Category</label>
            <select class="form-select" id="filterCategory" data-course-filter>
              <option value="">All categories</option>
              <option value="tech">Technology</option>
              <option value="business">Business</option>
              <option value="design">Design</option>
              <option value="science">Science</option>
              <option value="languages">Languages</option>
              <option value="ai">AI Skills</option>
            </select>
          </div>
          <div class="col-md-6 col-lg-2">
            <label class="form-label" for="filterDifficulty">Difficulty</label>
            <select class="form-select" id="filterDifficulty" data-course-filter>
              <option value="">All levels</option>
              <option value="beginner">Beginner</option>
              <option value="intermediate">Intermediate</option>
              <option value="advanced">Advanced</option>
            </select>
          </div>
          <div class="col-md-6 col-lg-2">
            <label class="form-label" for="filterPrice">Price</label>
            <select class="form-select" id="filterPrice" data-course-filter>
              <option value="">Any price</option>
              <option value="free">Free</option>
              <option value="paid">Paid</option>
              <option value="under50">Under $50</option>
            </select>
          </div>
          <div class="col-md-6 col-lg-2">
            <label class="form-label" for="filterRating">Min. rating</label>
            <select class="form-select" id="filterRating" data-course-filter>
              <option value="">Any rating</option>
              <option value="4.5">4.5+ stars</option>
              <option value="4.0">4.0+ stars</option>
              <option value="3.5">3.5+ stars</option>
            </select>
          </div>
          <div class="col-lg-3 d-flex gap-2">
            <button type="button" class="btn btn-iga flex-grow-1" id="applyFilters"><i class="fas fa-filter me-1"></i> Apply</button>
            <button type="button" class="btn btn-iga-outline" id="clearFilters" aria-label="Clear filters"><i class="fas fa-times"></i></button>
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-muted mb-0"><span id="courseCount">9</span> courses found</p>
        <select class="form-select form-select-sm w-auto" id="sortCourses" aria-label="Sort courses">
          <option value="popular">Most popular</option>
          <option value="rating">Highest rated</option>
          <option value="price-low">Price: low to high</option>
          <option value="price-high">Price: high to low</option>
        </select>
      </div>

            <div class="row g-4" id="courseGrid">
        <?php foreach ($dbCourses as $i => $course):
          $price = (float) $course['price'];
          $cat = strtolower((string)($course['category_slug'] ?? 'tech'));
          $catLabel = $course['category_name'] ?? 'Course';
          $initials = $course['avatar_initials'] ?: strtoupper(substr($course['first_name'],0,1).substr($course['last_name'],0,1));
          $delay = ($i % 3) * 50;
        ?>
        <div class="col-md-6 col-lg-4 course-item" data-category="<?= e($cat) ?>" data-difficulty="<?= e($course['difficulty']) ?>" data-price="<?= e((string)$price) ?>" data-rating="<?= e((string)$course['rating']) ?>" data-title="<?= e($course['title']) ?>" data-aos="fade-up"<?= $delay ? ' data-aos-delay="'.$delay.'"' : '' ?>>
          <article class="iga-card course-card h-100">
            <div class="course-thumb<?= $i % 2 === 1 ? ' alt-1' : '' ?>"><i class="fas <?= e($course['thumbnail_icon'] ?: 'fa-book') ?>"></i></div>
            <span class="badge-iga"><?= e($catLabel) ?></span>
            <h2 class="h5 mt-2"><?= e($course['title']) ?></h2>
            <p class="text-muted small"><?= e(mb_strimwidth(strip_tags((string)$course['description']), 0, 110, '…')) ?></p>
            <div class="d-flex align-items-center gap-2 mb-2">
              <div class="avatar"><?= e($initials) ?></div>
              <div>
                <div class="fw-semibold small"><?= e(trim($course['first_name'].' '.$course['last_name'])) ?></div>
                <div class="text-muted small">Instructor</div>
              </div>
            </div>
            <div class="course-meta">
              <span class="rating-stars"><i class="fas fa-star"></i> <?= e(number_format((float)$course['rating'], 1)) ?></span>
              <span><?= e(ucfirst((string)$course['difficulty'])) ?></span>
              <span><i class="fas fa-users"></i> <?= number_format((int)$course['students_count']) ?></span>
            </div>
            <div class="d-flex justify-content-between align-items-center">
              <span class="price-tag"><?= $price <= 0 ? 'Free' : '$'.number_format($price, 0) ?></span>
              <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-wishlist aria-label="Add to wishlist"><i class="far fa-heart"></i></button>
                <button type="button" class="btn btn-sm btn-iga" data-enroll>Enroll</button>
              </div>
            </div>
          </article>
        </div>
        <?php endforeach; ?>
      </div>
<div id="noCourses" class="text-center py-5 d-none" data-aos="fade-up">
        <i class="fas fa-search fa-3x text-muted mb-3"></i>
        <h2 class="h5">No courses match your filters</h2>
        <p class="text-muted">Try adjusting your search or clearing filters.</p>
        <button type="button" class="btn btn-iga" id="clearFiltersEmpty">Clear filters</button>
      </div>
    </div>
  </main>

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
            <li class="mb-2"><a href="courses.php">Courses</a></li>
            <li class="mb-2"><a href="pricing.php">Pricing</a></li>
            <li class="mb-2"><a href="about.php">About</a></li>
            <li class="mb-2"><a href="contact.php">Contact</a></li>
          </ul>
        </div>
        <div class="col-6 col-md-3 col-lg-2">
          <h5>Portals</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="student/dashboard.php">Student</a></li>
            <li class="mb-2"><a href="instructor/dashboard.php">Instructor</a></li>
            <li class="mb-2"><a href="admin/dashboard.php">Admin</a></li>
            <li class="mb-2"><a href="auth/login.php">Login</a></li>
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
        <span>&copy; 2026 Ikigugu Group Academy. All rights reserved.</span>
        <span><a href="#">Privacy</a> · <a href="#">Terms</a></span>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../assets/js/main.js"></script>
  <script src="../assets/js/components.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const items = [...document.querySelectorAll(".course-item")];
      const countEl = document.getElementById("courseCount");
      const noEl = document.getElementById("noCourses");
      const grid = document.getElementById("courseGrid");
      const searchInput = document.getElementById("courseSearch");

      const params = new URLSearchParams(window.location.search);
      if (params.get("q")) searchInput.value = params.get("q");
      if (params.get("cat")) document.getElementById("filterCategory").value = params.get("cat");

      function applyFilters() {
        const q = searchInput.value.trim().toLowerCase();
        const cat = document.getElementById("filterCategory").value;
        const diff = document.getElementById("filterDifficulty").value;
        const price = document.getElementById("filterPrice").value;
        const rating = parseFloat(document.getElementById("filterRating").value) || 0;
        let visible = 0;

        items.forEach((el) => {
          const title = (el.dataset.title || "").toLowerCase();
          const p = parseFloat(el.dataset.price);
          const r = parseFloat(el.dataset.rating);
          let show = true;
          if (q && !title.includes(q)) show = false;
          if (cat && el.dataset.category !== cat) show = false;
          if (diff && el.dataset.difficulty !== diff) show = false;
          if (rating && r < rating) show = false;
          if (price === "free" && p > 0) show = false;
          if (price === "paid" && p === 0) show = false;
          if (price === "under50" && (p === 0 || p >= 50)) show = false;
          el.classList.toggle("d-none", !show);
          if (show) visible++;
        });

        countEl.textContent = visible;
        noEl.classList.toggle("d-none", visible > 0);
        grid.classList.toggle("d-none", visible === 0);
      }

      function clearAll() {
        searchInput.value = "";
        document.querySelectorAll("[data-course-filter]").forEach((s) => (s.value = ""));
        applyFilters();
      }

      document.getElementById("applyFilters").addEventListener("click", applyFilters);
      document.getElementById("clearFilters").addEventListener("click", clearAll);
      document.getElementById("clearFiltersEmpty").addEventListener("click", clearAll);
      document.querySelectorAll("[data-course-filter]").forEach((s) => s.addEventListener("change", applyFilters));
      searchInput.addEventListener("input", applyFilters);

      document.getElementById("sortCourses").addEventListener("change", (e) => {
        const sorted = [...items].sort((a, b) => {
          const pa = parseFloat(a.dataset.price), pb = parseFloat(b.dataset.price);
          const ra = parseFloat(a.dataset.rating), rb = parseFloat(b.dataset.rating);
          switch (e.target.value) {
            case "rating": return rb - ra;
            case "price-low": return pa - pb;
            case "price-high": return pb - pa;
            default: return 0;
          }
        });
        sorted.forEach((el) => grid.appendChild(el));
      });

      document.querySelectorAll("[data-enroll]").forEach((btn) => {
        btn.addEventListener("click", () => {
          IGA.confirm("Enroll in this course?", "Sign in or create an account to continue.").then((r) => {
            if (r.isConfirmed) window.location.href = "auth/login.html";
          });
        });
      });

      document.querySelectorAll("[data-wishlist]").forEach((btn) => {
        btn.addEventListener("click", () => {
          btn.classList.toggle("active");
          const on = btn.classList.contains("active");
          btn.innerHTML = on
            ? '<i class="fas fa-heart text-danger"></i>'
            : '<i class="far fa-heart"></i>';
          IGA.toast(on ? "Added to wishlist" : "Removed from wishlist");
        });
      });

      applyFilters();
    });
  </script>
</body>
</html>
