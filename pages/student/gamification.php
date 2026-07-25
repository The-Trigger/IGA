<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'gamification.php';
$uid = (int) $user['id'];

$badges = iga_fetch_all(
    'SELECT b.*, ub.earned_at FROM user_badges ub
     JOIN badges b ON b.id = ub.badge_id
     WHERE ub.user_id = ? ORDER BY ub.earned_at DESC',
    [$uid]
);

$leaderboard = iga_fetch_all(
    "SELECT id, first_name, last_name, xp, level FROM users WHERE role = 'student' AND status = 'active' ORDER BY xp DESC LIMIT 10"
);
$userRank = iga_fetch_one(
    "SELECT COUNT(*) + 1 AS r FROM users WHERE role = 'student' AND status = 'active' AND xp > (SELECT xp FROM users WHERE id = ?)",
    [$uid]
);

$xp = (int) $user['xp'];
$level = (int) $user['level'];
$nextLevelXp = ($level + 1) * 250;
$levelProgress = min(100, (int) round(($xp % 250) / 250 * 100));
$xpToNext = max(0, $nextLevelXp - $xp);

$certCount = iga_count('SELECT COUNT(*) FROM certificates WHERE user_id = ?', [$uid]);
$forumPosts = iga_count('SELECT COUNT(*) FROM forum_posts WHERE user_id = ?', [$uid]);
$studyHours = (int) iga_fetch_one('SELECT COALESCE(SUM(minutes),0) AS m FROM study_sessions WHERE user_id = ?', [$uid])['m'];

