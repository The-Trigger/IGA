-- Rich course outlines (chapters + lessons) for all courses
USE `ikigugu-IGA`;
SET FOREIGN_KEY_CHECKS = 0;

-- Clear thin outlines we will rebuild for courses that need depth
-- Keep existing lessons for course 1 (already rich); expand others

-- ===== Course 2: React & State Management =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(2, 'Hooks Fundamentals', 1),
(2, 'Context & Global State', 2),
(2, 'Performance Patterns', 3);

SET @c2a = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(2, @c2a, 'useState deep dive', 1, 25, 'video', 'Controlled inputs and state updates.', '["Build a form with useState"]'),
(2, @c2a, 'useEffect lifecycle', 2, 30, 'video', 'Syncing with external systems.', '["Fetch on mount","Cleanup subscriptions"]'),
(2, @c2a + 1, 'Context API setup', 1, 28, 'video', 'Avoid prop drilling with providers.', NULL),
(2, @c2a + 1, 'Custom hooks for shared logic', 2, 32, 'video', 'Extract reusable stateful logic.', NULL),
(2, @c2a + 2, 'useMemo & useCallback', 1, 26, 'video', 'When memoization helps — and when it hurts.', NULL),
(2, @c2a + 2, 'State management quiz', 2, 15, 'quiz', 'Check your React state knowledge.', NULL);

-- ===== Course 3: AI Tutoring Essentials =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(3, 'Getting Started', 1),
(3, 'Study Workflows', 2),
(3, 'Ethics & Limits', 3);
SET @c3 = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(3, @c3, 'Meet your AI tutor', 1, 18, 'video', 'How to prompt effectively for learning.', '["Write a clear study prompt"]'),
(3, @c3, 'Prompt templates library', 2, 22, 'text', 'Reusable prompts for quizzes and summaries.', NULL),
(3, @c3 + 1, 'Weekly study plan with AI', 1, 25, 'video', 'Turn goals into a daily schedule.', NULL),
(3, @c3 + 1, 'Socratic tutoring practice', 2, 30, 'video', 'Ask for hints, not answers.', NULL),
(3, @c3 + 2, 'Academic integrity with AI', 1, 20, 'text', 'Cite AI assistance and avoid plagiarism.', NULL),
(3, @c3 + 2, 'AI tutor checkpoint quiz', 2, 12, 'quiz', 'Safe and effective AI use.', NULL);

-- ===== Course 4: Data Structures & Algorithms =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(4, 'Complexity Basics', 1),
(4, 'Trees & Graphs', 2),
(4, 'Interview Patterns', 3);
SET @c4 = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(4, @c4, 'Big-O intuition', 1, 24, 'video', 'Time and space complexity with examples.', NULL),
(4, @c4, 'Arrays, stacks, queues', 2, 35, 'video', 'Core linear structures.', NULL),
(4, @c4 + 1, 'Trees & traversal', 1, 40, 'video', 'BFS, DFS, and binary trees.', '["Implement BFS","Implement DFS"]'),
(4, @c4 + 1, 'Graph representations', 2, 38, 'video', 'Adjacency list vs matrix.', NULL),
(4, @c4 + 2, 'Two pointers & sliding window', 1, 32, 'video', 'Common interview patterns.', NULL),
(4, @c4 + 2, 'DSA practice quiz', 2, 20, 'quiz', 'Warm-up problems.', NULL);

-- ===== Course 5: Python for Data Science =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(5, 'Python Foundations', 1),
(5, 'Pandas & Visualization', 2),
(5, 'Intro to ML', 3);
SET @c5 = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(5, @c5, 'Python environment setup', 1, 20, 'video', 'venv, Jupyter, and package installs.', NULL),
(5, @c5, 'NumPy arrays', 2, 28, 'video', 'Vectorized operations.', NULL),
(5, @c5 + 1, 'Pandas DataFrames', 1, 35, 'video', 'Load, clean, and transform CSVs.', '["Clean a sample dataset"]'),
(5, @c5 + 1, 'Charts with Matplotlib', 2, 30, 'video', 'Line, bar, and scatter plots.', NULL),
(5, @c5 + 2, 'Train/test split basics', 1, 26, 'video', 'Avoid leaking future information.', NULL),
(5, @c5 + 2, 'Python DS quiz', 2, 15, 'quiz', 'Pandas and NumPy check.', NULL);

