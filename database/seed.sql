-- IGA full seed — password for all users: password123
USE `ikigugu-IGA`;

SET FOREIGN_KEY_CHECKS = 0;

INSERT INTO users (email, password_hash, first_name, last_name, role, status, avatar_initials, phone, bio, title, xp, coins, level, streak_days, badges_count, two_factor_enabled) VALUES
('aline@iga.academy', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Aline', 'Mukamana', 'student', 'active', 'AM', '+250780000001', 'Full-stack learner focused on React and APIs.', NULL, 2450, 320, 12, 12, 8, 1),
('sarah@iga.academy', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Sarah', 'Mwangi', 'instructor', 'active', 'SM', '+250780000002', 'Senior Instructor — Full-Stack & AI Education.', 'Dr.', 0, 0, 1, 0, 0, 1),
('admin@iga.academy', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Platform', 'Admin', 'admin', 'active', 'PA', '+250780000003', 'IGA platform administrator.', NULL, 0, 0, 1, 0, 0, 1),
('jean@iga.academy', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Jean', 'Niyonsenga', 'student', 'active', 'JN', '+250780000004', NULL, NULL, 980, 120, 5, 4, 3, 0),
('grace@iga.academy', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Grace', 'Uwase', 'instructor', 'active', 'GU', '+250780000005', 'Data Science instructor.', 'Prof.', 0, 0, 1, 0, 0, 0),
('eric@iga.academy', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Eric', 'Habimana', 'student', 'active', 'EH', NULL, NULL, NULL, 1620, 200, 8, 7, 5, 0),
('fatima@iga.academy', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Fatima', 'Al-Hassan', 'student', 'pending', 'FA', NULL, NULL, NULL, 100, 10, 1, 0, 0, 0),
('elena@iga.academy', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Elena', 'Vasquez', 'instructor', 'suspended', 'EV', NULL, NULL, 'Prof.', 0, 0, 1, 0, 0, 0);

INSERT INTO categories (name, slug, description, icon, status) VALUES
('Web Development', 'web-development', 'Frontend, backend, and full-stack programs', 'fa-code', 'active'),
('Data Science', 'data-science', 'Analytics, ML, and data engineering', 'fa-chart-line', 'active'),
('Business', 'business', 'Leadership, marketing, and entrepreneurship', 'fa-briefcase', 'active'),
('AI & Automation', 'ai-automation', 'AI tools, prompt engineering, automation', 'fa-robot', 'active'),
('Design', 'design', 'UI/UX and design systems', 'fa-palette', 'active');

INSERT INTO courses (instructor_id, category_id, title, slug, description, format, difficulty, price, rating, reviews_count, students_count, duration_hours, status, thumbnail_icon) VALUES
(2, 1, 'Full-Stack Web Development', 'full-stack-web-development', 'Build modern apps with HTML, CSS, JS, React, Node, and databases.', 'hybrid', 'intermediate', 149.00, 4.90, 128, 1248, 42.0, 'published', 'fa-code'),
(2, 1, 'React & State Management', 'react-state-management', 'Hooks, Context, Redux patterns for production UIs.', 'video', 'intermediate', 89.00, 4.80, 64, 642, 18.0, 'published', 'fa-react'),
(2, 4, 'AI Tutoring Essentials', 'ai-tutoring-essentials', 'Use AI mentors for study plans, writing, and code review.', 'units', 'beginner', 0.00, 4.70, 210, 2104, 12.0, 'published', 'fa-robot'),
(5, 2, 'Data Structures & Algorithms', 'data-structures-algorithms', 'Trees, graphs, complexity, and interview-ready practice.', 'hybrid', 'advanced', 129.00, 4.85, 89, 890, 36.0, 'published', 'fa-diagram-project'),
(5, 2, 'Python for Data Science', 'python-data-science', 'Pandas, NumPy, visualization, and ML intro.', 'video', 'beginner', 99.00, 4.75, 110, 1102, 28.0, 'published', 'fa-python'),
(2, 3, 'Career Ready Portfolio', 'career-ready-portfolio', 'Ship a portfolio that employers notice.', 'units', 'beginner', 49.00, 4.60, 43, 430, 10.0, 'published', 'fa-briefcase'),
(2, 1, 'API Design Masterclass', 'api-design-masterclass', 'REST, GraphQL, and versioning best practices.', 'video', 'advanced', 79.00, 4.50, 12, 120, 14.0, 'draft', 'fa-server'),
(5, 5, 'UI Systems for LMS', 'ui-systems-lms', 'Design tokens and components for learning products.', 'hybrid', 'intermediate', 69.00, 0.00, 0, 0, 16.0, 'pending', 'fa-palette');

INSERT INTO chapters (course_id, title, sort_order) VALUES
(1, 'Foundations', 1),
(1, 'Frontend', 2),
(1, 'Backend & APIs', 3),
(2, 'Hooks Deep Dive', 1),
(3, 'Getting Started with AI', 1),
(4, 'Trees & Graphs', 1);

INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, video_url, body, objectives_json) VALUES
(1, 1, 'Course orientation', 1, 12, 'video', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 'Welcome to Full-Stack Web Development. Set up your tools and learning plan.', '["Install Node.js","Create project folder","Meet the syllabus"]'),
(1, 1, 'HTML & semantic structure', 2, 25, 'video', NULL, 'Semantic HTML5 elements and accessibility basics.', '["Use semantic tags","Build a page outline"]'),
(1, 2, 'CSS layout systems', 3, 30, 'video', NULL, 'Flexbox and Grid for responsive layouts.', NULL),
(1, 2, 'JavaScript fundamentals', 4, 35, 'video', NULL, 'Variables, functions, DOM, and async basics.', NULL),
(1, 3, 'API Design basics', 5, 30, 'video', NULL, 'REST resources, status codes, and versioning.', NULL),
(1, 3, 'React Hooks & State Management', 6, 40, 'video', NULL, 'useState, useEffect, and lifting state.', '["Build a counter","Fetch API data"]'),
(1, 3, 'REST fundamentals quiz', 7, 15, 'quiz', NULL, 'Check your API knowledge.', NULL),
(2, 4, 'Hooks deep dive', 1, 35, 'video', NULL, 'Custom hooks and performance patterns.', NULL),
(3, 5, 'Meet your AI tutor', 1, 20, 'video', NULL, 'How to prompt effectively for learning.', NULL),
(4, 6, 'Trees & traversal', 1, 40, 'video', NULL, 'BFS, DFS, and binary trees.', NULL);

INSERT INTO enrollments (user_id, course_id, progress_percent, current_lesson_id, status) VALUES
(1, 1, 62, 6, 'in_progress'),
(1, 3, 40, 9, 'in_progress'),
(1, 4, 25, 10, 'enrolled'),
(1, 6, 100, NULL, 'completed'),
(4, 1, 15, 2, 'enrolled'),
(4, 5, 55, NULL, 'in_progress'),
(6, 1, 80, 6, 'in_progress'),
(6, 3, 100, 9, 'completed');

INSERT INTO lesson_progress (user_id, lesson_id, completed, watched_seconds) VALUES
(1, 1, 1, 720),(1, 2, 1, 1500),(1, 3, 1, 1800),(1, 4, 1, 2000),(1, 5, 1, 1700),(1, 6, 0, 900),
(4, 1, 1, 700),(4, 2, 0, 200);

INSERT INTO assignments (course_id, title, description, due_at, max_score, status) VALUES
(1, 'Portfolio API', 'Build a small REST API for a portfolio site.', DATE_ADD(NOW(), INTERVAL 5 DAY), 100, 'open'),
(1, 'React Hooks Lab', 'Implement custom hooks for form state.', DATE_ADD(NOW(), INTERVAL 2 DAY), 100, 'open'),
(4, 'Tree Traversal Practice', 'Implement BFS and DFS with tests.', DATE_ADD(NOW(), INTERVAL 7 DAY), 100, 'open'),
(5, 'Pandas Challenge', 'Clean and visualize a CSV dataset.', DATE_ADD(NOW(), INTERVAL 10 DAY), 100, 'open');

INSERT INTO assignment_submissions (assignment_id, user_id, content, score, plagiarism_pct, ai_estimate_pct, feedback, status) VALUES
(2, 1, 'Submitted React hooks lab solution.', NULL, 8.00, 12.00, NULL, 'submitted'),
(1, 4, 'Early draft of Portfolio API.', NULL, 4.00, 5.00, NULL, 'submitted'),
(1, 6, 'Complete Portfolio API with JWT auth.', 92.00, 3.00, 6.00, 'Excellent structure. Add rate limiting.', 'graded'),
(3, 1, 'BFS/DFS implementations.', 88.00, 2.00, 4.00, 'Good tests. Watch edge cases on empty trees.', 'graded');

INSERT INTO quizzes (course_id, title, time_limit_minutes, total_questions, due_at) VALUES
(1, 'REST fundamentals', 15, 2, DATE_ADD(NOW(), INTERVAL 3 DAY)),
(1, 'JavaScript basics', 20, 3, DATE_ADD(NOW(), INTERVAL 8 DAY)),
(4, 'Trees quiz', 25, 2, DATE_ADD(NOW(), INTERVAL 6 DAY));

INSERT INTO quiz_questions (quiz_id, question_text, question_type, options_json, correct_answer, points, sort_order) VALUES
(1, 'Which HTTP method is idempotent for updates?', 'mcq', '["GET","POST","PUT","PATCH"]', 'PUT', 1, 1),
(1, 'What does REST stand for?', 'mcq', '["Representational State Transfer","Remote Event Stream Transfer","Rapid Endpoint Service Toolkit","None"]', 'Representational State Transfer', 1, 2),
(2, 'What is a closure in JavaScript?', 'essay', NULL, NULL, 2, 1),
(2, 'Output of typeof null?', 'mcq', '["null","object","undefined","number"]', 'object', 1, 2),
(3, 'BFS uses which data structure?', 'mcq', '["Stack","Queue","Tree","Heap"]', 'Queue', 1, 1);

INSERT INTO quiz_attempts (quiz_id, user_id, score, passed, finished_at) VALUES
(1, 1, 100.00, 1, NOW()),
(2, 1, 75.00, 1, NOW()),
(1, 4, 50.00, 0, NOW()),
(3, 1, 90.00, 1, NOW());

UPDATE quizzes q SET total_questions = (SELECT COUNT(*) FROM quiz_questions qq WHERE qq.quiz_id = q.id);

INSERT INTO certificates (user_id, course_id, code, status, issued_at) VALUES
(1, 3, 'IGA-AI-2026-0001', 'issued', DATE_SUB(NOW(), INTERVAL 20 DAY)),
(1, 6, 'IGA-CR-2026-0002', 'issued', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(6, 3, 'IGA-AI-2026-0003', 'issued', DATE_SUB(NOW(), INTERVAL 2 DAY));

INSERT INTO plans (name, slug, price, billing_period, features_json, is_featured, status) VALUES
('Free', 'free', 0.00, 'monthly', '["3 courses","Community access"]', 0, 'active'),
('Premium Student', 'premium-student', 19.00, 'monthly', '["Unlimited courses","AI tools","Certificates"]', 1, 'active'),
('Pro Annual', 'pro-annual', 180.00, 'yearly', '["Everything in Premium","Priority support","Offline downloads"]', 0, 'active');

INSERT INTO subscriptions (user_id, plan_id, plan_name, amount, status, auto_renew, payment_method, starts_at, ends_at) VALUES
(1, 2, 'Premium Student', 19.00, 'active', 1, 'card', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY)),
(4, 1, 'Free', 0.00, 'active', 0, 'none', CURDATE(), NULL),
(6, 2, 'Premium Student', 19.00, 'active', 1, 'mobile_money', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY));

INSERT INTO payments (user_id, course_id, amount, currency, method, status, reference, invoice_number, description, created_at) VALUES
(1, 1, 149.00, 'USD', 'card', 'completed', 'PAY-IGA-1001', 'INV-1001', 'Full-Stack Web Development', DATE_SUB(NOW(), INTERVAL 40 DAY)),
(1, NULL, 19.00, 'USD', 'card', 'completed', 'PAY-IGA-1002', 'INV-1002', 'Premium Student subscription', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(4, 5, 99.00, 'USD', 'mobile_money', 'completed', 'PAY-IGA-1003', 'INV-1003', 'Python for Data Science', DATE_SUB(NOW(), INTERVAL 12 DAY)),
(6, 1, 149.00, 'USD', 'card', 'completed', 'PAY-IGA-1004', 'INV-1004', 'Full-Stack Web Development', DATE_SUB(NOW(), INTERVAL 20 DAY)),
(6, NULL, 19.00, 'USD', 'card', 'refunded', 'PAY-IGA-1005', 'INV-1005', 'Subscription refund', DATE_SUB(NOW(), INTERVAL 2 DAY));

INSERT INTO invoices (user_id, payment_id, invoice_number, description, amount, status, issued_at) VALUES
(1, 1, 'INV-1001', 'Full-Stack Web Development', 149.00, 'paid', DATE_SUB(CURDATE(), INTERVAL 40 DAY)),
(1, 2, 'INV-1002', 'Premium Student subscription', 19.00, 'paid', DATE_SUB(CURDATE(), INTERVAL 5 DAY)),
(4, 3, 'INV-1003', 'Python for Data Science', 99.00, 'paid', DATE_SUB(CURDATE(), INTERVAL 12 DAY)),
(6, 4, 'INV-1004', 'Full-Stack Web Development', 149.00, 'paid', DATE_SUB(CURDATE(), INTERVAL 20 DAY));

INSERT INTO cart_items (user_id, course_id, quantity) VALUES
(1, 2, 1),
(1, 5, 1);

INSERT INTO coupons (code, discount_percent, uses_count, max_uses, status, expires_at) VALUES
('IGA20', 20.00, 45, 500, 'active', DATE_ADD(CURDATE(), INTERVAL 90 DAY)),
('WELCOME10', 10.00, 120, 1000, 'active', DATE_ADD(CURDATE(), INTERVAL 180 DAY)),
('EXPIRED50', 50.00, 50, 50, 'expired', DATE_SUB(CURDATE(), INTERVAL 10 DAY));

INSERT INTO gift_cards (code, balance, initial_amount, status, purchased_by) VALUES
('GIFT-IGA-250', 250.00, 250.00, 'active', 1),
('GIFT-IGA-50', 0.00, 50.00, 'redeemed', 4);

INSERT INTO affiliates (user_id, referral_code, clicks, conversions, earnings, status) VALUES
(1, 'ALINE-IGA', 240, 18, 162.00, 'active'),
(6, 'ERIC-IGA', 80, 5, 45.00, 'active');

INSERT INTO notifications (user_id, title, body, is_read, link) VALUES
(1, 'Live class starts in 30 min', 'Join Full-Stack live classroom.', 0, 'pages/student/player.php'),
(1, 'Assignment due tomorrow', 'React Hooks Lab is due soon.', 0, 'pages/student/assignments.php'),
(1, 'New forum reply', 'Someone replied to your question.', 0, 'pages/student/forums.php'),
(1, 'Certificate ready', 'Career Ready Portfolio certificate issued.', 1, 'pages/student/certificates.php'),
(2, '28 submissions awaiting review', 'Students submitted work this week.', 0, 'pages/instructor/assignments.php'),
(2, 'New review on Full-Stack', 'A student left a 5-star review.', 0, 'pages/instructor/reviews.php'),
(3, 'New instructor application', 'Review pending instructor approvals.', 0, 'pages/admin/users.php'),
(3, 'Moderation queue', '3 items need review.', 0, 'pages/admin/moderation.php');

INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'Ikigugu Group Academy'),
('primary_color', '#198754'),
('secondary_color', '#FFC107'),
('maintenance_mode', '0'),
('ai_enabled', '1'),
('ai_provider', 'openai'),
('storage_used_gb', '128'),
('storage_total_gb', '500'),
('last_backup_at', NOW());

INSERT INTO ai_usage_logs (user_id, tool_name, tokens_used, created_at) VALUES
(1, 'ai-tutor', 1200, NOW()),
(1, 'ai-writing', 800, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(1, 'ai-code', 950, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(1, 'ai-citation', 400, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(2, 'ai-tools', 2400, NOW()),
(6, 'ai-tutor', 600, DATE_SUB(NOW(), INTERVAL 1 DAY));

INSERT INTO course_reviews (course_id, user_id, rating, body, created_at) VALUES
(1, 1, 5, 'Excellent pacing and projects. The React modules are gold.', DATE_SUB(NOW(), INTERVAL 10 DAY)),
(1, 4, 5, 'Clear explanations and great support from Dr. Mwangi.', DATE_SUB(NOW(), INTERVAL 8 DAY)),
(1, 6, 4, 'Strong content. Would like more GraphQL examples.', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(3, 1, 5, 'AI tutor tips changed how I study.', DATE_SUB(NOW(), INTERVAL 15 DAY)),
(5, 4, 4, 'Solid pandas intro. Labs are practical.', DATE_SUB(NOW(), INTERVAL 6 DAY));

INSERT INTO favorites (user_id, course_id) VALUES (1, 2), (1, 5), (4, 1), (6, 4);
INSERT INTO bookmarks (user_id, lesson_id, note) VALUES
(1, 6, 'Revisit useEffect cleanup'),
(1, 5, 'Status codes cheat sheet'),
(4, 2, 'Semantic HTML examples');

INSERT INTO lesson_notes (user_id, lesson_id, content) VALUES
(1, 6, 'Remember: never put objects in dependency arrays carelessly.'),
(1, 5, 'PUT is idempotent; POST is not.');

INSERT INTO downloads (user_id, course_id, title, file_type, file_size, sync_status) VALUES
(1, 1, 'Full-Stack syllabus PDF', 'pdf', '2.4 MB', 'synced'),
(1, 1, 'React cheatsheet', 'pdf', '860 KB', 'synced'),
(1, 3, 'AI prompting guide', 'pdf', '1.1 MB', 'pending'),
(4, 5, 'Pandas notebook', 'ipynb', '3.2 MB', 'synced');

INSERT INTO badges (name, icon, description, xp_reward) VALUES
('Fast Learner', 'fa-bolt', 'Complete 5 lessons in a week', 100),
('Quiz Master', 'fa-trophy', 'Score 90%+ on 3 quizzes', 150),
('AI Explorer', 'fa-robot', 'Use 5 AI tools', 80),
('Streak Keeper', 'fa-fire', 'Maintain a 7-day streak', 120),
('Certified', 'fa-certificate', 'Earn your first certificate', 200);

INSERT INTO user_badges (user_id, badge_id) VALUES
(1, 1),(1, 2),(1, 3),(1, 4),(1, 5),(4, 1),(4, 3),(6, 1),(6, 2),(6, 5);

INSERT INTO study_sessions (user_id, course_id, minutes, session_date) VALUES
(1, 1, 90, CURDATE()),
(1, 1, 60, DATE_SUB(CURDATE(), INTERVAL 1 DAY)),
(1, 3, 45, DATE_SUB(CURDATE(), INTERVAL 2 DAY)),
(1, 1, 120, DATE_SUB(CURDATE(), INTERVAL 3 DAY)),
(1, 4, 40, DATE_SUB(CURDATE(), INTERVAL 4 DAY)),
(1, 1, 75, DATE_SUB(CURDATE(), INTERVAL 5 DAY)),
(1, 3, 30, DATE_SUB(CURDATE(), INTERVAL 6 DAY)),
(4, 5, 50, CURDATE()),
(6, 1, 80, CURDATE());

INSERT INTO forum_threads (course_id, user_id, title, body, views_count, replies_count) VALUES
(1, 1, 'Best way to structure React folders?', 'Looking for scalable folder structure tips.', 128, 4),
(1, 4, 'CORS error on local API', 'Getting blocked when calling localhost:3000 from Vite.', 86, 2),
(4, 1, 'When to use BFS vs DFS?', 'Interview prep — need intuition.', 64, 3);

INSERT INTO forum_posts (thread_id, user_id, body) VALUES
(1, 2, 'Feature-based folders work well once you pass 10 components.'),
(1, 6, 'I use features/ + shared/ui and it scales.'),
(2, 2, 'Enable CORS on Express with origin of your Vite port.'),
(3, 5, 'BFS for shortest path on unweighted graphs; DFS for path finding / cycles.');

INSERT INTO conversations (id, subject) VALUES (1, 'Question about Portfolio API'), (2, 'Certificate verification');
INSERT INTO conversation_participants (conversation_id, user_id) VALUES (1, 1),(1, 2),(2, 1),(2, 3);
INSERT INTO messages (conversation_id, sender_id, body, is_read) VALUES
(1, 1, 'Hi Dr. Mwangi, can you review my endpoints list?', 1),
(1, 2, 'Sure — share the repo link and I will check tonight.', 0),
(2, 1, 'My certificate code is IGA-AI-2026-0001', 1),
(2, 3, 'Verified — looks good on our side.', 1);

INSERT INTO study_groups (name, topic, max_members, schedule_info, created_by) VALUES
('React Study Circle', 'Hooks & state', 15, 'Tue & Thu 7pm', 1),
('Algo Interview Prep', 'DSA practice', 20, 'Sat 10am', 5),
('AI Learning Lab', 'Prompt engineering', 12, 'Wed 6pm', 2);

INSERT INTO study_group_members (group_id, user_id) VALUES (1,1),(1,4),(1,6),(2,1),(2,6),(3,1),(3,2);

INSERT INTO community_events (title, description, starts_at, location, is_online) VALUES
('Advanced React Patterns Live', 'Live coding session with Dr. Mwangi', DATE_ADD(NOW(), INTERVAL 2 DAY), 'Zoom Room A', 1),
('Career Fair: Tech in East Africa', 'Meet employers and alumni', DATE_ADD(NOW(), INTERVAL 10 DAY), 'Kigali Innovation City', 0),
('Open Source Saturday', 'Contribute to IGA sample repos', DATE_ADD(NOW(), INTERVAL 5 DAY), 'Discord', 1);

INSERT INTO event_rsvps (event_id, user_id, status) VALUES (1,1,'going'),(1,4,'going'),(1,6,'maybe'),(2,1,'going'),(3,1,'going');

INSERT INTO announcements (title, body, author_id, pinned) VALUES
('Welcome to the new IGA community hub', 'Connect with peers, join study groups, and RSVP to events.', 3, 1),
('Scheduled maintenance Sunday 2am', 'Expect 30 minutes of downtime for database upgrades.', 3, 0),
('New AI Writing tool available', 'Try AI Writing from the Student AI Hub.', 2, 0);

INSERT INTO polls (question, status, created_by) VALUES
('Which topic should our next live class cover?', 'open', 2),
('Preferred study group time?', 'open', 1);

INSERT INTO poll_options (poll_id, option_text, votes_count) VALUES
(1, 'React Server Components', 42),
(1, 'Node API security', 35),
(1, 'System design basics', 28),
(2, 'Weekday evenings', 18),
(2, 'Weekend mornings', 22);

INSERT INTO poll_votes (poll_id, option_id, user_id) VALUES (1, 1, 1),(1, 2, 4),(2, 5, 1);

INSERT INTO chat_channels (name, slug, description) VALUES
('General', 'general', 'Campus-wide chat'),
('Web Dev', 'web-dev', 'Frontend & backend help'),
('Career', 'career', 'Jobs and internships');

INSERT INTO chat_messages (channel_id, user_id, body) VALUES
(1, 1, 'Hello everyone — excited for tonight''s live class!'),
(1, 4, 'Same here. Anyone pairing on the Portfolio API?'),
(2, 6, 'Has anyone tried TanStack Query with our course API?'),
(2, 2, 'Great choice — I will cover caching patterns on Friday.');

INSERT INTO live_sessions (instructor_id, course_id, title, starts_at, viewers_count, status) VALUES
(2, 1, 'Advanced React Patterns', DATE_ADD(NOW(), INTERVAL 1 DAY), 0, 'scheduled'),
(2, 1, 'Code Review Clinic', DATE_ADD(NOW(), INTERVAL 4 DAY), 0, 'scheduled'),
(5, 4, 'Trees Live Workshop', DATE_SUB(NOW(), INTERVAL 2 HOUR), 86, 'live');

INSERT INTO moderation_flags (content_type, content_ref, reporter_id, reason, priority, status) VALUES
('forum_post', '2', 1, 'Possible spam link', 'medium', 'open'),
('review', '3', 2, 'Off-topic language', 'low', 'open'),
('chat_message', '3', 3, 'Needs review', 'high', 'open');

INSERT INTO audit_logs (actor_id, action, target, ip_address, created_at) VALUES
(3, 'user.suspend', 'elena@iga.academy', '127.0.0.1', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(3, 'course.approve', 'full-stack-web-development', '127.0.0.1', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(2, 'assignment.grade', 'Portfolio API / eric', '127.0.0.1', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(1, 'auth.login', 'aline@iga.academy', '127.0.0.1', NOW());

INSERT INTO email_templates (name, subject, body, status) VALUES
('Welcome', 'Welcome to Ikigugu Group Academy', 'Hi {{name}}, welcome to IGA!', 'active'),
('Password Reset', 'Reset your IGA password', 'Click {{link}} to reset your password.', 'active'),
('Certificate Issued', 'Your certificate is ready', 'Congrats {{name}}! Code: {{code}}', 'active'),
('Assignment Graded', 'Your assignment was graded', '{{title}} scored {{score}}.', 'draft');

INSERT INTO login_history (user_id, ip_address, user_agent, auth_method, location, device_label, status, created_at) VALUES
(1, '197.243.10.12', 'Chrome/Windows', 'password', 'Kigali, RW', 'Windows PC', 'success', DATE_SUB(NOW(), INTERVAL 1 HOUR)),
(1, '197.243.10.12', 'Chrome/Windows', 'password', 'Kigali, RW', 'Windows PC', 'success', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(1, '102.0.0.5', 'Safari/iPhone', '2fa', 'Kigali, RW', 'iPhone 15', 'success', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(2, '197.243.20.8', 'Firefox/macOS', 'password', 'Nairobi, KE', 'MacBook', 'success', DATE_SUB(NOW(), INTERVAL 2 HOUR)),
(3, '127.0.0.1', 'Chrome/Windows', 'password', 'Local', 'Admin Console', 'success', DATE_SUB(NOW(), INTERVAL 30 MINUTE)),
(NULL, '185.1.2.3', 'Unknown', 'password', 'Unknown', 'Unknown', 'failed', DATE_SUB(NOW(), INTERVAL 4 HOUR)),
(NULL, '185.1.2.3', 'Unknown', 'password', 'Unknown', 'Unknown', 'blocked', DATE_SUB(NOW(), INTERVAL 4 HOUR));

INSERT INTO user_sessions (user_id, session_token, device_name, browser_os, ip_address, location, auth_method, is_current, trusted) VALUES
(1, 'tok_aline_current', 'Windows PC', 'Chrome / Windows 11', '197.243.10.12', 'Kigali, RW', 'password', 1, 1),
(1, 'tok_aline_phone', 'iPhone 15', 'Safari / iOS', '102.0.0.5', 'Kigali, RW', '2fa', 0, 1),
(2, 'tok_sarah_mac', 'MacBook Pro', 'Firefox / macOS', '197.243.20.8', 'Nairobi, KE', 'password', 1, 1),
(3, 'tok_admin_local', 'Admin Console', 'Chrome / Windows', '127.0.0.1', 'Local', 'password', 1, 1);

SET FOREIGN_KEY_CHECKS = 1;
