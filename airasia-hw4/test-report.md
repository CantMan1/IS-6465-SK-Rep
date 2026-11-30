# HW4 Test Report

| Test ID | Test | Steps / input | Actual result | Status |
|---|---|---|---|---|
| T01 | Existing validation suite | Run `php tests/validation-tests.php`. | All 7 validation checks printed PASS; 0 failed. | PASS |
| T02 | PHP syntax | Run `php -l` against every PHP file. | All 20 PHP files passed syntax checks. | PASS |
| T03 | Fresh schema and seed | Execute `schema.sql` and `seed.sql` against a new SQLite database; inspect tables and seed counts. | Required four tables created; 7 users/accounts and 20 gift cards seeded. | PASS |
| T04 | Required test credentials | Inspect `bsmith` and `pjones` rows and run PHP `password_verify()` against the stored hashes. | Roles and names are correct; both supplied passwords verify against hashes. | PASS |
| T05 | Preserve HW3 data | Inspect the committed `rewards.db`. | All 20 gift cards and the five original account balances (2,500; 1,800; 3,200; 950; 4,100) remain present. | PASS |
| T06 | Successful redemption transaction | In an isolated test database, redeem the first seeded card using the customer account. | Points decrease by the card cost and one REDEMPTION row is inserted. | PASS |
| T07 | Insufficient-points behavior | Attempt a redemption using the Admin account with its default zero points. | No points are deducted and no additional REDEMPTION row is created. | PASS |
| T08 | Database test harness | Run `python tests/database-tests.py`. | All schema, seed, successful redemption, and insufficient-points checks printed PASS. | PASS |

## Environment limitation

The available PHP CLI has no PDO SQLite driver (`could not find driver`). Therefore, the PHP pages could not be exercised through a live PHP-to-SQLite web request in this environment. PHP syntax, the PHP validation suite, SQLite schema/seed behavior, transaction outcomes, and password hash verification were tested independently. Run the application in a PHP environment with `pdo_sqlite` enabled for end-to-end browser testing.
