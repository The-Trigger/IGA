-- Roles & permissions tables for admin Roles page
USE `ikigugu-IGA`;

CREATE TABLE IF NOT EXISTS roles (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(60) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  description VARCHAR(255) DEFAULT NULL,
  icon VARCHAR(60) DEFAULT 'fa-user',
  badge_class VARCHAR(80) DEFAULT 'bg-secondary',
  maps_to ENUM('student','instructor','admin') NOT NULL DEFAULT 'student',
  is_system TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS permissions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(80) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  category VARCHAR(80) NOT NULL DEFAULT 'General',
  description VARCHAR(255) DEFAULT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS role_permissions (
  role_id INT UNSIGNED NOT NULL,
  permission_id INT UNSIGNED NOT NULL,
  allowed TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (role_id, permission_id),
  CONSTRAINT fk_rp_role FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
  CONSTRAINT fk_rp_perm FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DELETE FROM role_permissions;
DELETE FROM permissions;
DELETE FROM roles;

INSERT INTO roles (slug, name, description, icon, badge_class, maps_to, is_system, sort_order) VALUES
('student', 'Student', 'Learners enrolled in courses, assessments, and community.', 'fa-user-graduate', 'bg-success', 'student', 1, 1),
('instructor', 'Instructor', 'Create courses, grade work, run live classes, issue certificates.', 'fa-chalkboard-user', 'bg-warning text-dark', 'instructor', 1, 2),
('moderator', 'Moderator', 'Community safety: forums, chat, and content flags.', 'fa-shield-halved', 'bg-info text-dark', 'admin', 1, 3),
('admin', 'Admin', 'Full platform control: users, finance, settings, security.', 'fa-user-shield', 'bg-danger', 'admin', 1, 4);

INSERT INTO permissions (slug, name, category, description, sort_order) VALUES
('courses.view', 'View courses', 'Learning', 'Browse and open published courses', 1),
('courses.enroll', 'Enroll in courses', 'Learning', 'Join courses and track progress', 2),
('courses.create', 'Create / edit own courses', 'Teaching', 'Publish and manage own course content', 3),
('courses.manage_all', 'Manage all courses', 'Teaching', 'Edit any course on the platform', 4),
('assignments.grade', 'Grade submissions', 'Teaching', 'Review and score student work', 5),
('certificates.issue', 'Issue certificates', 'Teaching', 'Award completion certificates', 6),
('live.host', 'Host live sessions', 'Teaching', 'Start and manage live classrooms', 7),
('forums.moderate', 'Moderate forums', 'Community', 'Edit/remove forum posts and threads', 8),
('chat.moderate', 'Moderate chat', 'Community', 'Moderate live chat channels', 9),
('moderation.queue', 'Moderation queue', 'Community', 'Handle reported content', 10),
('users.view', 'View users', 'Administration', 'See user directory', 11),
('users.manage', 'Manage users', 'Administration', 'Create, edit, suspend accounts', 12),
('roles.manage', 'Manage roles', 'Administration', 'Edit roles and permissions', 13),
('payments.view', 'View payments', 'Finance', 'See invoices and subscriptions', 14),
('payments.manage', 'Manage payments', 'Finance', 'Refunds, coupons, payouts', 15),
('settings.manage', 'Platform settings', 'Administration', 'Change branding and system config', 16),
('audit.view', 'View audit logs', 'Security', 'Inspect security and admin actions', 17),
('ai.configure', 'Configure AI', 'AI', 'Manage AI providers and limits', 18),
('reports.view', 'View reports', 'Finance', 'Platform analytics and exports', 19),
('backups.manage', 'Manage backups', 'Administration', 'Run and restore backups', 20);

-- Student
INSERT INTO role_permissions (role_id, permission_id, allowed)
SELECT r.id, p.id, 1 FROM roles r CROSS JOIN permissions p
WHERE r.slug = 'student' AND p.slug IN ('courses.view','courses.enroll');

-- Instructor
INSERT INTO role_permissions (role_id, permission_id, allowed)
SELECT r.id, p.id, 1 FROM roles r CROSS JOIN permissions p
WHERE r.slug = 'instructor' AND p.slug IN (
  'courses.view','courses.enroll','courses.create','assignments.grade',
  'certificates.issue','live.host','reports.view'
);

-- Moderator
INSERT INTO role_permissions (role_id, permission_id, allowed)
SELECT r.id, p.id, 1 FROM roles r CROSS JOIN permissions p
WHERE r.slug = 'moderator' AND p.slug IN (
  'courses.view','courses.enroll','forums.moderate','chat.moderate',
  'moderation.queue','users.view','audit.view'
);

-- Admin (all)
INSERT INTO role_permissions (role_id, permission_id, allowed)
SELECT r.id, p.id, 1 FROM roles r CROSS JOIN permissions p
WHERE r.slug = 'admin';

-- Extra roles (safe to re-run: skip if slug already exists)
INSERT IGNORE INTO roles (slug, name, description, icon, badge_class, maps_to, is_system, sort_order) VALUES
('teaching-assistant', 'Teaching Assistant', 'Help instructors grade work and support learners in assigned courses.', 'fa-hands-helping', 'bg-primary', 'instructor', 0, 5),
('content-editor', 'Content Editor', 'Create and refine course materials without full instructor grading rights.', 'fa-pen-fancy', 'bg-dark', 'instructor', 0, 6),
('support-agent', 'Support Agent', 'Help learners with accounts, enrollments, and basic platform questions.', 'fa-headset', 'bg-secondary', 'admin', 0, 7),
('finance-manager', 'Finance Manager', 'Oversee payments, coupons, reports, and refunds.', 'fa-coins', 'bg-warning text-dark', 'admin', 0, 8);

INSERT INTO role_permissions (role_id, permission_id, allowed)
SELECT r.id, p.id, 1 FROM roles r CROSS JOIN permissions p
WHERE r.slug = 'teaching-assistant' AND p.slug IN (
  'courses.view','courses.enroll','assignments.grade','live.host','reports.view'
)
AND NOT EXISTS (
  SELECT 1 FROM role_permissions rp WHERE rp.role_id = r.id AND rp.permission_id = p.id
);

INSERT INTO role_permissions (role_id, permission_id, allowed)
SELECT r.id, p.id, 1 FROM roles r CROSS JOIN permissions p
WHERE r.slug = 'content-editor' AND p.slug IN (
  'courses.view','courses.create','courses.manage_all'
)
AND NOT EXISTS (
  SELECT 1 FROM role_permissions rp WHERE rp.role_id = r.id AND rp.permission_id = p.id
);

INSERT INTO role_permissions (role_id, permission_id, allowed)
SELECT r.id, p.id, 1 FROM roles r CROSS JOIN permissions p
WHERE r.slug = 'support-agent' AND p.slug IN (
  'courses.view','users.view','users.manage','audit.view'
)
AND NOT EXISTS (
  SELECT 1 FROM role_permissions rp WHERE rp.role_id = r.id AND rp.permission_id = p.id
);

INSERT INTO role_permissions (role_id, permission_id, allowed)
SELECT r.id, p.id, 1 FROM roles r CROSS JOIN permissions p
WHERE r.slug = 'finance-manager' AND p.slug IN (
  'payments.view','payments.manage','reports.view','users.view'
)
AND NOT EXISTS (
  SELECT 1 FROM role_permissions rp WHERE rp.role_id = r.id AND rp.permission_id = p.id
);
