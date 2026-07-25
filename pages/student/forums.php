<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'forums.php';
$uid = (int) $user['id'];

$threads = iga_fetch_all(
    'SELECT ft.*, c.title AS course_title, u.first_name, u.last_name, u.title AS user_title
     FROM forum_threads ft
     LEFT JOIN courses c ON c.id = ft.course_id
     JOIN users u ON u.id = ft.user_id
     ORDER BY ft.replies_count DESC, ft.created_at DESC LIMIT 20'
);

$featured = $threads[0] ?? null;
$topAnswer = null;
if ($featured) {
    $topAnswer = iga_fetch_one(
        'SELECT fp.*, u.first_name, u.last_name, u.title FROM forum_posts fp JOIN users u ON u.id = fp.user_id WHERE fp.thread_id = ? ORDER BY fp.created_at ASC LIMIT 1',
        [(int) $featured['id']]
    );
}

$trending = array_slice($threads, 0, 3);
$questionsAsked = iga_count('SELECT COUNT(*) FROM forum_threads WHERE user_id = ?', [$uid]);
$answersGiven = iga_count('SELECT COUNT(*) FROM forum_posts WHERE user_id = ?', [$uid]);

$pageTitle = 'Forums — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Forums</span>
      </nav>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-aos="fade-up">
        <div><h2 class="h4 mb-1">Course forums</h2><p class="text-muted mb-0">Ask questions, vote on answers, get AI summaries</p></div>
        <button class="btn btn-iga"><i class="fas fa-plus me-1"></i> New question</button>
      </div>
      <div class="row g-4">
        <div class="col-lg-8">
          <?php if ($featured): ?>
          <div class="iga-card iga-card-static mb-4" data-aos="fade-up">
            <div class="d-flex gap-2 mb-2"><span class="badge bg-success"><?= e($featured['course_title'] ?? 'General') ?></span><span class="small text-muted">Posted <?= e(date('M j', strtotime((string) $featured['created_at']))) ?></span></div>
            <h5 class="mb-2"><?= e($featured['title']) ?></h5>
            <p class="small text-muted mb-3"><?= e(mb_substr((string) ($featured['body'] ?? ''), 0, 200)) ?></p>
            <div class="d-flex gap-3 small"><span><i class="fas fa-comment text-success"></i> <?= (int) $featured['replies_count'] ?> answers</span><span><i class="fas fa-eye"></i> <?= (int) $featured['views_count'] ?> views</span><button class="btn btn-sm btn-outline-success" data-ai-generate="Forum summary">AI summary</button></div>
          </div>
          <?php if ($topAnswer): ?>
          <div class="iga-card iga-card-static mb-3" data-aos="fade-up">
            <h6 class="mb-3">Top answer <span class="badge bg-warning text-dark">Accepted</span></h6>
            <p class="small"><?= e((string) $topAnswer['body']) ?></p>
            <div class="d-flex gap-2 mt-2">
              <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-thumbs-up me-1"></i><?= (int) $featured['replies_count'] * 6 ?></button>
              <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-thumbs-down"></i>2</button>
            </div>
          </div>
          <?php endif; ?>
          <?php else: ?>
          <div class="iga-card iga-card-static mb-4"><?php iga_empty_state('No forum threads yet.'); ?></div>
          <?php endif; ?>
          <div class="iga-card iga-card-static" data-aos="fade-up">
            <h6 class="mb-3">Your reply</h6>
            <textarea class="form-control mb-2" rows="3" placeholder="Write an answer…"></textarea>
            <button class="btn btn-iga btn-sm">Post answer</button>
          </div>
          <?php if (count($threads) > 1): ?>
          <div class="iga-card iga-card-static mt-4" data-aos="fade-up">
            <h6 class="mb-3">All threads</h6>
            <?php foreach (array_slice($threads, 1) as $t): ?>
            <div class="d-flex justify-content-between py-2 border-bottom small">
              <span><?= e($t['title']) ?></span>
              <span class="text-muted"><?= (int) $t['replies_count'] ?> replies</span>
            </div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
        <div class="col-lg-4">
          <div class="iga-card iga-card-static mb-4" data-aos="fade-left"><h6 class="mb-3">Trending</h6>
            <?php foreach ($trending as $t): ?>
            <a href="#" class="d-block small py-2 border-bottom text-decoration-none"><?= e($t['title']) ?></a>
            <?php endforeach; ?>
            <?php if (!$trending): ?><p class="small text-muted mb-0">No trending topics</p><?php endif; ?>
          </div>
          <div class="iga-card iga-card-static" data-aos="fade-left"><h6 class="mb-3">Your activity</h6><p class="small mb-1">Questions asked: <strong><?= $questionsAsked ?></strong></p><p class="small mb-1">Answers given: <strong><?= $answersGiven ?></strong></p><p class="small mb-0">Reputation: <strong><?= $questionsAsked * 50 + $answersGiven * 30 ?></strong></p></div>
        </div>
      </div>
<?php iga_portal_end(); ?>
