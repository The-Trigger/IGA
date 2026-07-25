<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$tests = [
    ['aline@iga.academy', 'password123', 'student'],
    ['sarah@iga.academy', 'password123', 'instructor'],
    ['admin@iga.academy', 'password123', 'admin'],
];
foreach ($tests as [$email, $pass, $role]) {
    // clear session between tests
    unset($_SESSION['user_id'], $_SESSION['user_role']);
    $r = iga_login($email, $pass);
    $ok = !empty($r['ok']) && ($r['user']['role'] ?? '') === $role;
    echo ($ok ? '[PASS]' : '[FAIL]') . " {$email} as {$role}\n";
}
echo "DB users: " . iga_db()->query('SELECT COUNT(*) FROM users')->fetchColumn() . "\n";
