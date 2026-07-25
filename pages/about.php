<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$siteName = iga_setting('site_name', 'Ikigugu Group Academy');
$learnerCount = iga_count("SELECT COUNT(*) FROM users WHERE status = 'active'");
$courseCount = iga_count("SELECT COUNT(*) FROM courses WHERE status = 'published'");
$instructorCount = iga_count("SELECT COUNT(*) FROM users WHERE role = 'instructor' AND status = 'active'");

iga_public_begin('About Us | IGA — Ikigugu Group Academy', 'about', [
    'description' => 'Learn about IGA — Ikigugu Group Academy. Our mission, vision, team, and why learners choose us.',
    'hero' => [
        'title' => 'About IGA',
        'subtitle' => $siteName . ' empowers learners across Africa and beyond with AI-first education built for real careers.',
        'breadcrumb' => ['Home' => iga_url('index.php'), 'About' => null],
    ],
]);
?>
    <!-- Company overview -->
    <section class="section">
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-6" data-aos="fade-right">
            <span class="ai-badge mb-3"><i class="fas fa-seedling"></i> Our story</span>
            <h2 class="section-title">Growing talent with purpose</h2>
            <p class="text-muted">Founded in Kigali, IGA was born from a simple belief: world-class learning should be accessible, personal, and powered by intelligence — not gatekept by geography or outdated classrooms.</p>
            <p class="text-muted mb-0">Today we serve students, instructors, and organizations with a unified platform — from AI tutoring and adaptive paths to live classrooms, certificates, and career coaching. Every feature is designed to help people build skills that matter in the real world.</p>
          </div>
          <div class="col-lg-6" data-aos="fade-left">
            <div class="row g-3">
              <div class="col-6">
                <div class="stat-card text-center">
                  <p class="stat-value text-iga mb-0">2019</p>
                  <p class="stat-label">Founded</p>
                </div>
              </div>
              <div class="col-6">
                <div class="stat-card text-center">
                  <p class="stat-value text-iga mb-0"><?= number_format($learnerCount) ?>+</p>
                  <p class="stat-label">Learners</p>
                </div>
              </div>
              <div class="col-6">
                <div class="stat-card text-center">
                  <p class="stat-value text-iga mb-0"><?= number_format($courseCount) ?>+</p>
                  <p class="stat-label">Courses</p>
                </div>
              </div>
              <div class="col-6">
                <div class="stat-card text-center">
                  <p class="stat-value text-gold mb-0"><?= number_format($instructorCount) ?></p>
                  <p class="stat-label">Instructors</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Mission & Vision -->
    <section class="section section-soft">
      <div class="container">
        <div class="row g-4">
          <div class="col-md-6" data-aos="fade-up">
            <div class="iga-card h-100 iga-card-static">
              <div class="feature-icon"><i class="fas fa-bullseye"></i></div>
              <h2 class="h4">Our mission</h2>
              <p class="text-muted mb-0">To democratize high-quality education through AI-powered tools that adapt to every learner — making mastery achievable for anyone with curiosity and commitment.</p>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-up" data-aos-delay="80">
            <div class="iga-card h-100 iga-card-static">
              <div class="feature-icon gold" style="background:var(--iga-secondary-light);color:var(--iga-secondary-dark)"><i class="fas fa-eye"></i></div>
              <h2 class="h4">Our vision</h2>
              <p class="text-muted mb-0">A world where every student has a personal AI mentor, every instructor has superpowers to teach at scale, and every organization can upskill teams with measurable impact.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Why choose IGA -->
    <section class="section">
      <div class="container">
        <h2 class="section-title text-center" data-aos="fade-up">Why choose IGA?</h2>
        <p class="section-sub text-center mx-auto" data-aos="fade-up">More than courses — a complete learning ecosystem.</p>
        <div class="row g-4">
          <div class="col-md-6 col-lg-3" data-aos="fade-up">
            <div class="iga-card h-100 text-center">
              <div class="feature-icon mx-auto"><i class="fas fa-robot"></i></div>
              <h3 class="h6">AI-first platform</h3>
              <p class="text-muted small mb-0">Tutor, flashcards, quiz generation, and proctoring built into every path.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="60">
            <div class="iga-card h-100 text-center">
              <div class="feature-icon mx-auto"><i class="fas fa-chalkboard-user"></i></div>
              <h3 class="h6">Expert instructors</h3>
              <p class="text-muted small mb-0">Industry practitioners and academics who teach what they practice daily.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="120">
            <div class="iga-card h-100 text-center">
              <div class="feature-icon mx-auto"><i class="fas fa-certificate"></i></div>
              <h3 class="h6">Recognized credentials</h3>
              <p class="text-muted small mb-0">Verifiable certificates and career tools employers actually value.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="180">
            <div class="iga-card h-100 text-center">
              <div class="feature-icon mx-auto"><i class="fas fa-globe-africa"></i></div>
              <h3 class="h6">Built for Africa</h3>
              <p class="text-muted small mb-0">Mobile-friendly, affordable pricing, and content relevant to local markets.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Team -->
    <section class="section section-soft">
      <div class="container">
        <h2 class="section-title text-center" data-aos="fade-up">Meet the team</h2>
        <p class="section-sub text-center mx-auto" data-aos="fade-up">Educators, engineers, and builders united by ikigugu — purpose in growth.</p>
        <div class="row g-4">
          <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up">
            <div class="iga-card text-center h-100 iga-card-static">
              <div class="avatar avatar-lg mx-auto mb-3">PM</div>
              <h3 class="h6 mb-1">Patrick Mugisha</h3>
              <p class="text-iga small fw-semibold mb-2">CEO &amp; Co-founder</p>
              <p class="text-muted small mb-0">EdTech strategist with 15 years building learning platforms across East Africa.</p>
            </div>
          </div>
          <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="50">
            <div class="iga-card text-center h-100 iga-card-static">
              <div class="avatar avatar-lg mx-auto mb-3">AK</div>
              <h3 class="h6 mb-1">Amina Kabano</h3>
              <p class="text-iga small fw-semibold mb-2">Head of Curriculum</p>
              <p class="text-muted small mb-0">Former university lecturer specializing in STEM and workforce readiness.</p>
            </div>
          </div>
          <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="100">
            <div class="iga-card text-center h-100 iga-card-static">
              <div class="avatar avatar-lg mx-auto mb-3">ET</div>
              <h3 class="h6 mb-1">Eric Tuyishime</h3>
              <p class="text-iga small fw-semibold mb-2">CTO</p>
              <p class="text-muted small mb-0">AI engineer leading IGA's tutor, analytics, and platform infrastructure.</p>
            </div>
          </div>
          <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="150">
            <div class="iga-card text-center h-100 iga-card-static">
              <div class="avatar avatar-lg mx-auto mb-3">CM</div>
              <h3 class="h6 mb-1">Clarisse M.</h3>
              <p class="text-iga small fw-semibold mb-2">Community Lead</p>
              <p class="text-muted small mb-0">Connects learners, mentors study groups, and champions student success.</p>
            </div>
          </div>
          <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="200">
            <div class="iga-card text-center h-100 iga-card-static">
              <div class="avatar avatar-lg mx-auto mb-3">DN</div>
              <h3 class="h6 mb-1">Dr. Niyonsenga</h3>
              <p class="text-iga small fw-semibold mb-2">Lead AI Instructor</p>
              <p class="text-muted small mb-0">Research scientist teaching practical machine learning and data science.</p>
            </div>
          </div>
          <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="250">
            <div class="iga-card text-center h-100 iga-card-static">
              <div class="avatar avatar-lg mx-auto mb-3">JP</div>
              <h3 class="h6 mb-1">Jean Pierre</h3>
              <p class="text-iga small fw-semibold mb-2">Partnerships</p>
              <p class="text-muted small mb-0">Builds corporate and institutional programs for team upskilling.</p>
            </div>
          </div>
          <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="300">
            <div class="iga-card text-center h-100 iga-card-static">
              <div class="avatar avatar-lg mx-auto mb-3">SK</div>
              <h3 class="h6 mb-1">Sarah Keza</h3>
              <p class="text-iga small fw-semibold mb-2">Design Director</p>
              <p class="text-muted small mb-0">Crafts accessible, beautiful experiences across web and mobile.</p>
            </div>
          </div>
          <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="350">
            <div class="iga-card text-center h-100 iga-card-static">
              <div class="avatar avatar-lg mx-auto mb-3">RM</div>
              <h3 class="h6 mb-1">Robert M.</h3>
              <p class="text-iga small fw-semibold mb-2">Student Success</p>
              <p class="text-muted small mb-0">Supports learners from enrollment through certification and job placement.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="section">
      <div class="container">
        <div class="welcome-card text-center py-5 px-4" data-aos="zoom-in">
          <h2 class="display-brand mb-2" style="font-size:clamp(1.75rem,3vw,2.5rem)">Join the IGA community</h2>
          <p class="mb-4 opacity-90 mx-auto" style="max-width:480px">Start learning today or partner with us to train your team.</p>
          <a href="auth/register.php" class="btn btn-iga-gold me-2">Create free account</a>
          <a href="contact.php" class="btn btn-outline-light">Contact us</a>
        </div>
      </div>
    </section>
<?php iga_public_end(); ?>
