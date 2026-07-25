<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('admin');
$igaCurrent = 'categories.php';
$pdo = iga_db();

$flashSuccess = iga_flash('success');
$flashError = iga_flash('error');

function iga_cat_slugify(string $text): string
{
    $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $text) ?? ''));
    return trim($slug, '-') ?: 'category';
}

function iga_cat_unique_slug(PDO $pdo, string $base, ?int $ignoreId = null): string
{
    $slug = $base;
    $n = 2;
    while (true) {
        $sql = 'SELECT id FROM categories WHERE slug = ?';
        $params = [$slug];
        if ($ignoreId) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }
        $sql .= ' LIMIT 1';
        if (!iga_fetch_one($sql, $params)) {
            return $slug;
        }
        $slug = $base . '-' . $n;
        $n++;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $slugInput = trim((string) ($_POST['slug'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $icon = trim((string) ($_POST['icon'] ?? 'fa-folder'));
        $status = (string) ($_POST['status'] ?? 'active');

        if (!in_array($status, ['active', 'inactive'], true)) {
            $status = 'active';
        }
        if ($icon === '') {
            $icon = 'fa-folder';
        }
        // Normalize icon: allow "fa-xxx" or "folder"
        if (!str_starts_with($icon, 'fa-')) {
            $icon = 'fa-' . ltrim($icon, '-');
        }

        if ($name === '') {
            iga_flash('error', 'Category name is required.');
        } else {
            $baseSlug = iga_cat_slugify($slugInput !== '' ? $slugInput : $name);
            $slug = iga_cat_unique_slug($pdo, $baseSlug, $id > 0 ? $id : null);
            try {
                if ($id > 0) {
                    $existing = iga_fetch_one('SELECT id FROM categories WHERE id = ?', [$id]);
                    if (!$existing) {
                        iga_flash('error', 'Category not found.');
                    } else {
                        $pdo->prepare(
                            'UPDATE categories SET name=?, slug=?, description=?, icon=?, status=? WHERE id=?'
                        )->execute([
                            $name,
                            $slug,
                            $description !== '' ? $description : null,
                            $icon,
                            $status,
                            $id,
                        ]);
                        iga_flash('success', 'Category updated.');
                    }
                } else {
                    $pdo->prepare(
                        'INSERT INTO categories (name, slug, description, icon, status) VALUES (?, ?, ?, ?, ?)'
                    )->execute([
                        $name,
                        $slug,
                        $description !== '' ? $description : null,
                        $icon,
                        $status,
                    ]);
                    iga_flash('success', 'Category created.');
                }
                try {
                    $pdo->prepare('INSERT INTO audit_logs (actor_id, action, target, ip_address) VALUES (?, ?, ?, ?)')
                        ->execute([(int) $user['id'], $id > 0 ? 'category.update' : 'category.create', $name, $_SERVER['REMOTE_ADDR'] ?? null]);
                } catch (Throwable $e) {
                }
            } catch (Throwable $e) {
                iga_flash('error', 'Could not save category.');
            }
        }
        header('Location: ' . iga_url('pages/admin/categories.php'));
        exit;
    }

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $cat = iga_fetch_one('SELECT id, name FROM categories WHERE id = ?', [$id]);
            if ($cat) {
                // FK sets courses.category_id to NULL
                $pdo->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
                iga_flash('success', 'Category "' . $cat['name'] . '" deleted. Linked courses were uncategorized.');
                try {
                    $pdo->prepare('INSERT INTO audit_logs (actor_id, action, target, ip_address) VALUES (?, ?, ?, ?)')
                        ->execute([(int) $user['id'], 'category.delete', $cat['name'], $_SERVER['REMOTE_ADDR'] ?? null]);
                } catch (Throwable $e) {
                }
            }
        }
        header('Location: ' . iga_url('pages/admin/categories.php'));
        exit;
    }

    if ($action === 'toggle_status') {
        $id = (int) ($_POST['id'] ?? 0);
        $cat = iga_fetch_one('SELECT id, status FROM categories WHERE id = ?', [$id]);
        if ($cat) {
            $next = $cat['status'] === 'active' ? 'inactive' : 'active';
            $pdo->prepare('UPDATE categories SET status = ? WHERE id = ?')->execute([$next, $id]);
            iga_flash('success', 'Category marked ' . $next . '.');
        }
        header('Location: ' . iga_url('pages/admin/categories.php'));
        exit;
    }
}