$pageTitle = 'Gamification — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Gamification</span>
      </nav>

      <div class="welcome-card mb-4" data-aos="fade-up">
        <div class="row align-items-center position-relative" style="z-index:1;">
          <div class="col-lg-8">
            <span class="ai-badge mb-2"><i class="fas fa-crown"></i> Level <?= $level ?> Scholar</span>
            <h2 class="mb-2">Your learning journey</h2>
            <div class="d-flex flex-wrap gap-2">
              <span class="xp-chip"><i class="fas fa-star text-warning"></i> <?= number_format($xp) ?> XP</span>
              <span class="xp-chip"><i class="fas fa-coins text-warning"></i> <?= number_format((int) $user['coins']) ?> coins</span>
              <span class="xp-chip"><i class="fas fa-fire streak-fire"></i> <?= (int) $user['streak_days'] ?>-day streak</span>
            </div>
            <div class="progress mt-3" style="height:10px;max-width:400px;">
              <div class="progress-bar bg-warning" style="width:<?= $levelProgress ?>%"></div>
            </div>
            <p class="small mt-2 mb-0 opacity-90"><?= number_format($xpToNext) ?> XP to Level <?= $level + 1 ?></p>
          </div>
          <div class="col-lg-4 mt-3 mt-lg-0">
            <div class="d-flex gap-2 justify-content-lg-end flex-wrap">
              <?php foreach ($badges as $b): ?>
              <div class="badge-earned" title="<?= e($b['name']) ?>"><i class="fas <?= e($b['icon'] ?: 'fa-medal') ?>"></i></div>
              <?php endforeach; ?>
              <?php if (!$badges): ?><span class="small opacity-75">Earn badges by learning!</span><?php endif; ?>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-md-4" data-aos="fade-up">
          <div class="iga-card iga-card-static h-100">
            <h6 class="mb-3"><i class="fas fa-calendar-day text-success me-2"></i>Daily goals</h6>
            <ul class="list-unstyled small mb-0">
              <li class="d-flex justify-content-between py-2 border-bottom"><span><i class="fas fa-check-circle text-success me-2"></i>Watch 30 min of lessons</span><span class="text-muted"><?= min(30, (int) iga_fetch_one('SELECT COALESCE(SUM(minutes),0) AS m FROM study_sessions WHERE user_id = ? AND session_date = CURDATE()', [$uid])['m']) ?>/30</span></li>
              <li class="d-flex justify-content-between py-2 border-bottom"><span><i class="fas fa-check-circle text-success me-2"></i>Complete 1 quiz</span><span class="text-muted"><?= min(1, iga_count('SELECT COUNT(*) FROM quiz_attempts WHERE user_id = ? AND DATE(finished_at) = CURDATE()', [$uid])) ?>/1</span></li>
              <li class="d-flex justify-content-between py-2"><span><i class="far fa-circle text-muted me-2"></i>AI tutor session</span><span class="text-muted"><?= min(1, iga_count("SELECT COUNT(*) FROM ai_usage_logs WHERE user_id = ? AND tool_name = 'ai-tutor' AND DATE(created_at) = CURDATE()", [$uid])) ?>/1</span></li>
            </ul>
            <span class="badge bg-success mt-3">+50 XP when complete</span>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="50">
          <div class="iga-card iga-card-static h-100">
            <h6 class="mb-3"><i class="fas fa-calendar-week text-warning me-2"></i>Weekly missions</h6>
            <ul class="list-unstyled small mb-0">
              <?php $weekLessons = iga_count('SELECT COUNT(*) FROM lesson_progress lp WHERE lp.user_id = ? AND lp.completed = 1 AND lp.updated_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)', [$uid]); ?>
              <li class="py-2 border-bottom"><span class="badge bg-warning text-dark me-2"><?= min(5, $weekLessons) ?>/5</span>Finish 5 lessons</li>
              <li class="py-2 border-bottom"><span class="badge bg-success me-2"><?= iga_count('SELECT COUNT(*) FROM assignment_submissions WHERE user_id = ? AND submitted_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)', [$uid]) >= 1 ? 'Done' : '0/1' ?></span>Submit 1 assignment</li>
              <li class="py-2"><span class="badge bg-secondary me-2">0/1</span>Join a live class</li>
            </ul>
            <span class="badge bg-warning text-dark mt-3">Reward: 120 coins</span>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
          <div class="iga-card iga-card-static h-100">
            <h6 class="mb-3"><i class="fas fa-calendar text-success me-2"></i>Monthly challenges</h6>
            <ul class="list-unstyled small mb-0">
              <li class="py-2 border-bottom"><span class="badge bg-success me-2"><?= min(20, (int) round($studyHours / 60)) ?>/20</span>Study hours goal</li>
              <li class="py-2 border-bottom"><span class="badge bg-warning text-dark me-2"><?= $certCount ?>/3</span>Earn certificates</li>
              <li class="py-2"><span class="badge bg-secondary me-2"><?= $forumPosts ?>/10</span>Forum contributions</li>
            </ul>
            <span class="badge bg-success mt-3">Grand prize: Gold badge</span>
          </div>
        </div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-6" data-aos="fade-up">
          <div class="iga-card iga-card-static">
            <h5 class="mb-3"><i class="fas fa-ranking-star text-warning me-2"></i>Leaderboard</h5>
            <div class="table-responsive">
              <table class="table table-iga table-sm mb-0">
                <thead><tr><th>Rank</th><th>Student</th><th>XP</th><th>Level</th></tr></thead>
                <tbody>
                  <?php foreach ($leaderboard as $i => $lb):
                      $isMe = (int) $lb['id'] === $uid;
                      $rank = $i + 1;
                  ?>
                  <tr<?= $isMe ? ' class="table-success"' : '' ?>>
                    <td><?= $rank === 1 ? '<i class="fas fa-crown text-warning"></i> 1' : $rank ?></td>
                    <td><?= $isMe ? '<strong>' . e($lb['first_name'] . ' ' . mb_substr($lb['last_name'], 0, 1) . '. (you)') . '</strong>' : e($lb['first_name'] . ' ' . mb_substr($lb['last_name'], 0, 1) . '.') ?></td>
                    <td><?= number_format((int) $lb['xp']) ?></td>
                    <td><?= (int) $lb['level'] ?></td>
                  </tr>
                  <?php endforeach; ?>
                  <?php if (!$leaderboard): ?><tr><td colspan="4" class="text-muted">No leaderboard data</td></tr><?php endif; ?>
                </tbody>
              </table>
            </div>
            <?php if ($userRank): ?><p class="small text-muted mt-2 mb-0">Your rank: #<?= (int) $userRank['r'] ?></p><?php endif; ?>
          </div>
        </div>
        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="50">
          <div class="iga-card iga-card-static">
            <h5 class="mb-3"><i class="fas fa-gift text-success me-2"></i>Rewards shop</h5>
            <div class="row g-2">
              <div class="col-6"><div class="tool-tile py-3"><i class="fas fa-palette"></i><h6 class="small">Custom avatar</h6><p class="small text-muted mb-0">200 coins</p></div></div>
              <div class="col-6"><div class="tool-tile py-3"><i class="fas fa-bolt"></i><h6 class="small">XP boost 2×</h6><p class="small text-muted mb-0">150 coins</p></div></div>
              <div class="col-6"><div class="tool-tile py-3"><i class="fas fa-robot"></i><h6 class="small">+50 AI credits</h6><p class="small text-muted mb-0">100 coins</p></div></div>
              <div class="col-6"><div class="tool-tile py-3"><i class="fas fa-certificate"></i><h6 class="small">Early certificate</h6><p class="small text-muted mb-0">500 coins</p></div></div>
            </div>
          </div>
        </div>
      </div>

      <div class="iga-card iga-card-static" data-aos="fade-up">
        <h5 class="mb-4"><i class="fas fa-timeline text-success me-2"></i>Achievement timeline</h5>
        <div class="roadmap">
          <?php foreach ($badges as $b): ?>
          <div class="roadmap-step done">
            <h6 class="mb-1"><i class="fas <?= e($b['icon'] ?: 'fa-medal') ?> text-warning me-2"></i><?= e($b['name']) ?></h6>
            <p class="small text-muted mb-0"><?= e($b['description'] ?? '') ?> · <?= e(date('M j, Y', strtotime((string) $b['earned_at']))) ?></p>
          </div>
          <?php endforeach; ?>
          <?php if (!$badges): ?><p class="text-muted mb-0">Complete courses and quizzes to earn your first badge.</p><?php endif; ?>
        </div>
      </div>
<?php iga_portal_end(); ?>
