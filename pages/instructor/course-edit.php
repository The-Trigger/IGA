<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('instructor');
$igaCurrent = 'course-edit.php';
$iid = (int) $user['id'];

$courses = iga_fetch_all(
    'SELECT id FROM courses WHERE instructor_id = ? ORDER BY id ASC',
    [$iid]
);
$courseId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($courseId <= 0 && $courses) {
    $courseId = (int) $courses[0]['id'];
}

$course = $courseId > 0 ? iga_fetch_one(
    'SELECT c.*, cat.name AS category_name
     FROM courses c
     LEFT JOIN categories cat ON cat.id = c.category_id
     WHERE c.id = ? AND c.instructor_id = ?',
    [$courseId, $iid]
) : null;

$categories = iga_fetch_all('SELECT id, name FROM categories WHERE status = ? ORDER BY name', ['active']);
$chapters = $course ? iga_fetch_all(
    'SELECT * FROM chapters WHERE course_id = ? ORDER BY sort_order, id',
    [$courseId]
) : [];
$lessonsByChapter = [];
if ($course) {
    $allLessons = iga_fetch_all(
        'SELECT * FROM lessons WHERE course_id = ? ORDER BY sort_order, id',
        [$courseId]
    );
    foreach ($allLessons as $lesson) {
        $cid = (int) ($lesson['chapter_id'] ?? 0);
        $lessonsByChapter[$cid][] = $lesson;
    }
}

function iga_lesson_icon(string $type): array
{
    return match ($type) {
        'video' => ['fa-video', 'text-success'],
        'text' => ['fa-book-open', 'text-warning'],
        'quiz' => ['fa-clipboard-question', 'text-primary'],
        'live' => ['fa-video', 'text-info'],
        default => ['fa-file-lines', 'text-secondary'],
    };
}

function iga_lesson_chip(array $lesson): string
{
    $mins = (int) $lesson['duration_minutes'];
    $type = (string) $lesson['content_type'];
    if ($type === 'video') {
        return 'Video · ' . sprintf('%d:%02d', intdiv($mins, 60), $mins % 60);
    }
    if ($type === 'text') {
        return 'Learning unit · ' . $mins . 'm';
    }
    if ($type === 'quiz') {
        return 'Quiz · ' . $mins . 'm';
    }
    return ucfirst($type) . ' · ' . $mins . 'm';
}

$topbarTitle = 'Edit Course';
$pageTitle = 'Edit Course | IGA Instructor';
$pageDescription = 'Create or edit IGA course content with chapters, lessons, and media.';
iga_portal_begin('instructor', $user, $pageTitle, $igaCurrent, ['description' => $pageDescription]);
?>
<style>
  .lesson-type-chip { font-size:.75rem; padding:.2rem .5rem; border-radius:6px; background:var(--iga-bg-muted); }
  .chapter-card { border:1px solid var(--iga-border); border-radius:var(--iga-radius); margin-bottom:1rem; }
  .chapter-header { background:var(--iga-bg-muted); padding:.85rem 1rem; border-radius:var(--iga-radius) var(--iga-radius) 0 0; cursor:pointer; }
  .lesson-row { padding:.75rem 1rem; border-top:1px solid var(--iga-border); display:flex; align-items:center; gap:.75rem; }
  .lesson-row:hover { background:var(--iga-bg-soft); }
  .drag-handle { color:var(--iga-text-muted); cursor:grab; }
  .media-type-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(100px,1fr)); gap:.5rem; }
  .media-type-btn { border:2px solid var(--iga-border); border-radius:10px; padding:.75rem .5rem; text-align:center; cursor:pointer; background:var(--iga-surface); transition:all .2s; }
  .media-type-btn:hover, .media-type-btn.active { border-color:var(--iga-primary); background:var(--iga-primary-light); }
  .media-type-btn i { display:block; font-size:1.25rem; margin-bottom:.25rem; color:var(--iga-primary); }
