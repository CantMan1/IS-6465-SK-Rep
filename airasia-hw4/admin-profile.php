<?php
require_once __DIR__ . '/includes/authorization.php';
requireRole('Admin');
require_once __DIR__ . '/includes/db.php';

$stmt = $pdo->prepare('SELECT userName,firstName,lastName,role FROM "USER" WHERE userId=:userId');
$stmt->execute(['userId' => currentUserId()]);
$profile = $stmt->fetch();
if (!$profile) {
    http_response_code(404);
    exit('Administrator profile not found.');
}

$escape = static fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Profile | AirAsia Rewards</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<main class="page-shell">
    <?php $pageTitle = 'My Administrator Profile'; require __DIR__ . '/includes/header.php'; ?>
    <section class="page-content">
        <article class="gift-card-details">
            <h2><?= $escape($profile['firstName'] . ' ' . $profile['lastName']) ?></h2>
            <p>Username: <?= $escape($profile['userName']) ?></p>
            <p>Account role: <strong><?= $escape($profile['role']) ?></strong></p>
            <h3>Administrator access</h3>
            <p>You can manage gift cards and create customer accounts.</p>
            <p><a href="card-add.php">Add a gift card</a> · <a href="cust-add.php">Add a customer</a></p>
        </article>
    </section>
    <?php require __DIR__ . '/includes/footer.php'; ?>
</main>
</body>
</html>
