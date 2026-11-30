<?php
require_once __DIR__ . '/includes/auth.php'; require_once __DIR__ . '/includes/db.php';
if (empty($_SESSION['redemption_csrf'])) { $_SESSION['redemption_csrf'] = bin2hex(random_bytes(32)); }
$accountStmt=$pdo->prepare('SELECT accountId,points FROM "ACCOUNT" WHERE userId=:userId ORDER BY accountId LIMIT 1'); $accountStmt->execute(['userId'=>currentUserId()]); $account=$accountStmt->fetch(PDO::FETCH_ASSOC);
$cards=$pdo->query('SELECT cardId,cardName,cardValue,points,description FROM "GIFTCARD" ORDER BY cardName')->fetchAll(PDO::FETCH_ASSOC);
$notice=$_SESSION['redemption_notice']??null; unset($_SESSION['redemption_notice']);
$error=$_SESSION['redemption_error']??null; unset($_SESSION['redemption_error']);
$escape=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Redeem Gift Cards | AirAsia Rewards</title><link rel="stylesheet" href="css/styles.css"></head><body><main class="page-shell"><?php $pageTitle='Redeem Gift Cards'; require __DIR__.'/includes/header.php'; ?><section class="page-content">
<?php if($notice): ?><p class="delete-confirmation" role="status"><?= $escape($notice) ?></p><?php endif; ?><?php if($error): ?><p class="form-error-summary" role="alert"><?= $escape($error) ?></p><?php endif; ?>
<?php if(!$account): ?><p>No rewards account is linked to this login. Contact an administrator.</p><?php else: ?><p>Available points: <strong><?= number_format((int)$account['points']) ?></strong></p><div class="gift-card-list">
<?php foreach($cards as $card): ?><article class="gift-card-item"><img src="images/gift-card.png" alt="<?= $escape($card['cardName']) ?>"><div class="gift-card-copy"><h2><?= $escape($card['cardName']) ?></h2><p><?= $escape($card['description']) ?></p><p>Value: $<?= number_format((float)$card['cardValue'],2) ?> | Required: <?= number_format((int)$card['points']) ?> points</p><form method="post" action="process-redemption.php"><input type="hidden" name="cardId" value="<?= (int)$card['cardId'] ?>"><input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['redemption_csrf']) ?>"><button type="submit" class="submit-button">Redeem this card</button></form></div></article><?php endforeach; ?>
</div><?php endif; ?></section><?php require __DIR__.'/includes/footer.php'; ?></main></body></html>
