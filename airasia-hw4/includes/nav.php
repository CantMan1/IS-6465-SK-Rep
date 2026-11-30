<?php
function renderNavigation(): void
{
    $role = $_SESSION['role'] ?? '';
    echo '<nav class="site-nav" aria-label="Main navigation">';
    echo '<a href="card-list.php">Gift cards</a>';
    if ($role === 'Admin') {
        echo '<a href="admin-profile.php">My profile</a><a href="card-add.php">Add gift card</a><a href="cust-add.php">Add customer</a>';
    }
    if ($role === 'Customer') {
        echo '<a href="customer-profile.php">My profile</a>';
    }
    if (in_array($role, ['Admin', 'Customer'], true)) {
        echo '<a href="redeem.php">Redeem points</a><a href="logout.php">Logout</a>';
    }
    echo '</nav>';
}
