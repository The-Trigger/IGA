<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$r = iga_login('aline@iga.academy', 'password123');
if (!$r['ok']) {
    fwrite(STDERR, "login failed\n");
    exit(1);
}
$_SESSION['user_id'] = (int) $r['user']['id'];

ob_start();
include __DIR__ . '/../pages/student/courses.php';
$html = ob_get_clean();
$checks = [
    'Full-Stack' => str_contains($html, 'Full-Stack'),
    'iga-card' => str_contains($html, 'iga-card'),
    'sidebar' => str_contains($html, 'iga-sidebar'),
];
foreach ($checks as $k => $v) {
    echo ($v ? '[PASS]' : '[FAIL]') . " {$k}\n";
}
echo 'HTML bytes: ' . strlen($html) . "\n";
