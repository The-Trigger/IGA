<?php
/**
 * One-click demo login — no form fill needed.
 * Usage: demo-login.php?as=student|instructor|admin
 */
require_once __DIR__ . '/../../includes/bootstrap.php';

$demos = [
    'student'    => 'aline@iga.academy',
    'instructor' => 'sarah@iga.academy',
    'admin'      => 'admin@iga.academy',
];

$as = strtolower(trim((string) ($_GET['as'] ?? $_POST['as'] ?? '')));
$email = $demos[$as] ?? null;

if ($email === null) {
    iga_flash('error', 'Unknown demo account.');
    header('Location: ' . iga_url('pages/auth/login.php'));
    exit;
}

$result = iga_login($email, 'password123');
if (!$result['ok']) {
    iga_flash('error', $result['error'] ?? 'Demo login failed.');
    header('Location: ' . iga_url('pages/auth/login.php'));
    exit;
}

header('Location: ' . iga_portal_for_role((string) ($result['user']['role'] ?? 'student')));
exit;
