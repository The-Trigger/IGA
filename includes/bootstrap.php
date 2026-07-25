<?php
/**
 * IGA — Bootstrap (session, PDO, helpers)
 * Preserve all existing CSS/JS/UI — PHP only drives data & auth.
 */
declare(strict_types=1);

if (defined('IGA_BOOTSTRAPPED')) {
    return;
}
define('IGA_BOOTSTRAPPED', true);

define('IGA_ROOT', dirname(__DIR__));

$appConfig = require IGA_ROOT . '/config/app.php';
$dbConfig  = require IGA_ROOT . '/config/database.php';

date_default_timezone_set($appConfig['timezone']);

if (session_status() === PHP_SESSION_NONE) {
    session_name($appConfig['session']);
    $cookiePath = ($appConfig['base_path'] ?? '') !== '' ? rtrim((string) $appConfig['base_path'], '/') . '/' : '/';
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => $cookiePath === '//' ? '/' : $cookiePath,
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * PDO singleton
 */
function iga_db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $cfg = require IGA_ROOT . '/config/database.php';
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        $cfg['host'],
        $cfg['port'],
        $cfg['dbname'],
        $cfg['charset']
    );

    $pdo = new PDO($dsn, $cfg['username'], $cfg['password'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    return $pdo;
}

/**
 * App base path (e.g. /IGA) — auto-detect when possible
 */
function iga_base(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $cfg = require IGA_ROOT . '/config/app.php';
    $configured = rtrim((string) ($cfg['base_path'] ?? ''), '/');

    // Auto-detect from request: .../IGA/pages/... or .../IGA/index.php
    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    if ($script !== '' && preg_match('#^(.*?)/((?:pages|assets|tools)/|index\.php|install\.php)#', $script, $m)) {
        $detected = rtrim($m[1], '/');
        // Prefer detected path when it looks like this app
        if ($detected === '' || str_ends_with($detected, '/IGA') || $detected === $configured) {
            $base = $detected;
            return $base;
        }
    }

    $base = $configured;
    return $base;
}

/**
 * Build absolute-from-webroot URL: iga_url('pages/auth/login.php')
 */
function iga_url(string $path = ''): string
{
    $path = ltrim(str_replace('\\', '/', $path), '/');
    $base = iga_base();
    if ($path === '') {
        return $base === '' ? '/' : $base . '/';
    }
    return ($base === '' ? '' : $base) . '/' . $path;
}

/**
 * Asset URL helper
 */
function iga_asset(string $path): string
{
    return iga_url('assets/' . ltrim($path, '/'));
}

/**
 * Escape for HTML
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Flash messages
 */
function iga_flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    if (!isset($_SESSION['_flash'][$key])) {
        return null;
    }
    $msg = $_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);
    return $msg;
}

require_once IGA_ROOT . '/includes/auth.php';
require_once IGA_ROOT . '/includes/data.php';
require_once IGA_ROOT . '/includes/instructor-helpers.php';
require_once IGA_ROOT . '/includes/ui.php';
require_once IGA_ROOT . '/includes/public.php';