</style>

      <?php if (!$course): ?>
      <div class="alert alert-warning">No courses found. <a href="<?= e(iga_url('pages/instructor/courses.php')) ?>">Create a course</a> first.</div>
      <?php else: ?>
      <nav class="breadcrumb-dash mb-3" aria-label="Breadcrumb"><a href="<?= e(iga_url('pages/instructor/courses.php')) ?>">Courses</a> / <?= e($course['title']) ?></nav>
      <div class="d-flex justify-content-end gap-2 mb-3">
        <button class="btn btn-iga-outline btn-sm" type="button" id="saveDraftBtn">Save Draft</button>
        <button class="btn btn-iga btn-sm" type="button" id="publishBtn">Publish</button>
      </div>

      <form id="courseEditForm">
        <div class="row g-4">
          <div class="col-lg-4">
            <div class="iga-card iga-card-static sticky-top" style="top:90px">
              <h2 class="h6 fw-bold mb-3">Course Details</h2>
              <div class="mb-3">
                <label class="form-label" for="courseTitle">Title</label>
                <input type="text" class="form-control" id="courseTitle" value="<?= e($course['title']) ?>" required />
              </div>
              <div class="mb-3">
                <label class="form-label" for="courseSubtitle">Subtitle</label>
                <input type="text" class="form-control" id="courseSubtitle" value="<?= e(mb_strimwidth((string) ($course['description'] ?? ''), 0, 80, '…')) ?>" />
              </div>
              <div class="mb-3">
                <label class="form-label" for="courseCategory">Category</label>
                <select class="form-select" id="courseCategory">
                  <?php foreach ($categories as $cat): ?>
                  <option value="<?= (int) $cat['id'] ?>"<?= (int) $course['category_id'] === (int) $cat['id'] ? ' selected' : '' ?>><?= e($cat['name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="row g-2 mb-3">
                <div class="col-6">
                  <label class="form-label" for="coursePrice">Price ($)</label>
                  <input type="number" class="form-control" id="coursePrice" value="<?= e((string) $course['price']) ?>" min="0" />
                </div>
                <div class="col-6">
                  <label class="form-label" for="courseLevel">Level</label>
                  <select class="form-select" id="courseLevel">
                    <?php foreach (['beginner', 'intermediate', 'advanced'] as $lvl): ?>
                    <option value="<?= $lvl ?>"<?= ($course['difficulty'] ?? '') === $lvl ? ' selected' : '' ?>><?= ucfirst($lvl) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label">Course format</label>
                <div class="course-format-cards" id="courseFormatCards" role="radiogroup" aria-label="Course format">
                  <?php foreach (['video' => ['Video course', 'Lessons are video-first', 'fa-video'], 'units' => ['Learning units', 'Reading, activities, docs', 'fa-book-open'], 'hybrid' => ['Hybrid', 'Video + units + quizzes', 'fa-layer-group']] as $fmt => $meta): ?>
                  <div class="course-format-card<?= ($course['format'] ?? '') === $fmt ? ' active' : '' ?>" data-format="<?= $fmt ?>" role="radio" tabindex="0" aria-checked="<?= ($course['format'] ?? '') === $fmt ? 'true' : 'false' ?>">
                    <i class="fas <?= $meta[2] ?>"></i>
                    <div class="fmt-title"><?= e($meta[0]) ?></div>
                    <div class="fmt-desc"><?= e($meta[1]) ?></div>
                  </div>
                  <?php endforeach; ?>
                </div>
                <input type="hidden" id="courseFormat" value="<?= e((string) $course['format']) ?>" />
              </div>
              <div class="mb-3">
                <label class="form-label" for="courseDesc">Description</label>
                <textarea class="form-control" id="courseDesc" rows="4"><?= e((string) ($course['description'] ?? '')) ?></textarea>
              </div>
              <div class="mb-3">
                <label class="form-label">Cover Image</label>
                <div class="border rounded-3 p-4 text-center" style="background:linear-gradient(135deg,var(--iga-primary),var(--iga-primary-dark));color:#fff">
                  <i class="fas fa-<?= e($course['thumbnail_icon'] ?? 'book') ?> fa-2x mb-2 opacity-75"></i>
                  <div class="small">Upload cover (demo)</div>
                  <input type="file" class="form-control form-control-sm mt-2" accept="image/*" />
                </div>
              </div>
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="courseFeatured"<?= ($course['status'] ?? '') === 'published' ? ' checked' : '' ?> />
                <label class="form-check-label" for="courseFeatured">Featured on catalog</label>
              </div>
            </div>
          </div>

          <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h2 class="h6 fw-bold mb-0">Chapters &amp; Lessons</h2>
              <button type="button" class="btn btn-iga btn-sm" id="addChapterBtn"><i class="fas fa-plus me-1"></i> Add Chapter</button>
            </div>

            <div id="chaptersContainer">
              <?php if (!$chapters): ?>
              <div class="iga-card iga-card-static"><p class="text-muted mb-0">No chapters yet for this course.</p></div>
              <?php endif; ?>
              <?php foreach ($chapters as $ch):
                  $chapterLessons = $lessonsByChapter[(int) $ch['id']] ?? [];
              ?>
              <div class="chapter-card">
                <div class="chapter-header d-flex justify-content-between align-items-center">
                  <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-grip-vertical drag-handle"></i>
                    <input type="text" class="form-control form-control-sm fw-semibold" value="<?= e($ch['title']) ?>" style="max-width:320px" aria-label="Chapter title" />
                  </div>
                  <div class="d-flex gap-1">
                    <button type="button" class="btn btn-sm btn-iga-outline addLessonBtn"><i class="fas fa-plus"></i> Lesson</button>
                    <button type="button" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                  </div>
                </div>
                <?php foreach ($chapterLessons as $lesson):
                    [$icon, $iconClass] = iga_lesson_icon((string) $lesson['content_type']);
                ?>
                <div class="lesson-row">
                  <i class="fas fa-grip-vertical drag-handle"></i>
                  <i class="fas <?= $icon ?> <?= $iconClass ?>"></i>
                  <input type="text" class="form-control form-control-sm flex-grow-1" value="<?= e($lesson['title']) ?>" aria-label="Lesson title" />
                  <span class="lesson-type-chip"><?= e(iga_lesson_chip($lesson)) ?></span>
                  <button type="button" class="btn btn-sm btn-iga-ghost" data-bs-toggle="modal" data-bs-target="#lessonModal"><i class="fas fa-pen"></i></button>
                </div>
                <?php endforeach; ?>
              </div>
              <?php endforeach; ?>
            </div>

            <div class="iga-card iga-card-static mt-4">
              <h3 class="h6 fw-bold mb-3"><i class="fas fa-wand-magic-sparkles text-success me-2"></i>AI Content Assist</h3>
              <p class="text-muted small mb-3">Generate outlines, lesson plans, or full chapter content with AI.</p>
              <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-iga-outline btn-sm" data-ai-generate="Course Outline">Generate Outline</button>
                <button type="button" class="btn btn-iga-outline btn-sm" data-ai-generate="Lesson Plan">Generate Lesson Plan</button>
                <button type="button" class="btn btn-iga-outline btn-sm" data-ai-generate="Lecture Notes">Generate Notes</button>
              </div>
              <div id="aiOutput" class="ai-panel mt-3 d-none"></div>
            </div>
          </div>
        </div>
      </form>
      <?php endif; ?>

  <div class="modal fade" id="lessonModal" tabindex="-1" aria-labelledby="lessonModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title h5" id="lessonModalLabel">Edit Lesson</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label" for="lessonTitle">Lesson Title</label><input type="text" class="form-control" id="lessonTitle" value="<?= e($course['title'] ?? '') ?>" /></div>
          <div class="mb-3">
            <label class="form-label">Media Type</label>
            <div class="media-type-grid" role="group" aria-label="Media type">
              <div class="media-type-btn active" data-type="video"><i class="fas fa-video"></i>Video</div>
              <div class="media-type-btn" data-type="unit"><i class="fas fa-book-open"></i>Learning unit</div>
              <div class="media-type-btn" data-type="pdf"><i class="fas fa-file-pdf"></i>PDF</div>
              <div class="media-type-btn" data-type="notes"><i class="fas fa-file-lines"></i>Notes</div>
              <div class="media-type-btn" data-type="slides"><i class="fas fa-presentation-screen"></i>Slides</div>
              <div class="media-type-btn" data-type="audio"><i class="fas fa-headphones"></i>Audio</div>
              <div class="media-type-btn" data-type="quiz"><i class="fas fa-clipboard-question"></i>Quiz</div>
              <div class="media-type-btn" data-type="resources"><i class="fas fa-folder-open"></i>Resources</div>
            </div>
          </div>
          <div class="mb-3 d-none" id="unitFields">
            <label class="form-label" for="unitContent">Learning unit content</label>
            <textarea class="form-control" id="unitContent" rows="5" placeholder="Write objectives, reading text, activities…"></textarea>
          </div>
          <div class="mb-3" id="videoFields">
            <label class="form-label" for="videoUrl">Video URL or Upload</label>
            <input type="url" class="form-control mb-2" id="videoUrl" placeholder="https://…" />
            <input type="file" class="form-control" accept="video/*" />
          </div>
          <div class="mb-3"><label class="form-label" for="lessonDesc">Lesson Description</label><textarea class="form-control" id="lessonDesc" rows="3"></textarea></div>
          <div class="form-check"><input class="form-check-input" type="checkbox" id="lessonPreview" checked /><label class="form-check-label" for="lessonPreview">Allow free preview</label></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-iga" data-bs-dismiss="modal">Save Lesson</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.querySelectorAll(".media-type-btn").forEach((btn) => {
      btn.addEventListener("click", () => {
        document.querySelectorAll(".media-type-btn").forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");
        const type = btn.dataset.type;
        document.getElementById("videoFields")?.classList.toggle("d-none", type !== "video" && type !== "audio");
        document.getElementById("unitFields")?.classList.toggle("d-none", type !== "unit" && type !== "notes" && type !== "pdf");
      });
    });
    document.querySelectorAll("#courseFormatCards .course-format-card").forEach((card) => {
      card.addEventListener("click", () => {
        document.querySelectorAll("#courseFormatCards .course-format-card").forEach((c) => {
          c.classList.remove("active");
          c.setAttribute("aria-checked", "false");
        });
        card.classList.add("active");
        card.setAttribute("aria-checked", "true");
        document.getElementById("courseFormat").value = card.dataset.format;
      });
    });
    document.getElementById("saveDraftBtn")?.addEventListener("click", () => IGA.toast("Draft saved", "success"));
    document.getElementById("publishBtn")?.addEventListener("click", () => {
      IGA.confirm("Publish course?", "Students will see all published lessons immediately.").then((r) => {
        if (r.isConfirmed) IGA.toast("Course published!", "success");
      });
    });
    document.getElementById("addChapterBtn")?.addEventListener("click", () => IGA.toast("New chapter added", "success"));
    document.querySelectorAll("[data-ai-generate]").forEach((btn) => {
      btn.addEventListener("click", () => document.getElementById("aiOutput")?.classList.remove("d-none"));
    });
  </script>
<?php iga_portal_end(); ?>
