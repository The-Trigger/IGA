<?php
/**
 * POST JSON: { tool, topic, ...fields, features: [] }
 * Returns: { ok, html, tokens, title }
 */
declare(strict_types=1);

require_once __DIR__ . '/../../../includes/bootstrap.php';
require_once IGA_ROOT . '/includes/instructor-ai-generate.php';

header('Content-Type: application/json; charset=utf-8');

$user = iga_user();
if (!$user || !in_array((string) $user['role'], ['instructor', 'admin'], true)) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
    exit;
}

$raw = file_get_contents('php://input');
$input = json_decode($raw ?: '[]', true);
if (!is_array($input)) {
    $input = $_POST;
}

$toolId = trim((string) ($input['tool'] ?? ''));
if ($toolId === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Missing tool']);
    exit;
}

$result = iga_instructor_ai_render($toolId, $input);

try {
    $stmt = iga_db()->prepare(
        'INSERT INTO ai_usage_logs (user_id, tool_name, tokens_used) VALUES (?, ?, ?)'
    );
    $stmt->execute([
        (int) $user['id'],
        (string) ($result['title'] ?? $toolId),
        (int) $result['tokens'],
    ]);
} catch (Throwable $e) {
    // Non-fatal — still return generation
}

echo json_encode([
    'ok' => true,
    'html' => $result['html'],
    'tokens' => $result['tokens'],
    'title' => $result['title'],
]);
