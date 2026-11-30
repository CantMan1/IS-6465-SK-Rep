<?php
require_once __DIR__ . '/auth.php';

function requireRole(string ...$allowedRoles): void
{
    if (!in_array(currentUserRole(), $allowedRoles, true)) {
        http_response_code(403);
        $pageTitle = 'Access denied';
        require __DIR__ . '/header.php';
        echo '<main class="page-content"><h2>Access denied</h2><p>You do not have permission to view this page.</p><p><a href="card-list.php">Return to gift cards</a></p></main>';
        require __DIR__ . '/footer.php';
        exit;
    }
}
