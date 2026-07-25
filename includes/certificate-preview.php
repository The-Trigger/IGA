<?php
/**
 * Render a printable certificate preview card.
 *
 * Expected keys in $data:
 * student, course, code, date, title_text, subtitle_text, body_text,
 * accent_color, signature_name, signature_title, theme, status (optional)
 */
function iga_certificate_themes(): array
{
    return [
        'classic' => 'Classic',
        'modern' => 'Modern',
        'elegant' => 'Elegant',
        'professional' => 'Professional',
        'corporate' => 'Corporate',
        'academic' => 'Academic',
        'ribbon' => 'Ribbon Banner',
        'prestige' => 'Prestige Dark',
        'minimal' => 'Minimal Clean',
        'tech' => 'Tech / STEM',
    ];
}

function iga_render_certificate_preview(array $data, array $opts = []): void
{
    $themes = array_keys(iga_certificate_themes());
    $theme = (string) ($data['theme'] ?? 'classic');
    if (!in_array($theme, $themes, true)) {
        $theme = 'classic';
    }
    $accent = (string) ($data['accent_color'] ?? '#198754');
    if (!preg_match('/^#[0-9A-Fa-f]{3,8}$/', $accent)) {
        $accent = '#198754';
    }

    $student = (string) ($data['student'] ?? 'Student Name');
    $course = (string) ($data['course'] ?? 'Course Title');
    $code = (string) ($data['code'] ?? 'IGA-XXXX-0000');
    $date = (string) ($data['date'] ?? date('F j, Y'));
    $title = (string) ($data['title_text'] ?? 'Certificate of Completion');
    $subtitle = (string) ($data['subtitle_text'] ?? 'Ikigugu Group Academy');
    $bodyTpl = (string) ($data['body_text'] ?? 'This is to certify that {{student}} has successfully completed {{course}} on {{date}}.');
    $sigName = (string) ($data['signature_name'] ?? 'Academic Director');
    $sigTitle = (string) ($data['signature_title'] ?? 'Ikigugu Group Academy');
    $status = (string) ($data['status'] ?? 'issued');
    $compact = !empty($opts['compact']);

    $body = strtr($bodyTpl, [
        '{{student}}' => $student,
        '{{course}}' => $course,
        '{{date}}' => $date,
        '{{code}}' => $code,
    ]);

    $id = 'certPreview_' . substr(md5($code . $theme . $accent), 0, 8);
    $dualSign = in_array($theme, ['professional', 'corporate', 'prestige', 'academic'], true);
    ?>
    <div
      class="iga-cert-preview iga-cert-theme-<?= e($theme) ?><?= $compact ? ' iga-cert-compact' : '' ?><?= $status === 'revoked' ? ' iga-cert-revoked' : '' ?>"
      id="<?= e($id) ?>"
      style="--cert-accent: <?= e($accent) ?>;"
    >
      <div class="iga-cert-band" aria-hidden="true"></div>
      <div class="iga-cert-corner iga-cert-corner-tl" aria-hidden="true"></div>
      <div class="iga-cert-corner iga-cert-corner-tr" aria-hidden="true"></div>
      <div class="iga-cert-corner iga-cert-corner-bl" aria-hidden="true"></div>
      <div class="iga-cert-corner iga-cert-corner-br" aria-hidden="true"></div>
      <div class="iga-cert-ribbon" aria-hidden="true"><span><?= e($subtitle) ?></span></div>

      <div class="iga-cert-inner">
        <div class="iga-cert-ornament" aria-hidden="true"></div>
        <div class="iga-cert-laurels" aria-hidden="true">
          <i class="fas fa-award"></i>
        </div>
        <p class="iga-cert-brand">IGA</p>
        <p class="iga-cert-subtitle"><?= e($subtitle) ?></p>
        <h2 class="iga-cert-title"><?= e($title) ?></h2>
        <p class="iga-cert-presented">This certifies that</p>
        <p class="iga-cert-student"><?= e($student) ?></p>
        <p class="iga-cert-body"><?= e($body) ?></p>
        <div class="iga-cert-meta">
          <div>
            <span class="iga-cert-meta-label">Program</span>
            <strong><?= e($course) ?></strong>
          </div>
          <div>
            <span class="iga-cert-meta-label">Issued</span>
            <strong><?= e($date) ?></strong>
          </div>
          <div>
            <span class="iga-cert-meta-label">Credential ID</span>
            <strong><code><?= e($code) ?></code></strong>
          </div>
        </div>
        <div class="iga-cert-footer<?= $dualSign ? ' iga-cert-footer-dual' : '' ?>">
          <?php if ($dualSign): ?>
          <div class="iga-cert-sign iga-cert-sign-left">
            <div class="iga-cert-sign-line"></div>
            <strong>Registrar</strong>
            <span>Records Office</span>
          </div>
          <div class="iga-cert-seal" aria-hidden="true"><i class="fas fa-certificate"></i></div>
          <div class="iga-cert-sign">
            <div class="iga-cert-sign-line"></div>
            <strong><?= e($sigName) ?></strong>
            <span><?= e($sigTitle) ?></span>
          </div>
          <?php else: ?>
          <div class="iga-cert-seal" aria-hidden="true"><i class="fas fa-award"></i></div>
          <div class="iga-cert-sign">
            <div class="iga-cert-sign-line"></div>
            <strong><?= e($sigName) ?></strong>
            <span><?= e($sigTitle) ?></span>
          </div>
          <?php endif; ?>
        </div>
        <?php if ($status === 'revoked'): ?>
        <div class="iga-cert-watermark">REVOKED</div>
        <?php endif; ?>
      </div>
    </div>
    <?php
}

