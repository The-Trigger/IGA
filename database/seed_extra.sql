-- IGA enriched seed (from HTML demos) — run AFTER seed.sql
-- Password for all users: password123
USE `ikigugu-IGA`;
SET FOREIGN_KEY_CHECKS = 0;
SET NAMES utf8mb4;

-- ========== USERS (+12) ==========
INSERT INTO users (email, password_hash, first_name, last_name, role, status, avatar_initials, phone, bio, title, xp, coins, level, streak_days, badges_count, two_factor_enabled) VALUES
('amina@iga.academy', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Amina', 'Kabano', 'instructor', 'active', 'AK', '+250780000009', 'Senior Web Instructor — React, Node, databases.', 'Ms.', 0, 0, 1, 0, 0, 1),
('niyonsenga@iga.academy', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Didier', 'Niyonsenga', 'instructor', 'active', 'DN', '+250780000010', 'AI Research Lead — ML and databases.', 'Dr.', 0, 0, 1, 0, 0, 1),
('amara@iga.academy', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Amara', 'Nkosi', 'instructor', 'active', 'AN', '+254700000011', 'ML instructor — labs and production models.', 'Dr.', 0, 0, 1, 0, 0, 0),
('keza@iga.academy', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Sarah', 'Keza', 'instructor', 'active', 'SK', '+250780000012', 'Design Director — UI systems and Figma.', 'Ms.', 0, 0, 1, 0, 0, 0),
('tuyishime@iga.academy', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Eric', 'Tuyishime', 'instructor', 'active', 'ET', '+250780000013', 'CTO & DevOps / AI Engineer.', 'Mr.', 0, 0, 1, 0, 0, 1),
('jean.m@email.com', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Jean', 'Mukamana', 'student', 'active', 'JM', '+250780000014', 'Web Dev Q&A regular; portfolio focused.', NULL, 2890, 410, 13, 9, 6, 0),
('sam.ok@email.com', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Samuel', 'Okafor', 'student', 'pending', 'SO', '+234800000015', NULL, NULL, 420, 40, 3, 1, 1, 0),
('clarisse@iga.academy', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Clarisse', 'Mukamurigo', 'instructor', 'active', 'CM', '+250780000016', 'Language Coach — professional English.', 'Ms.', 0, 0, 1, 0, 0, 0),
('patrick@iga.academy', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Patrick', 'Mugisha', 'instructor', 'active', 'PM', '+250780000017', 'Entrepreneurship Coach.', 'Mr.', 0, 0, 1, 0, 0, 0),
('keza.u@email.com', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Keza', 'Uwase', 'student', 'active', 'KU', '+250780000018', 'Leaderboard #1 — ML & DSA focus.', NULL, 3120, 520, 14, 21, 9, 1),
('j.nkurunziza@email.com', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Joseph', 'Nkurunziza', 'student', 'active', 'JN', '+250780000019', NULL, NULL, 2710, 280, 13, 11, 7, 0),
('moderator@iga.academy', '$2y$10$14ajRWKgHkMabpdx5QRjk.G42oA/2GYRH3mtmwWveDeu/sf.qmrRe', 'Community', 'Moderator', 'admin', 'active', 'MD', '+250780000020', 'Forum and chat moderator.', NULL, 0, 0, 1, 0, 0, 1);

-- ========== CATEGORIES (+5) ==========
INSERT INTO categories (name, slug, description, icon, status) VALUES
('Technology', 'technology', 'Cloud, DevOps, mobile, CS foundations', 'fa-microchip', 'active'),
('Languages', 'languages', 'Professional communication and language skills', 'fa-language', 'active'),
('Science', 'science', 'Data literacy and applied science', 'fa-flask', 'active'),
('Career Center', 'career-center', 'Jobs, portfolios, interview prep', 'fa-user-tie', 'active'),
('Database Systems', 'database-systems', 'SQL, normalization, query optimization', 'fa-database', 'active');

-- ========== COURSES (+12) — IDs 9–20 ==========
-- instructors: 9 Amina, 10 Didier, 11 Amara, 12 Keza, 13 Tuyishime, 16 Clarisse, 17 Patrick; cats 1–10
INSERT INTO courses (instructor_id, category_id, title, slug, description, format, difficulty, price, rating, reviews_count, students_count, duration_hours, status, thumbnail_icon) VALUES
(9, 1, 'Full-Stack JavaScript Mastery', 'full-stack-javascript-mastery', 'Build modern web apps with React, Node.js, and databases.', 'hybrid', 'intermediate', 49.00, 4.90, 312, 2104, 42.0, 'published', 'fa-code'),
(10, 4, 'Practical Machine Learning', 'practical-machine-learning', 'From regression to neural nets with real-world projects.', 'hybrid', 'advanced', 79.00, 4.80, 198, 1540, 56.0, 'published', 'fa-brain'),
(5, 8, 'Data Literacy Foundations', 'data-literacy-foundations', 'Understand data, charts, and basic analysis for any role.', 'units', 'beginner', 0.00, 4.70, 420, 3200, 12.0, 'published', 'fa-chart-line'),
(17, 3, 'Startup Essentials', 'startup-essentials', 'Validate ideas, build MVPs, and pitch to investors.', 'units', 'beginner', 29.00, 4.60, 88, 640, 18.0, 'published', 'fa-rocket'),
(12, 5, 'UI/UX Design Systems', 'ui-ux-design-systems', 'Create cohesive, accessible interfaces with Figma.', 'hybrid', 'intermediate', 39.00, 4.80, 156, 980, 28.0, 'published', 'fa-palette'),
(16, 7, 'Professional English Communication', 'professional-english-communication', 'Write emails, present ideas, and ace interviews in English.', 'units', 'beginner', 0.00, 4.50, 210, 1800, 20.0, 'published', 'fa-language'),
(13, 6, 'Cloud DevOps with AWS', 'cloud-devops-aws', 'CI/CD pipelines, containers, and infrastructure as code.', 'video', 'advanced', 59.00, 4.90, 134, 720, 38.0, 'published', 'fa-cloud'),
(13, 4, 'Prompt Engineering Mastery', 'prompt-engineering-mastery', 'Get better outputs from LLMs for work and study.', 'video', 'intermediate', 45.00, 4.70, 260, 1900, 14.0, 'published', 'fa-wand-magic-sparkles'),
(17, 3, 'Digital Marketing Analytics', 'digital-marketing-analytics', 'Track campaigns, optimize ROI, and report with confidence.', 'video', 'intermediate', 35.00, 4.40, 72, 510, 22.0, 'published', 'fa-bullhorn'),
(5, 10, 'Database Systems', 'database-systems', 'Normalization, SQL, indexing, and query plans (CSC301).', 'video', 'intermediate', 89.00, 4.85, 240, 1450, 32.0, 'published', 'fa-database'),
(11, 2, 'Intro to Machine Learning', 'intro-to-machine-learning', 'Videos, labs & units — supervised learning foundations.', 'hybrid', 'beginner', 79.00, 4.75, 180, 1100, 30.0, 'published', 'fa-brain'),
(2, 3, 'Business Communication', 'business-communication', 'Reading & activities for workplace communication.', 'units', 'beginner', 29.00, 4.55, 95, 680, 16.0, 'published', 'fa-comments');

-- ========== CHAPTERS / LESSONS ==========
INSERT INTO chapters (course_id, title, sort_order) VALUES
(9, 'JS Foundations', 1),
(9, 'React & APIs', 2),
(10, 'Supervised Learning', 1),
(10, 'Neural Nets', 2),
(18, 'Normalization', 1),
(18, 'Query Optimization', 2),
(15, 'AWS Core', 1),
(19, 'Regression Basics', 1),
(13, 'Design Tokens', 1),
(16, 'Workplace English', 1);

INSERT INTO lessons (course_id, chapter_id, title, sort_order, duration_minutes, content_type, body, objectives_json) VALUES
(9, 7, 'Project setup with Vite', 1, 20, 'video', 'Scaffold a full-stack starter.', '["Create Vite app","Install dependencies"]'),
(9, 8, 'React Hooks Lab', 2, 35, 'video', 'useState, useEffect, custom hooks.', '["Build forms with hooks"]'),
(9, 8, 'useCallback vs useMemo', 3, 25, 'video', 'Memoization patterns for React 18.', NULL),
(18, 11, '1NF / 2NF / 3NF walkthrough', 1, 40, 'video', 'Functional dependencies and transitive FDs.', '["Normalize a schema"]'),
(18, 12, 'Indexing strategies in PostgreSQL', 2, 45, 'video', 'B-tree vs GiST; EXPLAIN ANALYZE.', NULL),
(18, 12, 'SQL Optimization quiz', 3, 20, 'quiz', 'Index and plan questions.', NULL),
(10, 9, 'Gradient descent intuition', 1, 30, 'video', 'Loss surfaces and learning rate.', NULL),
(10, 10, 'Week 6 lab notebook', 2, 50, 'text', 'Complete before Friday live session.', NULL),
(15, 13, 'Intro to Cloud Architecture', 1, 40, 'live', 'AWS basics with hands-on labs.', NULL),
(19, 14, 'Train your first classifier', 1, 35, 'video', 'scikit-learn pipeline.', NULL),
(13, 15, 'Design tokens 101', 1, 30, 'video', 'Color, type, spacing scales.', NULL),
(16, 16, 'Email tone and structure', 1, 25, 'text', 'Professional English unit 1.', NULL),
(12, NULL, 'Validate your idea', 1, 20, 'text', 'Customer interviews for startups.', NULL),
(17, NULL, 'Prompt patterns for study', 1, 22, 'video', 'Chain-of-thought and few-shot.', NULL),
(20, NULL, 'Meeting minutes practice', 1, 18, 'text', 'Write clear workplace summaries.', NULL);

-- ========== ENROLLMENTS / PROGRESS ==========
INSERT INTO enrollments (user_id, course_id, progress_percent, current_lesson_id, status) VALUES
(1, 18, 100, NULL, 'completed'),
(1, 19, 15, NULL, 'enrolled'),
(1, 20, 40, NULL, 'in_progress'),
(1, 9, 55, 12, 'in_progress'),
(14, 9, 70, 12, 'in_progress'),
(14, 1, 100, NULL, 'completed'),
(15, 19, 55, NULL, 'in_progress'),
(18, 10, 90, 17, 'in_progress'),
(18, 4, 80, NULL, 'in_progress'),
(19, 4, 80, NULL, 'in_progress'),
(6, 18, 45, 14, 'in_progress'),
(4, 9, 30, 11, 'enrolled'),
(14, 10, 40, NULL, 'enrolled'),
(19, 15, 20, NULL, 'enrolled');

INSERT INTO lesson_progress (user_id, lesson_id, completed, watched_seconds) VALUES
(1, 11, 1, 1200),(1, 12, 1, 2100),(1, 14, 1, 2400),(1, 15, 0, 600),
(14, 11, 1, 1100),(14, 12, 0, 400),(18, 17, 1, 1800),(18, 18, 1, 3000),
(6, 14, 1, 2000),(4, 11, 0, 180),(1, 17, 1, 1500),(18, 7, 1, 900);

-- ========== ASSIGNMENTS / SUBMISSIONS ==========
INSERT INTO assignments (course_id, title, description, due_at, max_score, status) VALUES
(18, 'Normalization essay', 'Explain 3NF with a sample schema from an East African marketplace.', DATE_ADD(NOW(), INTERVAL -17 DAY), 100, 'closed'),
(19, 'ML model report', 'Train a classifier; report metrics and ethics notes.', DATE_ADD(NOW(), INTERVAL -28 DAY), 100, 'closed'),
(10, 'ML Model Report Week 3', 'Week 3 model write-up for Practical ML.', DATE_ADD(NOW(), INTERVAL 4 DAY), 100, 'open'),
(9, 'Data Structures Lab 3', 'Implement heaps and priority queues with tests.', DATE_ADD(NOW(), INTERVAL 3 DAY), 100, 'open'),
(13, 'UX Wireframes', 'Mobile onboarding flows in Figma.', DATE_ADD(NOW(), INTERVAL 6 DAY), 100, 'open'),
(18, 'SQL Optimization', 'Rewrite 5 slow queries; attach EXPLAIN plans.', DATE_ADD(NOW(), INTERVAL -2 DAY), 100, 'closed'),
(20, 'Pitch deck draft', '10-slide startup pitch for regional investors.', DATE_ADD(NOW(), INTERVAL 12 DAY), 100, 'open'),
(15, 'CI/CD Pipeline Lab', 'Build a GitHub Actions pipeline for a Node API.', DATE_ADD(NOW(), INTERVAL 8 DAY), 100, 'open');

INSERT INTO assignment_submissions (assignment_id, user_id, content, score, plagiarism_pct, ai_estimate_pct, feedback, status) VALUES
(5, 1, 'Normalization essay submission (CSC301 Week 4).', 92.00, 5.00, 4.00, 'Clear 3NF examples.', 'graded'),
(6, 1, 'ML model report with confusion matrix.', 88.00, 22.00, 18.00, 'Cite sources; reduce paraphrase overlap.', 'graded'),
(7, 18, 'Classifier + ethics appendix.', NULL, 6.00, 9.00, NULL, 'submitted'),
(8, 14, 'Lab 3 heap implementation.', NULL, 3.00, 5.00, NULL, 'submitted'),
(9, 4, 'Wireframe PDF link.', 85.00, 1.00, 2.00, 'Strong hierarchy.', 'graded'),
(10, 6, 'EXPLAIN plans attached.', 94.00, 2.00, 3.00, 'Excellent indexes.', 'graded'),
(7, 15, 'Partial ML report.', NULL, 10.00, 15.00, NULL, 'late'),
(11, 1, 'Pitch deck v1 shared.', NULL, 4.00, 7.00, NULL, 'submitted'),
(8, 19, 'Heap tests green on CI.', 90.00, 2.00, 3.00, 'Nice coverage.', 'graded'),
(12, 6, 'Pipeline YAML draft.', NULL, 1.00, 8.00, NULL, 'submitted');

-- ========== QUIZZES ==========
INSERT INTO quizzes (course_id, title, time_limit_minutes, total_questions, due_at) VALUES
(19, 'ML Fundamentals — Week 3', 30, 0, DATE_ADD(NOW(), INTERVAL 5 DAY)),
(1, 'React Hooks Check', 20, 0, DATE_ADD(NOW(), INTERVAL 4 DAY)),
(18, 'SQL Basics Review', 25, 0, DATE_ADD(NOW(), INTERVAL 2 DAY)),
(10, 'ML Midterm Exam', 90, 0, DATE_ADD(NOW(), INTERVAL 20 DAY)),
(9, 'JS Mastery Checkpoint', 40, 0, DATE_ADD(NOW(), INTERVAL 10 DAY));

INSERT INTO quiz_questions (quiz_id, question_text, question_type, options_json, correct_answer, points, sort_order) VALUES
(4, 'Which metric is best for imbalanced classes?', 'mcq', '["Accuracy","F1-score","R²","SSE"]', 'F1-score', 1, 1),
(4, 'Overfitting often shows as…', 'mcq', '["High train, high test","High train, low test","Low train, high test","Equal errors"]', 'High train, low test', 1, 2),
(5, 'useCallback memoizes…', 'mcq', '["DOM nodes","Functions","CSS","Routes"]', 'Functions', 1, 1),
(5, 'useMemo memoizes…', 'mcq', '["Event handlers only","Computed values","Refs","Promises"]', 'Computed values', 1, 2),
(6, 'What does EXPLAIN ANALYZE do?', 'essay', NULL, NULL, 2, 1),
(6, '3NF forbids…', 'mcq', '["Primary keys","Transitive dependencies","Joins","Indexes"]', 'Transitive dependencies', 1, 2),
(7, 'Bias-variance tradeoff describes…', 'mcq', '["Only underfitting","Model complexity vs generalization","GPU usage","Label noise only"]', 'Model complexity vs generalization', 1, 1),
(8, 'const vs let in JS?', 'mcq', '["Same","const is block-scoped and not reassignable","let is global","const is hoisted as var"]', 'const is block-scoped and not reassignable', 1, 1);

INSERT INTO quiz_attempts (quiz_id, user_id, score, passed, finished_at) VALUES
(4, 1, 82.00, 1, NOW()),
(5, 1, 74.00, 1, NOW()),
(6, 1, 88.00, 1, NOW()),
(4, 18, 91.00, 1, NOW()),
(5, 14, 68.00, 1, NOW()),
(6, 6, 95.00, 1, NOW()),
(7, 18, 86.00, 1, NOW()),
(8, 14, 80.00, 1, NOW()),
(4, 19, 70.00, 1, NOW()),
(6, 14, 60.00, 1, NOW());

UPDATE quizzes q SET total_questions = (SELECT COUNT(*) FROM quiz_questions qq WHERE qq.quiz_id = q.id);

-- ========== CERTIFICATES ==========
INSERT INTO certificates (user_id, course_id, code, status, issued_at) VALUES
(1, 18, 'IGA-2025-DB-0187', 'issued', '2025-05-20 10:00:00'),
(1, 5, 'IGA-2025-PY-0042', 'issued', '2025-06-12 10:00:00'),
(14, 1, 'IGA-FS-2026-1042', 'issued', '2026-03-08 10:00:00'),
(15, 19, 'IGA-ML-2026-1105', 'issued', '2026-03-05 10:00:00'),
(6, 18, 'IGA-DB-2026-0004', 'issued', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(18, 3, 'IGA-AI-2026-0005', 'issued', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(19, 4, 'IGA-DSA-2026-0006', 'issued', DATE_SUB(NOW(), INTERVAL 7 DAY)),
(14, 9, 'IGA-JS-2026-0007', 'issued', DATE_SUB(NOW(), INTERVAL 4 DAY));

-- ========== PLANS / SUBSCRIPTIONS ==========
INSERT INTO plans (name, slug, price, billing_period, features_json, is_featured, status) VALUES
('Premium Monthly', 'premium-monthly', 19.00, 'monthly', '["All courses","Unlimited AI","Certificates","Career coach","Live Q&A"]', 1, 'active'),
('Premium Annual', 'premium-annual', 149.00, 'yearly', '["Everything in Monthly","Priority support","Offline downloads","Exclusive workshops"]', 0, 'active');

INSERT INTO subscriptions (user_id, plan_id, plan_name, amount, status, auto_renew, payment_method, starts_at, ends_at) VALUES
(14, 5, 'Premium Annual', 149.00, 'active', 1, 'card', '2026-07-14', '2027-07-14'),
(15, 4, 'Premium Monthly', 19.00, 'active', 1, 'card', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY)),
(7, 4, 'Premium Monthly', 19.00, 'expired', 0, 'card', DATE_SUB(CURDATE(), INTERVAL 60 DAY), DATE_SUB(CURDATE(), INTERVAL 30 DAY)),
(18, 5, 'Premium Annual', 149.00, 'active', 1, 'mobile_money', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 YEAR)),
(19, 2, 'Premium Student', 19.00, 'trial', 1, 'card', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 14 DAY)),
(6, 4, 'Premium Monthly', 19.00, 'active', 1, 'card', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY));

-- ========== PAYMENTS / INVOICES ==========
INSERT INTO payments (user_id, course_id, amount, currency, method, status, reference, invoice_number, description, created_at) VALUES
(14, 9, 49.00, 'USD', 'card', 'completed', 'PAY-8821', 'INV-2026-0310', 'Full-Stack JavaScript Mastery', DATE_SUB(NOW(), INTERVAL 30 DAY)),
(15, 12, 29.00, 'USD', 'paypal', 'completed', 'PAY-8820', 'INV-2026-0305', 'Startup Essentials', DATE_SUB(NOW(), INTERVAL 28 DAY)),
(7, NULL, 99.00, 'USD', 'card', 'pending', 'PAY-8819', 'INV-2026-0301', 'Pro Monthly renewal', DATE_SUB(NOW(), INTERVAL 27 DAY)),
(1, NULL, 149.00, 'USD', 'card', 'completed', 'PAY-IGA-0847', 'IGA-2026-0847', 'Premium Annual bundle', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(1, NULL, 19.00, 'USD', 'card', 'completed', 'PAY-IGA-0612', 'IGA-2026-0612', 'Premium Monthly — prior month', DATE_SUB(NOW(), INTERVAL 40 DAY)),
(1, 5, 129.00, 'USD', 'card', 'completed', 'PAY-IGA-0403', 'IGA-2026-0403', 'Data Science Bootcamp', DATE_SUB(NOW(), INTERVAL 90 DAY)),
(1, NULL, 50.00, 'USD', 'card', 'completed', 'PAY-IGA-0218', 'IGA-2026-0218', 'Gift card purchase — $50', DATE_SUB(NOW(), INTERVAL 120 DAY)),
(1, 13, 69.00, 'USD', 'card', 'refunded', 'PAY-IGA-1199', 'IGA-2025-1199', 'UX Design Masterclass', DATE_SUB(NOW(), INTERVAL 200 DAY)),
(6, 10, 79.00, 'USD', 'mobile_money', 'completed', 'PAY-IGA-1006', 'INV-1006', 'Practical Machine Learning', DATE_SUB(NOW(), INTERVAL 7 DAY)),
(18, 15, 59.00, 'USD', 'card', 'completed', 'PAY-IGA-1007', 'INV-1007', 'Cloud DevOps with AWS', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(19, 4, 129.00, 'USD', 'card', 'completed', 'PAY-IGA-1008', 'INV-1008', 'Data Structures & Algorithms', DATE_SUB(NOW(), INTERVAL 14 DAY)),
(14, NULL, 19.00, 'USD', 'card', 'failed', 'PAY-IGA-1009', NULL, 'Card declined — retry', DATE_SUB(NOW(), INTERVAL 2 DAY));

INSERT INTO invoices (user_id, payment_id, invoice_number, description, amount, status, issued_at) VALUES
(14, 6, 'INV-2026-0310', 'Full-Stack JavaScript Mastery', 49.00, 'paid', DATE_SUB(CURDATE(), INTERVAL 30 DAY)),
(15, 7, 'INV-2026-0305', 'Startup Essentials', 29.00, 'paid', DATE_SUB(CURDATE(), INTERVAL 28 DAY)),
(7, 8, 'INV-2026-0301', 'Pro Monthly', 99.00, 'unpaid', DATE_SUB(CURDATE(), INTERVAL 27 DAY)),
(1, 9, 'IGA-2026-0847', 'Premium Annual bundle', 149.00, 'paid', DATE_SUB(CURDATE(), INTERVAL 5 DAY)),
(1, 10, 'IGA-2026-0612', 'Premium Monthly', 19.00, 'paid', DATE_SUB(CURDATE(), INTERVAL 40 DAY)),
(1, 11, 'IGA-2026-0403', 'Data Science Bootcamp', 129.00, 'paid', DATE_SUB(CURDATE(), INTERVAL 90 DAY)),
(1, 12, 'IGA-2026-0218', 'Gift card purchase — $50', 50.00, 'paid', DATE_SUB(CURDATE(), INTERVAL 120 DAY)),
(1, 13, 'IGA-2025-1199', 'UX Design Masterclass', 69.00, 'void', DATE_SUB(CURDATE(), INTERVAL 200 DAY)),
(6, 14, 'INV-1006', 'Practical Machine Learning', 79.00, 'paid', DATE_SUB(CURDATE(), INTERVAL 7 DAY)),
(18, 15, 'INV-1007', 'Cloud DevOps with AWS', 59.00, 'paid', DATE_SUB(CURDATE(), INTERVAL 3 DAY));

INSERT INTO cart_items (user_id, course_id, quantity) VALUES
(14, 10, 1),(15, 9, 1),(18, 13, 1),(4, 17, 1),(19, 16, 1);

INSERT INTO coupons (code, discount_percent, discount_amount, uses_count, max_uses, status, expires_at) VALUES
('LEARN20', 20.00, NULL, 88, 1000, 'active', DATE_ADD(CURDATE(), INTERVAL 120 DAY)),
('IGA2026', 20.00, NULL, 142, 500, 'active', DATE_ADD(CURDATE(), INTERVAL 180 DAY)),
('STUDENT50', NULL, 50.00, 89, 200, 'active', DATE_ADD(CURDATE(), INTERVAL 90 DAY)),
('LAUNCH10', 10.00, NULL, 500, 500, 'expired', DATE_SUB(CURDATE(), INTERVAL 30 DAY)),
('EASTAFRICA15', 15.00, NULL, 33, 300, 'active', DATE_ADD(CURDATE(), INTERVAL 60 DAY));

INSERT INTO gift_cards (code, balance, initial_amount, status, purchased_by) VALUES
('IGA-GIFT-DEMO-5050', 50.50, 50.50, 'active', 1),
('IGA-GIFT-100-KGL', 100.00, 100.00, 'active', 14),
('IGA-GIFT-25-NBO', 0.00, 25.00, 'redeemed', 6),
('IGA-GIFT-75-CMP', 75.00, 75.00, 'active', 18),
('IGA-GIFT-EXP-10', 10.00, 10.00, 'expired', 4);

INSERT INTO affiliates (user_id, referral_code, clicks, conversions, earnings, status) VALUES
(14, 'JEAN-IGA', 520, 42, 648.20, 'active'),
(18, 'KEZA-IGA', 310, 28, 412.00, 'active'),
(19, 'JOE-IGA', 95, 6, 54.00, 'active'),
(4, 'JEANNY-IGA', 40, 2, 18.00, 'inactive');

-- ========== NOTIFICATIONS / SETTINGS / AI ==========
INSERT INTO notifications (user_id, title, body, is_read, link) VALUES
(1, 'Mid-term schedule posted', 'Database Systems · exam upcoming', 0, 'pages/student/past-exams.php'),
(1, 'New study group forming', 'React Bootcamp cohort — join peers', 1, 'pages/community/study-groups.php'),
(1, 'Certificate ready', 'Database Systems certificate issued', 1, 'pages/student/certificates.php'),
(14, 'Great progress on your API assignment!', 'Message from your instructor', 0, 'pages/student/messaging.php'),
(2, 'Data Structures Lab 3', 'New submissions received', 0, 'pages/instructor/assignments.php'),
(3, 'CSRF token mismatch', 'API /courses · Blocked request', 0, 'pages/admin/security-dashboard.php'),
(18, 'You moved up the leaderboard', 'Now rank #1 with 3,120 XP', 0, 'pages/student/gamification.php'),
(1, 'RSVP confirmed', 'Employer Tech Fair — Virtual Booths', 1, 'pages/community/events.php'),
(11, 'New lab materials uploaded', 'Week 6 notebook is live', 0, 'pages/instructor/courses.php'),
(6, 'Payout available', 'Affiliate balance ready', 0, 'pages/commerce/affiliates.php'),
(9, 'New enrollment spike', 'JS Mastery +86 students this month', 0, 'pages/instructor/analytics.php'),
(10, 'Live session starting soon', 'Advanced React Patterns', 0, 'pages/instructor/live.php');

INSERT INTO settings (setting_key, setting_value) VALUES
('support_email', 'hello@iga.academy'),
('currency_default', 'USD'),
('accept_mobile_money', '1'),
('campus_city', 'Kigali'),
('ai_daily_limit', '500'),
('brand_tagline', 'Ikigugu Group Academy — AI-first learning for East Africa')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

INSERT INTO ai_usage_logs (user_id, tool_name, tokens_used, created_at) VALUES
(1, 'ai-exam-readiness', 1100, DATE_SUB(NOW(), INTERVAL 4 HOUR)),
(1, 'ai-language', 500, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(1, 'ai-hub', 300, DATE_SUB(NOW(), INTERVAL 6 DAY)),
(14, 'ai-code', 1400, NOW()),
(18, 'ai-tutor', 2200, NOW()),
(18, 'ai-writing', 900, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(6, 'ai-citation', 350, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2, 'ai-tools', 1800, DATE_SUB(NOW(), INTERVAL 3 HOUR)),
(11, 'ai-tools', 1600, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(19, 'ai-exam-readiness', 700, DATE_SUB(NOW(), INTERVAL 8 HOUR)),
(9, 'ai-tools', 900, DATE_SUB(NOW(), INTERVAL 2 HOUR)),
(10, 'ai-tools', 1200, DATE_SUB(NOW(), INTERVAL 5 HOUR));

-- ========== REVIEWS / FAVORITES / BOOKMARKS ==========
INSERT INTO course_reviews (course_id, user_id, rating, body, created_at) VALUES
(9, 14, 5, 'Amina explains React like a mentor — practical and clear.', DATE_SUB(NOW(), INTERVAL 4 DAY)),
(10, 18, 5, 'Best ML labs on the platform. Gradient descent finally clicked.', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(18, 1, 5, 'Normalization deep dive prepared me for mid-term.', DATE_SUB(NOW(), INTERVAL 6 DAY)),
(15, 6, 4, 'Solid AWS path; want more Terraform labs.', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(13, 4, 5, 'Design tokens section is gold for LMS UI work.', DATE_SUB(NOW(), INTERVAL 8 DAY)),
(17, 19, 4, 'Prompt patterns saved hours on assignments.', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(12, 15, 5, 'Pitch feedback from Patrick was actionable.', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(20, 1, 4, 'Good workplace English drills for interviews.', DATE_SUB(NOW(), INTERVAL 9 DAY)),
(11, 18, 5, 'Clear intro to supervised learning.', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(16, 14, 4, 'Helpful for interview English practice.', NOW());

INSERT INTO favorites (user_id, course_id) VALUES
(1, 9),(1, 18),(14, 10),(18, 15),(19, 4),(6, 13),(15, 12),(4, 17),(18, 9),(19, 10);

INSERT INTO bookmarks (user_id, lesson_id, note) VALUES
(1, 13, 'useCallback vs useMemo — revisit'),
(1, 15, 'PostgreSQL indexing cheat sheet'),
(18, 17, 'Learning rate intuition'),
(14, 12, 'Hooks lab checkpoint'),
(6, 16, 'Quiz before mid-term'),
(19, 10, 'Trees traversal notes');

INSERT INTO lesson_notes (user_id, lesson_id, content) VALUES
(1, 14, '3NF: no transitive dependencies on non-key attributes.'),
(1, 13, 'useCallback for stable function refs to memo children.'),
(18, 17, 'High train / low test ≈ overfitting.'),
(14, 11, 'Vite + monorepo structure notes.'),
(6, 15, 'Always run EXPLAIN ANALYZE before shipping.');

INSERT INTO downloads (user_id, course_id, title, file_type, file_size, sync_status) VALUES
(1, 1, 'Lesson 14 — React Hooks', 'mp4', '245 MB', 'synced'),
(1, 1, 'Module 3 Slides', 'pdf', '4.2 MB', 'synced'),
(1, 18, 'Normalization Deep Dive', 'mp4', '312 MB', 'pending'),
(1, 18, 'SQL Cheatsheet', 'pdf', '1.1 MB', 'synced'),
(1, 19, 'Gradient Descent Lecture', 'mp4', '198 MB', 'failed'),
(14, 9, 'JS Mastery syllabus', 'pdf', '1.8 MB', 'synced'),
(18, 10, 'Week 6 lab notebook', 'ipynb', '2.6 MB', 'synced'),
(19, 4, 'DSA practice set', 'pdf', '3.1 MB', 'synced'),
(6, 15, 'AWS lab guide', 'pdf', '2.0 MB', 'synced');

-- ========== BADGES / STUDY SESSIONS ==========
INSERT INTO badges (name, icon, description, xp_reward) VALUES
('Streak Hero', 'fa-fire', 'Maintain a 12-day study streak', 180),
('Forum Helper', 'fa-comments', 'Give 10 accepted answers', 140),
('Live Regular', 'fa-video', 'Attend 5 live sessions', 100),
('Gold Scholar', 'fa-medal', 'Complete monthly challenge', 250),
('East Africa Pioneer', 'fa-globe-africa', 'Join from RW/KE/UG/TZ cohort', 50);

INSERT INTO user_badges (user_id, badge_id) VALUES
(1, 6),(18, 1),(18, 2),(18, 6),(18, 10),(14, 1),(14, 7),(19, 1),(6, 8),(15, 5),(14, 10),(19, 6);

INSERT INTO study_sessions (user_id, course_id, minutes, session_date) VALUES
(1, 18, 55, DATE_SUB(CURDATE(), INTERVAL 7 DAY)),
(1, 19, 40, DATE_SUB(CURDATE(), INTERVAL 8 DAY)),
(18, 10, 110, CURDATE()),
(18, 10, 95, DATE_SUB(CURDATE(), INTERVAL 1 DAY)),
(14, 9, 70, CURDATE()),
(14, 1, 60, DATE_SUB(CURDATE(), INTERVAL 2 DAY)),
(19, 4, 85, CURDATE()),
(6, 18, 45, DATE_SUB(CURDATE(), INTERVAL 1 DAY)),
(15, 19, 35, CURDATE()),
(4, 5, 25, DATE_SUB(CURDATE(), INTERVAL 3 DAY)),
(1, 9, 50, DATE_SUB(CURDATE(), INTERVAL 9 DAY)),
(18, 4, 70, DATE_SUB(CURDATE(), INTERVAL 2 DAY));

-- ========== FORUMS / MESSAGES ==========
INSERT INTO forum_threads (course_id, user_id, title, body, views_count, replies_count) VALUES
(1, 1, 'When should I use useCallback vs useMemo?', 'I am confused about memoization in React 18…', 128, 4),
(18, 6, 'Indexing strategies in PostgreSQL', 'B-tree vs GiST for our marketplace schema?', 210, 6),
(19, 18, 'Gradient descent intuition', 'Why does a high learning rate diverge?', 176, 5),
(1, 14, 'REST vs GraphQL for mobile', 'Building a React Native client for IGA APIs.', 94, 3),
(NULL, 19, 'Career Mentorship — CV reviews', 'Anyone pairing for tech fair prep?', 89, 2),
(NULL, 4, 'Web Dev Q&A', 'Open thread for Full-Stack cohort.', 248, 12),
(19, 15, 'ML Study Help', 'Past mid-term practice partners?', 156, 8),
(9, 14, 'Vite monorepo tips?', 'Sharing packages between API and web.', 72, 2);

INSERT INTO forum_posts (thread_id, user_id, body) VALUES
(4, 2, 'useCallback memoizes functions; useMemo memoizes computed values.'),
(4, 14, 'Also watch dependency arrays — stale closures bite hard.'),
(5, 5, 'Start with B-tree on foreign keys; GiST for geo later.'),
(6, 11, 'Plot loss vs LR; if oscillating, drop LR by 10×.'),
(7, 13, 'GraphQL shines for mobile overfetch; REST is fine for CRUD.'),
(8, 2, 'Bring portfolios to the tech fair — I will review 3 CVs.'),
(9, 9, 'Post stack traces in #web-dev, not screenshots only.'),
(10, 18, 'I have ML mid-term notes — happy to share.'),
(11, 9, 'Use npm workspaces or pnpm for monorepos.'),
(5, 10, 'Also check fillfactor and vacuum stats weekly.');

INSERT INTO conversations (id, subject) VALUES
(3, 'API assignment feedback'),
(4, 'Study Group — Web Dev'),
(5, 'IGA Support — certificate'),
(6, 'ML lab pairing');

INSERT INTO conversation_participants (conversation_id, user_id) VALUES
(3, 1),(3, 10),(4, 1),(4, 14),(4, 4),(5, 1),(5, 3),(6, 18),(6, 11);

INSERT INTO messages (conversation_id, sender_id, body, is_read) VALUES
(3, 10, 'Great progress on your API assignment!', 0),
(3, 1, 'Thanks Dr. Niyonsenga — pushed JWT refresh tonight.', 1),
(4, 14, 'Anyone free for code review?', 0),
(4, 1, 'I can do 7pm Kigali time.', 0),
(5, 3, 'Your certificate is ready to download.', 1),
(5, 1, 'Downloaded IGA-2025-DB-0187 — thanks!', 1),
(6, 18, 'Can we pair on the Week 6 notebook?', 0),
(6, 11, 'Yes — bring your confusion matrix plots.', 0);

-- ========== COMMUNITY ==========
INSERT INTO study_groups (name, topic, max_members, schedule_info, created_by) VALUES
('React Hooks Bootcamp', 'Hooks, context, performance', 12, 'Wed 7 PM · Zoom', 9),
('ML Exam Prep Squad', 'Practice problems & past exams', 20, 'Daily · Discord', 11),
('SQL Optimization Club', 'Indexes, plans, PostgreSQL', 10, 'Sat 10 AM · In-person Kigali', 5),
('Portfolio Review Circle', 'Projects & interviews', 30, 'Fri 5 PM', 2),
('Python Beginners Circle', 'List comprehensions & basics', 8, 'Thu 6 PM', 1),
('UX Critique Sessions', 'Wireframe feedback', 15, 'Sun 4 PM', 12);

INSERT INTO study_group_members (group_id, user_id) VALUES
(4, 1),(4, 14),(4, 6),(5, 1),(5, 18),(5, 15),
(6, 1),(6, 6),(7, 1),(7, 14),(7, 19),(8, 1),(9, 12),(9, 4),(4, 19),(5, 19);

INSERT INTO community_events (title, description, starts_at, location, is_online) VALUES
('Community Hack Night', 'Build a mini-project with peers. Teams assigned at check-in.', DATE_ADD(NOW(), INTERVAL 1 DAY), 'Virtual', 1),
('Employer Tech Fair — Virtual Booths', 'Meet 12 hiring partners. Resume reviews available.', DATE_ADD(NOW(), INTERVAL 3 DAY), 'Career Center', 1),
('Intro to Cloud Architecture Workshop', 'AWS basics with hands-on labs.', DATE_ADD(NOW(), INTERVAL 5 DAY), 'Live classroom', 1),
('Kigali Open Source Meetup', 'Contribute to IGA sample repos on campus.', DATE_ADD(NOW(), INTERVAL 8 DAY), 'Kigali Innovation City', 0),
('Prompt Engineering Lightning Talks', '5-minute demos from students.', DATE_ADD(NOW(), INTERVAL 12 DAY), 'Discord Stage', 1);

INSERT INTO event_rsvps (event_id, user_id, status) VALUES
(4, 1, 'going'),(4, 14, 'going'),(4, 18, 'maybe'),
(5, 1, 'going'),(5, 19, 'going'),(5, 6, 'going'),
(6, 1, 'going'),(6, 13, 'going'),(7, 1, 'maybe'),(8, 18, 'going'),
(5, 14, 'going'),(6, 18, 'going');

INSERT INTO announcements (title, body, author_id, pinned) VALUES
('Mid-term exam schedule confirmed', 'Mid-term held soon. Duration 90 minutes. Proctoring enabled — review the checklist before exam day.', 10, 1),
('Assignment 4 deadline extended', 'Assignment 4 (API Portfolio) deadline extended. Submit via the assignments portal.', 2, 0),
('New lab materials uploaded', 'Week 6 lab notebook and dataset are available in the course player.', 11, 0),
('Scheduled maintenance window', 'Brief downtime expected overnight. Sessions will persist.', 3, 0),
('Tech employer virtual fair registration open', 'Register to meet hiring partners. See the career center for booth schedule.', 3, 0);

INSERT INTO polls (question, status, created_by) VALUES
('Preferred live session time for Web Dev?', 'open', 9),
('Next community workshop topic?', 'open', 3),
('Should we add a #design channel?', 'closed', 12);

INSERT INTO poll_options (poll_id, option_text, votes_count) VALUES
(3, 'Morning (9 AM)', 99),(3, 'Evening (7 PM)', 210),(3, 'Weekend only', 103),
(4, 'Docker & Kubernetes', 70),(4, 'Prompt Engineering', 65),(4, 'System Design Interviews', 54),
(5, 'Yes', 156),(5, 'No', 44);

INSERT INTO poll_votes (poll_id, option_id, user_id) VALUES
(3, 6, 1),(3, 7, 14),(4, 9, 18),(4, 10, 6),(5, 12, 12),(3, 7, 18),(4, 9, 1);

INSERT INTO chat_channels (name, slug, description) VALUES
('Data Science', 'data-science', 'ML and analytics chat'),
('Career Advice', 'career-advice', 'Jobs and interviews'),
('Study Group React', 'study-group-react', 'Private React cohort'),
('Design', 'design', 'UX critique and Figma');

INSERT INTO chat_messages (channel_id, user_id, body) VALUES
(2, 14, 'Anyone else stuck on the useEffect cleanup exercise?'),
(2, 1, 'Try returning a function from useEffect — that is your cleanup handler.'),
(1, 20, 'Remember to keep questions course-related. Be respectful!'),
(4, 19, 'Anyone pairing for the tech fair resume review?'),
(5, 12, '#design is open — drop wireframes for critique.'),
(3, 18, 'Sharing a notebook on gradient descent tonight.'),
(6, 1, 'Thanks! That fixed it.'),
(2, 9, 'I will cover caching patterns on Friday.'),
(4, 14, 'I can review two CVs tomorrow.'),
(5, 4, 'Posted my onboarding wireframes.');

INSERT INTO live_sessions (instructor_id, course_id, title, starts_at, viewers_count, status) VALUES
(10, 1, 'Advanced React Patterns', DATE_SUB(NOW(), INTERVAL 2 DAY), 124, 'ended'),
(11, 19, 'Week 6 Lab Walkthrough', DATE_ADD(NOW(), INTERVAL 3 DAY), 0, 'scheduled'),
(13, 15, 'Intro to Cloud Architecture', DATE_ADD(NOW(), INTERVAL 5 DAY), 0, 'scheduled'),
(5, 18, 'SQL Optimization Office Hours', DATE_ADD(NOW(), INTERVAL 6 HOUR), 42, 'live'),
(2, 9, 'Full-Stack Code Review Clinic', DATE_ADD(NOW(), INTERVAL 5 DAY), 0, 'scheduled'),
(9, 9, 'JS Mastery Live Lab', DATE_ADD(NOW(), INTERVAL 1 DAY), 0, 'scheduled');

-- ========== ADMIN OPS ==========
INSERT INTO moderation_flags (content_type, content_ref, reporter_id, reason, priority, status) VALUES
('forum_post', '4421', 14, 'Harassment', 'high', 'resolved'),
('course_lesson', 'draft-88', 3, 'Possible copyright match (AI)', 'medium', 'dismissed'),
('message', 'msg-991', 7, 'Spam — off-topic promotion', 'medium', 'open'),
('chat_message', '4', 1, 'Needs review — promotional link', 'high', 'open'),
('review', '7', 2, 'Off-topic language', 'low', 'open'),
('forum_post', '10', 20, 'Duplicate thread', 'low', 'open');

INSERT INTO audit_logs (actor_id, action, target, ip_address, created_at) VALUES
(3, 'user.approve', 'amara@iga.academy', '192.168.1.10', DATE_SUB(NOW(), INTERVAL 10 DAY)),
(3, 'course.publish', 'Advanced React Patterns', '192.168.1.10', DATE_SUB(NOW(), INTERVAL 9 DAY)),
(3, 'user.suspend', 'elena@iga.academy', '192.168.1.10', DATE_SUB(NOW(), INTERVAL 8 DAY)),
(3, 'settings.update', 'ai-settings limit=500/day', '192.168.1.10', DATE_SUB(NOW(), INTERVAL 7 DAY)),
(NULL, 'auth.lockout', 'admin@iga.academy', '203.0.113.42', DATE_SUB(NOW(), INTERVAL 6 DAY)),
(3, 'announcement.send', 'maintenance', '192.168.1.10', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(20, 'moderation.remove', 'forum_post #4421', '197.243.10.40', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(3, 'payment.refund', 'PAY-IGA-1199 $69.00', '192.168.1.10', DATE_SUB(NOW(), INTERVAL 4 DAY)),
(2, 'assignment.grade', 'SQL Optimization / eric', '197.243.20.8', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(9, 'course.update', 'full-stack-javascript-mastery', '197.243.40.1', NOW());

INSERT INTO email_templates (name, subject, body, status) VALUES
('Enrollment Confirm', 'You enrolled in {{course}}', 'Hi {{name}}, welcome to {{course}} at Ikigugu Academy.', 'active'),
('Live Session Reminder', 'Live class in 30 minutes', '{{title}} starts at {{time}}. Join from your dashboard.', 'active'),
('Invoice Receipt', 'Your IGA invoice {{invoice}}', 'Amount {{amount}}. Thank you for learning with IGA.', 'active'),
('Affiliate Payout', 'Payout of {{amount}} requested', 'We will send funds in 3–5 business days.', 'draft'),
('Exam Proctoring Notice', 'Proctored exam checklist', 'Prepare camera, ID, and quiet room for {{exam}}.', 'active');

INSERT INTO login_history (user_id, ip_address, user_agent, auth_method, location, device_label, status, created_at) VALUES
(14, '197.243.30.4', 'Chrome/Windows', 'password', 'Kigali, RW', 'Windows PC', 'success', DATE_SUB(NOW(), INTERVAL 2 HOUR)),
(18, '41.186.10.2', 'Chrome/Android', 'password', 'Kigali, RW', 'Pixel 8', 'success', DATE_SUB(NOW(), INTERVAL 5 HOUR)),
(15, '105.112.0.8', 'Safari/iPhone', 'password', 'Lagos, NG', 'iPhone 14', 'failed', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(11, '102.68.20.3', 'Firefox/macOS', '2fa', 'Nairobi, KE', 'MacBook Air', 'success', DATE_SUB(NOW(), INTERVAL 3 HOUR)),
(9, '197.243.40.1', 'Chrome/Windows', 'password', 'Kigali, RW', 'Office PC', 'success', NOW()),
(NULL, '203.0.113.42', 'Unknown', 'password', 'Unknown', 'Unknown', 'blocked', DATE_SUB(NOW(), INTERVAL 6 DAY)),
(6, '197.243.10.12', 'Chrome/Windows', 'password', 'Kigali, RW', 'Windows PC', 'success', DATE_SUB(NOW(), INTERVAL 6 HOUR)),
(19, '41.75.0.9', 'Edge/Windows', 'password', 'Kampala, UG', 'Laptop', 'success', DATE_SUB(NOW(), INTERVAL 8 HOUR)),
(10, '197.243.50.2', 'Chrome/macOS', 'password', 'Kigali, RW', 'MacBook Pro', 'success', DATE_SUB(NOW(), INTERVAL 1 HOUR)),
(20, '197.243.10.40', 'Chrome/Windows', '2fa', 'Kigali, RW', 'Moderator PC', 'success', DATE_SUB(NOW(), INTERVAL 30 MINUTE));

INSERT INTO user_sessions (user_id, session_token, device_name, browser_os, ip_address, location, auth_method, is_current, trusted) VALUES
(14, 'tok_jean_pc', 'Windows PC', 'Chrome / Windows 11', '197.243.30.4', 'Kigali, RW', 'password', 1, 1),
(18, 'tok_keza_phone', 'Pixel 8', 'Chrome / Android', '41.186.10.2', 'Kigali, RW', 'password', 1, 1),
(11, 'tok_amara_mac', 'MacBook Air', 'Firefox / macOS', '102.68.20.3', 'Nairobi, KE', '2fa', 1, 1),
(9, 'tok_amina_office', 'Office PC', 'Chrome / Windows', '197.243.40.1', 'Kigali, RW', 'password', 1, 1),
(19, 'tok_joe_ug', 'Laptop', 'Edge / Windows', '41.75.0.9', 'Kampala, UG', 'password', 1, 0),
(6, 'tok_eric_second', 'Tablet', 'Safari / iPadOS', '197.243.10.20', 'Kigali, RW', 'password', 0, 1),
(10, 'tok_didier_mac', 'MacBook Pro', 'Chrome / macOS', '197.243.50.2', 'Kigali, RW', 'password', 1, 1),
(20, 'tok_mod_pc', 'Moderator PC', 'Chrome / Windows', '197.243.10.40', 'Kigali, RW', '2fa', 1, 1);

-- Sync badge counts for demo students
UPDATE users u SET badges_count = (SELECT COUNT(*) FROM user_badges ub WHERE ub.user_id = u.id) WHERE role = 'student';

SET FOREIGN_KEY_CHECKS = 1;
