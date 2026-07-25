<?php
/**
 * IGA — Data access helpers (all UI lists/stats from MySQL)
 */
declare(strict_types=1);

function iga_fetch_all(string $sql, array $params = []): array
{
    $stmt = iga_db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function iga_fetch_one(string $sql, array $params = []): ?array
{
    $stmt = iga_db()->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row ?: null;
}

function iga_count(string $sql, array $params = []): int
{
    $stmt = iga_db()->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

function iga_notifications(int $userId, int $limit = 8): array
{
    return iga_fetch_all(
        'SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ' . (int) $limit,
        [$userId]
    );
}

function iga_unread_notif_count(int $userId): int
{
    return iga_count('SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0', [$userId]);
}

function iga_student_enrollments(int $userId): array
{
    return iga_fetch_all(
        'SELECT e.*, c.title, c.slug, c.format, c.difficulty, c.thumbnail_icon, c.price, c.rating,
                c.duration_hours, u.first_name AS instructor_first, u.last_name AS instructor_last,
                l.title AS lesson_title
         FROM enrollments e
         JOIN courses c ON c.id = e.course_id
         JOIN users u ON u.id = c.instructor_id
         LEFT JOIN lessons l ON l.id = e.current_lesson_id
         WHERE e.user_id = ?
         ORDER BY e.progress_percent DESC',
        [$userId]
    );
}

function iga_published_courses(?int $limit = null): array
{
    $sql = "SELECT c.*, cat.name AS category_name, cat.slug AS category_slug,
                   u.first_name, u.last_name, u.avatar_initials, u.title AS instructor_title
            FROM courses c
            LEFT JOIN categories cat ON cat.id = c.category_id
            JOIN users u ON u.id = c.instructor_id
            WHERE c.status = 'published'
            ORDER BY c.students_count DESC";
    if ($limit) {
        $sql .= ' LIMIT ' . (int) $limit;
    }
    return iga_fetch_all($sql);
}

function iga_instructor_display_name(array $u): string
{
    $name = trim(($u['first_name'] ?? '') . ' ' . ($u['last_name'] ?? ''));
    $title = trim((string) ($u['instructor_title'] ?? $u['title'] ?? ''));
    return $title !== '' ? ($title . ' ' . $name) : $name;
}

function iga_setting(string $key, ?string $default = null): ?string
{
    $row = iga_fetch_one('SELECT setting_value FROM settings WHERE setting_key = ?', [$key]);
    return $row ? (string) $row['setting_value'] : $default;
}

function iga_role_badge_class(string $role): string
{
    return match ($role) {
        'admin' => 'bg-danger',
        'instructor' => 'bg-warning text-dark',
        default => 'bg-success',
    };
}

function iga_status_badge_class(string $status): string
{
    return match ($status) {
        'active', 'published', 'completed', 'paid', 'issued', 'synced', 'graded', 'open', 'live' => 'bg-success-subtle text-success',
        'pending', 'submitted', 'in_progress', 'draft', 'scheduled', 'maybe' => 'bg-warning-subtle text-warning',
        'suspended', 'failed', 'refunded', 'revoked', 'blocked', 'expired', 'closed' => 'bg-danger-subtle text-danger',
        default => 'bg-secondary-subtle text-secondary',
    };
}

/**
 * Shared portal page chrome: head + sidebar + topbar open tags.
 * $portal = student|instructor|admin
 */
function iga_portal_begin(string $portal, array $user, string $pageTitle, string $igaCurrent, array $opts = []): void
{
    $pageDescription = $opts['description'] ?? $pageTitle;
    $notifications = $opts['notifications'] ?? iga_notifications((int) $user['id']);
    $notifCount = $opts['notifCount'] ?? iga_unread_notif_count((int) $user['id']);
    $topbarTitle = $opts['topbarTitle'] ?? $pageTitle;
    $pendingBadge = $opts['pendingBadge'] ?? iga_unread_notif_count((int) $user['id']);
    $GLOBALS['igaPortal'] = $portal;
    require IGA_ROOT . '/includes/portal-head.php';
    echo '<body class="dashboard-body">';
    echo '<a class="visually-hidden-focusable" href="#mainContent">Skip to content</a>';
    if ($portal === 'student') {
        require IGA_ROOT . '/includes/student-sidebar.php';
        echo '<div id="sidebarBackdrop" class="sidebar-backdrop" aria-hidden="true"></div><div class="iga-main">';
        require IGA_ROOT . '/includes/student-topbar.php';
    } elseif ($portal === 'instructor') {
        echo '<div id="sidebarBackdrop" class="sidebar-backdrop" aria-hidden="true"></div>';
        require IGA_ROOT . '/includes/instructor-sidebar.php';
        echo '<div class="iga-main">';
        require IGA_ROOT . '/includes/instructor-topbar.php';
    } else {
        require IGA_ROOT . '/includes/admin-sidebar.php';
        echo '<div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div><div class="iga-main">';
        require IGA_ROOT . '/includes/admin-topbar.php';
    }
    echo '<main id="mainContent" class="iga-content">';
}

function iga_portal_end(array $extraJs = []): void
{
    echo '</main></div>';

    // Instructor pages all get the AI assist picker + generate modal
    if (($GLOBALS['igaPortal'] ?? '') === 'instructor') {
        require IGA_ROOT . '/includes/instructor-ai-widget.php';
        $aiScript = iga_asset('js/instructor-ai.js');
        if (!in_array($aiScript, $extraJs, true)) {
            $extraJs[] = $aiScript;
        }
    }

    // Bring page-level vars into include scope for portal-scripts.php
    $inlineFooterScripts = $GLOBALS['inlineFooterScripts'] ?? ($inlineFooterScripts ?? '');
    require IGA_ROOT . '/includes/portal-scripts.php';
}
