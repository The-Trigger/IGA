<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('student');
$igaCurrent = 'messaging.php';
$uid = (int) $user['id'];

$conversations = iga_fetch_all(
    'SELECT c.*,
            (SELECT body FROM messages m WHERE m.conversation_id = c.id ORDER BY m.created_at DESC LIMIT 1) AS last_message,
            (SELECT created_at FROM messages m WHERE m.conversation_id = c.id ORDER BY m.created_at DESC LIMIT 1) AS last_at,
            (SELECT u.first_name FROM messages m JOIN users u ON u.id = m.sender_id WHERE m.conversation_id = c.id AND m.sender_id != ? ORDER BY m.created_at DESC LIMIT 1) AS other_first,
            (SELECT u.last_name FROM messages m JOIN users u ON u.id = m.sender_id WHERE m.conversation_id = c.id AND m.sender_id != ? ORDER BY m.created_at DESC LIMIT 1) AS other_last,
            (SELECT u.title FROM messages m JOIN users u ON u.id = m.sender_id WHERE m.conversation_id = c.id AND m.sender_id != ? ORDER BY m.created_at DESC LIMIT 1) AS other_title
     FROM conversations c
     JOIN conversation_participants cp ON cp.conversation_id = c.id
     WHERE cp.user_id = ?
     ORDER BY c.updated_at DESC',
    [$uid, $uid, $uid, $uid]
);

$activeId = isset($_GET['c']) ? (int) $_GET['c'] : ((int) ($conversations[0]['id'] ?? 0));
$activeConv = null;
$messages = [];
$otherUser = null;

if ($activeId) {
    $activeConv = iga_fetch_one(
        'SELECT c.* FROM conversations c JOIN conversation_participants cp ON cp.conversation_id = c.id WHERE c.id = ? AND cp.user_id = ?',
        [$activeId, $uid]
    );
    if ($activeConv) {
        $messages = iga_fetch_all(
            'SELECT m.*, u.first_name, u.last_name, u.title, u.role FROM messages m JOIN users u ON u.id = m.sender_id WHERE m.conversation_id = ? ORDER BY m.created_at ASC',
            [$activeId]
        );
        $otherUser = iga_fetch_one(
            'SELECT u.* FROM users u JOIN conversation_participants cp ON cp.user_id = u.id WHERE cp.conversation_id = ? AND u.id != ? LIMIT 1',
            [$activeId, $uid]
        );
    }
}

$pageTitle = 'Messages — IGA Student Portal';
iga_portal_begin('student', $user, $pageTitle, $igaCurrent);
?>
      <nav class="breadcrumb-dash" aria-label="Breadcrumb">
        <a href="<?= e(iga_url('pages/student/dashboard.php')) ?>">Student</a> / <span>Messages</span>
      </nav>

      <div class="mb-4" data-aos="fade-up"><h2 class="h4 mb-1">Messages</h2><p class="text-muted mb-0">Chat with instructors and classmates</p></div>
      <div class="row g-3" style="min-height:520px;">
        <div class="col-lg-4">
          <div class="iga-card iga-card-static h-100 p-0">
            <div class="p-3 border-bottom"><input type="search" class="form-control form-control-sm" placeholder="Search conversations…" /></div>
            <div class="list-group list-group-flush">
              <?php foreach ($conversations as $conv):
                  $isActive = (int) $conv['id'] === $activeId;
                  $name = trim(($conv['other_first'] ?? '') . ' ' . ($conv['other_last'] ?? ''));
                  if ($name === '' && $conv['subject']) {
                      $name = (string) $conv['subject'];
                  }
                  $timeAgo = $conv['last_at'] ? date('M j', strtotime((string) $conv['last_at'])) : '';
              ?>
              <a href="<?= e(iga_url('pages/student/messaging.php?c=' . (int) $conv['id'])) ?>" class="list-group-item list-group-item-action py-3<?= $isActive ? ' active' : '' ?>">
                <div class="d-flex justify-content-between"><strong class="small"><?= e($name ?: 'Conversation') ?></strong><span class="small text-muted"><?= e($timeAgo) ?></span></div>
                <p class="small mb-0 text-truncate"><?= e((string) ($conv['last_message'] ?? '')) ?></p>
              </a>
              <?php endforeach; ?>
              <?php if (!$conversations): ?><div class="p-3 small text-muted">No conversations yet</div><?php endif; ?>
            </div>
          </div>
        </div>
        <div class="col-lg-8">
          <div class="iga-card iga-card-static h-100 d-flex flex-column p-0">
            <?php if ($activeConv && $otherUser):
                $displayName = iga_instructor_display_name($otherUser);
                $initials = iga_initials($otherUser);
            ?>
            <div class="p-3 border-bottom d-flex align-items-center gap-2">
              <span class="rounded-circle bg-success text-white d-grid place-items-center" style="width:40px;height:40px;"><?= e($initials) ?></span>
              <div><strong><?= e($displayName) ?></strong><p class="small text-muted mb-0"><?= e(ucfirst((string) $otherUser['role'])) ?><?php if ($activeConv['subject']): ?> · <?= e($activeConv['subject']) ?><?php endif; ?></p></div>
            </div>
            <div class="flex-grow-1 p-3 overflow-auto" style="background:var(--iga-bg-soft);">
              <?php foreach ($messages as $msg):
                  $isMe = (int) $msg['sender_id'] === $uid;
                  $cls = $isMe ? 'user' : 'ai';
              ?>
              <div class="msg <?= $cls ?> mb-2"<?= !$isMe ? ' style="max-width:80%"' : '' ?>><?= e($msg['body']) ?></div>
              <?php endforeach; ?>
              <?php if (!$messages): ?><p class="small text-muted">No messages in this conversation.</p><?php endif; ?>
            </div>
            <?php else: ?>
            <div class="flex-grow-1 p-3 d-flex align-items-center justify-content-center text-muted">Select a conversation</div>
            <?php endif; ?>
            <div class="p-3 border-top d-flex gap-2">
              <button class="btn btn-outline-secondary btn-sm" type="button"><i class="fas fa-paperclip"></i></button>
              <input type="text" class="form-control form-control-sm" placeholder="Type a message…" />
              <button class="btn btn-iga btn-sm"><i class="fas fa-paper-plane"></i></button>
            </div>
          </div>
        </div>
      </div>
<?php iga_portal_end(); ?>
