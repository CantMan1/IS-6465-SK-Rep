<?php
require_once __DIR__ . '/includes/auth.php'; require_once __DIR__ . '/includes/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: redeem.php'); exit; }
$token = $_POST['csrf_token'] ?? '';
if (!is_string($token) || empty($_SESSION['redemption_csrf']) || !hash_equals($_SESSION['redemption_csrf'], $token)) { $_SESSION['redemption_error'] = 'Your request could not be verified. Please try again.'; header('Location: redeem.php'); exit; }
$cardId=$_POST['cardId']??null;
if (!is_string($cardId) || filter_var($cardId,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]])===false) { $_SESSION['redemption_error']='Select a valid gift card.'; header('Location: redeem.php'); exit; }
try {
    $pdo->beginTransaction();
    $accountStmt=$pdo->prepare('SELECT accountId,points FROM "ACCOUNT" WHERE userId=:userId ORDER BY accountId LIMIT 1');
    $accountStmt->execute(['userId'=>currentUserId()]); $account=$accountStmt->fetch(PDO::FETCH_ASSOC);
    $cardStmt=$pdo->prepare('SELECT cardId,cardName,points FROM "GIFTCARD" WHERE cardId=:cardId'); $cardStmt->execute(['cardId'=>(int)$cardId]); $card=$cardStmt->fetch(PDO::FETCH_ASSOC);
    if (!$account || !$card) { throw new RuntimeException('The selected gift card or rewards account could not be found.'); }
    if ((int)$account['points'] < (int)$card['points']) { throw new DomainException('You do not have enough points to redeem this gift card.'); }
    $newBalance=(int)$account['points']-(int)$card['points'];
    $update=$pdo->prepare('UPDATE "ACCOUNT" SET points=:points WHERE accountId=:accountId AND points>=:required');
    $update->execute(['points'=>$newBalance,'accountId'=>$account['accountId'],'required'=>$card['points']]);
    if ($update->rowCount() !== 1) { throw new RuntimeException('Your points could not be updated. Please try again.'); }
    $insert=$pdo->prepare('INSERT INTO "REDEMPTION" (date,pointsRedeemed,accountId,cardId) VALUES (:date,:points,:accountId,:cardId)');
    $insert->execute(['date'=>date('Y-m-d H:i:s'),'points'=>$card['points'],'accountId'=>$account['accountId'],'cardId'=>$card['cardId']]);
    $pdo->commit();
    $_SESSION['redemption_notice']='Successfully redeemed '. $card['cardName'] .'. Your updated balance is '.number_format($newBalance).' points.';
} catch (DomainException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack(); $_SESSION['redemption_error']=$e->getMessage();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack(); $_SESSION['redemption_error']='Redemption could not be completed. No points were deducted. Please try again.';
}
header('Location: redeem.php'); exit;
