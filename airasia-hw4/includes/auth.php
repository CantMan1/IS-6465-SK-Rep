<?php
// Start the existing session and require an authenticated user on protected pages.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function requireLogin(): void
{
    if (empty($_SESSION['user_id']) || empty($_SESSION['username']) || empty($_SESSION['role'])) {
        header('Location: login.php');
        exit;
    }
}

function currentUserId(): int
{
    return (int) ($_SESSION['user_id'] ?? 0);
}

function currentUserRole(): string
{
    return (string) ($_SESSION['role'] ?? '');
}

requireLogin();
