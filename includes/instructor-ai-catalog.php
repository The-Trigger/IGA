<?php
/**
 * Lecturer AI Tools catalog — IGA Instructor Portal.
 * Each tool: id, label, icon, category, blurb, features[], template.
 */
declare(strict_types=1);

function iga_instructor_ai_categories(): array
{
    return [
        'curriculum'   => ['label' => 'Curriculum & Course Design', 'icon' => 'fa-sitemap'],
        'lessons'      => ['label' => 'Lessons & Teaching Materials', 'icon' => 'fa-chalkboard-user'],
        'assessment'   => ['label' => 'Assessment & Exams', 'icon' => 'fa-clipboard-list'],
        'grading'      => ['label' => 'Grading, Feedback & Integrity', 'icon' => 'fa-clipboard-check'],
        'analytics'    => ['label' => 'Analytics & Recommendations', 'icon' => 'fa-chart-line'],
        'assistant'    => ['label' => 'Teaching Assistant & Resources', 'icon' => 'fa-robot'],
    ];
}

function iga_instructor_ai_tools(): array
{
    return [
        // —— Curriculum ——
        [
            'id' => 'course-builder',
            'label' => 'AI Course Builder',
            'icon' => 'fa-graduation-cap',
            'category' => 'curriculum',
            'blurb' => 'Generate a complete academic course from a title.',
            'features' => [
                'Complete course from title', 'Course description', 'Learning outcomes', 'Course objectives',
                'Prerequisites', 'Target audience', 'Course duration', 'Course roadmap',
                'Competency framework', 'Textbooks & references', 'Online resources', 'Tags & keywords',
                'Modules structure (beginner → advanced)', "Bloom's Taxonomy alignment", 'CBET / OBE standards',
            ],
            'fields' => ['topic', 'level', 'duration', 'standard'],
            'link' => null,
        ],
        [
            'id' => 'unit-generator',
            'label' => 'AI Unit Generator',
            'icon' => 'fa-layer-group',
            'category' => 'curriculum',
            'blurb' => 'Generate and organize course units or chapters.',
            'features' => [
                'Course units', 'Unit titles', 'Unit descriptions', 'Logical organization',
                'Rearrange / merge / split units', 'Learning hours estimate', 'Unit outcomes',
                'Unit prerequisites', 'Unit assessments', 'Map to course outcomes',
            ],
            'fields' => ['topic', 'units'],
            'link' => null,
        ],
        [
            'id' => 'syllabus',
            'label' => 'AI Syllabus Generator',
            'icon' => 'fa-list-check',
            'category' => 'curriculum',
            'blurb' => 'Produce a complete academic syllabus package.',
            'features' => [
                'Course information', 'Instructor information', 'Course description', 'Learning outcomes',
                'Weekly schedule', 'Assessment methods', 'Learning resources', 'Required books',
                'References', 'Academic policies', 'Grading criteria', 'Program outcomes mapping',
                'Credit hours breakdown',
            ],
            'fields' => ['topic', 'credits', 'weeks'],
            'link' => null,
        ],
        [
            'id' => 'course-improvement',
            'label' => 'AI Course Improvement',
            'icon' => 'fa-arrows-rotate',
            'category' => 'curriculum',
            'blurb' => 'Analyze a course and recommend curriculum upgrades.',
            'features' => [
                'Missing topics', 'Better sequencing', 'Updated references', 'Curriculum improvements',
                'Teaching strategy improvements', 'Industry alignment updates',
            ],
            'fields' => ['topic'],
            'link' => null,
        ],

        // —— Lessons & materials ——
        [
            'id' => 'lesson-generator',
            'label' => 'AI Lesson Generator',
            'icon' => 'fa-book-open',
            'category' => 'lessons',
            'blurb' => 'Generate full lessons inside each unit.',
            'features' => [
                'Lesson titles', 'Lesson objectives', 'Lesson content', 'Summaries', 'Notes', 'Examples',
                'Practical activities', 'Classroom discussions', 'Laboratory activities', 'Demonstrations',
                'Homework', 'Reflection questions', 'Conclusions', 'Real-world applications',
                'Differentiated learning', 'Interactive activities',
            ],
            'fields' => ['topic', 'level'],
            'link' => null,
        ],
        [
            'id' => 'lesson-plan',
            'label' => 'AI Lesson Plan Generator',
            'icon' => 'fa-calendar-day',
            'category' => 'lessons',
            'blurb' => 'Professional timed lesson plans for class delivery.',
            'features' => [
                'Lesson title', 'Learning objectives', 'Required materials', 'Teaching methods',
                'Learning activities', 'Classroom activities', 'Practical activities', 'Assessment',
                'Homework', 'Time allocation', 'Reflection', 'Differentiated instruction', 'ICT integration',
            ],
            'fields' => ['topic', 'duration'],
            'link' => null,
        ],
        [
            'id' => 'teaching-notes',
            'label' => 'AI Teaching Notes',
            'icon' => 'fa-sticky-note',
            'category' => 'lessons',
            'blurb' => 'Lecture, instructor, and student notes packs.',
            'features' => [
                'Lecture notes', 'Instructor notes', 'Student notes', 'Summary notes',
                'Revision notes', 'Key concept highlights', 'Common misconceptions',
            ],
            'fields' => ['topic'],
            'link' => null,
        ],
        [
            'id' => 'slides',
            'label' => 'AI Slide Generator',
            'icon' => 'fa-presentation-screen',
            'category' => 'lessons',
            'blurb' => 'Slide decks with speaker notes and visual cues.',
            'features' => [
                'PowerPoint-ready structure', 'Intro → body → summary', 'Speaker notes',
                'Visual suggestions', 'Diagrams and charts', 'Animation suggestions',
            ],
            'fields' => ['topic', 'slides'],
            'link' => null,
        ],
        [
            'id' => 'content-generator',
            'label' => 'AI Content Generator',
            'icon' => 'fa-file-pen',
            'category' => 'lessons',
            'blurb' => 'Articles, manuals, tutorials, and case studies.',
            'features' => [
                'Articles', 'Books / eBooks outlines', 'Manuals', 'Tutorials', 'Guides',
                'Case studies', 'Examples', 'Exercises', 'Coding examples',
                'Real-life scenarios', 'Industry applications',
            ],
            'fields' => ['topic', 'contentType'],
            'link' => null,
        ],
        [
            'id' => 'workbook',
            'label' => 'AI Workbook Generator',
            'icon' => 'fa-book',
            'category' => 'lessons',
            'blurb' => 'Student workbooks with guided practice.',
            'features' => [
                'Student workbooks', 'Practice exercises', 'Guided activities',
                'Step-by-step tasks', 'Revision sections', 'Self-assessment sections',
            ],
            'fields' => ['topic'],
            'link' => null,
        ],
        [
            'id' => 'study-guide',
            'label' => 'AI Study Guide Generator',
            'icon' => 'fa-graduation-cap',
            'category' => 'lessons',
            'blurb' => 'Exam revision guides and cheat sheets.',
            'features' => [
                'Exam revision guides', 'Key topic summaries', 'Important formulas',
                'Cheat sheets', 'Topic breakdowns', 'Exam tips',
            ],
            'fields' => ['topic'],
            'link' => null,
        ],
        [
            'id' => 'flashcards',
            'label' => 'AI Flashcard Generator',
            'icon' => 'fa-clone',
            'category' => 'lessons',
            'blurb' => 'Q&A, terms, and spaced-repetition decks.',
            'features' => [
                'Question-answer flashcards', 'Key term flashcards', 'Formula flashcards',
                'Spaced repetition sets', 'Topic-based decks',
            ],
            'fields' => ['topic', 'count'],
            'link' => null,
        ],
        [
            'id' => 'lab-generator',
            'label' => 'AI Practical Lab Generator',
            'icon' => 'fa-flask',
            'category' => 'lessons',
            'blurb' => 'Labs, workshops, experiments, and projects.',
            'features' => [
                'Laboratory exercises', 'Practical activities', 'Workshop activities',
                'Experiments', 'Project ideas', 'Step-by-step instructions',
                'Safety guidelines', 'Expected results',
            ],
            'fields' => ['topic'],
            'link' => null,
        ],

        // —— Assessment ——
        [
            'id' => 'assignment-generator',
            'label' => 'AI Assignment Generator',
            'icon' => 'fa-tasks',
            'category' => 'assessment',
            'blurb' => 'Individual, group, research, and project assignments.',
            'features' => [
                'Individual assignments', 'Group assignments', 'Research assignments',
                'Practical assignments', 'Coding assignments', 'Case studies',
                'Project-based learning', 'Rubric-based assignments', 'Real-world problems',
            ],
            'fields' => ['topic', 'assignType'],
            'link' => 'pages/instructor/assignments.php',
        ],
        [
            'id' => 'quiz-generator',
            'label' => 'AI Quiz Generator',
            'icon' => 'fa-circle-question',
            'category' => 'assessment',
            'blurb' => 'MCQ, T/F, matching, essay, coding, adaptive quizzes.',
            'features' => [
                'Multiple Choice', 'True or False', 'Matching', 'Fill in the Blank',
                'Essay', 'Coding', 'Scenario-based', 'Timed quizzes',
                'Randomized quizzes', 'Adaptive difficulty', 'Explanations',
            ],
            'fields' => ['topic', 'qtype', 'count'],
            'link' => 'pages/instructor/quizzes.php',
        ],
        [
            'id' => 'question-bank',
            'label' => 'AI Question Bank Generator',
            'icon' => 'fa-database',
            'category' => 'assessment',
            'blurb' => 'Large topic- and difficulty-tagged question pools.',
            'features' => [
                'Large question banks', 'By topic', 'By difficulty', 'Randomized pools',
                "Bloom's Taxonomy aligned", 'Exam-ready pools',
            ],
            'fields' => ['topic', 'count'],
            'link' => 'pages/instructor/quizzes.php',
        ],
        [
            'id' => 'exam-paper',
            'label' => 'AI Exam Paper Generator',
            'icon' => 'fa-file-invoice',
            'category' => 'assessment',
            'blurb' => 'Midterms, finals, practical and oral exam papers.',
            'features' => [
                'Midterm exams', 'Final exams', 'Practical exams', 'Oral examinations',
                'Semester examinations', 'Standardized formats', 'Time-based structure',
                'Difficulty-balanced papers',
            ],
            'fields' => ['topic', 'examType', 'duration'],
            'link' => 'pages/instructor/quizzes.php',
        ],
        [
            'id' => 'answer-key',
            'label' => 'AI Answer Key Generator',
            'icon' => 'fa-key',
            'category' => 'assessment',
            'blurb' => 'Keys, marking guides, sample answers, solutions.',
            'features' => [
                'Correct answers', 'Marking guide', 'Sample answers', 'Rubrics',
                'Step-by-step solutions', 'Explanations',
            ],
            'fields' => ['topic'],
            'link' => null,
        ],
        [
            'id' => 'rubric',
            'label' => 'AI Rubric Generator',
            'icon' => 'fa-table-list',
            'category' => 'assessment',
            'blurb' => 'Performance criteria and weighted scoring guides.',
            'features' => [
                'Assessment rubrics', 'Performance criteria', 'Scoring guide',
                'Competency levels', 'Weighted grading', 'Feedback descriptors',
            ],
            'fields' => ['topic'],
            'link' => 'pages/instructor/assignments.php',
        ],

        // —— Grading & integrity ——
        [
            'id' => 'grading',
            'label' => 'AI Grading System',
            'icon' => 'fa-clipboard-check',
            'category' => 'grading',
            'blurb' => 'AI-assisted and auto grading with analytics export.',
            'features' => [
                'AI-assisted grading', 'Manual grading support', 'Auto grading (objective)',
                'Grade tracking', 'Grade analytics', 'Grade history', 'Regrading support',
                'Export PDF / Excel',
            ],
            'fields' => ['topic'],
            'link' => 'pages/instructor/assignments.php',
        ],
        [
            'id' => 'feedback',
            'label' => 'AI Feedback Generator',
            'icon' => 'fa-comment-dots',
            'category' => 'grading',
            'blurb' => 'Personalized strengths, gaps, and improvement tips.',
            'features' => [
                'Personalized feedback', 'Assignment feedback', 'Exam feedback',
                'Strengths & weaknesses', 'Improvement suggestions', 'Motivational feedback',
            ],
            'fields' => ['topic', 'student'],
            'link' => null,
        ],
        [
            'id' => 'plagiarism',
            'label' => 'AI Plagiarism Checker',
            'icon' => 'fa-shield-halved',
            'category' => 'grading',
            'blurb' => 'Similarity checks with highlighted matches and reports.',
            'features' => [
                'Internet sources', 'Previous submissions', 'Uploaded documents',
                'Research papers', 'Similarity score', 'Highlighted matches',
                'Source links', 'Downloadable report',
            ],
            'fields' => ['paste'],
            'link' => null,
        ],
        [
            'id' => 'ai-content-estimate',
            'label' => 'AI Content Estimation',
            'icon' => 'fa-robot',
            'category' => 'grading',
            'blurb' => 'Estimate AI- vs human-written probability (estimates only).',
            'features' => [
                'AI-written probability', 'Human-written probability', 'Writing style analysis',
                'Consistency comparison', 'Downloadable report',
            ],
            'fields' => ['paste'],
            'link' => null,
        ],
        [
            'id' => 'assignment-mgmt',
            'label' => 'AI Assignment Management',
            'icon' => 'fa-folder-open',
            'category' => 'grading',
            'blurb' => 'Full assignment lifecycle with review workflow.',
            'features' => [
                'Upload PDF / Word / images / code / video', 'Submission tracking',
                'Deadline management', 'Resubmission handling', 'Version control',
                'Instructor review workflow', 'Feedback history', 'File annotation',
            ],
            'fields' => [],
            'link' => 'pages/instructor/assignments.php',
        ],

        // —— Analytics ——
        [
            'id' => 'student-analytics',
            'label' => 'AI Student Analytics',
            'icon' => 'fa-chart-pie',
            'category' => 'analytics',
            'blurb' => 'Progress, risk, engagement, and predictive insights.',
            'features' => [
                'Attendance', 'Learning progress', 'Assignment performance', 'Quiz performance',
                'Weak topics', 'Strong topics', 'Students at risk', 'Completion rate',
                'Engagement', 'Predictive performance',
            ],
            'fields' => ['topic'],
            'link' => 'pages/instructor/analytics.php',
        ],
        [
            'id' => 'learning-recs',
            'label' => 'AI Learning Recommendations',
            'icon' => 'fa-route',
            'category' => 'analytics',
            'blurb' => 'Personalized remedial and advanced learning paths.',
            'features' => [
                'Extra reading', 'Videos', 'Practice exercises', 'Revision topics',
                'Personalized paths', 'Remedial lessons', 'Advanced paths',
            ],
            'fields' => ['topic', 'student'],
            'link' => null,
        ],
        [
            'id' => 'discussion-assistant',
            'label' => 'AI Discussion Assistant',
            'icon' => 'fa-comments',
            'category' => 'analytics',
            'blurb' => 'Summarize forums, highlight unanswered questions.',
            'features' => [
                'Summarize forum discussions', 'Summarize classroom chats',
                'Highlight unanswered questions', 'Suggest responses', 'Extract key points',
            ],
            'fields' => ['paste'],
            'link' => null,
        ],

        // —— Assistant & resources ——
        [
            'id' => 'translation',
            'label' => 'AI Translation',
            'icon' => 'fa-language',
            'category' => 'assistant',
            'blurb' => 'Translate course materials and announcements.',
            'features' => [
                'Course content', 'Lessons', 'Notes', 'Assignments', 'Exams',
                'Announcements', 'Slides', 'Student discussions',
            ],
            'fields' => ['topic', 'lang'],
            'link' => null,
        ],
        [
            'id' => 'resource-generator',
            'label' => 'AI Resource Generator',
            'icon' => 'fa-link',
            'category' => 'assistant',
            'blurb' => 'Reading lists, OER, videos, and external links.',
            'features' => [
                'Reading lists', 'References', 'Bibliographies', 'OER',
                'YouTube resources', 'Practice websites', 'Research papers', 'External courses',
            ],
            'fields' => ['topic'],
            'link' => null,
        ],
        [
            'id' => 'teaching-assistant',
            'label' => 'AI Teaching Assistant',
            'icon' => 'fa-user-tie',
            'category' => 'assistant',
            'blurb' => 'Virtual co-teacher for admin and classroom tasks.',
            'features' => [
                'Answer frequent student questions', 'Draft announcements', 'Create FAQs',
                'Draft emails', 'Suggest classroom activities', 'Generate revision sessions',
                'End-of-course reviews', 'Curriculum update recommendations',
                'Teaching insights from performance', 'Automate admin teaching tasks',
            ],
            'fields' => ['topic', 'assistTask'],
            'link' => null,
        ],
    ];
}

function iga_instructor_ai_tool(string $id): ?array
{
    foreach (iga_instructor_ai_tools() as $tool) {
        if ($tool['id'] === $id) {
            return $tool;
        }
    }
    return null;
}
