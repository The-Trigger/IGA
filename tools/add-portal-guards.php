<?php
/**
 * Add role guards to portal PHP pages (student / instructor / admin).
 */
declare(strict_types=1);

$root = dirname(__DIR__);
$map = [
    'student'    => 'student',
    'instructor' => 'instructor',
    'admin'      => 'admin',
];

foreach ($map as $folder => $role) {
    $dir = $root . '/pages/' . $folder;
    foreach (glob($dir . '/*.php') as $file) {
        $base = basename($file);
        // Dashboards already handcrafted with guards
        if ($base === 'dashboard.php') {
            continue;
        }
        $src = file_get_contents($file);
        if ($src === false) {
            continue;
        }
        if (str_contains($src, 'iga_require_login')) {
            echo "skip {$folder}/{$base}\n";
            continue;
        }
        $needle = "require_once __DIR__ . '/../../includes/bootstrap.php';";
        if (!str_contains($src, $needle)) {
            echo "no-bootstrap {$folder}/{$base}\n";
            continue;
        }
        $replacement = $needle . "\n\$user = iga_require_login('{$role}');\n\$igaCurrent = " . var_export($base, true) . ";";
        $src = str_replace($needle, $replacement, $src);
        // Fix logout links in converted markup
        $src = str_replace('login.php"><i class="fas fa-right-from-bracket', 'logout.php"><i class="fas fa-right-from-bracket', $src);
        $src = str_replace("login.php'><i class=\"fas fa-right-from-bracket", "logout.php'><i class=\"fas fa-right-from-bracket", $src);
        file_put_contents($file, $src);
        echo "guard {$folder}/{$base}\n";
    }
}

echo "Done.\n";
