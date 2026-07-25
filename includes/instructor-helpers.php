<?php
/**
 * Instructor portal helpers — ownership checks + slug uniqueness.
 */
declare(strict_types=1);

function iga_slugify(string $text): string
{
    $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $text) ?? ''));
    return trim($slug, '-') ?: 'item';
}

function iga_unique_course_slug(string $base, ?int $ignoreId = null): string
{
    $slug = $base;
    $n = 2;
    while (true) {
        $sql = 'SELECT id FROM courses WHERE slug = ?';
        $params = [$slug];
        if ($ignoreId) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }
        $sql .= ' LIMIT 1';
        if (!iga_fetch_one($sql, $params)) {
            return $slug;
        }
        $slug = $base . '-' . $n;
        $n++;
    }
}

/** @return array|null Course row owned by this instructor */
function iga_instructor_course(int $courseId, int $instructorId): ?array
{
    if ($courseId < 1) {
        return null;
    }
    return iga_fetch_one(
        'SELECT * FROM courses WHERE id = ? AND instructor_id = ?',
        [$courseId, $instructorId]
    );
}

function iga_instructor_owns_course(int $courseId, int $instructorId): bool
{
    return iga_instructor_course($courseId, $instructorId) !== null;
}

function iga_map_lesson_content_type(string $uiType): string
{
    return match ($uiType) {
        'video', 'audio' => 'video',
        'unit', 'notes', 'pdf', 'slides', 'resources', 'text' => 'text',
        'quiz' => 'quiz',
        'live' => 'live',
        default => 'video',
    };
}

function iga_redirect_instructor(string $path, array $query = []): never
{
    $url = iga_url($path);
    if ($query) {
        $url .= (str_contains($url, '?') ? '&' : '?') . http_build_query($query);
    }
    header('Location: ' . $url);
    exit;
}
