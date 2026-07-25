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

$coursesHeroSearch = <<<HTML
      <form class="hero-search mx-0" role="search" data-aos="fade-up" data-aos-delay="100">
        <input type="search" id="courseSearch" placeholder="Search courses, skills, topics…" aria-label="Search courses" />
        <button class="btn btn-iga" type="submit"><i class="fas fa-search"></i></button>
      </form>
HTML;

iga_public_begin('Courses | IGA — Ikigugu Group Academy', 'courses', [
    'description' => 'Browse IGA courses — filter by category, difficulty, price, and ratings. Enroll or save to wishlist.',
    'mainClass' => 'section pt-4',
    'hero' => [
        'title' => 'Explore courses',
        'subtitle' => count($dbCourses) . '+ expert-led paths with AI study tools built in.',
        'breadcrumb' => ['Home' => iga_url('index.php'), 'Courses' => null],
        'html' => $coursesHeroSearch,
    ],
]);
?>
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
<?php ob_start(); ?>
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
            if (r.isConfirmed) window.location.href = "auth/login.php";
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
<?php iga_public_end(['inlineScripts' => ob_get_clean()]); ?>
