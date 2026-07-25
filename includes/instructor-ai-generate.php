<?php
/**
 * Demo AI generation for lecturer tools.
 * Produces structured academic HTML; swap body for live LLM later.
 */
declare(strict_types=1);

require_once __DIR__ . '/instructor-ai-catalog.php';

function iga_ai_esc(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function iga_ai_topic(array $input): string
{
    $t = trim((string) ($input['topic'] ?? ''));
    return $t !== '' ? $t : 'Introduction to Data Structures';
}

function iga_ai_feature_list(array $tool, array $selected = []): string
{
    $items = $selected ?: ($tool['features'] ?? []);
    if (!$items) {
        return '';
    }
    $html = '<div class="mb-3"><strong class="small text-muted text-uppercase">Included features</strong><ul class="mb-0 mt-1">';
    foreach ($items as $f) {
        $html .= '<li>' . iga_ai_esc((string) $f) . '</li>';
    }
    return $html . '</ul></div>';
}

/**
 * @return array{html:string,tokens:int,title:string}
 */
function iga_instructor_ai_render(string $toolId, array $input = []): array
{
    $tool = iga_instructor_ai_tool($toolId);
    if (!$tool) {
        return [
            'html' => '<p class="text-danger mb-0">Unknown AI tool.</p>',
            'tokens' => 0,
            'title' => 'Error',
        ];
    }

    $topic = iga_ai_topic($input);
    $level = (string) ($input['level'] ?? 'Undergraduate');
    $duration = (string) ($input['duration'] ?? '12 weeks');
    $standard = (string) ($input['standard'] ?? 'OBE');
    $lang = (string) ($input['lang'] ?? 'Kinyarwanda');
    $student = trim((string) ($input['student'] ?? 'Alex Mugisha'));
    if ($student === '') {
        $student = 'Alex Mugisha';
    }
    $selected = array_values(array_filter((array) ($input['features'] ?? [])));
    $featuresHtml = iga_ai_feature_list($tool, $selected);

    $body = match ($toolId) {
        'course-builder' => iga_ai_tpl_course_builder($topic, $level, $duration, $standard),
        'unit-generator' => iga_ai_tpl_units($topic, (int) ($input['units'] ?? 6)),
        'syllabus' => iga_ai_tpl_syllabus($topic, (int) ($input['credits'] ?? 3), (int) ($input['weeks'] ?? 12)),
        'course-improvement' => iga_ai_tpl_course_improvement($topic),
        'lesson-generator' => iga_ai_tpl_lesson($topic, $level),
        'lesson-plan' => iga_ai_tpl_lesson_plan($topic, $duration),
        'teaching-notes' => iga_ai_tpl_teaching_notes($topic),
        'slides' => iga_ai_tpl_slides($topic, (int) ($input['slides'] ?? 10)),
        'content-generator' => iga_ai_tpl_content($topic, (string) ($input['contentType'] ?? 'Tutorial')),
        'workbook' => iga_ai_tpl_workbook($topic),
        'study-guide' => iga_ai_tpl_study_guide($topic),
        'flashcards' => iga_ai_tpl_flashcards($topic, (int) ($input['count'] ?? 12)),
        'lab-generator' => iga_ai_tpl_lab($topic),
        'assignment-generator' => iga_ai_tpl_assignment($topic, (string) ($input['assignType'] ?? 'Individual')),
        'quiz-generator' => iga_ai_tpl_quiz($topic, (string) ($input['qtype'] ?? 'Mixed'), (int) ($input['count'] ?? 10)),
        'question-bank' => iga_ai_tpl_question_bank($topic, (int) ($input['count'] ?? 25)),
        'exam-paper' => iga_ai_tpl_exam($topic, (string) ($input['examType'] ?? 'Midterm'), $duration),
        'answer-key' => iga_ai_tpl_answer_key($topic),
        'rubric' => iga_ai_tpl_rubric($topic),
        'grading' => iga_ai_tpl_grading($topic),
        'feedback' => iga_ai_tpl_feedback($topic, $student),
        'plagiarism' => iga_ai_tpl_plagiarism((string) ($input['paste'] ?? '')),
        'ai-content-estimate' => iga_ai_tpl_ai_estimate((string) ($input['paste'] ?? '')),
        'assignment-mgmt' => iga_ai_tpl_assignment_mgmt(),
        'student-analytics' => iga_ai_tpl_analytics($topic),
        'learning-recs' => iga_ai_tpl_recs($topic, $student),
        'discussion-assistant' => iga_ai_tpl_discussion((string) ($input['paste'] ?? '')),
        'translation' => iga_ai_tpl_translation($topic, $lang),
        'resource-generator' => iga_ai_tpl_resources($topic),
        'teaching-assistant' => iga_ai_tpl_ta($topic, (string) ($input['assistTask'] ?? 'Announcement')),
        default => '<p>Demo output for <strong>' . iga_ai_esc($tool['label']) . '</strong> on <em>' . iga_ai_esc($topic) . '</em>.</p>',
    };

    $html = '<div class="ai-gen-result">'
        . '<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">'
        . '<div><span class="badge text-bg-success mb-1"><i class="fas fa-wand-magic-sparkles me-1"></i>' . iga_ai_esc($tool['label']) . '</span>'
        . '<h5 class="mb-0">' . iga_ai_esc($topic) . '</h5></div>'
        . '<small class="text-muted">Demo output · connect LLM API for live generation</small></div>'
        . $featuresHtml
        . $body
        . '</div>';

    $tokens = 180 + (int) (strlen(strip_tags($html)) / 4);

    return [
        'html' => $html,
        'tokens' => $tokens,
        'title' => $tool['label'] . ' — ' . $topic,
    ];
}

function iga_ai_tpl_course_builder(string $topic, string $level, string $duration, string $standard): string
{
    $t = iga_ai_esc($topic);
    return <<<HTML
<div class="row g-3">
  <div class="col-md-6">
    <h6>Course description</h6>
    <p>This {$level} course introduces learners to <strong>{$t}</strong>. Students build foundational competence through progressive modules, formative practice, and authentic assessments aligned to {$standard}.</p>
    <h6>Learning outcomes</h6>
    <ol>
      <li>Explain core concepts and vocabulary of {$t}.</li>
      <li>Apply methods to solve authentic problems.</li>
      <li>Analyze trade-offs using Bloom's Analyze/Evaluate levels.</li>
      <li>Create a mini-project demonstrating mastery.</li>
    </ol>
    <h6>Objectives &amp; prerequisites</h6>
    <ul>
      <li><strong>Objectives:</strong> mastery of fundamentals, applied practice, professional communication.</li>
      <li><strong>Prerequisites:</strong> basic algebra / digital literacy; prior intro course recommended.</li>
      <li><strong>Audience:</strong> {$level} students, career switchers, industry upskillers.</li>
      <li><strong>Duration:</strong> {$duration} · ~4 learning hours/week.</li>
    </ul>
  </div>
  <div class="col-md-6">
    <h6>Module roadmap (beginner → advanced)</h6>
    <ol>
      <li>Foundations &amp; vocabulary</li>
      <li>Core techniques</li>
      <li>Applied practice labs</li>
      <li>Case studies &amp; industry scenarios</li>
      <li>Integration project</li>
      <li>Assessment &amp; reflection</li>
    </ol>
    <h6>Competency framework ({$standard})</h6>
    <p class="small">Knowledge · Skills · Attitudes mapped to program outcomes PO1–PO4. Bloom levels: Remember → Create.</p>
    <h6>References &amp; resources</h6>
    <ul class="small">
      <li>Core textbook: <em>Principles of {$t}</em> (latest edition)</li>
      <li>OER: MIT OCW / Coursera companion modules</li>
      <li>Standards docs for {$standard} alignment</li>
    </ul>
    <p class="small mb-0"><strong>Tags:</strong> {$t}, {$level}, {$standard}, active-learning, project-based</p>
  </div>
</div>
HTML;
}

function iga_ai_tpl_units(string $topic, int $units): string
{
    $units = max(3, min(12, $units));
    $t = iga_ai_esc($topic);
    $rows = '';
    for ($i = 1; $i <= $units; $i++) {
        $hrs = 4 + ($i % 3);
        $rows .= "<tr><td>Unit {$i}</td><td>{$t} — Module {$i}</td><td>{$hrs}h</td><td>Quiz + Activity</td><td>CLO" . (($i % 4) + 1) . "</td></tr>";
    }
    return <<<HTML
<p>Generated <strong>{$units}</strong> units for <em>{$t}</em>, ordered from foundational to advanced. Use merge/split actions in Course Edit to refine.</p>
<div class="table-responsive"><table class="table table-sm table-iga mb-3">
<thead><tr><th>#</th><th>Unit title</th><th>Hours</th><th>Assessment</th><th>Maps to</th></tr></thead>
<tbody>{$rows}</tbody></table></div>
<ul class="small mb-0">
  <li><strong>Organize:</strong> sequence follows scaffolded difficulty.</li>
  <li><strong>Prerequisites:</strong> Unit <em>n</em> requires Unit <em>n−1</em>.</li>
  <li><strong>Outcomes:</strong> each unit lists 2–3 measurable verbs (Bloom).</li>
</ul>
HTML;
}

function iga_ai_tpl_syllabus(string $topic, int $credits, int $weeks): string
{
    $t = iga_ai_esc($topic);
    $credits = max(1, min(6, $credits));
    $weeks = max(4, min(16, $weeks));
    return <<<HTML
<h6>Course information</h6>
<ul>
  <li><strong>Title:</strong> {$t}</li>
  <li><strong>Credits:</strong> {$credits} · Contact + independent study breakdown included</li>
  <li><strong>Term length:</strong> {$weeks} weeks</li>
  <li><strong>Instructor:</strong> [Your name] · Office hours: Tue/Thu 14:00–16:00</li>
</ul>
<h6>Weekly schedule (sample)</h6>
<ol class="small">
  <li>Week 1–2: Foundations &amp; diagnostics</li>
  <li>Week 3–5: Core concepts + labs</li>
  <li>Week 6: Midterm checkpoint</li>
  <li>Week 7–10: Applied projects</li>
  <li>Week 11–{$weeks}: Capstone + final assessment</li>
</ol>
<h6>Assessment &amp; grading</h6>
<ul class="small">
  <li>Quizzes 20% · Assignments 30% · Project 25% · Final exam 25%</li>
  <li>Policies: late work (−10%/day), academic integrity, attendance ≥75%</li>
</ul>
<p class="small mb-0">Includes learning resources, required books, references, program-outcome mapping, and credit-hour breakdown ready for department approval.</p>
HTML;
}

function iga_ai_tpl_course_improvement(string $topic): string
{
    $t = iga_ai_esc($topic);
    return <<<HTML
<h6>Improvement recommendations for {$t}</h6>
<ul>
  <li><strong>Missing topics:</strong> ethics/responsible use; industry tooling; accessibility.</li>
  <li><strong>Sequencing:</strong> move applied labs earlier; add a bridging module for weaker cohorts.</li>
  <li><strong>References:</strong> refresh 2 textbooks (pre-2020) with 2024–2026 editions / OER.</li>
  <li><strong>Teaching strategy:</strong> add peer instruction + exit tickets weekly.</li>
  <li><strong>Industry alignment:</strong> invite guest talk; map one assignment to workplace brief.</li>
</ul>
HTML;
}

function iga_ai_tpl_lesson(string $topic, string $level): string
{
    $t = iga_ai_esc($topic);
    return <<<HTML
<h6>Lesson: {$t}</h6>
<p><strong>Objectives:</strong> define key terms; demonstrate one technique; reflect on a misconception.</p>
<h6>Content outline</h6>
<ol>
  <li>Hook / prior knowledge (5 min)</li>
  <li>Concept explanation with examples</li>
  <li>Worked demonstration</li>
  <li>Guided practice (differentiated: beginner / intermediate / advanced prompts)</li>
  <li>Classroom discussion prompts</li>
  <li>Homework + reflection questions</li>
  <li>Conclusion &amp; real-world application</li>
</ol>
<p class="small mb-0">Includes practical activity, optional lab extension, and interactive think-pair-share suitable for {$level} learners.</p>
HTML;
}

function iga_ai_tpl_lesson_plan(string $topic, string $duration): string
{
    $t = iga_ai_esc($topic);
    return <<<HTML
<h6>Lesson plan — {$t}</h6>
<ul>
  <li><strong>Time:</strong> {$duration} (adjustable blocks)</li>
  <li><strong>Materials:</strong> slides, worksheet, projector/LMS, whiteboard</li>
  <li><strong>Methods:</strong> direct instruction → guided practice → independent task</li>
  <li><strong>ICT:</strong> LMS quiz, collaborative doc, optional simulation</li>
</ul>
<table class="table table-sm table-iga">
<thead><tr><th>Block</th><th>Minutes</th><th>Activity</th></tr></thead>
<tbody>
<tr><td>Engage</td><td>10</td><td>Warm-up question + misconception reveal</td></tr>
<tr><td>Explain</td><td>20</td><td>Mini-lecture + visual model</td></tr>
<tr><td>Explore</td><td>25</td><td>Paired practical / discussion</td></tr>
<tr><td>Evaluate</td><td>15</td><td>Exit ticket assessment</td></tr>
<tr><td>Extend</td><td>—</td><td>Homework + reflection</td></tr>
</tbody></table>
<p class="small mb-0">Includes differentiated strategies for struggling and advanced learners.</p>
HTML;
}

function iga_ai_tpl_teaching_notes(string $topic): string
{
    $t = iga_ai_esc($topic);
    return <<<HTML
<div class="row g-3">
  <div class="col-md-6"><h6>Lecture / instructor notes</h6><ul class="small"><li>Key definitions for {$t}</li><li>Talking points &amp; pacing cues</li><li>Board plan / diagram sketch</li></ul></div>
  <div class="col-md-6"><h6>Student &amp; revision notes</h6><ul class="small"><li>1-page summary</li><li>Key concept highlights</li><li>Common misconceptions to avoid</li></ul></div>
</div>
HTML;
}

function iga_ai_tpl_slides(string $topic, int $slides): string
{
    $slides = max(6, min(20, $slides));
    $t = iga_ai_esc($topic);
    $list = '';
    for ($i = 1; $i <= $slides; $i++) {
        $role = $i === 1 ? 'Title / outcomes' : ($i === $slides ? 'Summary & next steps' : "Body concept {$i}");
        $list .= "<li><strong>Slide {$i}:</strong> {$role} · speaker note · suggest diagram/icon · fade animation</li>";
    }
    return "<p>Deck structure for <em>{$t}</em> ({$slides} slides): intro → body → summary.</p><ol class=\"small mb-0\">{$list}</ol>";
}

function iga_ai_tpl_content(string $topic, string $type): string
{
    $t = iga_ai_esc($topic);
    $type = iga_ai_esc($type);
    return <<<HTML
<h6>{$type}: {$t}</h6>
<p>Structured {$type} with introduction, worked examples, exercises, coding/sample scenarios, and industry application section.</p>
<ol class="small mb-0">
  <li>Context &amp; objectives</li>
  <li>Core explanation</li>
  <li>Examples &amp; case study</li>
  <li>Practice exercises</li>
  <li>Further reading</li>
</ol>
HTML;
}

function iga_ai_tpl_workbook(string $topic): string
{
    $t = iga_ai_esc($topic);
    return "<h6>Student workbook — {$t}</h6><ol><li>Guided warm-up</li><li>Step-by-step learning tasks</li><li>Practice exercises (easy → hard)</li><li>Revision section</li><li>Self-assessment checklist</li></ol>";
}

function iga_ai_tpl_study_guide(string $topic): string
{
    $t = iga_ai_esc($topic);
    return "<h6>Exam revision guide — {$t}</h6><ul><li>Topic breakdown</li><li>Key formulas / facts</li><li>Cheat-sheet (1 page)</li><li>Exam tips &amp; common traps</li></ul>";
}

function iga_ai_tpl_flashcards(string $topic, int $count): string
{
    $count = max(5, min(40, $count));
    $t = iga_ai_esc($topic);
    $cards = '';
    for ($i = 1; $i <= min($count, 8); $i++) {
        $cards .= "<tr><td>Q{$i}: What is concept {$i} in {$t}?</td><td>A{$i}: Concise definition + example.</td></tr>";
    }
    return "<p>{$count} cards generated for <em>{$t}</em> (Q&amp;A, terms, formulas). Spaced-repetition ready.</p><div class=\"table-responsive\"><table class=\"table table-sm table-iga mb-0\"><thead><tr><th>Front</th><th>Back</th></tr></thead><tbody>{$cards}</tbody></table></div>";
}

function iga_ai_tpl_lab(string $topic): string
{
    $t = iga_ai_esc($topic);
    return <<<HTML
<h6>Lab / practical — {$t}</h6>
<ol>
  <li><strong>Objective</strong> &amp; materials list</li>
  <li><strong>Safety guidelines</strong></li>
  <li><strong>Step-by-step procedure</strong></li>
  <li><strong>Expected results</strong> &amp; troubleshooting</li>
  <li><strong>Extension project ideas</strong> / workshop variants</li>
</ol>
HTML;
}

function iga_ai_tpl_assignment(string $topic, string $type): string
{
    $t = iga_ai_esc($topic);
    $type = iga_ai_esc($type);
    return <<<HTML
<h6>{$type} assignment — {$t}</h6>
<p><strong>Brief:</strong> Solve a real-world problem related to {$t}. Submit a report (PDF/Word) and optional code/video.</p>
<ul class="small">
  <li>Deliverables, deadline, late policy</li>
  <li>Rubric-linked criteria (clarity, correctness, creativity, integrity)</li>
  <li>Individual / group roles if applicable</li>
</ul>
HTML;
}

function iga_ai_tpl_quiz(string $topic, string $qtype, int $count): string
{
    $t = iga_ai_esc($topic);
    $qtype = iga_ai_esc($qtype);
    $count = max(5, min(50, $count));
    return "<h6>{$qtype} quiz — {$t} ({$count} items)</h6><ol class=\"small\"><li>MCQ with explanation</li><li>True/False + rationale</li><li>Fill-in-the-blank</li><li>Short scenario</li><li>…items continue to {$count}, mixed difficulty, optional timer &amp; shuffle</li></ol>";
}

function iga_ai_tpl_question_bank(string $topic, int $count): string
{
    $t = iga_ai_esc($topic);
    $count = max(10, min(200, $count));
    return "<p>Question bank draft: <strong>{$count}</strong> items on <em>{$t}</em>, tagged by topic, difficulty, and Bloom level. Ready to import into Quizzes.</p>";
}

function iga_ai_tpl_exam(string $topic, string $examType, string $duration): string
{
    $t = iga_ai_esc($topic);
    $examType = iga_ai_esc($examType);
    return <<<HTML
<h6>{$examType} examination — {$t}</h6>
<ul>
  <li><strong>Duration:</strong> {$duration}</li>
  <li>Section A: Objective (40%) · Section B: Structured (40%) · Section C: Applied (20%)</li>
  <li>Difficulty balanced Easy 30% / Medium 50% / Hard 20%</li>
  <li>Includes practical/oral variant prompts</li>
</ul>
HTML;
}

function iga_ai_tpl_answer_key(string $topic): string
{
    $t = iga_ai_esc($topic);
    return "<h6>Answer key &amp; marking guide — {$t}</h6><ul class=\"small\"><li>Correct answers with marks</li><li>Sample model answers</li><li>Step-by-step solutions</li><li>Partial-credit descriptors</li></ul>";
}

function iga_ai_tpl_rubric(string $topic): string
{
    $t = iga_ai_esc($topic);
    return <<<HTML
<h6>Rubric — {$t}</h6>
<table class="table table-sm table-iga mb-0">
<thead><tr><th>Criterion</th><th>Weight</th><th>Excellent</th><th>Adequate</th><th>Needs work</th></tr></thead>
<tbody>
<tr><td>Correctness</td><td>40%</td><td>Fully accurate</td><td>Minor gaps</td><td>Major errors</td></tr>
<tr><td>Explanation</td><td>25%</td><td>Clear &amp; precise</td><td>Mostly clear</td><td>Unclear</td></tr>
<tr><td>Application</td><td>20%</td><td>Strong transfer</td><td>Partial</td><td>Missing</td></tr>
<tr><td>Presentation</td><td>15%</td><td>Professional</td><td>Acceptable</td><td>Poor</td></tr>
</tbody></table>
HTML;
}

function iga_ai_tpl_grading(string $topic): string
{
    $t = iga_ai_esc($topic);
    return <<<HTML
<h6>Grading assistant summary — {$t}</h6>
<ul>
  <li>Objective items auto-scored; open responses AI-suggested (review required)</li>
  <li>Class mean 72% · median 74% · at-risk below 50%: 3 students</li>
  <li>Export: CSV / Excel / PDF gradebook ready</li>
  <li>Regrade workflow: flag item → adjust → notify student</li>
</ul>
HTML;
}

function iga_ai_tpl_feedback(string $topic, string $student): string
{
    $t = iga_ai_esc($topic);
    $s = iga_ai_esc($student);
    return <<<HTML
<blockquote class="border-start border-3 border-success ps-3 mb-0">
  <p><strong>{$s}</strong> — feedback on {$t}</p>
  <p><strong>Strengths:</strong> clear structure and solid use of examples.</p>
  <p><strong>Gaps:</strong> deepen analysis in section 2; cite sources consistently.</p>
  <p class="mb-0"><strong>Next steps:</strong> revise conclusion; complete one extra practice set. Keep going — strong trajectory.</p>
</blockquote>
HTML;
}

function iga_ai_tpl_plagiarism(string $paste): string
{
    $len = strlen(trim($paste));
    $score = $len > 40 ? 18 + ($len % 25) : 12;
    return <<<HTML
<div class="alert alert-warning py-2"><strong>Similarity score:</strong> {$score}% (demo estimate)</div>
<ul class="small">
  <li>Matched phrases highlighted against web + prior cohort corpus (demo)</li>
  <li>Top sources: Wikipedia excerpt · Course notes PDF · Prior submission #1042</li>
  <li>Downloadable report available after live API connection</li>
</ul>
<p class="small text-muted mb-0">Educational demo — not a legal determination of plagiarism.</p>
HTML;
}

function iga_ai_tpl_ai_estimate(string $paste): string
{
    $len = strlen(trim($paste));
    $ai = $len > 20 ? 35 + ($len % 40) : 28;
    $human = 100 - $ai;
    return <<<HTML
<div class="row g-3 text-center">
  <div class="col-6"><div class="stat-card"><div class="stat-value">{$ai}%</div><div class="stat-label">Est. AI-written</div></div></div>
  <div class="col-6"><div class="stat-card"><div class="stat-value">{$human}%</div><div class="stat-label">Est. human-written</div></div></div>
</div>
<p class="small mt-3 mb-0"><strong>Style notes:</strong> sentence uniformity and low burstiness detected (demo). Results are <em>estimates only</em> — use with human judgment.</p>
HTML;
}

function iga_ai_tpl_assignment_mgmt(): string
{
    return <<<HTML
<h6>Assignment management checklist</h6>
<ul class="mb-0">
  <li>Accept PDF, Word, images, source code, video uploads</li>
  <li>Track submissions, deadlines, late flags, resubmissions</li>
  <li>Version history per student file</li>
  <li>Review workflow: Pending → In review → Graded → Returned</li>
  <li>Feedback history + annotation notes</li>
</ul>
<p class="small mt-2 mb-0">Open <strong>Assignments</strong> to manage live submissions for your courses.</p>
HTML;
}

function iga_ai_tpl_analytics(string $topic): string
{
    $t = iga_ai_esc($topic);
    return <<<HTML
<h6>Student analytics insights — {$t}</h6>
<ul>
  <li><strong>Engagement:</strong> 81% weekly active · attendance avg 88%</li>
  <li><strong>Strong topics:</strong> foundations, vocabulary</li>
  <li><strong>Weak topics:</strong> advanced application, timed quizzes</li>
  <li><strong>At risk:</strong> 4 learners (low quiz + late assignments)</li>
  <li><strong>Prediction:</strong> 92% on-track to complete; intervene on weak topic labs</li>
</ul>
HTML;
}

function iga_ai_tpl_recs(string $topic, string $student): string
{
    $t = iga_ai_esc($topic);
    $s = iga_ai_esc($student);
    return "<h6>Personalized path for {$s} — {$t}</h6><ol class=\"small mb-0\"><li>Remedial video + 2 practice exercises</li><li>Revision quiz (adaptive)</li><li>Optional advanced stretch challenge</li><li>OER reading list (3 items)</li></ol>";
}

function iga_ai_tpl_discussion(string $paste): string
{
    $snippet = iga_ai_esc(mb_substr(trim($paste) !== '' ? $paste : 'Students debated recursion vs iteration; 2 questions unanswered about stack frames.', 0, 180));
    return <<<HTML
<h6>Discussion summary</h6>
<p class="small">{$snippet}</p>
<ul class="small mb-0">
  <li><strong>Key points:</strong> trade-offs, performance, readability</li>
  <li><strong>Unanswered:</strong> stack frame visualization — suggested reply drafted</li>
  <li><strong>Suggested instructor response:</strong> post a short diagram + office-hour invite</li>
</ul>
HTML;
}

function iga_ai_tpl_translation(string $topic, string $lang): string
{
    $t = iga_ai_esc($topic);
    $lang = iga_ai_esc($lang);
    return "<h6>Translation preview → {$lang}</h6><p>Sample announcement / lesson excerpt for <em>{$t}</em> translated to <strong>{$lang}</strong> (demo). Full lessons, notes, assignments, exams, slides, and discussions supported.</p>";
}

function iga_ai_tpl_resources(string $topic): string
{
    $t = iga_ai_esc($topic);
    return <<<HTML
<h6>Resource pack — {$t}</h6>
<ul class="small mb-0">
  <li>Reading list (5) · Bibliography (APA)</li>
  <li>OER textbooks &amp; open lecture notes</li>
  <li>YouTube learning playlist suggestions</li>
  <li>Practice sites &amp; research papers (DOI placeholders)</li>
  <li>External course links for enrichment</li>
</ul>
HTML;
}

function iga_ai_tpl_ta(string $topic, string $task): string
{
    $t = iga_ai_esc($topic);
    $task = iga_ai_esc($task);
    return <<<HTML
<h6>Teaching assistant — {$task}</h6>
<p><strong>Draft for {$t}:</strong></p>
<pre class="bg-light border rounded p-3 small mb-2" style="white-space:pre-wrap">Hello class,

This week we focus on {$t}. Please complete the prep quiz before Thursday's session and bring one question for discussion.

Office hours: Tue 14:00–16:00.
— Your instructor</pre>
<ul class="small mb-0">
  <li>Also ready: FAQ set, email reply templates, revision session agenda, end-of-course review outline</li>
</ul>
HTML;
}
