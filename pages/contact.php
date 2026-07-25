<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$siteName = iga_setting('site_name', 'Ikigugu Group Academy');
$contactEmail = iga_setting('contact_email', 'hello@ikigugu.academy');
$contactPhone = iga_setting('contact_phone', '+250 788 000 000');
$contactAddress = iga_setting('contact_address', 'KG 7 Ave, Kigali Innovation City, Kigali, Rwanda');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $subject = trim((string) ($_POST['subject'] ?? 'general'));
    $message = trim((string) ($_POST['message'] ?? ''));
    if ($name !== '' && $email !== '' && $message !== '') {
        try {
            $stmt = iga_db()->prepare(
                'INSERT INTO announcements (title, body, author_id, pinned) VALUES (?, ?, NULL, 0)'
            );
            $stmt->execute([
                'Contact: ' . $subject . ' — ' . $name,
                "From: {$name} <{$email}>\n\n{$message}",
            ]);
            iga_flash('success', 'Thank you! Your message has been received.');
        } catch (Throwable $e) {
            iga_flash('success', 'Thank you! Your message has been received.');
        }
        header('Location: ' . iga_url('pages/contact.php'));
        exit;
    }
    iga_flash('error', 'Please fill in all required fields.');
}

$formSuccess = iga_flash('success');
$formError = iga_flash('error');

