<?php
/**
 * IGA — Authentication & role helpers
 */
declare(strict_types=1);

function iga_clear_user_cache(): void
{
    $GLOBALS['__iga_user_cache'] = null;
}

function iga_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    if (isset($GLOBALS['__iga_user_cache'])
        && is_array($GLOBALS['__iga_user_cache'])
        && (int) $GLOBALS['__iga_user_cache']['id'] === (int) $_SESSION['user_id']) {
        return $GLOBALS['__iga_user_cache'];
    }

    try {
        $stmt = iga_db()->prepare(
            'SELECT id, email, first_name, last_name, role, status, avatar_initials,
                    xp, coins, level, streak_days, badges_count, phone, bio, title, two_factor_enabled, created_at
             FROM users WHERE id = ? AND status = ? LIMIT 1'
        );
        $stmt->execute([(int) $_SESSION['user_id'], 'active']);
        $user = $stmt->fetch() ?: null;
        if (!$user) {
            iga_clear_user_cache();
            unset($_SESSION['user_id'], $_SESSION['user_role']);
            return null;
        }
        $GLOBALS['__iga_user_cache'] = $user;
        return $user;
    } catch (Throwable $e) {
        return null;
    }
}

function iga_logged_in(): bool
{
    return iga_user() !== null;
}

function iga_full_name(?array $user = null): string
{
    $user = $user ?? iga_user();
    if (!$user) {
        return '';
    }
    return trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
}

function iga_initials(?array $user = null): string
{
    $user = $user ?? iga_user();
    if (!$user) {
        return '?';
    }
    if (!empty($user['avatar_initials'])) {
        return strtoupper((string) $user['avatar_initials']);
    }
    $f = mb_substr((string) ($user['first_name'] ?? ''), 0, 1);
    $l = mb_substr((string) ($user['last_name'] ?? ''), 0, 1);
    return strtoupper($f . $l) ?: '?';
}

function iga_login(string $email, string $password): array
{
    $stmt = iga_db()->prepare(
        'SELECT * FROM users WHERE email = ? LIMIT 1'
    );
    $stmt->execute([strtolower(trim($email))]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return ['ok' => false, 'error' => 'Invalid email or password.'];
    }
    if (($user['status'] ?? '') !== 'active') {
        return ['ok' => false, 'error' => 'Your account is not active.'];
    }

    if (!headers_sent()) {
        session_regenerate_id(true);
    }
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['user_role'] = $user['role'];
    iga_clear_user_cache();

    // Login history
    try {
        $ins = iga_db()->prepare(
            'INSERT INTO login_history (user_id, ip_address, user_agent, status) VALUES (?, ?, ?, ?)'
        );
        $ins->execute([
            (int) $user['id'],
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
            'success',
        ]);
    } catch (Throwable $e) {
        // non-fatal
    }

    return ['ok' => true, 'user' => $user];
}

function iga_logout(): void
{
    iga_clear_user_cache();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'] ?? '', (bool) $p['secure'], (bool) $p['httponly']);
    }
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

function iga_require_login(?string $role = null): array
{
    $user = iga_user();
    if (!$user) {
        iga_flash('error', 'Please sign in to continue.');
        header('Location: ' . iga_url('pages/auth/login.php'));
        exit;
    }
    if ($role !== null && $user['role'] !== $role) {
        header('Location: ' . iga_url('pages/errors/403.php'));
        exit;
    }
    return $user;
}

function iga_portal_for_role(string $role): string
{
    return match ($role) {
        'instructor' => iga_url('pages/instructor/dashboard.php'),
        'admin'      => iga_url('pages/admin/dashboard.php'),
        default      => iga_url('pages/student/dashboard.php'),
    };
}

function iga_register(array $data): array
{
    $email = strtolower(trim((string) ($data['email'] ?? '')));
    $password = (string) ($data['password'] ?? '');
    $first = trim((string) ($data['first_name'] ?? ''));
    $last = trim((string) ($data['last_name'] ?? ''));
    $role = ($data['role'] ?? 'student') === 'instructor' ? 'instructor' : 'student';

    if ($email === '' || $password === '' || $first === '' || $last === '') {
        return ['ok' => false, 'error' => 'All fields are required.'];
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'error' => 'Please enter a valid email.'];
    }
    if (strlen($password) < 6) {
        return ['ok' => false, 'error' => 'Password must be at least 6 characters.'];
    }

    $check = iga_db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $check->execute([$email]);
    if ($check->fetch()) {
        return ['ok' => false, 'error' => 'An account with this email already exists.'];
    }

    $initials = strtoupper(mb_substr($first, 0, 1) . mb_substr($last, 0, 1));
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = iga_db()->prepare(
        'INSERT INTO users (email, password_hash, first_name, last_name, role, status, avatar_initials, xp, streak_days, badges_count)
         VALUES (?, ?, ?, ?, ?, ?, ?, 0, 0, 0)'
    );
    $stmt->execute([$email, $hash, $first, $last, $role, 'active', $initials]);

    return ['ok' => true, 'user_id' => (int) iga_db()->lastInsertId(), 'email' => $email];
}
