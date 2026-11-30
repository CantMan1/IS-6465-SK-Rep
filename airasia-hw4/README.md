# AirAsia Rewards HW4

## Setup
1. Use PHP 8 with PDO SQLite enabled.
2. Ensure `database/rewards.db` is writable by the PHP process.
3. Open `login.php` through a PHP-enabled web server.
4. To create a fresh database, run `database/schema.sql` followed by `database/seed.sql` using SQLite. The committed `database/rewards.db` is already initialized.

## Test logins
- Admin: `bsmith` / `mysecret` (Bob Smith, 0 points)
- Customer: `pjones` / `acrobat` (Peter Jones, 5,000 points)

Passwords are stored as `password_hash()` hashes. The five legacy HW3 demo users and their account balances are retained; they are not login test accounts.

## Roles
Both Admin and Customer can view gift cards and redeem them. Admin can view their administrator profile, add, update, and delete gift cards, and create customers. Customer can view only their own profile and point balance. Protected pages enforce access on the server, not only in navigation.

## Database
The schema follows the AirAsia Requirements Document ERD and field names: `USER(userId,userName,password,firstName,lastName,role)`, `ACCOUNT(accountId,userId,accountType,points)`, `GIFTCARD(cardId,cardName,cardType,cardValue,points)`, and `REDEMPTION(redeemId,date,pointsRedeemed,accountId,cardId)`. The HW3 `GIFTCARD.description` field is retained as an extension used by the existing UI.

## Redemption
`process-redemption.php` checks the authenticated user, gift card, and available points. It inserts a redemption record and deducts points in one PDO transaction; any failure rolls the transaction back.

## Validation tests
Run `php tests/validation-tests.php`. Also review `test-report.md` for the checks that could be executed in this environment.
