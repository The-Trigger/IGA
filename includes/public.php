<?php
/**
 * Shared public (marketing) page chrome: head + navbar, then footer + scripts.
 */
declare(strict_types=1);

/**
 * Open a public page.
 *
 * $igaCurrent = home|about|courses|pricing|contact|community
 * $opts:
 *   description   — meta description
 *   extraCss      — array of stylesheet URLs
 *   inlineCss     — raw <style> block
 *   mainClass     — extra classes for <main>
 *   hero          — ['title','titleClass','subtitle','subtitleHtml','breadcrumb' => [label => url|null],
 *                    'center' => bool, 'class' => extra hero classes, 'preHtml' => raw before title, 'html' => raw after subtitle]
 */
function iga_public_begin(string $pageTitle, string $igaCurrent = '', array $opts = []): void
{
    $pageDescription = $opts['description'] ?? $pageTitle;
    $extraCss = $opts['extraCss'] ?? [];
    $inlineCss = $opts['inlineCss'] ?? '';

    require IGA_ROOT . '/includes/public-head.php';
    echo '<body>';
    echo '<a class="skip-link" href="#main">Skip to content</a>';
    require IGA_ROOT . '/includes/public-header.php';

    if (!empty($opts['hero'])) {
        iga_public_hero((array) $opts['hero']);
    }

    $mainClass = trim((string) ($opts['mainClass'] ?? ''));
    echo '<main id="main"' . ($mainClass !== '' ? ' class="' . e($mainClass) . '"' : '') . '>';
}

/**
 * Close a public page.
 *
 * $opts: extraJs (array of script URLs), inlineScripts (raw HTML)
 */
function iga_public_end(array $opts = []): void
{
    echo '</main>';
    $extraJs = $opts['extraJs'] ?? [];
    $inlineFooterScripts = $opts['inlineScripts'] ?? ($GLOBALS['inlineFooterScripts'] ?? '');
    require IGA_ROOT . '/includes/public-footer.php';
}

/**
 * Optional page hero band with breadcrumb, matching the public pages.
 */
function iga_public_hero(array $hero): void
{
    $title = (string) ($hero['title'] ?? '');
    $subtitle = (string) ($hero['subtitle'] ?? '');
    // subtitleHtml keeps inline markup (e.g. <strong>, <time>) that escaping would strip.
    $subtitleHtml = (string) ($hero['subtitleHtml'] ?? '');
    $crumbs = (array) ($hero['breadcrumb'] ?? []);
    $center = !empty($hero['center']);
    $html = (string) ($hero['html'] ?? '');
    $preHtml = (string) ($hero['preHtml'] ?? '');
    $titleClass = (string) ($hero['titleClass'] ?? 'display-brand mb-2');
    $heroClass = trim('page-hero ' . (string) ($hero['class'] ?? ''));
    ?>
    <header class="<?= e($heroClass) ?>">
      <div class="container<?= $center ? ' text-center' : '' ?>">
        <?php if ($crumbs): ?>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-3<?= $center ? ' justify-content-center' : '' ?>">
            <?php
            $last = array_key_last($crumbs);
            foreach ($crumbs as $label => $url):
                if ($url === null || $label === $last):
            ?>
            <li class="breadcrumb-item active" aria-current="page"><?= e((string) $label) ?></li>
            <?php else: ?>
            <li class="breadcrumb-item"><a href="<?= e((string) $url) ?>"><?= e((string) $label) ?></a></li>
            <?php endif; endforeach; ?>
          </ol>
        </nav>
        <?php endif; ?>
        <?= $preHtml ?>
        <?php if ($title !== ''): ?>
        <h1 class="<?= e($titleClass) ?>" data-aos="fade-up"><?= e($title) ?></h1>
        <?php endif; ?>
        <?php if ($subtitle !== '' || $subtitleHtml !== ''): ?>
        <p class="<?= $html !== '' ? 'mb-4' : 'mb-0' ?> opacity-90<?= $center ? ' mx-auto' : '' ?>" style="max-width:640px" data-aos="fade-up" data-aos-delay="60"><?= $subtitleHtml !== '' ? $subtitleHtml : e($subtitle) ?></p>
        <?php endif; ?>
        <?= $html ?>
      </div>
    </header>
    <?php
}
