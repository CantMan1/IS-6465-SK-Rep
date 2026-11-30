<?php
require_once __DIR__ . '/auth.php';

function requireRole(string ...$allowedRoles): void
{
    if (!in_array(currentUserRole(), $allowedRoles, true)) {
        http_response_code(403);
        echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Access denied | AirAsia Rewards</title><link rel="stylesheet" href="css/styles.css"></head><body><main class="page-shell page-access-denied">';
        $pageTitle = 'Access denied';
        require __DIR__ . '/header.php';
        echo '<section class="page-content access-denied-content"><article class="access-denied-card" role="alert"><span class="access-denied-icon" aria-hidden="true">!</span><p class="access-denied-code">403 · FORBIDDEN</p><h2>Access denied</h2><p>You do not have permission to view this page.</p><a class="access-denied-link" href="card-list.php">Return to gift cards</a></article></section>';
        require __DIR__ . '/footer.php';
        echo '</main></body></html>';
        exit;
    }
}