function iga_certificate_preview_styles(): string
{
    return <<<'CSS'
<style>
.iga-cert-preview {
  --cert-accent: #198754;
  position: relative;
  width: 100%;
  max-width: 920px;
  margin: 0 auto;
  aspect-ratio: 1.414 / 1;
  background:
    radial-gradient(circle at top right, color-mix(in srgb, var(--cert-accent) 18%, transparent), transparent 45%),
    linear-gradient(160deg, #fbfdfb 0%, #f4f8f5 55%, #eef5f1 100%);
  border: 1px solid color-mix(in srgb, var(--cert-accent) 35%, #e2ebe6);
  border-radius: 18px;
  box-shadow: 0 18px 40px rgba(15, 81, 50, 0.12);
  overflow: hidden;
  color: #1a1d1e;
}
.iga-cert-band,
.iga-cert-corner,
.iga-cert-ribbon,
.iga-cert-laurels { display: none; }
.iga-cert-inner {
  position: relative;
  z-index: 1;
  height: 100%;
  padding: clamp(1.25rem, 4vw, 2.75rem);
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  border: 2px solid color-mix(in srgb, var(--cert-accent) 55%, transparent);
  margin: 14px;
  border-radius: 12px;
}
.iga-cert-ornament {
  position: absolute;
  inset: 10px;
  border: 1px dashed color-mix(in srgb, var(--cert-accent) 40%, transparent);
  border-radius: 10px;
  pointer-events: none;
}
.iga-cert-brand {
  font-family: "DM Serif Display", Georgia, serif;
  font-size: clamp(1.6rem, 3vw, 2.2rem);
  letter-spacing: 0.18em;
  color: var(--cert-accent);
  margin: 0 0 0.15rem;
}
.iga-cert-subtitle {
  text-transform: uppercase;
  letter-spacing: 0.16em;
  font-size: 0.72rem;
  color: #6c757d;
  margin-bottom: 0.85rem;
}
.iga-cert-title {
  font-family: "DM Serif Display", Georgia, serif;
  font-size: clamp(1.35rem, 3vw, 2.1rem);
  margin: 0 0 0.75rem;
  color: #0f5132;
}
.iga-cert-presented {
  margin: 0;
  color: #6c757d;
  font-size: 0.9rem;
}
.iga-cert-student {
  font-family: "DM Serif Display", Georgia, serif;
  font-size: clamp(1.5rem, 3.4vw, 2.4rem);
  margin: 0.2rem 0 0.85rem;
  color: #122018;
  border-bottom: 2px solid color-mix(in srgb, var(--cert-accent) 50%, transparent);
  padding-bottom: 0.35rem;
  min-width: min(70%, 420px);
}
.iga-cert-body {
  max-width: 36rem;
  margin: 0 auto 1rem;
  color: #44554c;
  line-height: 1.55;
  font-size: clamp(0.85rem, 1.6vw, 1rem);
}
.iga-cert-meta {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 0.75rem;
  width: min(100%, 640px);
  margin-top: auto;
  margin-bottom: 1rem;
}
.iga-cert-meta > div {
  background: rgba(255,255,255,0.65);
  border: 1px solid #e2ebe6;
  border-radius: 10px;
  padding: 0.55rem 0.65rem;
}
.iga-cert-meta-label {
  display: block;
  font-size: 0.68rem;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  color: #6c757d;
  margin-bottom: 0.15rem;
}
.iga-cert-footer {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  width: min(100%, 640px);
  gap: 1rem;
}
.iga-cert-footer-dual { justify-content: space-between; align-items: flex-end; }
.iga-cert-footer-dual .iga-cert-seal { order: 0; margin: 0 auto; }
.iga-cert-sign-left { text-align: left; }
.iga-cert-seal {
  width: 64px;
  height: 64px;
  border-radius: 50%;
  display: grid;
  place-items: center;
  color: #fff;
  background: radial-gradient(circle at 30% 30%, color-mix(in srgb, var(--cert-accent) 80%, #fff), var(--cert-accent));
  box-shadow: 0 8px 18px color-mix(in srgb, var(--cert-accent) 35%, transparent);
  font-size: 1.4rem;
  flex-shrink: 0;
}
.iga-cert-sign {
  text-align: right;
  min-width: 150px;
}
.iga-cert-sign-line {
  height: 1px;
  background: #9ab3a4;
  margin-bottom: 0.35rem;
}
.iga-cert-sign strong { display: block; font-size: 0.95rem; }
.iga-cert-sign span { display: block; font-size: 0.78rem; color: #6c757d; }

/* Modern */
.iga-cert-theme-modern .iga-cert-inner {
  border-width: 0;
  background: linear-gradient(180deg, rgba(255,255,255,0.4), transparent);
}
.iga-cert-theme-modern .iga-cert-title { color: var(--cert-accent); }

/* Elegant */
.iga-cert-theme-elegant .iga-cert-inner {
  border-style: double;
  border-width: 4px;
}
.iga-cert-theme-elegant .iga-cert-student { font-style: italic; }

/* Professional — side stripe + dual signature */
.iga-cert-theme-professional {
  background: #fff;
  border-radius: 8px;
}
.iga-cert-theme-professional .iga-cert-band {
  display: block;
  position: absolute;
  left: 0; top: 0; bottom: 0;
  width: 18px;
  background: linear-gradient(180deg, var(--cert-accent), color-mix(in srgb, var(--cert-accent) 70%, #000));
}
.iga-cert-theme-professional .iga-cert-inner {
  margin: 18px 18px 18px 32px;
  border: 1px solid #d9e5de;
  border-radius: 6px;
  align-items: flex-start;
  text-align: left;
}
.iga-cert-theme-professional .iga-cert-ornament { display: none; }
.iga-cert-theme-professional .iga-cert-brand {
  letter-spacing: 0.08em;
  font-size: 1.2rem;
  font-family: "Plus Jakarta Sans", system-ui, sans-serif;
  font-weight: 800;
}
.iga-cert-theme-professional .iga-cert-title {
  font-family: "Plus Jakarta Sans", system-ui, sans-serif;
  font-weight: 700;
  font-size: clamp(1.2rem, 2.6vw, 1.75rem);
  color: #122018;
}
.iga-cert-theme-professional .iga-cert-student {
  border-bottom-color: var(--cert-accent);
  min-width: 60%;
}
.iga-cert-theme-professional .iga-cert-meta,
.iga-cert-theme-professional .iga-cert-footer,
.iga-cert-theme-professional .iga-cert-body { max-width: none; width: 100%; }

/* Corporate — top navy/accent header band */
.iga-cert-theme-corporate {
  background: #f8fafc;
  border-radius: 4px;
}
.iga-cert-theme-corporate .iga-cert-band {
  display: block;
  position: absolute;
  left: 0; right: 0; top: 0;
  height: 72px;
  background: linear-gradient(90deg, #0b1f33, color-mix(in srgb, var(--cert-accent) 55%, #0b1f33));
}
.iga-cert-theme-corporate .iga-cert-inner {
  margin-top: 28px;
  border: none;
  background: transparent;
}
.iga-cert-theme-corporate .iga-cert-ornament { display: none; }
.iga-cert-theme-corporate .iga-cert-brand,
.iga-cert-theme-corporate .iga-cert-subtitle {
  color: #fff;
  position: relative;
  z-index: 2;
  margin-top: -0.35rem;
}
.iga-cert-theme-corporate .iga-cert-brand { margin-top: 0.1rem; }
.iga-cert-theme-corporate .iga-cert-title {
  margin-top: 1.5rem;
  font-family: "Plus Jakarta Sans", system-ui, sans-serif;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  font-size: clamp(1rem, 2.2vw, 1.45rem);
  color: #0b1f33;
}
.iga-cert-theme-corporate .iga-cert-meta > div {
  border-radius: 0;
  border-color: #d7dee8;
  background: #fff;
}

/* Academic — parchment + laurels + corners */
.iga-cert-theme-academic {
  background:
    radial-gradient(circle at 20% 20%, rgba(201,162,39,0.12), transparent 40%),
    linear-gradient(160deg, #f7f1e4 0%, #efe4cf 50%, #e8d9b8 100%);
  border-color: #c9a227;
}
.iga-cert-theme-academic .iga-cert-corner {
  display: block;
  position: absolute;
  width: 48px;
  height: 48px;
  border: 2px solid #c9a227;
  z-index: 2;
}
.iga-cert-theme-academic .iga-cert-corner-tl { top: 16px; left: 16px; border-right: 0; border-bottom: 0; }
.iga-cert-theme-academic .iga-cert-corner-tr { top: 16px; right: 16px; border-left: 0; border-bottom: 0; }
.iga-cert-theme-academic .iga-cert-corner-bl { bottom: 16px; left: 16px; border-right: 0; border-top: 0; }
.iga-cert-theme-academic .iga-cert-corner-br { bottom: 16px; right: 16px; border-left: 0; border-top: 0; }
.iga-cert-theme-academic .iga-cert-laurels {
  display: grid;
  place-items: center;
  width: 56px;
  height: 56px;
  border-radius: 50%;
  border: 2px solid #c9a227;
  color: #c9a227;
  margin-bottom: 0.5rem;
  font-size: 1.35rem;
}
.iga-cert-theme-academic .iga-cert-inner {
  border-color: #c9a227;
  border-style: double;
  border-width: 5px;
}
.iga-cert-theme-academic .iga-cert-title,
.iga-cert-theme-academic .iga-cert-brand { color: #6b4f12; }
.iga-cert-theme-academic .iga-cert-seal {
  background: radial-gradient(circle at 30% 30%, #e8d48b, #c9a227);
  color: #3d2e08;
}

/* Ribbon banner */
.iga-cert-theme-ribbon { background: linear-gradient(180deg, #fff 0%, #f3f8f5 100%); }
.iga-cert-theme-ribbon .iga-cert-ribbon {
  display: block;
  position: absolute;
  top: 28px;
  left: 50%;
  transform: translateX(-50%);
  z-index: 3;
  background: var(--cert-accent);
  color: #fff;
  padding: 0.45rem 2.2rem;
  font-size: 0.72rem;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  box-shadow: 0 8px 18px color-mix(in srgb, var(--cert-accent) 35%, transparent);
}
.iga-cert-theme-ribbon .iga-cert-ribbon::before,
.iga-cert-theme-ribbon .iga-cert-ribbon::after {
  content: "";
  position: absolute;
  top: 100%;
  border: 10px solid transparent;
}
.iga-cert-theme-ribbon .iga-cert-ribbon::before {
  left: 0;
  border-top-color: color-mix(in srgb, var(--cert-accent) 70%, #000);
  border-left: 0;
}
.iga-cert-theme-ribbon .iga-cert-ribbon::after {
  right: 0;
  border-top-color: color-mix(in srgb, var(--cert-accent) 70%, #000);
  border-right: 0;
}
.iga-cert-theme-ribbon .iga-cert-inner { padding-top: 3.5rem; }
.iga-cert-theme-ribbon .iga-cert-subtitle { visibility: hidden; height: 0; margin: 0; }

/* Prestige dark */
.iga-cert-theme-prestige {
  background:
    radial-gradient(circle at center, rgba(201,162,39,0.12), transparent 55%),
    linear-gradient(160deg, #121816 0%, #0c1210 100%);
  color: #f3f0e6;
  border-color: #c9a227;
}
.iga-cert-theme-prestige .iga-cert-inner {
  border-color: #c9a227;
  border-style: double;
  border-width: 4px;
}
.iga-cert-theme-prestige .iga-cert-brand,
.iga-cert-theme-prestige .iga-cert-title { color: #e8d48b; }
.iga-cert-theme-prestige .iga-cert-subtitle,
.iga-cert-theme-prestige .iga-cert-presented,
.iga-cert-theme-prestige .iga-cert-body,
.iga-cert-theme-prestige .iga-cert-sign span,
.iga-cert-theme-prestige .iga-cert-meta-label { color: #a8b5ad; }
.iga-cert-theme-prestige .iga-cert-student {
  color: #fff;
  border-bottom-color: #c9a227;
}
.iga-cert-theme-prestige .iga-cert-meta > div {
  background: rgba(255,255,255,0.04);
  border-color: rgba(201,162,39,0.35);
  color: #f3f0e6;
}
.iga-cert-theme-prestige .iga-cert-sign strong { color: #f3f0e6; }
.iga-cert-theme-prestige .iga-cert-sign-line { background: #c9a227; }
.iga-cert-theme-prestige .iga-cert-seal {
  background: radial-gradient(circle at 30% 30%, #e8d48b, #c9a227);
  color: #1a1508;
}

/* Minimal */
.iga-cert-theme-minimal {
  background: #fff;
  border: 1px solid #e5e7eb;
  box-shadow: none;
  border-radius: 0;
}
.iga-cert-theme-minimal .iga-cert-inner {
  border: none;
  margin: 8px;
}
.iga-cert-theme-minimal .iga-cert-ornament { display: none; }
.iga-cert-theme-minimal .iga-cert-brand {
  font-family: "Plus Jakarta Sans", system-ui, sans-serif;
  font-weight: 700;
  letter-spacing: 0.28em;
  font-size: 0.95rem;
  color: #111;
}
.iga-cert-theme-minimal .iga-cert-title {
  font-family: "Plus Jakarta Sans", system-ui, sans-serif;
  font-weight: 600;
  color: #111;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  font-size: clamp(1rem, 2vw, 1.35rem);
}
.iga-cert-theme-minimal .iga-cert-student {
  border-bottom-width: 1px;
  border-bottom-color: #111;
  font-family: "Plus Jakarta Sans", system-ui, sans-serif;
  font-weight: 500;
}
.iga-cert-theme-minimal .iga-cert-meta > div {
  background: transparent;
  border: none;
  border-top: 1px solid #e5e7eb;
  border-radius: 0;
  padding-left: 0;
  padding-right: 0;
}
.iga-cert-theme-minimal .iga-cert-seal {
  background: #111;
  box-shadow: none;
  width: 48px;
  height: 48px;
  font-size: 1rem;
}

/* Tech / STEM */
.iga-cert-theme-tech {
  background:
    linear-gradient(135deg, rgba(13,202,240,0.08), transparent 40%),
    linear-gradient(160deg, #0b1220 0%, #111827 55%, #0f172a 100%);
  color: #e5eefc;
  border-color: color-mix(in srgb, var(--cert-accent) 60%, #0dcaf0);
  border-radius: 12px;
}
.iga-cert-theme-tech .iga-cert-band {
  display: block;
  position: absolute;
  left: 0; right: 0; bottom: 0;
  height: 6px;
  background: linear-gradient(90deg, var(--cert-accent), #0dcaf0, var(--cert-accent));
}
.iga-cert-theme-tech .iga-cert-inner {
  border: 1px solid rgba(13,202,240,0.35);
  background: rgba(255,255,255,0.02);
}
.iga-cert-theme-tech .iga-cert-ornament {
  border-style: solid;
  border-color: rgba(13,202,240,0.2);
}
.iga-cert-theme-tech .iga-cert-brand,
.iga-cert-theme-tech .iga-cert-title {
  font-family: "Plus Jakarta Sans", system-ui, sans-serif;
  color: #7dd3fc;
  letter-spacing: 0.08em;
}
.iga-cert-theme-tech .iga-cert-title { text-transform: uppercase; font-size: clamp(1rem, 2.2vw, 1.4rem); }
.iga-cert-theme-tech .iga-cert-subtitle,
.iga-cert-theme-tech .iga-cert-presented,
.iga-cert-theme-tech .iga-cert-body,
.iga-cert-theme-tech .iga-cert-sign span,
.iga-cert-theme-tech .iga-cert-meta-label { color: #94a3b8; }
.iga-cert-theme-tech .iga-cert-student {
  color: #fff;
  border-bottom-color: #0dcaf0;
  font-family: "Plus Jakarta Sans", system-ui, sans-serif;
}
.iga-cert-theme-tech .iga-cert-meta > div {
  background: rgba(15, 23, 42, 0.65);
  border-color: rgba(13,202,240,0.25);
}
.iga-cert-theme-tech .iga-cert-sign strong { color: #e5eefc; }
.iga-cert-theme-tech .iga-cert-sign-line { background: #0dcaf0; }
.iga-cert-theme-tech .iga-cert-seal {
  background: linear-gradient(145deg, #0dcaf0, var(--cert-accent));
  box-shadow: 0 0 24px rgba(13,202,240,0.35);
}

.iga-cert-revoked { filter: grayscale(0.35); }
.iga-cert-watermark {
  position: absolute;
  inset: 0;
  display: grid;
  place-items: center;
  font-size: clamp(2.5rem, 8vw, 4.5rem);
  font-weight: 800;
  letter-spacing: 0.2em;
  color: rgba(220, 53, 69, 0.18);
  transform: rotate(-18deg);
  pointer-events: none;
  z-index: 4;
}

.iga-cert-compact { aspect-ratio: 4 / 3; max-width: 100%; }
.iga-cert-compact .iga-cert-inner { margin: 10px; padding: 1rem; }
.iga-cert-compact.iga-cert-theme-professional .iga-cert-inner { margin: 10px 10px 10px 24px; }
.iga-cert-compact .iga-cert-meta { display: none; }
.iga-cert-compact .iga-cert-body { font-size: 0.8rem; margin-bottom: 0.5rem; }
.iga-cert-compact .iga-cert-student { font-size: 1.25rem; min-width: 60%; }
.iga-cert-compact .iga-cert-ribbon { top: 14px; padding: 0.3rem 1.2rem; font-size: 0.62rem; }
.iga-cert-compact .iga-cert-laurels { width: 40px; height: 40px; font-size: 1rem; }
.iga-cert-compact.iga-cert-theme-corporate .iga-cert-band { height: 48px; }
.iga-cert-compact.iga-cert-theme-corporate .iga-cert-title { margin-top: 0.85rem; }

.iga-cert-grid-card {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.iga-cert-grid-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 28px rgba(15, 81, 50, 0.12);
}

@media print {
  body * { visibility: hidden !important; }
  .iga-cert-print-root, .iga-cert-print-root * { visibility: visible !important; }
  .iga-cert-print-root {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
  }
  .iga-cert-preview {
    box-shadow: none;
    border-radius: 0;
    max-width: none;
    page-break-inside: avoid;
  }
}
</style>
CSS;
}
