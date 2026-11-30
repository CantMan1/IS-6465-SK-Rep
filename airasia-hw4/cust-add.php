<?php
require_once __DIR__ . '/includes/authorization.php';
requireRole('Admin');
require_once __DIR__ . '/includes/db.php';
$fields = ['username' => '', 'password' => '', 'firstName' => '', 'lastName' => '', 'points' => '0'];
$errors = []; $created = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['username','password','firstName','lastName','points'] as $field) {
        $value = $_POST[$field] ?? null;
        if (!is_string($value)) { $errors[$field] = 'Enter a valid value.'; }
        else { $fields[$field] = trim($value); }
    }
    if (!isset($errors['username']) && ($fields['username'] === '' || strlen($fields['username']) > 100)) $errors['username'] = 'Username is required and must be 100 characters or fewer.';
    if (!isset($errors['password']) && strlen($fields['password']) < 6) $errors['password'] = 'Password must contain at least 6 characters.';
    foreach (['firstName','lastName'] as $field) if (!isset($errors[$field]) && ($fields[$field] === '' || strlen($fields[$field]) > 100)) $errors[$field] = 'Name is required and must be 100 characters or fewer.';
    if (!isset($errors['points']) && filter_var($fields['points'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>0]]) === false) $errors['points'] = 'Points must be a non-negative whole number.';
    if ($errors === []) {
        $check = $pdo->prepare('SELECT COUNT(*) FROM "USER" WHERE userName = :userName');
        $check->execute(['userName' => $fields['username']]);
        if ((int)$check->fetchColumn() > 0) $errors['username'] = 'That username is already in use.';
    }
    if ($errors === []) {
        try {
            $pdo->beginTransaction();
            $insert = $pdo->prepare("INSERT INTO \"USER\" (userName,password,firstName,lastName,role) VALUES (:userName,:password,:firstName,:lastName,'Customer')");
            $insert->execute(['userName'=>$fields['username'],'password'=>password_hash($fields['password'], PASSWORD_DEFAULT),'firstName'=>$fields['firstName'],'lastName'=>$fields['lastName']]);
            $newUserId = (int)$pdo->lastInsertId();
            $account = $pdo->prepare("INSERT INTO \"ACCOUNT\" (userId,accountType,points) VALUES (:userId,'Rewards',:points)");
            $account->execute(['userId'=>$newUserId,'points'=>(int)$fields['points']]);
            $pdo->commit();
            $created = ['username'=>$fields['username'],'firstName'=>$fields['firstName'],'lastName'=>$fields['lastName'],'points'=>(int)$fields['points']];
            $fields = array_fill_keys(array_keys($fields), '');
        } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); $errors['general'] = 'The customer could not be created. Please try again.'; }
    }
}
$escape = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Add Customer | AirAsia Rewards</title><link rel="stylesheet" href="css/styles.css"></head><body><main class="page-shell"><?php $pageTitle='Add Customer'; require __DIR__.'/includes/header.php'; ?><section class="page-content"><form class="gift-card-form" method="post"><p>Create a customer login and rewards account.</p>
<?php if ($created): ?><div class="delete-confirmation" role="status"><h2>Customer created</h2><p><?= $escape($created['firstName'].' '.$created['lastName']) ?> (<?= $escape($created['username']) ?>) was created with <?= number_format($created['points']) ?> points.</p></div><?php endif; ?>
<?php if ($errors): ?><div class="form-error-summary" role="alert"><ul><?php foreach($errors as $msg): ?><li><?= $escape($msg) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<label for="username">Username</label><input id="username" name="username" maxlength="100" required value="<?= $escape($fields['username']) ?>">
<label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="new-password">
<label for="firstName">First name</label><input id="firstName" name="firstName" maxlength="100" required value="<?= $escape($fields['firstName']) ?>">
<label for="lastName">Last name</label><input id="lastName" name="lastName" maxlength="100" required value="<?= $escape($fields['lastName']) ?>">
<label for="points">Starting reward points</label><input id="points" name="points" type="number" min="0" step="1" required value="<?= $escape($fields['points']) ?>">
<button class="submit-button" type="submit">Create Customer</button><a class="cancel-button" href="card-list.php">Back to cards</a></form></section><?php require __DIR__.'/includes/footer.php'; ?></main></body></html>
