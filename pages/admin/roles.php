<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('admin');
$igaCurrent = 'roles.php';
$pdo = iga_db();

// Ensure roles tables exist (safe for existing installs)
try {
    $pdo->query('SELECT 1 FROM roles LIMIT 1');
} catch (Throwable $e) {
    $sqlFile = IGA_ROOT . '/database/seed_roles.sql';
    if (is_file($sqlFile)) {
        $mysqlBin = 'C:\\laragon\\bin\\mysql\\mysql-8.4.3-winx64\\bin\\mysql.exe';
        if (!is_file($mysqlBin)) {
            $mysqlBin = 'C:\\laragon\\bin\\mysql\\mysql-8.0.40-winx64\\bin\\mysql.exe';
        }
        if (is_file($mysqlBin)) {
            $cmd = '"' . $mysqlBin . '" -u root --execute="source ' . str_replace('\\', '/', $sqlFile) . '"';
            exec($cmd . ' 2>&1');
        }
    }
}

$flashSuccess = iga_flash('success');
$flashError = iga_flash('error');

// Save permission toggles
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'save_matrix') {
        $allowed = $_POST['perm'] ?? [];
        if (!is_array($allowed)) {
            $allowed = [];
        }
        try {
            $pdo->beginTransaction();
            $pdo->exec('UPDATE role_permissions SET allowed = 0');
            $stmt = $pdo->prepare(
                'INSERT INTO role_permissions (role_id, permission_id, allowed) VALUES (?, ?, 1)
                 ON DUPLICATE KEY UPDATE allowed = 1'
            );
            foreach ($allowed as $roleId => $perms) {
                if (!is_array($perms)) {
                    continue;
                }
                foreach (array_keys($perms) as $permId) {
                    $stmt->execute([(int) $roleId, (int) $permId]);
                }
            }
            // Always keep admin full access
            $adminRole = iga_fetch_one("SELECT id FROM roles WHERE slug = 'admin' LIMIT 1");
            if ($adminRole) {
                $pdo->prepare(
                    'INSERT INTO role_permissions (role_id, permission_id, allowed)
                     SELECT ?, p.id, 1 FROM permissions p
                     ON DUPLICATE KEY UPDATE allowed = 1'
                )->execute([(int) $adminRole['id']]);
            }
            $pdo->commit();
            try {
                $pdo->prepare('INSERT INTO audit_logs (actor_id, action, target, ip_address) VALUES (?, ?, ?, ?)')
                    ->execute([(int) $user['id'], 'roles.update', 'permission matrix', $_SERVER['REMOTE_ADDR'] ?? null]);
            } catch (Throwable $e) {
                // non-fatal
            }
            iga_flash('success', 'Roles & permissions saved.');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            iga_flash('error', 'Could not save permissions.');
        }
        header('Location: ' . iga_url('pages/admin/roles.php') . '?matrix=1');
        exit;
    }

    if ($action === 'create_role') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name) ?? '');
        $slug = trim($slug, '-');
        $description = trim((string) ($_POST['description'] ?? ''));
        $mapsTo = (string) ($_POST['maps_to'] ?? 'student');
        $copyFrom = trim((string) ($_POST['copy_from'] ?? ''));
        $icon = trim((string) ($_POST['icon'] ?? 'fa-user-tag'));
        $badge = trim((string) ($_POST['badge_class'] ?? 'bg-secondary'));
        $allowedIcons = ['fa-user-tag', 'fa-user-graduate', 'fa-chalkboard-user', 'fa-shield-halved', 'fa-headset', 'fa-pen-fancy', 'fa-coins', 'fa-hands-helping', 'fa-user-tie'];
        $allowedBadges = ['bg-secondary', 'bg-success', 'bg-primary', 'bg-info text-dark', 'bg-warning text-dark', 'bg-danger', 'bg-dark'];
        if (!in_array($mapsTo, ['student', 'instructor', 'admin'], true)) {
            $mapsTo = 'student';
        }
        if (!in_array($icon, $allowedIcons, true)) {
            $icon = 'fa-user-tag';
        }
        if (!in_array($badge, $allowedBadges, true)) {
            $badge = 'bg-secondary';
        }
        if ($name === '' || $slug === '') {
            iga_flash('error', 'Role name is required.');
        } else {
            $exists = iga_fetch_one('SELECT id FROM roles WHERE slug = ?', [$slug]);
            if ($exists) {
                iga_flash('error', 'A role with that name already exists.');
            } else {
                try {
                    $pdo->beginTransaction();
                    $maxSort = (int) ($pdo->query('SELECT COALESCE(MAX(sort_order), 0) FROM roles')->fetchColumn() ?: 0);
                    $pdo->prepare(
                        'INSERT INTO roles (slug, name, description, icon, badge_class, maps_to, is_system, sort_order)
                         VALUES (?, ?, ?, ?, ?, ?, 0, ?)'
                    )->execute([
                        $slug,
                        $name,
                        $description !== '' ? $description : null,
                        $icon,
                        $badge,
                        $mapsTo,
                        $maxSort + 1,
                    ]);
                    $newId = (int) $pdo->lastInsertId();

                    // Seed matrix rows: copy from another role, or start empty (denied)
                    if ($copyFrom !== '') {
                        $src = iga_fetch_one('SELECT id FROM roles WHERE slug = ?', [$copyFrom]);
                        if ($src) {
                            $pdo->prepare(
                                'INSERT INTO role_permissions (role_id, permission_id, allowed)
                                 SELECT ?, permission_id, allowed FROM role_permissions WHERE role_id = ?'
                            )->execute([$newId, (int) $src['id']]);
                        }
                    } else {
                        $pdo->prepare(
                            'INSERT INTO role_permissions (role_id, permission_id, allowed)
                             SELECT ?, id, 0 FROM permissions'
                        )->execute([$newId]);
                    }
                    $pdo->commit();
                    iga_flash('success', 'Role "' . $name . '" created. Adjust permissions in the matrix, then save.');
                } catch (Throwable $e) {
                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }
                    iga_flash('error', 'Could not create role.');
                }
            }
        }
        header('Location: ' . iga_url('pages/admin/roles.php'));
        exit;
    }

    if ($action === 'delete_role') {
        $roleId = (int) ($_POST['role_id'] ?? 0);
        $role = iga_fetch_one('SELECT * FROM roles WHERE id = ?', [$roleId]);
        if (!$role) {
            iga_flash('error', 'Role not found.');
        } elseif ((int) $role['is_system'] === 1) {
            iga_flash('error', 'System roles cannot be deleted.');
        } else {
            $pdo->prepare('DELETE FROM roles WHERE id = ?')->execute([$roleId]);
            iga_flash('success', 'Role "' . $role['name'] . '" deleted.');
        }
        header('Location: ' . iga_url('pages/admin/roles.php'));
        exit;
    }
}

