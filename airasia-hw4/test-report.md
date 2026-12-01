**Part9
"Table" Layout: Test ID - Test - Test steps and input - Expected result - Actual result - Pass/Fail 

T09 - Admin Login - Enter bsmith for username and mysecret for password - Admin can log in with bsmith and mysecret - Admin can log in with bsmith and mysecret - Pass

T10 - Customer Login - Enter pjones for the username and acrobat for password - Customer can log in with pjones and acrobat - Customer can log in with pjones and acrobat - Pass

T11 - Invalid login - Enter login credeentials for an account that doesnt exist/incorrect credentials for an account that does exist - Login fails safely with an incorrect username or password - Login fails safely with an incorrect username or password - Pass

T12 - Unathenticated Page Access - Logged in, copied valid page link, logged out, pasted valid page link in URL - A user who is not logged in is redirected to login.php - A user who is not logged in is redirected to login.php - Pass

T13 - Customer attempts Admin page access - Logged into admin account, copied valid admin-only page link, logged out of admin, logged into user, pasted admin-only link into URL - The Customer is denied access to an Admin only page - The Customer is denied access to an Admin only page - Pass

T14 - Add customer - Filled the "add customer" page as an admin and clicked "add customer" - Admin creates a new customer and the stored password is hashed - Admin creates a new customer and the stored password is hashed - Pass

T15 - Successful redemption - Redeemed a gift card worth 2000 points while having a balance of 4000 points - A REDEMPTION record is created and the Customer’s points decrease by the required amount - A REDEMPTION record is created and the Customer’s points decrease by the required amount - Pass

T16 - Insufficient Point Redemption - Attempted to redeem a gift card with a cost higher than the amount of points in the user's balance - No REDEMPTION record is created and the Customer’s points do not change - No REDEMPTION record is created and the Customer’s points do not change - Pass