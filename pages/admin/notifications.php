<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('admin');
$igaCurrent = 'notifications.php';

$recentNotifications = iga_fetch_all(
    'SELECT n.*, u.email, u.role
     FROM notifications n
     JOIN users u ON u.id = n.user_id
     ORDER BY n.created_at DESC
     LIMIT 12'
);

$topbarTitle = 'Notifications';
$pageTitle = 'Notifications | IGA Admin';
$pageDescription = 'Send announcements, alerts, and updates to users.';
iga_portal_begin('admin', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="mb-4"><h4 class="mb-1">Platform Notifications</h4><p class="text-muted mb-0">Send announcements, alerts, and updates to users.</p></div>

      <div class="row g-4">
        <div class="col-lg-7">
          <div class="iga-card iga-card-static">
            <h5 class="mb-3"><i class="fas fa-paper-plane text-success me-2"></i>Compose Notification</h5>
            <form id="notifForm" novalidate>
              <div class="mb-3"><label for="notifTitle" class="form-label">Title</label><input type="text" class="form-control" id="notifTitle" placeholder="New course available!" required /></div>
              <div class="mb-3"><label for="notifBody" class="form-label">Message</label><textarea class="form-control" id="notifBody" rows="4" placeholder="Write your announcement…" required></textarea></div>
              <div class="row g-3 mb-3">
                <div class="col-md-6"><label for="notifAudience" class="form-label">Audience</label><select class="form-select" id="notifAudience" required><option value="all">All users</option><option value="students">Students only</option><option value="instructors">Instructors only</option><option value="admins">Admins only</option></select></div>
                <div class="col-md-6"><label for="notifChannel" class="form-label">Channels</label><select class="form-select" id="notifChannel" multiple size="3"><option value="in-app" selected>In-app</option><option value="email" selected>Email</option><option value="push">Push</option></select></div>
              </div>
              <div class="mb-3"><label for="notifSchedule" class="form-label">Schedule (optional)</label><input type="datetime-local" class="form-control" id="notifSchedule" /></div>
              <div class="d-flex gap-2"><button type="submit" class="btn btn-iga"><i class="fas fa-paper-plane me-1"></i> Send Now</button><button type="button" class="btn btn-iga-outline" id="previewNotif">Preview</button></div>
            </form>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="iga-card iga-card-static mb-4">
            <h5 class="mb-3"><i class="fas fa-clock-rotate-left text-success me-2"></i>Recent Sent</h5>
            <?php foreach ($recentNotifications as $i => $n): ?>
            <div class="notif-item">
              <span class="notif-dot<?= $n['is_read'] ? ' read' : '' ?>"></span>
              <div>
                <strong><?= e($n['title']) ?></strong>
                <p class="mb-0 small text-muted"><?= e(ucfirst((string) $n['role'])) ?> · <?= e($n['email']) ?> · <?= e(date('M j, Y', strtotime((string) $n['created_at']))) ?></p>
              </div>
            </div>
            <?php endforeach; ?>
            <?php if (!$recentNotifications): ?><p class="text-muted small mb-0">No notifications yet.</p><?php endif; ?>
          </div>
          <div class="iga-card iga-card-static">
            <h5 class="mb-3">Quick Templates</h5>
            <div class="d-grid gap-2">
              <button class="btn btn-outline-secondary text-start" type="button" data-template="welcome"><i class="fas fa-hand-wave me-2 text-success"></i>Welcome new users</button>
              <button class="btn btn-outline-secondary text-start" type="button" data-template="course"><i class="fas fa-book me-2 text-success"></i>New course launch</button>
              <button class="btn btn-outline-secondary text-start" type="button" data-template="maintenance"><i class="fas fa-wrench me-2 text-warning"></i>Scheduled maintenance</button>
            </div>
          </div>
        </div>
      </div>

  <script>
    const templates = {
      welcome: { title: "Welcome to IGA!", body: "We're thrilled to have you. Explore courses, try the AI Tutor, and start your learning journey today." },
      course: { title: "New Course Available", body: "A brand-new course is now live. Enroll today and master modern skills." },
      maintenance: { title: "Scheduled Maintenance", body: "IGA will undergo brief maintenance. Some features may be unavailable." },
    };
    document.querySelectorAll("[data-template]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const t = templates[btn.dataset.template];
        if (t) { document.getElementById("notifTitle").value = t.title; document.getElementById("notifBody").value = t.body; }
      });
    });
    document.getElementById("notifForm")?.addEventListener("submit", (e) => {
      e.preventDefault();
      IGA.confirm("Send notification?", "This will reach the selected audience.").then((r) => {
        if (r.isConfirmed) IGA.toast("Notification sent (demo)", "success");
      });
    });
    document.getElementById("previewNotif")?.addEventListener("click", () => {
      Swal.fire({ title: document.getElementById("notifTitle").value || "Preview", text: document.getElementById("notifBody").value || "No message", icon: "info", confirmButtonColor: "#06b117" });
    });
  </script>
<?php iga_portal_end(); ?>
