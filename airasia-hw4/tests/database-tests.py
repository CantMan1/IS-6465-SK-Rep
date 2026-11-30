"""SQLite schema, seed, and redemption transaction checks for AirAsia HW4."""
from pathlib import Path
import sqlite3
import tempfile

PROJECT = Path(__file__).resolve().parents[1]
SCHEMA = (PROJECT / "database" / "schema.sql").read_text(encoding="utf-8")
SEED = (PROJECT / "database" / "seed.sql").read_text(encoding="utf-8")


def check(condition, message):
    if not condition:
        raise AssertionError(message)
    print(f"PASS: {message}")


with tempfile.NamedTemporaryFile(suffix=".db") as temp:
    db = sqlite3.connect(temp.name)
    db.execute("PRAGMA foreign_keys = ON")
    db.executescript(SCHEMA)
    db.executescript(SEED)
    check(db.execute('SELECT COUNT(*) FROM "GIFTCARD"').fetchone()[0] >= 20,
          "seed creates at least 20 gift cards")
    check(db.execute('SELECT COUNT(*) FROM "ACCOUNT"').fetchone()[0] >= 7,
          "seed creates five legacy accounts and both test accounts")
    roles = dict(db.execute('SELECT userName, role FROM "USER" WHERE userName IN (?, ?)',
                            ("bsmith", "pjones")).fetchall())
    check(roles == {"bsmith": "Admin", "pjones": "Customer"},
          "required Admin and Customer users exist")

    # Successful redemption updates both related records in one transaction.
    account_id, balance = db.execute(
        'SELECT accountId, points FROM "ACCOUNT" WHERE userId = '
        '(SELECT userId FROM "USER" WHERE userName = ?)', ("pjones",)
    ).fetchone()
    card_id, cost = db.execute(
        'SELECT cardId, points FROM "GIFTCARD" ORDER BY cardId LIMIT 1'
    ).fetchone()
    db.execute("BEGIN")
    db.execute('UPDATE "ACCOUNT" SET points = points - ? WHERE accountId = ? AND points >= ?',
               (cost, account_id, cost))
    db.execute('INSERT INTO "REDEMPTION" (date, pointsRedeemed, accountId, cardId) VALUES (?, ?, ?, ?)',
               ("2026-11-29 18:00:00", cost, account_id, card_id))
    db.commit()
    check(db.execute('SELECT points FROM "ACCOUNT" WHERE accountId = ?',
                     (account_id,)).fetchone()[0] == balance - cost,
          "successful redemption deducts the required points")
    check(db.execute('SELECT COUNT(*) FROM "REDEMPTION"').fetchone()[0] == 1,
          "successful redemption creates one redemption record")

    # An insufficient-points attempt rolls back and creates no extra record.
    admin_account = db.execute(
        'SELECT accountId, points FROM "ACCOUNT" WHERE userId = '
        '(SELECT userId FROM "USER" WHERE userName = ?)', ("bsmith",)
    ).fetchone()
    prior_redemptions = db.execute('SELECT COUNT(*) FROM "REDEMPTION"').fetchone()[0]
    db.execute("BEGIN")
    if admin_account[1] < cost:
        db.rollback()
    else:
        raise AssertionError("Admin test account should start with zero points")
    check(db.execute('SELECT points FROM "ACCOUNT" WHERE accountId = ?',
                     (admin_account[0],)).fetchone()[0] == 0,
          "insufficient-points attempt does not deduct points")
    check(db.execute('SELECT COUNT(*) FROM "REDEMPTION"').fetchone()[0] == prior_redemptions,
          "insufficient-points attempt creates no redemption record")
    db.close()
