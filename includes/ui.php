<?php
/**
 * Shared tiny UI snippets used across portal pages (same CSS classes).
 */
declare(strict_types=1);

function iga_stat_card(string $value, string $label, string $icon, string $extra = '', bool $gold = false): void
{
    $iconClass = $gold ? 'stat-icon gold' : 'stat-icon';
    echo '<div class="stat-card h-100"><div class="d-flex justify-content-between align-items-start"><div>';
    echo '<p class="stat-label">' . e($label) . '</p>';
    echo '<p class="stat-value">' . e($value) . '</p>';
    if ($extra !== '') {
        echo '<small class="text-muted">' . $extra . '</small>';
    }
    echo '</div><div class="' . $iconClass . '"><i class="fas ' . e($icon) . '"></i></div></div></div>';
}

function iga_empty_state(string $message = 'No records found.'): void
{
    echo '<div class="text-center text-muted py-4"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>' . e($message) . '</div>';
}