$roles = iga_fetch_all('SELECT * FROM roles ORDER BY sort_order ASC, id ASC');
$permissions = iga_fetch_all('SELECT * FROM permissions ORDER BY category ASC, sort_order ASC, id ASC');
$matrixRows = iga_fetch_all('SELECT role_id, permission_id, allowed FROM role_permissions');
$matrix = [];
foreach ($matrixRows as $row) {
    $matrix[(int) $row['role_id']][(int) $row['permission_id']] = (int) $row['allowed'] === 1;
}

$userCounts = [
    'student' => iga_count("SELECT COUNT(*) FROM users WHERE role = 'student'"),
    'instructor' => iga_count("SELECT COUNT(*) FROM users WHERE role = 'instructor'"),
    'admin' => iga_count("SELECT COUNT(*) FROM users WHERE role = 'admin'"),
];
// Moderator is a permission profile; seed user is tagged via email until a dedicated role column exists
$moderatorCount = iga_count("SELECT COUNT(*) FROM users WHERE email = 'moderator@iga.academy'");

foreach ($roles as &$role) {
    if ($role['slug'] === 'moderator') {
        $role['user_count'] = $moderatorCount;
    } else {
        $role['user_count'] = $userCounts[$role['maps_to']] ?? 0;
    }
}
unset($role);

$permsByCategory = [];
foreach ($permissions as $perm) {
    $permsByCategory[$perm['category']][] = $perm;
}

$showMatrix = isset($_GET['matrix']) && (string) $_GET['matrix'] === '1';

