<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('instructor');
$igaCurrent = 'bulk-upload.php';
$iid = (int) $user['id'];

$uploadCourses = iga_fetch_all(
    'SELECT id, title FROM courses WHERE instructor_id = ? ORDER BY title',
    [$iid]
);

$topbarTitle = 'Bulk Upload';
$pageTitle = 'Bulk Upload | IGA Instructor';
$pageDescription = 'Upload videos, documents, and SCORM packages in batch.';
iga_portal_begin('instructor', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
<style>
  .dropzone { border: 2px dashed var(--iga-border, #c8d5ce); border-radius: 16px; padding: 3rem 2rem; text-align: center; transition: border-color .2s, background .2s; cursor: pointer; }
  .dropzone:hover, .dropzone.dragover { border-color: #198754; background: rgba(25,135,84,.06); }
</style>

      <div class="mb-4">
        <h1 class="h4 mb-1">Bulk Content Upload</h1>
        <p class="text-muted mb-0">Upload videos, documents, and SCORM packages in batch.</p>
      </div>

      <div class="row g-4">
        <div class="col-lg-8">
          <div class="iga-card iga-card-static">
            <div class="mb-3">
              <label class="form-label" for="uploadCourse">Target course</label>
              <select class="form-select" id="uploadCourse">
                <?php foreach ($uploadCourses as $c): ?>
                <option value="<?= (int) $c['id'] ?>"><?= e($c['title']) ?></option>
                <?php endforeach; ?>
                <?php if (!$uploadCourses): ?>
                <option disabled>No courses available</option>
                <?php endif; ?>
              </select>
            </div>
            <div class="dropzone" id="dropzone" tabindex="0" role="button" aria-label="Upload files">
              <i class="fas fa-cloud-arrow-up fa-3x text-success mb-3"></i>
              <h5>Drag &amp; drop files here</h5>
              <p class="text-muted mb-3">or click to browse</p>
              <p class="small text-muted mb-0">Supported: MP4, PDF, ZIP (SCORM), PNG, JPG · Max 500 MB per file</p>
              <input type="file" id="fileInput" class="d-none" multiple accept=".mp4,.pdf,.zip,.png,.jpg,.jpeg" />
            </div>
            <div id="fileList" class="mt-3"></div>
            <button class="btn btn-iga mt-3" id="uploadBtn" disabled onclick="IGA.toast('Upload started (demo)', 'success')"><i class="fas fa-upload me-1"></i> Start upload</button>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="iga-card iga-card-static mb-4">
            <h6 class="mb-3">Upload queue</h6>
            <p class="small text-muted" id="queueStatus">No files queued</p>
          </div>
          <div class="iga-card iga-card-static">
            <h6 class="mb-3">Tips</h6>
            <ul class="small mb-0">
              <li class="mb-2">Name files with module prefix: <code>01-intro.mp4</code></li>
              <li class="mb-2">Use ZIP for SCORM 1.2 / 2004 packages</li>
              <li>Videos are transcoded automatically after upload</li>
            </ul>
          </div>
        </div>
      </div>

  <script>
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('fileInput');
    const fileList = document.getElementById('fileList');
    const uploadBtn = document.getElementById('uploadBtn');
    const queueStatus = document.getElementById('queueStatus');
    let files = [];
    dropzone.addEventListener('click', () => fileInput.click());
    dropzone.addEventListener('dragover', e => { e.preventDefault(); dropzone.classList.add('dragover'); });
    dropzone.addEventListener('dragleave', () => dropzone.classList.remove('dragover'));
    dropzone.addEventListener('drop', e => { e.preventDefault(); dropzone.classList.remove('dragover'); addFiles(e.dataTransfer.files); });
    fileInput.addEventListener('change', () => addFiles(fileInput.files));
    function addFiles(newFiles) { files = [...files, ...Array.from(newFiles)]; renderList(); }
    function renderList() {
      if (!files.length) { fileList.innerHTML = ''; uploadBtn.disabled = true; queueStatus.textContent = 'No files queued'; return; }
      uploadBtn.disabled = false;
      queueStatus.textContent = files.length + ' file(s) queued';
      fileList.innerHTML = files.map((f, i) => '<div class="d-flex justify-content-between align-items-center py-2 border-bottom small"><span><i class="fas fa-file me-2"></i>' + f.name + ' (' + (f.size/1024/1024).toFixed(1) + ' MB)</span><button type="button" class="btn btn-sm btn-link text-danger p-0" data-idx="' + i + '">Remove</button></div>').join('');
      fileList.querySelectorAll('[data-idx]').forEach(btn => btn.addEventListener('click', () => { files.splice(+btn.dataset.idx, 1); renderList(); }));
    }
  </script>
<?php iga_portal_end(); ?>
