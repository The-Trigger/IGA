<?php
/**
 * Bulk-convert HTML pages to PHP twins (same markup, .php links).
 * Does NOT alter CSS/classes. Run once: php tools/convert-html-to-php.php
 */
declare(strict_types=1);

$root = dirname(__DIR__);
$converted = 0;
$skipped = 0;

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
);

foreach ($iterator as $file) {
    if (!$file->isFile() || strtolower($file->getExtension()) !== 'html') {
        continue;
    }
    $path = $file->getPathname();
    // Skip helper snippets that are not routes
    if (str_contains($path, '_pwa-head-snippet')) {
        continue;
    }

    $phpPath = preg_replace('/\.html$/i', '.php', $path);
    if (!$phpPath) {
        continue;
    }

    // Don't overwrite handcrafted PHP if newer / already exists with bootstrap
    if (is_file($phpPath)) {
        $existing = file_get_contents($phpPath);
        if ($existing !== false && str_contains($existing, 'IGA_BOOTSTRAPPED') || str_contains((string)$existing, "require_once") && str_contains((string)$existing, 'bootstrap.php')) {
            $skipped++;
            continue;
        }
    }

    $html = file_get_contents($path);
    if ($html === false) {
        continue;
    }

    // Rewrite internal .html links/hrefs/actions to .php (keep external URLs)
    $php = preg_replace_callback(
        '/\b(href|action|src)=["\']([^"\']+\.html)(#[^"\']*)?["\']/i',
        static function (array $m): string {
            $url = $m[2];
            if (preg_match('#^(https?:)?//#i', $url)) {
                return $m[0];
            }
            $attr = $m[1];
            $hash = $m[3] ?? '';
            $new = preg_replace('/\.html$/i', '.php', $url);
            return $attr . '="' . $new . $hash . '"';
        },
        $html
    );

    // Prepend lightweight bootstrap for session-aware pages (non-breaking)
    $depth = substr_count(str_replace('\\', '/', substr($phpPath, strlen($root))), '/') - 1;
    // depth: index.php at root = 0; pages/x.php = 1; pages/a/b.php = 2
    $rel = str_replace('\\', '/', substr($phpPath, strlen($root) + 1));
    $parts = explode('/', $rel);
    $up = count($parts) - 1;
    $bootstrapRel = str_repeat('../', $up) . 'includes/bootstrap.php';
    if ($up === 0) {
        $bootstrapRel = 'includes/bootstrap.php';
    }

    $header = "<?php\nrequire_once __DIR__ . '/" . str_replace('\\', '/', $bootstrapRel) . "';\n?>\n";
    // Fix bootstrap path: __DIR__ . '/../includes/...' is cleaner
    $dots = $up === 0 ? '' : str_repeat('/..', $up);
    $header = "<?php\nrequire_once __DIR__ . '" . ($up === 0 ? '/includes/bootstrap.php' : str_repeat('/..', $up) . '/includes/bootstrap.php') . "';\n?>\n";

    if (!is_dir(dirname($phpPath))) {
        mkdir(dirname($phpPath), 0777, true);
    }
    file_put_contents($phpPath, $header . $php);
    $converted++;
    echo "OK  {$rel}\n";
}

echo "\nConverted: {$converted}, skipped (already PHP): {$skipped}\n";