-- ===== Course 6: Career Ready Portfolio =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(6, 'Portfolio Strategy', 1),
(6, 'Project Showcase', 2),
(6, 'Interview Prep', 3);
SET @c6 = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(6, @c6, 'What employers look for', 1, 18, 'video', 'Signals of job-ready work.', NULL),
(6, @c6, 'Storytelling your projects', 2, 22, 'text', 'Problem → approach → impact.', NULL),
(6, @c6 + 1, 'GitHub README that wins', 1, 25, 'video', 'Screenshots, setup, and demos.', NULL),
(6, @c6 + 1, 'Deploy a live demo', 2, 30, 'video', 'Netlify / Railway / Vercel options.', NULL),
(6, @c6 + 2, 'Behavioral interview STAR', 1, 20, 'text', 'Practice common questions.', NULL),
(6, @c6 + 2, 'Portfolio review checklist', 2, 15, 'text', 'Self-audit before applying.', NULL);

-- ===== Course 7: API Design Masterclass =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(7, 'REST Foundations', 1),
(7, 'Versioning & Docs', 2),
(7, 'Security', 3);
SET @c7 = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(7, @c7, 'Resource modeling', 1, 28, 'video', 'Nouns, verbs, and status codes.', NULL),
(7, @c7, 'Pagination & filtering', 2, 24, 'video', 'Cursor vs offset pagination.', NULL),
(7, @c7 + 1, 'OpenAPI / Swagger', 1, 30, 'video', 'Document endpoints for teams.', NULL),
(7, @c7 + 1, 'Breaking changes safely', 2, 22, 'text', 'URL and header versioning.', NULL),
(7, @c7 + 2, 'Auth: JWT & API keys', 1, 32, 'video', 'Protect routes and rotate secrets.', NULL),
(7, @c7 + 2, 'API design quiz', 2, 15, 'quiz', 'REST best practices.', NULL);

-- ===== Course 8: UI Systems for LMS =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(8, 'Design Tokens', 1),
(8, 'Components', 2),
(8, 'Accessibility', 3);
SET @c8 = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(8, @c8, 'Color & typography scales', 1, 26, 'video', 'Build a green/gold LMS palette.', NULL),
(8, @c8, 'Spacing & elevation', 2, 20, 'video', 'Consistent layout rhythm.', NULL),
(8, @c8 + 1, 'Buttons, cards, inputs', 1, 34, 'video', 'Reusable UI primitives.', NULL),
(8, @c8 + 1, 'Dashboard shells', 2, 30, 'video', 'Sidebar + topbar patterns.', NULL),
(8, @c8 + 2, 'WCAG focus & contrast', 1, 22, 'text', 'Keyboard and screen-reader basics.', NULL),
(8, @c8 + 2, 'UI systems quiz', 2, 12, 'quiz', 'Tokens and a11y.', NULL);

-- ===== Expand Course 9: Full-Stack JavaScript Mastery =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(9, 'Backend with Node', 3),
(9, 'Capstone', 4);
SET @c9 = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(9, @c9, 'Express REST API', 1, 35, 'video', 'Routes, middleware, and controllers.', NULL),
(9, @c9, 'MongoDB / MySQL choice', 2, 28, 'video', 'When to use each store.', NULL),
(9, @c9 + 1, 'Capstone brief', 1, 20, 'text', 'Ship a full-stack feature end-to-end.', NULL),
(9, @c9 + 1, 'Capstone demo day', 2, 40, 'live', 'Present your project to peers.', NULL);