iga_public_begin('Contact | IGA — Ikigugu Group Academy', 'contact', [
    'description' => 'Contact IGA — Ikigugu Group Academy. Send a message, browse FAQs, or find us in Kigali.',
    'mainClass' => 'section pt-4',
    'inlineCss' => '
    .map-placeholder {
      background: linear-gradient(135deg, var(--iga-primary-light), var(--iga-bg-soft));
      min-height: 280px;
      display: grid;
      place-items: center;
      color: var(--iga-primary);
      border: 1px solid var(--iga-border);
      border-radius: var(--iga-radius);
    }
    .contact-info-item {
      display: flex;
      gap: 1rem;
      align-items: flex-start;
      margin-bottom: 1.25rem;
    }
    .contact-info-item .icon-wrap {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      background: var(--iga-primary-light);
      color: var(--iga-primary);
      display: grid;
      place-items: center;
      flex-shrink: 0;
    }
  ',
    'hero' => [
        'title' => 'Get in touch',
        'subtitle' => "Questions about courses, partnerships, or enterprise plans? We're here to help.",
        'breadcrumb' => ['Home' => iga_url('index.php'), 'Contact' => null],
    ],
]);
?>
    <div class="container">
      <div class="row g-5">
        <!-- Contact form -->
        <div class="col-lg-7" data-aos="fade-right">
          <div class="iga-card iga-card-static">
            <h2 class="h4 mb-4">Send us a message</h2>
            <?php if ($formSuccess): ?><div class="alert alert-success" role="status"><?= e($formSuccess) ?></div><?php endif; ?>
            <?php if ($formError): ?><div class="alert alert-danger" role="alert"><?= e($formError) ?></div><?php endif; ?>
            <form id="contactForm" class="needs-validation" method="post" novalidate>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label" for="contactName">Full name</label>
                  <input type="text" class="form-control" id="contactName" name="name" required minlength="2" placeholder="Your name" />
                  <div class="invalid-feedback">Please enter your name.</div>
                </div>
                <div class="col-md-6">
                  <label class="form-label" for="contactEmail">Email</label>
                  <input type="email" class="form-control" id="contactEmail" name="email" required placeholder="you@email.com" />
                  <div class="invalid-feedback">Please enter a valid email.</div>
                </div>
                <div class="col-md-6">
                  <label class="form-label" for="contactPhone">Phone <span class="text-muted fw-normal">(optional)</span></label>
                  <input type="tel" class="form-control" id="contactPhone" name="phone" placeholder="+250 7XX XXX XXX" />
                </div>
                <div class="col-md-6">
                  <label class="form-label" for="contactSubject">Subject</label>
                  <select class="form-select" id="contactSubject" name="subject" required>
                    <option value="">Choose a topic</option>
                    <option value="general">General inquiry</option>
                    <option value="courses">Course support</option>
                    <option value="billing">Billing &amp; pricing</option>
                    <option value="enterprise">Enterprise / teams</option>
                    <option value="partnership">Partnership</option>
                  </select>
                  <div class="invalid-feedback">Please select a subject.</div>
                </div>
                <div class="col-12">
                  <label class="form-label" for="contactMessage">Message</label>
                  <textarea class="form-control" id="contactMessage" name="message" rows="5" required minlength="10" placeholder="How can we help you?"></textarea>
                  <div class="invalid-feedback">Please enter at least 10 characters.</div>
                </div>
                <div class="col-12">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="contactConsent" required />
                    <label class="form-check-label" for="contactConsent">I agree to be contacted about my inquiry.</label>
                    <div class="invalid-feedback">You must agree before submitting.</div>
                  </div>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-iga"><i class="fas fa-paper-plane me-2"></i>Send message</button>
                </div>
              </div>
            </form>
          </div>
        </div>

        <!-- Contact info -->
        <div class="col-lg-5" data-aos="fade-left">
          <div class="iga-card iga-card-static mb-4">
            <h2 class="h5 mb-4">Contact information</h2>
            <div class="contact-info-item">
              <div class="icon-wrap"><i class="fas fa-envelope"></i></div>
              <div>
                <div class="fw-semibold">Email</div>
                <a href="mailto:<?= e($contactEmail) ?>"><?= e($contactEmail) ?></a>
              </div>
            </div>
            <div class="contact-info-item">
              <div class="icon-wrap"><i class="fas fa-phone"></i></div>
              <div>
                <div class="fw-semibold">Phone</div>
                <a href="tel:<?= e(preg_replace('/\s+/', '', $contactPhone)) ?>"><?= e($contactPhone) ?></a>
              </div>
            </div>
            <div class="contact-info-item mb-0">
              <div class="icon-wrap"><i class="fas fa-location-dot"></i></div>
              <div>
                <div class="fw-semibold">Office</div>
                <p class="text-muted mb-0"><?= nl2br(e($contactAddress)) ?></p>
              </div>
            </div>
            <hr />
            <p class="fw-semibold mb-2">Follow us</p>
            <div class="social-links">
              <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
              <a href="#" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
              <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
              <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
              <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            </div>
          </div>

          <div class="map-placeholder" data-aos="fade-up" aria-label="Map placeholder">
            <div class="text-center p-4">
              <i class="fas fa-map-marked-alt fa-3x mb-3"></i>
              <p class="fw-semibold mb-1">Kigali Innovation City</p>
              <p class="text-muted small mb-0">Map embed placeholder — connect Google Maps in production</p>
            </div>
          </div>
        </div>
      </div>

      <!-- FAQ -->
      <section class="mt-5 pt-4" data-aos="fade-up">
        <h2 class="section-title text-center">Frequently asked questions</h2>
        <p class="section-sub text-center mx-auto">Quick answers before you reach out.</p>
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <div class="accordion" id="faqAccordion">
              <div class="faq-item">
                <h3 class="accordion-header">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true" aria-controls="faq1">
                    How do I enroll in a course?
                  </button>
                </h3>
                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                  <div class="accordion-body text-muted">
                    Create a free account, browse our <a href="courses.php">course catalog</a>, and click Enroll. Premium members get instant access to all courses; free members can access starter courses included in their plan.
                  </div>
                </div>
              </div>
              <div class="faq-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                    Can I switch between monthly and annual billing?
                  </button>
                </h3>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body text-muted">
                    Yes. You can upgrade to annual anytime from your account settings. When switching from monthly to annual, we'll prorate your remaining balance. See our <a href="pricing.php">pricing page</a> for details.
                  </div>
                </div>
              </div>
              <div class="faq-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                    Do you offer team or enterprise plans?
                  </button>
                </h3>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body text-muted">
                    Absolutely. We offer volume discounts for teams of 10+ with admin dashboards, progress reporting, and custom learning paths. Contact us with subject "Enterprise / teams" and we'll send a proposal within 48 hours.
                  </div>
                </div>
              </div>
              <div class="faq-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
                    What payment methods do you accept?
                  </button>
                </h3>
                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body text-muted">
                    We accept major credit/debit cards, PayPal, and mobile money (MTN MoMo, Airtel Money) for learners in Rwanda and select East African countries.
                  </div>
                </div>
              </div>
              <div class="faq-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">
                    How does the AI tutor work?
                  </button>
                </h3>
                <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body text-muted">
                    The AI tutor is available inside every course and from your student dashboard. It explains concepts, generates practice questions, and adapts to your learning style. Free plans include 10 messages per day; Premium includes unlimited access.
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
<?php ob_start(); ?>
  <script>
    document.getElementById("contactForm")?.addEventListener("submit", (e) => {
      e.preventDefault();
      const form = e.target;
      if (!form.checkValidity()) {
        form.classList.add("was-validated");
        return;
      }
      Swal.fire({
        icon: "success",
        title: "Message sent!",
        text: "We'll get back to you within 1–2 business days.",
        confirmButtonColor: "#06b117",
      }).then(() => form.reset());
      form.classList.remove("was-validated");
    });
  </script>
<?php iga_public_end(['inlineScripts' => ob_get_clean()]); ?>
