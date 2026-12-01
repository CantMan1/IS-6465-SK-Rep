"Table" Layout:  Use case - PHP page or pages - Database table(s) - Test evidence 

View a Dynamic List of Gift Cards - 'card-list.php' - 'GIFTCARD' - Rendered the page and confirmed all 20 seeded gift cards appeared in the list.

View Dynamic Details of One Gift Card - 'card-details.php' - 'GIFTCARD' - Rendered 'card-details.php?id=1' and confirmed the selected card's category appeared in its details.

Add a Gift Card - 'card-add.php' - 'GIFTCARD' - Tested valid and invalid submissions in isolated SQLite checks, confirmed a valid card appeared in the list and invalid input was rejected.

Update a Gift Card - 'card-update.php' - 'GIFTCARD' - Tested an update in isolated SQLite and confirmed the changed details appeared in the list. Invalid input was rejected.

Delete a Gift Card - 'card-details.php', 'card-delete.php' - 'GIFTCARD' - Tested deletion in isolated SQLite, confirmed the deleted card was removed, and checked the success confirmation path.

**Part8
Log into the system - login.php, authenticate.php - USER - Successfully logged in with the required Admin and Customer accounts

Log out of the system - logout.php - Session only - User is returned to the Login page and cannot reopen a protected page

Add a new customer - cust-add.php - USER - New customer can be created with a hashed password

View customer profile and points - customer-profile.php - USER, ACCOUNT - Customer sees only their own account information

Redeem a gift card - redeem.php, process-redemption.php - ACCOUNT, GIFTCARD, REDEMPTION - Successful redemption inserts a record and reduces points

**Unsure what the requirment was for this section, but verified that all use cases were implmented and are functioning correctly. 