-- ===== Expand Course 10: Practical ML =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(10, 'Evaluation & Ethics', 3);
SET @c10 = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(10, @c10, 'Precision, recall, F1', 1, 28, 'video', 'Choose metrics for the problem.', NULL),
(10, @c10, 'Bias and fairness checklist', 2, 24, 'text', 'Document risks before shipping models.', NULL),
(10, @c10, 'ML ethics quiz', 3, 15, 'quiz', 'Responsible ML practices.', NULL);

-- ===== Course 11: Data Literacy Foundations =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(11, 'Reading Charts', 1),
(11, 'Data in Decisions', 2);
SET @c11 = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(11, @c11, 'Chart types and when to use them', 1, 22, 'video', 'Bar, line, pie pitfalls.', NULL),
(11, @c11, 'Misleading visuals', 2, 18, 'text', 'Spot truncated axes and cherry-picking.', NULL),
(11, @c11 + 1, 'Ask better data questions', 1, 20, 'video', 'From curiosity to analysis plan.', NULL),
(11, @c11 + 1, 'Data literacy quiz', 2, 12, 'quiz', 'Interpret a sample dashboard.', NULL);

-- ===== Course 12: Startup Essentials =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(12, 'Idea Validation', 1),
(12, 'MVP & Pitch', 2);
SET @c12 = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(12, @c12, 'Customer interviews', 1, 24, 'video', 'Talk to 10 potential users.', NULL),
(12, @c12, 'Problem/solution fit', 2, 20, 'text', 'Write a clear value proposition.', NULL),
(12, @c12 + 1, 'Build a no-code MVP', 1, 30, 'video', 'Ship fast to learn.', NULL),
(12, @c12 + 1, 'Pitch deck structure', 2, 26, 'video', '10 slides for regional investors.', NULL);

-- ===== Expand Course 13: UI/UX Design Systems =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(13, 'Research & Wireframes', 2),
(13, 'Usability Testing', 3);
SET @c13 = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(13, @c13, 'User personas for LMS', 1, 22, 'video', 'Student, instructor, admin journeys.', NULL),
(13, @c13, 'Low-fi to high-fi Figma', 2, 34, 'video', 'Wireframe an enrollment flow.', NULL),
(13, @c13 + 1, 'Run a 5-user test', 1, 28, 'text', 'Capture tasks and pain points.', NULL),
(13, @c13 + 1, 'UX critique live', 2, 35, 'live', 'Peer review session.', NULL);

-- ===== Course 14: Professional English =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(14, 'Writing at Work', 1),
(14, 'Speaking & Interviews', 2);
SET @c14 = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(14, @c14, 'Email tone and structure', 1, 20, 'text', 'Clear subject lines and CTAs.', NULL),
(14, @c14, 'Meeting minutes', 2, 18, 'text', 'Capture decisions and owners.', NULL),
(14, @c14 + 1, 'Interview English drills', 1, 25, 'video', 'Practice common tech questions.', NULL),
(14, @c14 + 1, 'Presentation practice', 2, 30, 'live', '2-minute pitch feedback.', NULL);

-- ===== Expand Course 15: Cloud DevOps AWS =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(15, 'Containers & CI/CD', 2),
(15, 'Observability', 3);
SET @c15 = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(15, @c15, 'Docker fundamentals', 1, 32, 'video', 'Images, containers, volumes.', NULL),
(15, @c15, 'GitHub Actions pipeline', 2, 36, 'video', 'Build, test, deploy.', NULL),
(15, @c15 + 1, 'CloudWatch basics', 1, 24, 'video', 'Logs, metrics, alarms.', NULL),
(15, @c15 + 1, 'DevOps quiz', 2, 15, 'quiz', 'Containers and pipelines.', NULL);

