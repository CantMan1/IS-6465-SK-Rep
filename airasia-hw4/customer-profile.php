<?php
require_once __DIR__ . '/includes/authorization.php'; requireRole('Customer');
require_once __DIR__ . '/includes/db.php';
$stmt=$pdo->prepare('SELECT u.userName,u.firstName,u.lastName,a.accountId,a.accountType,a.points FROM "USER" u JOIN "ACCOUNT" a ON a.userId=u.userId WHERE u.userId=:userId ORDER BY a.accountId LIMIT 1');
$stmt->execute(['userId'=>currentUserId()]); $profile=$stmt->fetch(PDO::FETCH_ASSOC);
if (!$profile) { http_response_code(404); exit('Rewards account not found.'); }
$escape=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>My Profile | AirAsia Rewards</title><link rel="stylesheet" href="css/styles.css"></head><body><main class="page-shell"><?php $pageTitle='My Customer Profile'; require __DIR__.'/includes/header.php'; ?><section class="page-content"><article class="gift-card-details"><h2><?= $escape($profile['firstName'].' '.$profile['lastName']) ?></h2><p>Username: <?= $escape($profile['userName']) ?></p><p>Account type: <?= $escape($profile['accountType']) ?></p><p>Available reward points: <strong><?= number_format((int)$profile['points']) ?></strong></p><a href="redeem.php">Redeem gift cards</a></article></section><?php require __DIR__.'/includes/footer.php'; ?></main></body></html>