$topbarTitle = 'Roles & Permissions';
$pageTitle = 'Roles & Permissions | IGA Admin';
$pageDescription = 'Define access levels across the platform.';
iga_portal_begin('admin', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
          <h4 class="mb-1">Roles &amp; Permissions</h4>
          <p class="text-muted mb-0">Define access levels across Ikigugu Group Academy.</p>
        </div>
        <button class="btn btn-iga btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#newRoleModal">
          <i class="fas fa-plus me-1"></i> New role
        </button>
      </div>

      <?php if ($flashSuccess): ?>
      <div class="alert alert-success border-0"><?= e($flashSuccess) ?></div>
      <?php endif; ?>
      <?php if ($flashError): ?>
      <div class="alert alert-danger border-0"><?= e($flashError) ?></div>
      <?php endif; ?>

      <div class="row g-3 mb-4">
        <?php foreach ($roles as $role): ?>
        <div class="col-sm-6 col-xl-3">
          <div class="stat-card h-100">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <p class="stat-label"><?= e($role['name']) ?></p>
                <p class="stat-value"><?= number_format((int) $role['user_count']) ?></p>
                <small class="text-muted"><?= e($role['description'] ?? '') ?></small>
              </div>
              <div class="stat-icon<?= str_contains((string) $role['badge_class'], 'warning') || str_contains((string) $role['badge_class'], 'info') ? ' gold' : '' ?>">
                <i class="fas <?= e($role['icon'] ?: 'fa-user') ?>"></i>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="row g-4 mb-4">
        <?php foreach ($roles as $role): ?>
        <div class="col-md-6 col-xl-3">
          <div class="iga-card iga-card-static h-100">
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="badge <?= e($role['badge_class']) ?>"><?= e($role['name']) ?></span>
              <?php if ((int) $role['is_system'] === 1): ?>
              <span class="badge bg-secondary-subtle text-secondary">System</span>
              <?php else: ?>
              <span class="badge bg-success-subtle text-success">Custom</span>
              <?php endif; ?>
            </div>
            <h6 class="mb-2"><?= e($role['name']) ?> access</h6>
            <p class="small text-muted mb-3"><?= e($role['description'] ?? 'No description') ?></p>
            <div class="d-flex justify-content-between align-items-center gap-2">
              <span class="small"><i class="fas fa-users text-success me-1"></i><?= (int) $role['user_count'] ?> users</span>
              <div class="d-flex align-items-center gap-2">
                <button
                  type="button"
                  class="btn btn-iga-outline btn-sm"
                  data-bs-toggle="collapse"
                  data-bs-target="#permissionMatrix"
                  aria-expanded="false"
                  aria-controls="permissionMatrix"
                >
                  <i class="fas fa-key me-1"></i> Permissions
                </button>
                <?php if ((int) $role['is_system'] !== 1): ?>
                <form method="post" class="d-inline" onsubmit="return confirm(<?= e(json_encode('Delete role ' . $role['name'] . '?')) ?>);">
                  <input type="hidden" name="action" value="delete_role" />
                  <input type="hidden" name="role_id" value="<?= (int) $role['id'] ?>" />
                  <button type="submit" class="btn btn-link btn-sm text-danger p-0" title="Delete role">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="collapse<?= $showMatrix ? ' show' : '' ?>" id="permissionMatrix">
      <form method="post" id="rolesMatrixForm">
        <input type="hidden" name="action" value="save_matrix" />
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <h5 class="mb-0"><i class="fas fa-table text-success me-2"></i>Permission matrix</h5>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-iga-ghost btn-sm" data-bs-toggle="collapse" data-bs-target="#permissionMatrix">
              <i class="fas fa-times me-1"></i> Close
            </button>
            <button type="submit" class="btn btn-iga btn-sm"><i class="fas fa-save me-1"></i> Save permissions</button>
          </div>
        </div>

        <div class="iga-card iga-card-static overflow-auto mb-4">
          <table class="table table-iga table-bordered align-middle mb-0 text-center">
            <thead>
              <tr class="text-start">
                <th class="text-start" style="min-width:220px">Permission</th>
                <?php foreach ($roles as $role): ?>
                <th>
                  <span class="badge <?= e($role['badge_class']) ?>"><?= e($role['name']) ?></span>
                  <div class="small text-muted fw-normal"><?= (int) $role['user_count'] ?> users</div>
                </th>
                <?php endforeach; ?>
              </tr>
            </thead>
            <tbody class="text-start">
              <?php foreach ($permsByCategory as $category => $perms): ?>
              <tr class="table-light">
                <td colspan="<?= 1 + count($roles) ?>" class="fw-semibold small text-uppercase text-muted py-2">
                  <?= e($category) ?>
                </td>
              </tr>
              <?php foreach ($perms as $perm): ?>
              <tr>
                <td>
                  <div class="fw-semibold"><?= e($perm['name']) ?></div>
                  <?php if (!empty($perm['description'])): ?>
                  <div class="small text-muted"><?= e($perm['description']) ?></div>
                  <?php endif; ?>
                </td>
                <?php foreach ($roles as $role):
                    $rid = (int) $role['id'];
                    $pid = (int) $perm['id'];
                    $checked = !empty($matrix[$rid][$pid]);
                    $locked = $role['slug'] === 'admin';
                ?>
                <td>
                  <div class="form-check d-flex justify-content-center m-0">
                    <input
                      class="form-check-input"
                      type="checkbox"
                      name="perm[<?= $rid ?>][<?= $pid ?>]"
                      value="1"
                      <?= $checked ? 'checked' : '' ?>
                      <?= $locked ? 'checked disabled' : '' ?>
                      title="<?= e($role['name'] . ' — ' . $perm['name']) ?>"
                    />
                    <?php if ($locked): ?>
                    <input type="hidden" name="perm[<?= $rid ?>][<?= $pid ?>]" value="1" />
                    <?php endif; ?>
                  </div>
                </td>
                <?php endforeach; ?>
              </tr>
              <?php endforeach; ?>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </form>
      </div>

  <div class="modal fade" id="newRoleModal" tabindex="-1" aria-labelledby="newRoleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="post">
          <input type="hidden" name="action" value="create_role" />
          <div class="modal-header">
            <h5 class="modal-title" id="newRoleModalLabel">Create role</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label" for="roleName">Role name</label>
              <input type="text" class="form-control" id="roleName" name="name" required placeholder="e.g. Teaching Assistant" />
            </div>
            <div class="mb-3">
              <label class="form-label" for="roleDesc">Description</label>
              <textarea class="form-control" id="roleDesc" name="description" rows="2" placeholder="What can this role do?"></textarea>
            </div>
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label" for="roleMaps">Maps to account type</label>
                <select class="form-select" id="roleMaps" name="maps_to">
                  <option value="student">Student portal</option>
                  <option value="instructor">Instructor portal</option>
                  <option value="admin">Admin portal</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="roleCopy">Start permissions from</label>
                <select class="form-select" id="roleCopy" name="copy_from">
                  <option value="">Empty (none allowed)</option>
                  <?php foreach ($roles as $r): ?>
                  <option value="<?= e($r['slug']) ?>"><?= e($r['name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="row g-3 mb-0">
              <div class="col-md-6">
                <label class="form-label" for="roleIcon">Icon</label>
                <select class="form-select" id="roleIcon" name="icon">
                  <option value="fa-user-tag">Tag</option>
                  <option value="fa-user-graduate">Graduate</option>
                  <option value="fa-chalkboard-user">Instructor</option>
                  <option value="fa-hands-helping">Assistant</option>
                  <option value="fa-pen-fancy">Editor</option>
                  <option value="fa-headset">Support</option>
                  <option value="fa-coins">Finance</option>
                  <option value="fa-shield-halved">Moderator</option>
                  <option value="fa-user-tie">Staff</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="roleBadge">Badge color</label>
                <select class="form-select" id="roleBadge" name="badge_class">
                  <option value="bg-secondary">Gray</option>
                  <option value="bg-success">Green</option>
                  <option value="bg-primary">Blue</option>
                  <option value="bg-info text-dark">Cyan</option>
                  <option value="bg-warning text-dark">Gold</option>
                  <option value="bg-danger">Red</option>
                  <option value="bg-dark">Dark</option>
                </select>
              </div>
            </div>
            <div class="form-text mt-2">Login uses the account type; this role is the permission profile. Toggle boxes in the matrix after creating.</div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-iga">Create role</button>
          </div>
        </form>
      </div>
    </div>
  </div>
<?php iga_portal_end(); ?>
