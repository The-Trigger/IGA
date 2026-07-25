<?php
require_once __DIR__ . '/../includes/bootstrap.php';

foreach (['aline@iga.academy', 'sarah@iga.academy', 'admin@iga.academy'] as $email) {
    unset($_SESSION['user_id'], $_SESSION['user_role']);
    $r = iga_login($email, 'password123');
    if (!$r['ok']) {
        echo "[FAIL login] {$email}: " . ($r['error'] ?? '?') . "\n";
        continue;
    }
    $role = $r['user']['role'];
    $url = iga_portal_for_role($role);
    echo "[OK login] {$email} role={$role} -> {$url}\n";

    // Simulate require_login for portal
    try {
        $u = iga_require_login($role);
        echo "  require_login({$role}): OK {$u['email']}\n";
    } catch (Throwable $e) {
        echo "  require_login ERROR: " . $e->getMessage() . "\n";
    }

    // Try including dashboard (catch redirects/exits by checking syntax via render)
    $dash = match ($role) {
        'instructor' => __DIR__ . '/../pages/instructor/dashboard.php',
        'admin' => __DIR__ . '/../pages/admin/dashboard.php',
        default => __DIR__ . '/../pages/student/dashboard.php',
    };
    ob_start();
    try {
        include $dash;
        $html = ob_get_clean();
        echo "  dashboard HTML: " . strlen($html) . " bytes, has-error=" . (str_contains($html, 'Fatal') || str_contains($html, 'Warning') ? 'YES' : 'no') . "\n";
        if (preg_match('/Fatal error|Parse error|Uncaught/i', $html, $m)) {
            echo "  ERR snippet: " . substr($html, 0, 400) . "\n";
        }
    } catch (Throwable $e) {
        ob_end_clean();
        echo "  dashboard THROW: " . $e->getMessage() . "\n";
    }
}
