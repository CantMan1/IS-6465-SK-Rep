<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
require_once __DIR__ . '/includes/db.php';
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
if (!is_string($username) || !is_string($password) || trim($username) === '' || $password === '') {
    $_SESSION['login_error'] = 'Login unsuccessful. Check your credentials and try again.';
    header('Location: login.php'); exit;
}
$stmt = $pdo->prepare('SELECT userId, userName, password, role FROM "USER" WHERE userName = :userName LIMIT 1');
$stmt->execute(['userName' => trim($username)]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if ($user === false || !password_verify($password, $user['password'])) {
    $_SESSION['login_error'] = 'Login unsuccessful. Check your credentials and try again.';
    header('Location: login.php'); exit;
}
session_regenerate_id(true);
$_SESSION = [
    'user_id' => (int) $user['userId'],
    'username' => $user['userName'],
    'role' => $user['role'],
];
header('Location: card-list.php');
exit;
