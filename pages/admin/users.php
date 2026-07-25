<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('admin');
$igaCurrent = 'users.php';

$dbUsers = iga_fetch_all(
    'SELECT id, email, first_name, last_name, role, status, created_at FROM users ORDER BY id ASC'
);

$topbarTitle = 'Users';
$pageTitle = 'Users | IGA Admin';
$pageDescription = 'Manage students, instructors, and administrators.';
$extraCss = ['https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css'];
$extraJs = [
    'https://code.jquery.com/jquery-3.7.1.min.js',
    'https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js',
    'https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js',
];

ob_start();
?>
<script>
(function () {
  if (typeof jQuery === "undefined" || !jQuery.fn.DataTable) return;
  var $ = jQuery;
  var $table = $("#usersTable");
  if (!$table.length || $.fn.DataTable.isDataTable($table)) return;

  var roleFilter = "all";
  var table = $table.DataTable({ pageLength: 10, order: [[0, "desc"]] });

  $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
    if (settings.nTable.id !== "usersTable" || roleFilter === "all") return true;
    var node = table.row(dataIndex).node();
    return node && node.dataset.role === roleFilter;
  });

  document.querySelectorAll("#roleFilters [data-role]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      document.querySelectorAll("#roleFilters .btn").forEach(function (b) {
        b.classList.remove("btn-iga", "active");
        b.classList.add("btn-outline-secondary");
      });
      btn.classList.remove("btn-outline-secondary");
      btn.classList.add("btn-iga", "active");
      roleFilter = btn.dataset.role;
      table.draw();
    });
  });

  document.getElementById("addUserForm")?.addEventListener("submit", function (e) {
    e.preventDefault();
    bootstrap.Modal.getInstance(document.getElementById("addUserModal"))?.hide();
    IGA.toast("User created (demo)", "success");
  });
  document.getElementById("editUserForm")?.addEventListener("submit", function (e) {
    e.preventDefault();
    bootstrap.Modal.getInstance(document.getElementById("editUserModal"))?.hide();
    IGA.toast("User updated (demo)", "success");
  });
  document.getElementById("confirmSuspend")?.addEventListener("click", function () {
    bootstrap.Modal.getInstance(document.getElementById("suspendUserModal"))?.hide();
    IGA.toast("User suspended (demo)", "warning");
  });
})();
</script>
<?php
$inlineFooterScripts = ob_get_clean();
$GLOBALS['inlineFooterScripts'] = $inlineFooterScripts;

iga_portal_begin('admin', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h4 class="mb-1">User Management</h4><p class="text-muted mb-0">Manage students, instructors, and administrators.</p></div>
        <button class="btn btn-iga" type="button" data-bs-toggle="modal" data-bs-target="#addUserModal"><i class="fas fa-plus me-1"></i> Add User</button>
      </div>

      <div class="iga-card iga-card-static mb-4">
        <div class="d-flex flex-wrap gap-2 align-items-center">
          <span class="text-muted small me-2">Filter by role:</span>
          <div class="btn-group" role="group" aria-label="Role filters" id="roleFilters">
            <button type="button" class="btn btn-sm btn-iga active" data-role="all">All</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-role="student">Students</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-role="instructor">Instructors</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-role="admin">Admins</button>
          </div>
        </div>
      </div>

      <div class="iga-card iga-card-static">
        <div class="table-responsive">
          <table class="table table-iga w-100" id="usersTable" data-dt-manual="1">
            <thead>
              <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php foreach ($dbUsers as $u):
                  $role = $u['role'];
                  $status = $u['status'];
              ?>
              <tr data-role="<?= e($role) ?>">
                <td>#<?= str_pad((string) $u['id'], 4, '0', STR_PAD_LEFT) ?></td>
                <td><?= e(trim($u['first_name'] . ' ' . $u['last_name'])) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><span class="badge <?= iga_role_badge_class($role) ?>"><?= e(ucfirst($role)) ?></span></td>
                <td><span class="badge <?= iga_status_badge_class($status) ?>"><?= e(ucfirst($status)) ?></span></td>
                <td><?= e(date('Y-m-d', strtotime((string) $u['created_at']))) ?></td>
                <td>
                  <button class="btn btn-sm btn-iga-ghost" data-bs-toggle="modal" data-bs-target="#editUserModal" title="Edit"><i class="fas fa-pen"></i></button>
                  <?php if ($status === 'suspended'): ?>
                  <button class="btn btn-sm btn-iga-ghost text-success" onclick="IGA.toast('User reactivated (connect update API)')" title="Reactivate"><i class="fas fa-check"></i></button>
                  <?php else: ?>
                  <button class="btn btn-sm btn-iga-ghost text-warning" data-bs-toggle="modal" data-bs-target="#suspendUserModal" title="Suspend"><i class="fas fa-ban"></i></button>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

  <div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Add User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><form id="addUserForm"><div class="modal-body"><div class="mb-3"><label class="form-label">Full name</label><input type="text" class="form-control" required /></div><div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" required /></div><div class="mb-3"><label class="form-label">Role</label><select class="form-select" required><option value="student">Student</option><option value="instructor">Instructor</option><option value="admin">Admin</option></select></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-iga">Create User</button></div></form></div></div></div>
  <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Edit User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><form id="editUserForm"><div class="modal-body"><p class="text-muted small">Select a user from the table to edit (demo modal).</p></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-iga">Save Changes</button></div></form></div></div></div>
  <div class="modal fade" id="suspendUserModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Suspend User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><p>Are you sure you want to suspend this user?</p></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-danger" id="confirmSuspend">Suspend User</button></div></div></div></div>

<?php iga_portal_end($extraJs); ?>