-- ===== Expand Course 16: Prompt Engineering =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(16, 'Advanced Prompting', 2),
(16, 'Workflows', 3);
SET @c16 = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(16, @c16, 'Few-shot and CoT', 1, 26, 'video', 'Examples that improve answers.', NULL),
(16, @c16, 'Tool use & RAG overview', 2, 30, 'video', 'Ground answers in your notes.', NULL),
(16, @c16 + 1, 'Study companion workflow', 1, 22, 'text', 'Daily revision with prompts.', NULL),
(16, @c16 + 1, 'Prompt engineering quiz', 2, 12, 'quiz', 'Choose the better prompt.', NULL);

-- ===== Course 17: Digital Marketing Analytics =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(17, 'Tracking Setup', 1),
(17, 'Reporting', 2);
SET @c17 = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(17, @c17, 'UTM parameters', 1, 18, 'video', 'Tag campaigns correctly.', NULL),
(17, @c17, 'Funnel metrics', 2, 24, 'video', 'Awareness → conversion.', NULL),
(17, @c17 + 1, 'Weekly performance report', 1, 26, 'text', 'What to show stakeholders.', NULL),
(17, @c17 + 1, 'Marketing analytics quiz', 2, 12, 'quiz', 'Interpret a sample report.', NULL);

-- ===== Expand Course 18: Database Systems =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(18, 'Transactions & Safety', 3);
SET @c18 = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(18, @c18, 'ACID transactions', 1, 28, 'video', 'Commit, rollback, isolation levels.', NULL),
(18, @c18, 'Locks and deadlocks', 2, 30, 'video', 'Diagnose blocking queries.', NULL),
(18, @c18, 'Database mid-term review', 3, 20, 'quiz', 'Normalization + indexing + SQL.', NULL);

-- ===== Expand Course 19: Intro to ML =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(19, 'Supervised Models', 2),
(19, 'Projects', 3);
SET @c19 = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(19, @c19, 'Linear & logistic regression', 1, 32, 'video', 'Baselines that still matter.', NULL),
(19, @c19, 'Decision trees overview', 2, 28, 'video', 'Interpretable models.', NULL),
(19, @c19 + 1, 'End-to-end mini project', 1, 40, 'text', 'From CSV to evaluation report.', NULL),
(19, @c19 + 1, 'Intro ML quiz', 2, 15, 'quiz', 'Concepts check.', NULL);

-- ===== Expand Course 20: Business Communication =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(20, 'Workplace Writing', 1),
(20, 'Collaboration', 2);
SET @c20 = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(20, @c20, 'Clear status updates', 1, 16, 'text', 'Async updates that unblock teams.', NULL),
(20, @c20, 'Difficult conversations', 2, 22, 'video', 'Feedback without friction.', NULL),
(20, @c20 + 1, 'Cross-team briefs', 1, 20, 'text', 'Align product, design, and eng.', NULL),
(20, @c20 + 1, 'Communication quiz', 2, 10, 'quiz', 'Choose the clearer message.', NULL);

-- ===== Enrich Course 1 with one more chapter =====
INSERT INTO chapters (course_id, title, sort_order) VALUES
(1, 'Deployment & Capstone', 4);
SET @c1 = LAST_INSERT_ID();
INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(1, @c1, 'Deploy frontend & API', 1, 35, 'video', 'Environment variables and hosting.', NULL),
(1, @c1, 'Final project walkthrough', 2, 40, 'live', 'Ship and present your full-stack app.', NULL),
(1, @c1, 'Full-stack final quiz', 3, 20, 'quiz', 'HTML to deployment review.', NULL);

SET FOREIGN_KEY_CHECKS = 1;

-- Show summary
SELECT c.id, c.title,
       (SELECT COUNT(*) FROM chapters ch WHERE ch.course_id = c.id) AS chapters,
       (SELECT COUNT(*) FROM lessons l WHERE l.course_id = c.id) AS lessons
FROM courses c
ORDER BY c.id;
