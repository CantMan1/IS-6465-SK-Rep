<?php require_once __DIR__ . '/includes/auth.php'; ?>
<?php
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/db.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (!isset($_SESSION['gift_card_csrf_token']) || !is_string($_SESSION['gift_card_csrf_token'])) {
    $_SESSION['gift_card_csrf_token'] = bin2hex(random_bytes(32));
}
if (empty($_SESSION['redemption_csrf'])) {
    $_SESSION['redemption_csrf'] = bin2hex(random_bytes(32));
}

$requestedId = $_GET['id'] ?? '1';
if (!isValidGiftCardId($requestedId)) {
    header('Location: card-list.php');
    exit;
}
$cardId = (int) $requestedId;
$statement = $pdo->prepare(
    'SELECT cardId, cardName, cardType, cardValue, points, description FROM "GIFTCARD" WHERE cardId = :cardId'
);
$statement->execute(['cardId' => $cardId]);
$giftCard = $statement->fetch(PDO::FETCH_ASSOC);
if ($giftCard === false) {
    header('Location: card-list.php');
    exit;
}

$deleteError = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (($_SESSION['role'] ?? '') !== 'Admin') {
        http_response_code(403);
        exit('Access denied.');
    }
    $submittedToken = $_POST['csrf_token'] ?? null;
    $action = $_POST['action'] ?? null;

    if (!is_string($submittedToken) || !hash_equals($_SESSION['gift_card_csrf_token'], $submittedToken)) {
        $deleteError = 'Your request could not be verified. Please try again.';
    } elseif (!is_string($action) || $action !== 'delete') {
        $deleteError = 'Invalid gift card action.';
    } else {
        $redemptionStatement = $pdo->prepare(
            'SELECT COUNT(*) FROM "REDEMPTION" WHERE cardId = :cardId'
        );
        $redemptionStatement->execute(['cardId' => $giftCard['cardId']]);

        if ((int) $redemptionStatement->fetchColumn() > 0) {
            $deleteError = 'This gift card cannot be deleted because it has redemption history.';
        } else {
            $deleteStatement = $pdo->prepare(
                'DELETE FROM "GIFTCARD" WHERE cardId = :cardId'
            );
            $deleteStatement->execute(['cardId' => $giftCard['cardId']]);

            if ($deleteStatement->rowCount() === 1) {
                $_SESSION['deleted_gift_card_name'] = $giftCard['cardName'];
                header('Location: card-delete.php');
                exit;
            }

            $deleteError = 'This gift card could not be deleted. Please refresh and try again.';
        }
    }
}

$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escape($giftCard['cardName']) ?> Details | AirAsia Rewards</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="page-card-details">
    <main class="page-shell">
        <?php $pageTitle = 'Gift Card Details'; require_once __DIR__ . '/includes/header.php'; ?>
        <section class="page-content card-details-content">
            <?php if ($deleteError !== ''): ?>
                <p class="delete-error" role="alert"><?= $escape($deleteError) ?></p>
            <?php endif; ?>
            <article class="gift-card-details">
                <img src="images/gift-card.png" alt="<?= $escape($giftCard['cardName']) ?>">
                <h2><?= $escape($giftCard['cardName']) ?></h2>
                <div class="gift-card-detail-copy">
                    <p><?= $escape($giftCard['description']) ?></p>
                    <p><strong>Gift Card Details</strong><br>
                        Card Type: <?= $escape($giftCard['cardType']) ?><br>
                        Value: $<?= $escape(number_format((float) $giftCard['cardValue'], 2)) ?><br>
                        Points: <?= $escape(number_format((int) $giftCard['points'])) ?></p>
                </div>
                <form method="post" action="process-redemption.php">
                    <input type="hidden" name="cardId" value="<?= $escape((string) $giftCard['cardId']) ?>">
                    <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['redemption_csrf']) ?>">
                    <button type="submit" class="submit-button">Redeem this card</button>
                </form>
                <?php if (($_SESSION['role'] ?? '') === 'Admin'): ?>
                <div class="gift-card-detail-actions">
                    <a href="card-update.php?id=<?= $escape(rawurlencode((string) $giftCard['cardId'])) ?>">Update Gift Card</a>
                    <form class="delete-gift-card-form" method="post" action="card-details.php?id=<?= $escape(rawurlencode((string) $giftCard['cardId'])) ?>" onsubmit="return confirm('Delete this gift card? This action cannot be undone.');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['gift_card_csrf_token']) ?>">
                        <button type="submit">Delete Gift Card</button>
                    </form>
                </div>
                <?php endif; ?>
            </article>
            <a class="back-to-cards" href="card-list.php">Back to Card List</a>
        </section>
        <?php require_once __DIR__ . '/includes/footer.php'; ?>
    </main>
</body>
</html>
