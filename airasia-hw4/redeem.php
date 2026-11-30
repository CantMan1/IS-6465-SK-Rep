<?php
require_once __DIR__ . '/includes/auth.php'; require_once __DIR__ . '/includes/db.php';
$redeemedStmt=$pdo->prepare('SELECT g.cardId,g.cardName,r.date,r.pointsRedeemed FROM "REDEMPTION" r JOIN "ACCOUNT" a ON a.accountId=r.accountId JOIN "GIFTCARD" g ON g.cardId=r.cardId WHERE a.userId=:userId ORDER BY r.date DESC,r.redeemId DESC');
$redeemedStmt->execute(['userId'=>currentUserId()]);
$redeemedCards=$redeemedStmt->fetchAll(PDO::FETCH_ASSOC);
$notice=$_SESSION['redemption_notice']??null; unset($_SESSION['redemption_notice']);
$error=$_SESSION['redemption_error']??null; unset($_SESSION['redemption_error']);
$escape=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Your Redeemed Gift Cards | AirAsia Rewards</title><link rel="stylesheet" href="css/styles.css"></head><body><main class="page-shell"><?php $pageTitle='Your Redeemed Gift Cards'; require __DIR__.'/includes/header.php'; ?><section class="page-content">
<?php if($notice): ?><p class="delete-confirmation" role="status"><?= $escape($notice) ?></p><?php endif; ?><?php if($error): ?><p class="form-error-summary" role="alert"><?= $escape($error) ?></p><?php endif; ?>
<section class="redeemed-cards" aria-labelledby="redeemed-cards-heading"><h2 id="redeemed-cards-heading">Your redeemed cards</h2>
<?php if (!$redeemedCards): ?><p>You have not redeemed any cards yet.</p><?php else: ?><ul>
<?php foreach($redeemedCards as $redeemedCard): ?><li><a href="card-details.php?id=<?= rawurlencode((string)(int)$redeemedCard['cardId']) ?>"><?= $escape($redeemedCard['cardName']) ?></a> <span class="claimed-indicator">Claimed</span> - redeemed <?= $escape($redeemedCard['date']) ?> (<?= number_format((int)$redeemedCard['pointsRedeemed']) ?> points)</li><?php endforeach; ?>
</ul><?php endif; ?></section></section><?php require __DIR__.'/includes/footer.php'; ?></main></body></html>
