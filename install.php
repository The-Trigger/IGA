<?php
/**
 * One-click DB installer for Laragon.
 * Open: http://localhost/IGA/install.php
 */
declare(strict_types=1);

$root = __DIR__;
$cfg = require $root . '/config/database.php';
$messages = [];
$ok = true;

function iga_run_sql_file(PDO $pdo, string $path): void
{
    $sql = file_get_contents($path);
    if ($sql === false) {
        throw new RuntimeException('Cannot read ' . $path);
    }
    // Use MySQL client if available for multi-statement reliability
    $mysql = null;
    foreach ([
        'C:\\laragon\\bin\\mysql\\mysql-8.4.3-winx64\\bin\\mysql.exe',
        'C:\\laragon\\bin\\mysql\\mysql-8.0.40-winx64\\bin\\mysql.exe',
        'mysql',
    ] as $bin) {
        if ($bin === 'mysql' || is_file($bin)) {
            $mysql = $bin;
            break;
        }
    }
    if ($mysql) {
        $cfg = require dirname($path, 2) . '/config/database.php';
        $cmd = sprintf(
            '"%s" -u %s %s < "%s"',
            $mysql,
            escapeshellarg($cfg['username']),
            $cfg['password'] !== '' ? '-p' . escapeshellarg($cfg['password']) : '',
            $path
        );
        // PowerShell-friendly
        $ps = "Get-Content -Raw '" . str_replace("'", "''", $path) . "' | & '" . str_replace("'", "''", $mysql) . "' -u " . $cfg['username'] . ($cfg['password'] !== '' ? ' -p' . $cfg['password'] : '');
        exec($ps . ' 2>&1', $out, $code);
        if ($code !== 0) {
            // fallback: PDO exec whole file (mysqlnd may allow multi)
            $pdo->exec($sql);
        }
        return;
    }
    $pdo->exec($sql);
}

try {
    $dsn = sprintf('mysql:host=%s;port=%s;charset=%s', $cfg['host'], $cfg['port'], $cfg['charset']);
    $pdo = new PDO($dsn, $cfg['username'], $cfg['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    $schemaPath = $root . '/database/schema.sql';
    $seedPath = $root . '/database/seed.sql';

    // Prefer shell mysql
    $mysqlBin = 'C:\\laragon\\bin\\mysql\\mysql-8.4.3-winx64\\bin\\mysql.exe';
    if (!is_file($mysqlBin)) {
        $mysqlBin = 'C:\\laragon\\bin\\mysql\\mysql-8.0.40-winx64\\bin\\mysql.exe';
    }
    if (is_file($mysqlBin)) {
        foreach ([$schemaPath, $seedPath, $root . '/database/seed_extra.sql', $root . '/database/seed_outlines.sql', $root . '/database/seed_roles.sql', $root . '/database/seed_certificate_templates.sql', $root . '/database/seed_certificate_templates_extra.sql'] as $file) {
            if (!is_file($file)) {
                continue;
            }
            $cmd = '"' . $mysqlBin . '" -u ' . $cfg['username'] . ' --execute="source ' . str_replace('\\', '/', $file) . '"';
            exec($cmd . ' 2>&1', $out, $code);
            if ($code !== 0) {
                throw new RuntimeException(implode("\n", $out) ?: ('Failed importing ' . basename($file)));
            }
        }
    } else {
        $pdo->exec(file_get_contents($schemaPath));
        $pdo->exec(file_get_contents($seedPath));
        foreach (['seed_extra.sql', 'seed_outlines.sql', 'seed_roles.sql', 'seed_certificate_templates.sql', 'seed_certificate_templates_extra.sql'] as $extraName) {
            $extra = $root . '/database/' . $extraName;
            if (is_file($extra)) {
                $pdo->exec(file_get_contents($extra));
            }
        }
    }

    $pdo->exec('USE `' . str_replace('`', '``', $cfg['dbname']) . '`');
    $users = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    $courses = (int) $pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn();
    $messages[] = "Database `{$cfg['dbname']}` imported successfully.";
    $messages[] = "Seeded {$users} users and {$courses} courses.";
    $messages[] = 'Demo password for all accounts: password123';
} catch (Throwable $e) {
    $ok = false;
    $messages[] = 'Error: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>IGA Installer</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
</head>
<body class="bg-light">
  <div class="container py-5" style="max-width:640px">
    <div class="card shadow-sm border-0">
      <div class="card-body p-4">
        <h1 class="h4 mb-3">IGA Database Installer</h1>
        <?php foreach ($messages as $m): ?>
          <div class="alert alert-<?= $ok ? 'success' : 'danger' ?>"><?= htmlspecialchars($m) ?></div>
        <?php endforeach; ?>
        <?php if ($ok): ?>
          <a class="btn btn-success" href="pages/auth/login.php">Go to Login</a>
          <a class="btn btn-outline-secondary" href="index.php">Home</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</body>
</html>