$categories = iga_fetch_all(
    'SELECT cat.*, (SELECT COUNT(*) FROM courses c WHERE c.category_id = cat.id) AS course_count
     FROM categories cat
     ORDER BY cat.name ASC'
);
$activeCount = count(array_filter($categories, fn($c) => ($c['status'] ?? '') === 'active'));
$totalCourses = array_sum(array_map(fn($c) => (int) $c['course_count'], $categories));

$topbarTitle = 'Categories';
$pageTitle = 'Categories | IGA Admin';
$pageDescription = 'Organize courses into browsable categories.';
$extraCss = ['https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css'];
$extraJs = [
    'https://code.jquery.com/jquery-3.7.1.min.js',
    'https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js',
    'https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js',
];
iga_portal_begin('admin', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
          <h4 class="mb-1">Course Categories</h4>
          <p class="text-muted mb-0">Organize courses into browsable categories.</p>
        </div>
        <button class="btn btn-iga" type="button" id="btnAddCategory" data-bs-toggle="modal" data-bs-target="#categoryModal">
          <i class="fas fa-plus me-1"></i> Add Category
        </button>
      </div>

      <?php if ($flashSuccess): ?>
      <div class="alert alert-success border-0"><?= e($flashSuccess) ?></div>
      <?php endif; ?>
      <?php if ($flashError): ?>
      <div class="alert alert-danger border-0"><?= e($flashError) ?></div>
      <?php endif; ?>

      <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="stat-card"><p class="stat-label">Categories</p><p class="stat-value"><?= count($categories) ?></p></div></div>
        <div class="col-md-4"><div class="stat-card"><p class="stat-label">Active</p><p class="stat-value"><?= $activeCount ?></p></div></div>
        <div class="col-md-4"><div class="stat-card"><p class="stat-label">Courses linked</p><p class="stat-value"><?= $totalCourses ?></p></div></div>
      </div>

      <div class="iga-card iga-card-static">
        <div class="table-responsive">
          <table class="table table-iga datatable w-100" id="categoriesTable">
            <thead><tr><th>Slug</th><th>Name</th><th>Courses</th><th>Icon</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
              <?php foreach ($categories as $cat):
                  $payload = [
                      'id' => (int) $cat['id'],
                      'name' => $cat['name'],
                      'slug' => $cat['slug'],
                      'description' => $cat['description'] ?? '',
                      'icon' => $cat['icon'] ?? 'fa-folder',
                      'status' => $cat['status'] ?? 'active',
                  ];
              ?>
              <tr>
                <td><code><?= e($cat['slug']) ?></code></td>
                <td>
                  <strong><?= e($cat['name']) ?></strong>
                  <?php if (!empty($cat['description'])): ?>
                  <div class="small text-muted"><?= e($cat['description']) ?></div>
                  <?php endif; ?>
                </td>
                <td><?= (int) $cat['course_count'] ?></td>
                <td><i class="fas <?= e($cat['icon'] ?? 'fa-folder') ?> text-success"></i> <span class="small text-muted"><?= e($cat['icon'] ?? 'fa-folder') ?></span></td>
                <td><span class="badge <?= ($cat['status'] ?? '') === 'active' ? 'bg-success' : 'bg-secondary' ?>"><?= e(ucfirst((string) $cat['status'])) ?></span></td>
                <td class="text-nowrap">
                  <button
                    type="button"
                    class="btn btn-sm btn-iga-ghost btn-edit-category"
                    data-bs-toggle="modal"
                    data-bs-target="#categoryModal"
                    data-category="<?= e(json_encode($payload)) ?>"
                    title="Edit"
                  ><i class="fas fa-pen"></i></button>
                  <form method="post" class="d-inline">
                    <input type="hidden" name="action" value="toggle_status" />
                    <input type="hidden" name="id" value="<?= (int) $cat['id'] ?>" />
                    <button type="submit" class="btn btn-sm btn-iga-ghost" title="Toggle status">
                      <i class="fas <?= ($cat['status'] ?? '') === 'active' ? 'fa-eye-slash' : 'fa-eye' ?>"></i>
                    </button>
                  </form>
                  <form method="post" class="d-inline" onsubmit="return confirm(<?= e(json_encode('Delete category "' . $cat['name'] . '"? Courses will be uncategorized.')) ?>);">
                    <input type="hidden" name="action" value="delete" />
                    <input type="hidden" name="id" value="<?= (int) $cat['id'] ?>" />
                    <button type="submit" class="btn btn-sm btn-iga-ghost text-danger" title="Delete"><i class="fas fa-trash"></i></button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

  <div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="post" id="categoryForm">
          <input type="hidden" name="action" value="save" />
          <input type="hidden" name="id" id="categoryId" value="0" />
          <div class="modal-header">
            <h5 class="modal-title" id="categoryModalLabel">Add Category</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label" for="categoryName">Name</label>
              <input type="text" class="form-control" id="categoryName" name="name" required maxlength="120" />
            </div>
            <div class="mb-3">
              <label class="form-label" for="categorySlug">Slug</label>
              <input type="text" class="form-control" id="categorySlug" name="slug" maxlength="140" placeholder="auto from name" />
            </div>
            <div class="mb-3">
              <label class="form-label" for="categoryIcon">Icon class</label>
              <input type="text" class="form-control" id="categoryIcon" name="icon" value="fa-folder" placeholder="fa-code" />
              <div class="form-text">Font Awesome class, e.g. fa-laptop-code</div>
            </div>
            <div class="mb-3">
              <label class="form-label" for="categoryStatus">Status</label>
              <select class="form-select" id="categoryStatus" name="status">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
              </select>
            </div>
            <div class="mb-0">
              <label class="form-label" for="categoryDescription">Description</label>
              <textarea class="form-control" id="categoryDescription" name="description" rows="2" maxlength="255"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-iga">Save Category</button>
          </div>
        </form>
      </div>
    </div>
  </div>

<?php
$GLOBALS['inlineFooterScripts'] = <<<'JS'
<script>
(function () {
  const form = document.getElementById('categoryForm');
  const titleEl = document.getElementById('categoryModalLabel');

  function resetForm() {
    if (!form) return;
    form.reset();
    document.getElementById('categoryId').value = '0';
    document.getElementById('categoryIcon').value = 'fa-folder';
    document.getElementById('categoryStatus').value = 'active';
    if (titleEl) titleEl.textContent = 'Add Category';
  }

  document.getElementById('btnAddCategory')?.addEventListener('click', resetForm);

  document.querySelectorAll('.btn-edit-category').forEach((btn) => {
    btn.addEventListener('click', () => {
      let data = {};
      try { data = JSON.parse(btn.getAttribute('data-category') || '{}'); } catch (e) {}
      document.getElementById('categoryId').value = data.id || 0;
      document.getElementById('categoryName').value = data.name || '';
      document.getElementById('categorySlug').value = data.slug || '';
      document.getElementById('categoryIcon').value = data.icon || 'fa-folder';
      document.getElementById('categoryStatus').value = data.status || 'active';
      document.getElementById('categoryDescription').value = data.description || '';
      if (titleEl) titleEl.textContent = 'Edit Category';
    });
  });
})();
</script>
JS;
iga_portal_end($extraJs);
?>
