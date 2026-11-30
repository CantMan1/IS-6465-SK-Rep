<?php
$databasePath = __DIR__ . '/../database/rewards.db';
$pdo = new PDO('sqlite:' . $databasePath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->exec('PRAGMA foreign_keys = ON');

// Upgrade the HW3 spelling to the exact userName field in the requirements document.
$userTableExists = $pdo->query("SELECT 1 FROM sqlite_master WHERE type='table' AND name='USER'")->fetchColumn();
if ($userTableExists !== false) {
    $userColumns = $pdo->query('PRAGMA table_info("USER")')->fetchAll(PDO::FETCH_COLUMN, 1);
    if (in_array('username', $userColumns, true) && !in_array('userName', $userColumns, true)) {
        $pdo->exec('ALTER TABLE "USER" RENAME COLUMN username TO userName');
    }
}

foreach (['schema.sql', 'seed.sql'] as $sqlFile) {
    $sqlPath = __DIR__ . '/../database/' . $sqlFile;
    $sql = file_get_contents($sqlPath);
    if ($sql === false) { throw new RuntimeException('Unable to read database file: ' . $sqlFile); }
    $pdo->exec($sql);
}

// HW3 demo accounts were not login accounts. Label them as customers for HW4.
$pdo->exec("UPDATE \"USER\" SET role = 'Customer' WHERE role = 'MEMBER'");

$legacyCardTypes = [
    'Amazon' => 'Retail', 'Starbucks' => 'Dining', 'AirAsia' => 'Travel',
    'Target' => 'Retail', 'Walmart' => 'Retail', 'Best Buy' => 'Retail',
    'Apple' => 'Retail', 'The Home Depot' => 'Retail', 'Lowe\'s' => 'Retail',
    'Uber' => 'Travel', 'Airbnb' => 'Travel', 'Delta Air Lines' => 'Travel',
    'Southwest Airlines' => 'Travel', 'Netflix' => 'Entertainment',
    'Spotify' => 'Entertainment', 'PlayStation' => 'Entertainment', 'Xbox' => 'Entertainment',
    'DoorDash' => 'Dining', 'Chipotle' => 'Dining', 'Sephora' => 'Retail',
];
$placeholders = implode(', ', array_fill(0, count($legacyCardTypes), '?'));
$find = $pdo->prepare('SELECT 1 FROM "GIFTCARD" WHERE cardType IN (' . $placeholders . ') LIMIT 1');
$find->execute(array_keys($legacyCardTypes));
if ($find->fetchColumn() !== false) {
    $update = $pdo->prepare('UPDATE "GIFTCARD" SET cardType = :cardType WHERE cardType = :legacyCardType');
    foreach ($legacyCardTypes as $old => $new) { $update->execute(['cardType'=>$new, 'legacyCardType'=>$old]); }
}
