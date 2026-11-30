<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
if (!empty($_SESSION['user_id'])) { header('Location: card-list.php'); exit; }
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login | AirAsia Rewards</title><link rel="stylesheet" href="css/styles.css"></head>
<body class="page-login"><main class="page-shell"><section class="page-content"><h1 class="login-title">AirAsia Rewards Login</h1>
<form class="login-form" method="post" action="authenticate.php"><label for="username">Username</label><input id="username" name="username" type="text" autocomplete="username" required maxlength="100"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required><button type="submit">Login</button>
<?php if ($error !== ''): ?><p class="login-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?></form></section></main></body></html>
