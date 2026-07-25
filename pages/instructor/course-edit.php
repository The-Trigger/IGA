<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = iga_require_login('instructor');
$igaCurrent = 'course-edit.php';
$iid = (int) $user['id'];
$pdo = iga_db();

$courseId = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['course_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    $courseId = (int) ($_POST['course_id'] ?? 0);
    $owned = iga_instructor_course($courseId, $iid);
    if (!$owned) {
        iga_flash('error', 'Course not found.');
        iga_redirect_instructor('pages/instructor/courses.php');
    }

    if ($action === 'save' || $action === 'publish') {
        $title = trim((string) ($_POST['title'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $categoryId = (int) ($_POST['category_id'] ?? 0) ?: null;
        $price = max(0, (float) ($_POST['price'] ?? 0));
        $difficulty = (string) ($_POST['difficulty'] ?? 'beginner');
        $format = (string) ($_POST['format'] ?? 'hybrid');
        if (!in_array($difficulty, ['beginner', 'intermediate', 'advanced'], true)) {
            $difficulty = 'beginner';
        }
        if (!in_array($format, ['video', 'units', 'hybrid', 'live'], true)) {
            $format = 'hybrid';
        }
        if ($title === '') {
            iga_flash('error', 'Title is required.');
            iga_redirect_instructor('pages/instructor/course-edit.php', ['id' => $courseId]);
        }
        $slug = iga_unique_course_slug(iga_slugify($title), $courseId);
        $status = $action === 'publish' ? 'published' : 'draft';
        // Keep pending if already pending and saving as draft-like save without publish
        if ($action === 'save' && ($owned['status'] ?? '') === 'pending') {
            $status = 'pending';
        }
        $pdo->prepare(
            'UPDATE courses SET category_id=?, title=?, slug=?, description=?, format=?, difficulty=?, price=?, status=?
             WHERE id=? AND instructor_id=?'
        )->execute([
            $categoryId,
            $title,
            $slug,
            $description !== '' ? $description : null,
            $format,
            $difficulty,
            $price,
            $status,
            $courseId,
            $iid,
        ]);
        iga_flash('success', $action === 'publish' ? 'Course published.' : 'Draft saved.');
        iga_redirect_instructor('pages/instructor/course-edit.php', ['id' => $courseId]);
    }

    if ($action === 'add_chapter') {
        $title = trim((string) ($_POST['chapter_title'] ?? ''));
        if ($title === '') {
            $title = 'New chapter';
        }
        $maxOrder = (int) iga_fetch_one(
            'SELECT COALESCE(MAX(sort_order), 0) AS m FROM chapters WHERE course_id = ?',
            [$courseId]
        )['m'];
        $pdo->prepare('INSERT INTO chapters (course_id, title, sort_order) VALUES (?, ?, ?)')
            ->execute([$courseId, $title, $maxOrder + 1]);
        iga_flash('success', 'Chapter added.');
        iga_redirect_instructor('pages/instructor/course-edit.php', ['id' => $courseId]);
    }

    if ($action === 'rename_chapter') {
        $chapterId = (int) ($_POST['chapter_id'] ?? 0);
        $title = trim((string) ($_POST['chapter_title'] ?? ''));
        $ch = iga_fetch_one('SELECT id FROM chapters WHERE id = ? AND course_id = ?', [$chapterId, $courseId]);
        if ($ch && $title !== '') {
            $pdo->prepare('UPDATE chapters SET title = ? WHERE id = ?')->execute([$title, $chapterId]);
            iga_flash('success', 'Chapter updated.');
        }
        iga_redirect_instructor('pages/instructor/course-edit.php', ['id' => $courseId]);
    }

    if ($action === 'delete_chapter') {
        $chapterId = (int) ($_POST['chapter_id'] ?? 0);
        $ch = iga_fetch_one('SELECT id FROM chapters WHERE id = ? AND course_id = ?', [$chapterId, $courseId]);
        if ($ch) {
            $pdo->prepare('DELETE FROM chapters WHERE id = ?')->execute([$chapterId]);
            iga_flash('success', 'Chapter deleted.');
        }
        iga_redirect_instructor('pages/instructor/course-edit.php', ['id' => $courseId]);
    }

    if ($action === 'save_lesson') {
        $lessonId = (int) ($_POST['lesson_id'] ?? 0);
        $chapterId = (int) ($_POST['chapter_id'] ?? 0) ?: null;
        $title = trim((string) ($_POST['lesson_title'] ?? ''));
        $body = trim((string) ($_POST['lesson_body'] ?? ''));
        $videoUrl = trim((string) ($_POST['video_url'] ?? ''));
        $uiType = (string) ($_POST['content_type'] ?? 'video');
        $contentType = iga_map_lesson_content_type($uiType);
        if ($title === '') {
            iga_flash('error', 'Lesson title is required.');
            iga_redirect_instructor('pages/instructor/course-edit.php', ['id' => $courseId]);
        }
        if ($chapterId) {
            $ch = iga_fetch_one('SELECT id FROM chapters WHERE id = ? AND course_id = ?', [$chapterId, $courseId]);
            if (!$ch) {
                $chapterId = null;
            }
        }
        $descPart = trim((string) ($_POST['lesson_description'] ?? ''));
        $fullBody = trim($body . ($descPart !== '' ? "\n\n" . $descPart : ''));
        if ($lessonId > 0) {
            $existing = iga_fetch_one('SELECT id FROM lessons WHERE id = ? AND course_id = ?', [$lessonId, $courseId]);
            if (!$existing) {
                iga_flash('error', 'Lesson not found.');
                iga_redirect_instructor('pages/instructor/course-edit.php', ['id' => $courseId]);
            }
            $pdo->prepare(
                'UPDATE lessons SET chapter_id=?, title=?, content_type=?, video_url=?, body=? WHERE id=? AND course_id=?'
            )->execute([
                $chapterId,
                $title,
                $contentType,
                $videoUrl !== '' ? $videoUrl : null,
                $fullBody !== '' ? $fullBody : null,
                $lessonId,
                $courseId,
            ]);
            iga_flash('success', 'Lesson updated.');
        } else {
            $maxOrder = (int) iga_fetch_one(
                'SELECT COALESCE(MAX(sort_order), 0) AS m FROM lessons WHERE course_id = ? AND ' . ($chapterId ? 'chapter_id = ?' : 'chapter_id IS NULL'),
                $chapterId ? [$courseId, $chapterId] : [$courseId]
            )['m'];
            $pdo->prepare(
                'INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, video_url, body)
                 VALUES (?, ?, ?, ?, 15, ?, ?, ?)'
            )->execute([
                $courseId,
                $chapterId,
                $title,
                $maxOrder + 1,
                $contentType,
                $videoUrl !== '' ? $videoUrl : null,
                $fullBody !== '' ? $fullBody : null,
            ]);
            iga_flash('success', 'Lesson created.');
        }
        iga_redirect_instructor('pages/instructor/course-edit.php', ['id' => $courseId]);
    }

    if ($action === 'delete_lesson') {
        $lessonId = (int) ($_POST['lesson_id'] ?? 0);
        $existing = iga_fetch_one('SELECT id FROM lessons WHERE id = ? AND course_id = ?', [$lessonId, $courseId]);
        if ($existing) {
            $pdo->prepare('DELETE FROM lessons WHERE id = ?')->execute([$lessonId]);
            iga_flash('success', 'Lesson deleted.');
        }
        iga_redirect_instructor('pages/instructor/course-edit.php', ['id' => $courseId]);
    }

    iga_flash('error', 'Unknown action.');
    iga_redirect_instructor('pages/instructor/course-edit.php', ['id' => $courseId]);
}

$courses = iga_fetch_all(
    'SELECT id FROM courses WHERE instructor_id = ? ORDER BY id ASC',
    [$iid]
);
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

$flashSuccess = iga_flash('success');
$flashError = iga_flash('error');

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
  .chapter-header { background:var(--iga-bg-muted); padding:.85rem 1rem; border-radius:var(--iga-radius) var(--iga-radius) 0 0; }
  .lesson-row { padding:.75rem 1rem; border-top:1px solid var(--iga-border); display:flex; align-items:center; gap:.75rem; }
  .lesson-row:hover { background:var(--iga-bg-soft); }
  .drag-handle { color:var(--iga-text-muted); cursor:grab; }
  .media-type-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(100px,1fr)); gap:.5rem; }
  .media-type-btn { border:2px solid var(--iga-border); border-radius:10px; padding:.75rem .5rem; text-align:center; cursor:pointer; background:var(--iga-surface); transition:all .2s; }
  .media-type-btn:hover, .media-type-btn.active { border-color:var(--iga-primary); background:var(--iga-primary-light); }
  .media-type-btn i { display:block; font-size:1.25rem; margin-bottom:.25rem; color:var(--iga-primary); }
</style>

      <?php if ($flashSuccess): ?><div class="alert alert-success border-0"><?= e($flashSuccess) ?></div><?php endif; ?>
      <?php if ($flashError): ?><div class="alert alert-danger border-0"><?= e($flashError) ?></div><?php endif; ?>

      <?php if (!$course): ?>
      <div class="alert alert-warning">No courses found. <a href="<?= e(iga_url('pages/instructor/courses.php')) ?>">Create a course</a> first.</div>
      <?php else: ?>
      <nav class="breadcrumb-dash mb-3" aria-label="Breadcrumb"><a href="<?= e(iga_url('pages/instructor/courses.php')) ?>">Courses</a> / <?= e($course['title']) ?></nav>

      <form method="post" id="courseEditForm">
        <input type="hidden" name="course_id" value="<?= (int) $courseId ?>" />
        <input type="hidden" name="action" id="courseFormAction" value="save" />
        <div class="d-flex justify-content-end gap-2 mb-3">
          <button class="btn btn-iga-outline btn-sm" type="submit" name="action" value="save">Save Draft</button>
          <button class="btn btn-iga btn-sm" type="submit" name="action" value="publish" onclick="return confirm('Publish this course? Students will see published lessons immediately.');">Publish</button>
        </div>

        <div class="row g-4">
          <div class="col-lg-4">
            <div class="iga-card iga-card-static sticky-top" style="top:90px">
              <h2 class="h6 fw-bold mb-3">Course Details</h2>
              <div class="mb-3">
                <label class="form-label" for="courseTitle">Title</label>
                <input type="text" class="form-control" id="courseTitle" name="title" value="<?= e($course['title']) ?>" required />
              </div>
              <div class="mb-3">
                <label class="form-label" for="courseCategory">Category</label>
                <select class="form-select" id="courseCategory" name="category_id">
                  <?php foreach ($categories as $cat): ?>
                  <option value="<?= (int) $cat['id'] ?>"<?= (int) $course['category_id'] === (int) $cat['id'] ? ' selected' : '' ?>><?= e($cat['name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="row g-2 mb-3">
                <div class="col-6">
                  <label class="form-label" for="coursePrice">Price ($)</label>
                  <input type="number" class="form-control" id="coursePrice" name="price" value="<?= e((string) $course['price']) ?>" min="0" step="0.01" />
                </div>
                <div class="col-6">
                  <label class="form-label" for="courseLevel">Level</label>
                  <select class="form-select" id="courseLevel" name="difficulty">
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
                <input type="hidden" id="courseFormat" name="format" value="<?= e((string) $course['format']) ?>" />
              </div>
              <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center">
                  <label class="form-label mb-0" for="courseDesc">Description</label>
                  <button type="button" class="btn btn-iga-ghost btn-sm" data-ai-tool="course-builder" data-ai-topic-from="#courseTitle" data-ai-target="#courseDesc">
                    <i class="fas fa-wand-magic-sparkles me-1"></i>AI write
                  </button>
                </div>
                <textarea class="form-control mt-1" id="courseDesc" name="description" rows="4"><?= e((string) ($course['description'] ?? '')) ?></textarea>
              </div>
              <div class="mb-0">
                <span class="badge <?= iga_status_badge_class((string) $course['status']) ?>"><?= e(ucfirst((string) $course['status'])) ?></span>
              </div>
            </div>
          </div>

          <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h2 class="h6 fw-bold mb-0">Chapters &amp; Lessons</h2>
            </div>
      </form>

            <form method="post" class="mb-3 d-flex gap-2">
              <input type="hidden" name="course_id" value="<?= (int) $courseId ?>" />
              <input type="hidden" name="action" value="add_chapter" />
              <input type="text" class="form-control form-control-sm" name="chapter_title" placeholder="New chapter title" required style="max-width:280px" />
              <button type="submit" class="btn btn-iga btn-sm"><i class="fas fa-plus me-1"></i> Add Chapter</button>
            </form>

            <div id="chaptersContainer">
              <?php if (!$chapters): ?>
              <div class="iga-card iga-card-static"><p class="text-muted mb-0">No chapters yet for this course.</p></div>
              <?php endif; ?>
              <?php foreach ($chapters as $ch):
                  $chapterLessons = $lessonsByChapter[(int) $ch['id']] ?? [];
              ?>
              <div class="chapter-card">
                <div class="chapter-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                  <form method="post" class="d-flex align-items-center gap-2 flex-grow-1">
                    <input type="hidden" name="course_id" value="<?= (int) $courseId ?>" />
                    <input type="hidden" name="action" value="rename_chapter" />
                    <input type="hidden" name="chapter_id" value="<?= (int) $ch['id'] ?>" />
                    <i class="fas fa-grip-vertical drag-handle"></i>
                    <input type="text" class="form-control form-control-sm fw-semibold" name="chapter_title" value="<?= e($ch['title']) ?>" style="max-width:320px" aria-label="Chapter title" required />
                    <button type="submit" class="btn btn-sm btn-iga-ghost" title="Save chapter title"><i class="fas fa-check"></i></button>
                  </form>
                  <div class="d-flex gap-1">
                    <button type="button" class="btn btn-sm btn-iga-outline"
                      data-bs-toggle="modal" data-bs-target="#lessonModal"
                      data-lesson-id="0"
                      data-chapter-id="<?= (int) $ch['id'] ?>"
                      data-lesson-title=""
                      data-lesson-body=""
                      data-video-url=""
                      data-content-type="video"><i class="fas fa-plus"></i> Lesson</button>
                    <form method="post" onsubmit="return confirm('Delete this chapter and its lessons?');">
                      <input type="hidden" name="course_id" value="<?= (int) $courseId ?>" />
                      <input type="hidden" name="action" value="delete_chapter" />
                      <input type="hidden" name="chapter_id" value="<?= (int) $ch['id'] ?>" />
                      <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                    </form>
                  </div>
                </div>
                <?php foreach ($chapterLessons as $lesson):
                    [$icon, $iconClass] = iga_lesson_icon((string) $lesson['content_type']);
                ?>
                <div class="lesson-row">
                  <i class="fas fa-grip-vertical drag-handle"></i>
                  <i class="fas <?= $icon ?> <?= $iconClass ?>"></i>
                  <span class="flex-grow-1 fw-semibold small"><?= e($lesson['title']) ?></span>
                  <span class="lesson-type-chip"><?= e(iga_lesson_chip($lesson)) ?></span>
                  <button type="button" class="btn btn-sm btn-iga-ghost"
                    data-bs-toggle="modal" data-bs-target="#lessonModal"
                    data-lesson-id="<?= (int) $lesson['id'] ?>"
                    data-chapter-id="<?= (int) $ch['id'] ?>"
                    data-lesson-title="<?= e($lesson['title']) ?>"
                    data-lesson-body="<?= e((string) ($lesson['body'] ?? '')) ?>"
                    data-video-url="<?= e((string) ($lesson['video_url'] ?? '')) ?>"
                    data-content-type="<?= e((string) $lesson['content_type']) ?>"><i class="fas fa-pen"></i></button>
                  <form method="post" onsubmit="return confirm('Delete this lesson?');">
                    <input type="hidden" name="course_id" value="<?= (int) $courseId ?>" />
                    <input type="hidden" name="action" value="delete_lesson" />
                    <input type="hidden" name="lesson_id" value="<?= (int) $lesson['id'] ?>" />
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                  </form>
                </div>
                <?php endforeach; ?>
              </div>
              <?php endforeach; ?>
            </div>

            <div class="iga-card iga-card-static mt-4">
              <h3 class="h6 fw-bold mb-3"><i class="fas fa-wand-magic-sparkles text-success me-2"></i>AI Content Assist</h3>
              <p class="text-muted small mb-3">Generate course materials here, then insert into the description field and click Save Draft to persist.</p>
              <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-iga btn-sm" data-ai-tool="course-builder" data-ai-topic-from="#courseTitle" data-ai-target="#courseDesc">Build full course</button>
                <button type="button" class="btn btn-iga-outline btn-sm" data-ai-tool="unit-generator" data-ai-topic-from="#courseTitle">Generate units</button>
                <button type="button" class="btn btn-iga-outline btn-sm" data-ai-tool="lesson-generator" data-ai-topic-from="#courseTitle">Generate lesson</button>
                <button type="button" class="btn btn-iga-outline btn-sm" data-ai-tool="lesson-plan" data-ai-topic-from="#courseTitle">Lesson plan</button>
                <button type="button" class="btn btn-iga-outline btn-sm" data-ai-tool="teaching-notes" data-ai-topic-from="#courseTitle">Teaching notes</button>
                <button type="button" class="btn btn-iga-outline btn-sm" data-ai-tool="syllabus" data-ai-topic-from="#courseTitle">Syllabus</button>
                <button type="button" class="btn btn-iga-outline btn-sm" data-ai-tool="slides" data-ai-topic-from="#courseTitle">Slides</button>
                <button type="button" class="btn btn-iga-outline btn-sm" data-ai-tool="course-improvement" data-ai-topic-from="#courseTitle">Improve course</button>
              </div>
              <div id="aiOutput" class="ai-panel mt-3 d-none"></div>
            </div>
          </div>
        </div>
      <?php endif; ?>

  <div class="modal fade" id="lessonModal" tabindex="-1" aria-labelledby="lessonModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form method="post">
          <input type="hidden" name="course_id" value="<?= (int) $courseId ?>" />
          <input type="hidden" name="action" value="save_lesson" />
          <input type="hidden" name="lesson_id" id="lessonId" value="0" />
          <input type="hidden" name="chapter_id" id="lessonChapterId" value="" />
          <input type="hidden" name="content_type" id="lessonContentType" value="video" />
          <div class="modal-header">
            <h2 class="modal-title h5" id="lessonModalLabel">Edit Lesson</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3"><label class="form-label" for="lessonTitle">Lesson Title</label><input type="text" class="form-control" id="lessonTitle" name="lesson_title" required /></div>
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
              <div class="d-flex justify-content-between align-items-center">
                <label class="form-label mb-0" for="unitContent">Learning unit content</label>
                <button type="button" class="btn btn-iga-ghost btn-sm" data-ai-tool="lesson-generator" data-ai-topic-from="#lessonTitle" data-ai-target="#unitContent">
                  <i class="fas fa-wand-magic-sparkles me-1"></i>AI generate
                </button>
              </div>
              <textarea class="form-control mt-1" id="unitContent" name="lesson_body" rows="5" placeholder="Write objectives, reading text, activities…"></textarea>
            </div>
            <div class="mb-3" id="videoFields">
              <label class="form-label" for="videoUrl">Video URL</label>
              <input type="url" class="form-control" id="videoUrl" name="video_url" placeholder="https://…" />
            </div>
            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center">
                <label class="form-label mb-0" for="lessonDesc">Lesson Description</label>
                <button type="button" class="btn btn-iga-ghost btn-sm" data-ai-tool="lesson-plan" data-ai-topic-from="#lessonTitle" data-ai-target="#lessonDesc">
                  <i class="fas fa-wand-magic-sparkles me-1"></i>AI draft
                </button>
              </div>
              <textarea class="form-control mt-1" id="lessonDesc" name="lesson_description" rows="3"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-iga">Save Lesson</button>
          </div>
        </form>
      </div>
    </div>
  </div>

<?php
ob_start();
?>
  <script>
    function setMediaType(type) {
      document.querySelectorAll(".media-type-btn").forEach((b) => b.classList.toggle("active", b.dataset.type === type));
      document.getElementById("lessonContentType").value = type;
      document.getElementById("videoFields")?.classList.toggle("d-none", type !== "video" && type !== "audio");
      document.getElementById("unitFields")?.classList.toggle("d-none", type !== "unit" && type !== "notes" && type !== "pdf" && type !== "slides" && type !== "resources" && type !== "text");
    }
    document.querySelectorAll(".media-type-btn").forEach((btn) => {
      btn.addEventListener("click", () => setMediaType(btn.dataset.type));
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
    document.getElementById("lessonModal")?.addEventListener("show.bs.modal", (ev) => {
      const btn = ev.relatedTarget;
      if (!btn) return;
      const type = btn.getAttribute("data-content-type") || "video";
      const uiType = type === "text" ? "unit" : type;
      document.getElementById("lessonId").value = btn.getAttribute("data-lesson-id") || "0";
      document.getElementById("lessonChapterId").value = btn.getAttribute("data-chapter-id") || "";
      document.getElementById("lessonTitle").value = btn.getAttribute("data-lesson-title") || "";
      document.getElementById("unitContent").value = btn.getAttribute("data-lesson-body") || "";
      document.getElementById("videoUrl").value = btn.getAttribute("data-video-url") || "";
      document.getElementById("lessonDesc").value = "";
      document.getElementById("lessonModalLabel").textContent = (btn.getAttribute("data-lesson-id") || "0") === "0" ? "Add Lesson" : "Edit Lesson";
      setMediaType(uiType);
    });
  </script>
<?php
$GLOBALS['inlineFooterScripts'] = ob_get_clean();
iga_portal_end();
?>
