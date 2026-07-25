<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$plans = iga_fetch_all("SELECT * FROM plans WHERE status = 'active' ORDER BY price ASC");
$courseCount = iga_count("SELECT COUNT(*) FROM courses WHERE status = 'published'");

iga_public_begin('Pricing | IGA — Ikigugu Group Academy', 'pricing', [
    'description' => 'IGA pricing — compare Free and Premium plans, features, and billing options.',
    'mainClass' => 'section',
    'inlineCss' => '
    .compare-table th, .compare-table td { vertical-align: middle; padding: 1rem; }
    .compare-table thead th { background: var(--iga-bg-soft); font-weight: 700; }
    .compare-table tbody tr { border-bottom: 1px solid var(--iga-border); }
    .compare-table .check { color: var(--iga-primary); }
    .compare-table .dash { color: var(--iga-text-muted); }
  ',
    'hero' => [
        'title' => 'Simple, transparent pricing',
        'subtitle' => "Start free. Upgrade when you're ready for unlimited AI tools and full course access.",
        'breadcrumb' => ['Home' => iga_url('index.php'), 'Pricing' => null],
        'center' => true,
    ],
]);
?>
    <div class="container">
      <!-- Plan cards -->
      <div class="row g-4 justify-content-center mb-5">
        <?php foreach ($plans as $i => $plan):
          $features = json_decode((string) ($plan['features_json'] ?? '[]'), true) ?: [];
          $periodLabel = match ($plan['billing_period']) {
              'yearly' => 'per year',
              'lifetime' => 'one-time',
              default => $plan['price'] <= 0 ? 'Forever' : 'per month',
          };
          $cardClass = 'iga-card pricing-card h-100';
          if ((int) $plan['is_featured'] === 1) {
              $cardClass .= ' featured';
          }
          $btnClass = (int) $plan['is_featured'] === 1 ? 'btn btn-iga w-100' : 'btn btn-iga-outline w-100';
          $btnLabel = $plan['price'] <= 0 ? 'Join free' : ((int) $plan['is_featured'] === 1 ? 'Go Premium' : 'Choose plan');
        ?>
        <div class="col-md-4" data-aos="fade-up"<?= $i > 0 ? ' data-aos-delay="' . ($i * 80) . '"' : '' ?>>
          <div class="<?= $cardClass ?>">
            <?php if ((int) $plan['is_featured'] === 1): ?>
            <span class="badge-gold position-absolute top-0 start-50 translate-middle">Most popular</span>
            <?php elseif ($plan['billing_period'] === 'yearly'): ?>
            <span class="badge-iga position-absolute top-0 end-0 m-3">Best value</span>
            <?php endif; ?>
            <h2 class="h5"><?= e($plan['name']) ?></h2>
            <div class="plan-price">$<?= number_format((float) $plan['price'], 0) ?></div>
            <p class="text-muted"><?= e($periodLabel) ?></p>
            <ul>
              <?php foreach ($features as $feat): ?>
              <li><i class="fas fa-check"></i> <?= e((string) $feat) ?></li>
              <?php endforeach; ?>
              <?php if ((int) $plan['is_featured'] === 1): ?>
              <li><i class="fas fa-check"></i> All <?= number_format($courseCount) ?>+ courses</li>
              <?php endif; ?>
            </ul>
            <a href="auth/register.php" class="<?= $btnClass ?>"><?= e($btnLabel) ?></a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Feature comparison -->
      <div class="iga-card iga-card-static p-0 overflow-hidden" data-aos="fade-up">
        <div class="p-4 border-bottom">
          <h2 class="h4 mb-1">Feature comparison</h2>
          <p class="text-muted mb-0">See what's included in each plan.</p>
        </div>
        <div class="table-responsive">
          <table class="table compare-table mb-0">
            <thead>
              <tr>
                <th scope="col">Feature</th>
                <th scope="col" class="text-center">Free</th>
                <th scope="col" class="text-center text-iga">Premium Monthly</th>
                <th scope="col" class="text-center">Premium Annual</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Course library access</td>
                <td class="text-center">5 courses</td>
                <td class="text-center"><i class="fas fa-check check"></i> All</td>
                <td class="text-center"><i class="fas fa-check check"></i> All</td>
              </tr>
              <tr>
                <td>AI Tutor messages</td>
                <td class="text-center">10 / day</td>
                <td class="text-center">Unlimited</td>
                <td class="text-center">Unlimited</td>
              </tr>
              <tr>
                <td>AI flashcards &amp; quizzes</td>
                <td class="text-center"><i class="fas fa-minus dash"></i></td>
                <td class="text-center"><i class="fas fa-check check"></i></td>
                <td class="text-center"><i class="fas fa-check check"></i></td>
              </tr>
              <tr>
                <td>Certificates</td>
                <td class="text-center"><i class="fas fa-minus dash"></i></td>
                <td class="text-center"><i class="fas fa-check check"></i></td>
                <td class="text-center"><i class="fas fa-check check"></i></td>
              </tr>
              <tr>
                <td>Career coach</td>
                <td class="text-center"><i class="fas fa-minus dash"></i></td>
                <td class="text-center"><i class="fas fa-check check"></i></td>
                <td class="text-center"><i class="fas fa-check check"></i></td>
              </tr>
              <tr>
                <td>Live classroom access</td>
                <td class="text-center">Watch only</td>
                <td class="text-center"><i class="fas fa-check check"></i> Full</td>
                <td class="text-center"><i class="fas fa-check check"></i> Full</td>
              </tr>
              <tr>
                <td>Offline downloads</td>
                <td class="text-center"><i class="fas fa-minus dash"></i></td>
                <td class="text-center"><i class="fas fa-minus dash"></i></td>
                <td class="text-center"><i class="fas fa-check check"></i></td>
              </tr>
              <tr>
                <td>Priority support</td>
                <td class="text-center">Community</td>
                <td class="text-center">Email (48h)</td>
                <td class="text-center">24h priority</td>
              </tr>
              <tr>
                <td>AI proctoring (exams)</td>
                <td class="text-center"><i class="fas fa-minus dash"></i></td>
                <td class="text-center"><i class="fas fa-check check"></i></td>
                <td class="text-center"><i class="fas fa-check check"></i></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- FAQ teaser -->
      <div class="text-center mt-5" data-aos="fade-up">
        <h2 class="h5 mb-2">Questions about billing?</h2>
        <p class="text-muted mb-3">We accept cards, mobile money, and offer team discounts for 10+ seats.</p>
        <a href="contact.php" class="btn btn-iga-outline">Contact sales</a>
      </div>
    </div>
<?php iga_public_end(); ?>
