-- Expand certificate template themes + professional layouts
USE `ikigugu-IGA`;

-- Widen theme ENUM for new professional layouts
ALTER TABLE certificate_templates
  MODIFY COLUMN theme ENUM(
    'classic','modern','elegant',
    'professional','corporate','academic',
    'ribbon','prestige','minimal','tech'
  ) NOT NULL DEFAULT 'classic';

-- Extra professional templates (skip if slug already exists)
INSERT INTO certificate_templates (name, slug, theme, title_text, subtitle_text, body_text, accent_color, signature_name, signature_title, is_default, status)
SELECT * FROM (
  SELECT
    'Professional Ledger' AS name,
    'professional-ledger' AS slug,
    'professional' AS theme,
    'Professional Certificate' AS title_text,
    'Ikigugu Group Academy · Continuing Education' AS subtitle_text,
    'This document certifies that {{student}} has fulfilled all program requirements for {{course}} and is hereby awarded this professional credential on {{date}}. Credential ID {{code}}.' AS body_text,
    '#0f5132' AS accent_color,
    'Dr. Amara Nkosi' AS signature_name,
    'Dean of Academic Affairs' AS signature_title,
    0 AS is_default,
    'active' AS status
) AS seed WHERE NOT EXISTS (SELECT 1 FROM certificate_templates WHERE slug = 'professional-ledger');

INSERT INTO certificate_templates (name, slug, theme, title_text, subtitle_text, body_text, accent_color, signature_name, signature_title, is_default, status)
SELECT * FROM (
  SELECT
    'Corporate Training',
    'corporate-training',
    'corporate',
    'Certificate of Training Completion',
    'Workforce Development Division',
    '{{student}} has successfully completed the corporate learning pathway {{course}}. Issued {{date}}. Ref {{code}}.',
    '#198754',
    'IGA Executive Office',
    'Chief Learning Officer',
    0,
    'active'
) AS seed WHERE NOT EXISTS (SELECT 1 FROM certificate_templates WHERE slug = 'corporate-training');

INSERT INTO certificate_templates (name, slug, theme, title_text, subtitle_text, body_text, accent_color, signature_name, signature_title, is_default, status)
SELECT * FROM (
  SELECT
    'Academic Distinction',
    'academic-distinction',
    'academic',
    'Diploma of Academic Distinction',
    'Faculty of Professional Studies',
    'Be it known that {{student}} has completed with distinction the approved course of study in {{course}}, conferred this {{date}}.',
    '#c9a227',
    'Board of Examiners',
    'Ikigugu Group Academy',
    0,
    'active'
) AS seed WHERE NOT EXISTS (SELECT 1 FROM certificate_templates WHERE slug = 'academic-distinction');

INSERT INTO certificate_templates (name, slug, theme, title_text, subtitle_text, body_text, accent_color, signature_name, signature_title, is_default, status)
SELECT * FROM (
  SELECT
    'Achievement Ribbon',
    'achievement-ribbon',
    'ribbon',
    'Certificate of Achievement',
    'Official Award',
    'Presented to {{student}} in recognition of outstanding achievement in {{course}}, awarded {{date}}.',
    '#198754',
    'Programs Director',
    'IGA Awards Committee',
    0,
    'active'
) AS seed WHERE NOT EXISTS (SELECT 1 FROM certificate_templates WHERE slug = 'achievement-ribbon');

INSERT INTO certificate_templates (name, slug, theme, title_text, subtitle_text, body_text, accent_color, signature_name, signature_title, is_default, status)
SELECT * FROM (
  SELECT
    'Prestige Executive',
    'prestige-executive',
    'prestige',
    'Executive Certificate',
    'Leadership & Excellence Series',
    'This prestige credential is conferred upon {{student}} for exemplary completion of {{course}} on {{date}}. ID {{code}}.',
    '#c9a227',
    'IGA Governing Council',
    'Chair of Academic Board',
    0,
    'active'
) AS seed WHERE NOT EXISTS (SELECT 1 FROM certificate_templates WHERE slug = 'prestige-executive');

INSERT INTO certificate_templates (name, slug, theme, title_text, subtitle_text, body_text, accent_color, signature_name, signature_title, is_default, status)
SELECT * FROM (
  SELECT
    'Minimal Clean',
    'minimal-clean',
    'minimal',
    'Certificate of Completion',
    'Ikigugu Group Academy',
    '{{student}} completed {{course}} on {{date}}.',
    '#111111',
    'Academic Director',
    'IGA',
    0,
    'active'
) AS seed WHERE NOT EXISTS (SELECT 1 FROM certificate_templates WHERE slug = 'minimal-clean');

INSERT INTO certificate_templates (name, slug, theme, title_text, subtitle_text, body_text, accent_color, signature_name, signature_title, is_default, status)
SELECT * FROM (
  SELECT
    'Tech STEM Credential',
    'tech-stem',
    'tech',
    'Technical Competency Certificate',
    'STEM Pathways · Verified Skill',
    'Credentialed learner {{student}} has demonstrated required competencies in {{course}}. Issued {{date}} · {{code}}.',
    '#0d6efd',
    'Head of Technology Programs',
    'IGA STEM Division',
    0,
    'active'
) AS seed WHERE NOT EXISTS (SELECT 1 FROM certificate_templates WHERE slug = 'tech-stem');

INSERT INTO certificate_templates (name, slug, theme, title_text, subtitle_text, body_text, accent_color, signature_name, signature_title, is_default, status)
SELECT * FROM (
  SELECT
    'Professional Navy',
    'professional-navy',
    'professional',
    'Certificate of Professional Competence',
    'Licensed Continuing Professional Development',
    'This certifies that {{student}} has completed the approved professional development programme {{course}} to the standards of Ikigugu Group Academy on {{date}}.',
    '#1e3a5f',
    'CPD Registrar',
    'Professional Standards Unit',
    0,
    'active'
) AS seed WHERE NOT EXISTS (SELECT 1 FROM certificate_templates WHERE slug = 'professional-navy');

INSERT INTO certificate_templates (name, slug, theme, title_text, subtitle_text, body_text, accent_color, signature_name, signature_title, is_default, status)
SELECT * FROM (
  SELECT
    'Corporate Gold Bar',
    'corporate-gold',
    'corporate',
    'Certificate of Excellence',
    'Enterprise Learning Partner',
    'Awarded to {{student}} for excellence in {{course}}, signed and sealed {{date}}.',
    '#b8860b',
    'Partner Success Office',
    'IGA Enterprise',
    0,
    'active'
) AS seed WHERE NOT EXISTS (SELECT 1 FROM certificate_templates WHERE slug = 'corporate-gold');
