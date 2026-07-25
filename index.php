<?php
require_once __DIR__ . '/includes/bootstrap.php';

$featuredCourses = iga_published_courses(3);
$learnerCount = iga_count("SELECT COUNT(*) FROM users WHERE status = 'active'");
$courseCount = iga_count("SELECT COUNT(*) FROM courses WHERE status = 'published'");
$reviewAvg = iga_fetch_one("SELECT ROUND(AVG(rating), 0) AS avg_rating FROM course_reviews");
$satisfactionPct = $reviewAvg ? (int) $reviewAvg['avg_rating'] * 20 : 98;
$plans = iga_fetch_all("SELECT * FROM plans WHERE status = 'active' ORDER BY price ASC LIMIT 3");

iga_public_begin(
    'IGA — Ikigugu Group Academy | AI Learning Platform',
    'home',
    ['description' => 'IGA — Ikigugu Group Academy. AI-powered learning for students, instructors, and organizations.']
);
?>
    <!-- Hero -->
    <section class="iga-hero">
      <div class="container position-relative">
        <div class="row align-items-center g-5">
          <div class="col-lg-6 animate__animated animate__fadeInLeft">
            <span class="ai-badge mb-3"><i class="fas fa-robot"></i> AI-First Learning</span>
            <h1 class="hero-brand">IGA</h1>
            <p class="hero-tagline mb-0">Ikigugu Group Academy — learn smarter with an AI tutor, personalized paths, and world-class courses.</p>
            <div class="gold-line"></div>
            <p class="mb-0 opacity-75">Students · Instructors · Organizations</p>
            <form class="hero-search" data-iga-search="pages/courses.html" role="search">
              <input type="search" placeholder="Search courses, skills, topics…" aria-label="Search courses" />
              <button class="btn btn-iga" type="submit"><i class="fas fa-search"></i></button>
            </form>
            <div class="d-flex flex-wrap gap-2 mt-4">
              <a href="pages/auth/register.php" class="btn btn-iga-gold">Start free</a>
              <a href="pages/courses.php" class="btn btn-outline-light">Browse courses</a>
            </div>
          </div>
          <div class="col-lg-6 animate__animated animate__fadeInRight">
            <div class="hero-preview" data-aos="zoom-in">
              <div class="d-flex align-items-center gap-2 mb-3">
                <span class="ai-badge"><i class="fas fa-wand-magic-sparkles"></i> AI Tutor</span>
                <span class="small opacity-75">Live demo preview</span>
              </div>
              <div class="chat-bubble">How do I optimize a SQL join for large datasets?</div>
              <div class="chat-bubble ai">
                Start with indexes on join keys, filter early with WHERE, and prefer EXISTS when checking presence. Want a worked example with EXPLAIN?
              </div>
              <div class="d-flex gap-2 mt-3">
                <a href="pages/student/ai-tutor.php" class="btn btn-sm btn-iga-gold">Try AI Tutor</a>
                <a href="pages/student/dashboard.php" class="btn btn-sm btn-outline-light">Student demo</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Stats -->
    <section class="section py-5">
      <div class="container">
        <div class="row g-3 text-center">
          <div class="col-6 col-md-3" data-aos="fade-up">
            <div class="stat-card">
              <p class="stat-value text-iga"><?= number_format($learnerCount) ?>+</p>
              <p class="stat-label">Active learners</p>
            </div>
          </div>
          <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="50">
            <div class="stat-card">
              <p class="stat-value text-iga"><?= number_format($courseCount) ?>+</p>
              <p class="stat-label">Expert courses</p>
            </div>
          </div>
          <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
            <div class="stat-card">
              <p class="stat-value text-iga"><?= $satisfactionPct ?>%</p>
              <p class="stat-label">Satisfaction</p>
            </div>
          </div>
          <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="150">
            <div class="stat-card">
              <p class="stat-value text-gold">AI</p>
              <p class="stat-label">24/7 tutoring</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Featured courses -->
    <section class="section section-soft">
      <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
          <div>
            <h2 class="section-title" data-aos="fade-up">Featured courses</h2>
            <p class="section-sub mb-0" data-aos="fade-up">Hand-picked paths with AI study tools built in.</p>
          </div>
          <a href="pages/courses.php" class="btn btn-iga-outline" data-aos="fade-up">View all</a>
        </div>
        <div class="row g-4">
          <?php foreach ($featuredCourses as $i => $course):
            $price = (float) $course['price'];
            $thumbAlt = $i % 3 === 1 ? ' alt-1' : ($i % 3 === 2 ? ' alt-3' : '');
            $instructor = trim(($course['first_name'] ?? '') . ' ' . mb_substr((string) ($course['last_name'] ?? ''), 0, 1) . '.');
            $delay = $i * 80;
          ?>
          <div class="col-md-6 col-lg-4" data-aos="fade-up"<?= $delay ? ' data-aos-delay="' . $delay . '"' : '' ?>>
            <article class="iga-card course-card h-100">
              <div class="course-thumb<?= $thumbAlt ?>"><i class="fas <?= e($course['thumbnail_icon'] ?: 'fa-book') ?>"></i></div>
              <span class="badge-iga"><?= e($course['category_name'] ?? 'Course') ?></span>
              <?php if ($price <= 0): ?><span class="badge-gold">Free</span><?php endif; ?>
              <h3 class="h5 mt-2"><?= e($course['title']) ?></h3>
              <div class="course-meta">
                <span><i class="fas fa-user"></i> <?= e($instructor) ?></span>
                <span class="rating-stars"><i class="fas fa-star"></i> <?= e(number_format((float) $course['rating'], 1)) ?></span>
                <span><?= e(ucfirst((string) $course['difficulty'])) ?></span>
              </div>
              <div class="d-flex justify-content-between align-items-center">
                <span class="price-tag<?= $price <= 0 ? ' free' : '' ?>"><?= $price <= 0 ? 'Free' : '$' . number_format($price, 0) ?></span>
                <a href="pages/courses.php" class="btn btn-sm btn-iga">Enroll</a>
              </div>
            </article>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Categories -->
    <section class="section">
      <div class="container">
        <h2 class="section-title text-center" data-aos="fade-up">Categories</h2>
        <p class="section-sub text-center mx-auto" data-aos="fade-up">Explore skills that move careers forward.</p>
        <div class="row g-3">
          <div class="col-6 col-md-4 col-lg-2" data-aos="fade-up"><a class="category-tile d-block" href="pages/courses.html?cat=tech"><i class="fas fa-laptop-code"></i><div class="fw-semibold">Technology</div></a></div>
          <div class="col-6 col-md-4 col-lg-2" data-aos="fade-up" data-aos-delay="40"><a class="category-tile d-block" href="pages/courses.html?cat=business"><i class="fas fa-briefcase"></i><div class="fw-semibold">Business</div></a></div>
          <div class="col-6 col-md-4 col-lg-2" data-aos="fade-up" data-aos-delay="80"><a class="category-tile d-block" href="pages/courses.html?cat=design"><i class="fas fa-palette"></i><div class="fw-semibold">Design</div></a></div>
          <div class="col-6 col-md-4 col-lg-2" data-aos="fade-up" data-aos-delay="120"><a class="category-tile d-block" href="pages/courses.html?cat=science"><i class="fas fa-flask"></i><div class="fw-semibold">Science</div></a></div>
          <div class="col-6 col-md-4 col-lg-2" data-aos="fade-up" data-aos-delay="160"><a class="category-tile d-block" href="pages/courses.html?cat=languages"><i class="fas fa-language"></i><div class="fw-semibold">Languages</div></a></div>
          <div class="col-6 col-md-4 col-lg-2" data-aos="fade-up" data-aos-delay="200"><a class="category-tile d-block" href="pages/courses.html?cat=ai"><i class="fas fa-robot"></i><div class="fw-semibold">AI Skills</div></a></div>
        </div>
      </div>
    </section>

    <!-- AI features -->
    <section class="section section-soft">
      <div class="container">
        <h2 class="section-title text-center" data-aos="fade-up">AI learning features</h2>
        <p class="section-sub text-center mx-auto" data-aos="fade-up">From tutoring to proctoring — intelligence across the journey.</p>
        <div class="row g-4">
          <div class="col-md-6 col-lg-3" data-aos="fade-up">
            <div class="iga-card h-100">
              <div class="feature-icon"><i class="fas fa-comments"></i></div>
              <h3 class="h5">AI Tutor</h3>
              <p class="text-muted mb-0">Chat, voice, and personalized explanations for every lesson.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="60">
            <div class="iga-card h-100">
              <div class="feature-icon"><i class="fas fa-layer-group"></i></div>
              <h3 class="h5">Flashcards &amp; Quizzes</h3>
              <p class="text-muted mb-0">Auto-generate practice from your notes and past exams.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="120">
            <div class="iga-card h-100">
              <div class="feature-icon"><i class="fas fa-user-shield"></i></div>
              <h3 class="h5">AI Proctoring</h3>
              <p class="text-muted mb-0">Integrity monitoring with clear instructor review tools.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="180">
            <div class="iga-card h-100">
              <div class="feature-icon"><i class="fas fa-road"></i></div>
              <h3 class="h5">Learning Paths</h3>
              <p class="text-muted mb-0">Adaptive plans based on goals, pace, and performance.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Testimonials -->
    <section class="section">
      <div class="container">
        <h2 class="section-title text-center" data-aos="fade-up">What learners say</h2>
        <p class="section-sub text-center mx-auto" data-aos="fade-up">Real stories from the IGA community.</p>
        <div class="row g-4">
          <div class="col-md-4" data-aos="fade-up">
            <blockquote class="iga-card testimonial-card h-100">
              <div class="rating-stars mb-2"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
              <p>“The AI tutor helped me pass my exams while working full-time. The study planner is unreal.”</p>
              <footer class="fw-bold">— Clarisse M., Student</footer>
            </blockquote>
          </div>
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="80">
            <blockquote class="iga-card testimonial-card h-100">
              <div class="rating-stars mb-2"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
              <p>“Lesson plans and quiz generation save me hours every week. My students stay engaged.”</p>
              <footer class="fw-bold">— Eric T., Instructor</footer>
            </blockquote>
          </div>
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="160">
            <blockquote class="iga-card testimonial-card h-100">
              <div class="rating-stars mb-2"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div>
              <p>“We rolled IGA out for corporate upskilling — analytics and certificates made reporting easy.”</p>
              <footer class="fw-bold">— HR Lead, Kigali Tech</footer>
            </blockquote>
          </div>
        </div>
      </div>
    </section>

    <!-- Pricing teaser -->
    <section class="section section-soft">
      <div class="container">
        <h2 class="section-title text-center" data-aos="fade-up">Simple pricing</h2>
        <p class="section-sub text-center mx-auto" data-aos="fade-up">Start free. Upgrade when you're ready for unlimited AI.</p>
        <div class="row g-4 justify-content-center">
          <?php foreach ($plans as $i => $plan):
            $features = json_decode((string) ($plan['features_json'] ?? '[]'), true) ?: [];
            $periodLabel = match ($plan['billing_period']) {
                'yearly' => 'per year · save vs monthly',
                'lifetime' => 'one-time',
                default => $plan['price'] <= 0 ? 'Forever' : 'per month',
            };
            $cardClass = 'iga-card pricing-card h-100';
            if ((int) $plan['is_featured'] === 1) {
                $cardClass .= ' featured';
            }
          ?>
          <div class="col-md-4" data-aos="fade-up"<?= $i > 0 ? ' data-aos-delay="' . ($i * 80) . '"' : '' ?>>
            <div class="<?= $cardClass ?>">
              <?php if ((int) $plan['is_featured'] === 1): ?>
              <span class="badge-gold position-absolute top-0 start-50 translate-middle">Popular</span>
              <?php endif; ?>
              <h3 class="h5"><?= e($plan['name']) ?></h3>
              <div class="plan-price">$<?= number_format((float) $plan['price'], 0) ?></div>
              <p class="text-muted"><?= e($periodLabel) ?></p>
              <ul>
                <?php foreach (array_slice($features, 0, 4) as $feat): ?>
                <li><i class="fas fa-check"></i> <?= e((string) $feat) ?></li>
                <?php endforeach; ?>
              </ul>
              <a href="pages/pricing.php" class="btn <?= (int) $plan['is_featured'] === 1 ? 'btn-iga' : 'btn-iga-outline' ?> w-100"><?= $plan['price'] <= 0 ? 'Join free' : 'View plan' ?></a>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="section">
      <div class="container">
        <div class="welcome-card text-center py-5 px-4" data-aos="zoom-in">
          <h2 class="display-brand mb-2" style="font-size:clamp(2rem,4vw,3rem)">Ready to learn with AI?</h2>
          <p class="mb-4 opacity-90 mx-auto" style="max-width:480px">Create your free IGA account and meet your personal AI tutor in minutes.</p>
          <a href="pages/auth/register.php" class="btn btn-iga-gold me-2">Create account</a>
          <a href="pages/contact.php" class="btn btn-outline-light">Talk to us</a>
        </div>
      </div>
    </section>

    <!-- Newsletter -->
    <section class="section section-soft py-5">
      <div class="container">
        <div class="row align-items-center g-4">
          <div class="col-lg-6" data-aos="fade-right">
            <h2 class="h3 fw-bold mb-2">Stay in the loop</h2>
            <p class="text-muted mb-0">Course drops, AI feature updates, and learning tips — no spam.</p>
          </div>
          <div class="col-lg-6" data-aos="fade-left">
            <form class="newsletter-form" data-newsletter>
              <input type="email" required placeholder="you@email.com" aria-label="Email for newsletter" />
              <button class="btn btn-iga" type="submit">Subscribe</button>
            </form>
          </div>
        </div>
      </div>
    </section>
<?php iga_public_end(); ?>
