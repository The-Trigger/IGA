-- Certificate templates for admin Certificates page
USE `ikigugu-IGA`;

CREATE TABLE IF NOT EXISTS certificate_templates (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(140) NOT NULL UNIQUE,
  theme ENUM(
    'classic','modern','elegant',
    'professional','corporate','academic',
    'ribbon','prestige','minimal','tech'
  ) NOT NULL DEFAULT 'classic',
  title_text VARCHAR(200) NOT NULL DEFAULT 'Certificate of Completion',
  subtitle_text VARCHAR(255) DEFAULT 'Ikigugu Group Academy',
  body_text TEXT NULL,
  accent_color VARCHAR(20) NOT NULL DEFAULT '#198754',
  signature_name VARCHAR(120) DEFAULT 'Academic Director',
  signature_title VARCHAR(120) DEFAULT 'Ikigugu Group Academy',
  is_default TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optional link from issued certificates to a template
SET @col_exists := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = 'ikigugu-IGA' AND TABLE_NAME = 'certificates' AND COLUMN_NAME = 'template_id'
);
SET @sql := IF(@col_exists = 0,
  'ALTER TABLE certificates ADD COLUMN template_id INT UNSIGNED NULL AFTER course_id, ADD CONSTRAINT fk_cert_template FOREIGN KEY (template_id) REFERENCES certificate_templates(id) ON DELETE SET NULL',
  'SELECT 1'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

INSERT INTO certificate_templates (name, slug, theme, title_text, subtitle_text, body_text, accent_color, signature_name, signature_title, is_default, status)
SELECT * FROM (
  SELECT
    'Classic Green' AS name,
    'classic-green' AS slug,
    'classic' AS theme,
    'Certificate of Completion' AS title_text,
    'Ikigugu Group Academy' AS subtitle_text,
    'This is to certify that {{student}} has successfully completed the course {{course}} on {{date}}.' AS body_text,
    '#198754' AS accent_color,
    'Dr. Amara Nkosi' AS signature_name,
    'Academic Director' AS signature_title,
    1 AS is_default,
    'active' AS status
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM certificate_templates WHERE slug = 'classic-green');

INSERT INTO certificate_templates (name, slug, theme, title_text, subtitle_text, body_text, accent_color, signature_name, signature_title, is_default, status)
SELECT * FROM (
  SELECT
    'Modern Gold',
    'modern-gold',
    'modern',
    'Certificate of Achievement',
    'Excellence in Learning',
    'Awarded to {{student}} for outstanding completion of {{course}}. Certificate ID: {{code}}.',
    '#c9a227',
    'IGA Leadership',
    'Director of Programs',
    0,
    'active'
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM certificate_templates WHERE slug = 'modern-gold');

INSERT INTO certificate_templates (name, slug, theme, title_text, subtitle_text, body_text, accent_color, signature_name, signature_title, is_default, status)
SELECT * FROM (
  SELECT
    'Elegant Serif',
    'elegant-serif',
    'elegant',
    'Certificate of Merit',
    'Presented with distinction',
    'Hereby granted to {{student}} in recognition of completing {{course}}, issued {{date}}.',
    '#0f5132',
    'Board of Examiners',
    'Ikigugu Group Academy',
    0,
    'active'
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM certificate_templates WHERE slug = 'elegant-serif');
