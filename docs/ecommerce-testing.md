# Ecommerce testing fixtures

This is synthetic TEST DATA for a test/demo database. Approved synthetic reviews
are publicly visible and marked TEST DATA; they are not real customer endorsements.
Reports and ratings include these fixtures. Do not import them into a production
store that must report real sales/reviews only.

## Apply on TiDB

1. Open the TiDB connection in Workbench. Select the database your deployed
   application uses (normally `purevia_db`), not your local XAMPP connection.
2. Open `database/migrations/20261231_ecommerce_testing.sql`.
3. Enable stop-on-error and run the whole file, using one connection. Do not run
   it concurrently in other tabs. If any statement fails, run `ROLLBACK;` before
   proceeding. The file contains data inserts/updates only, no schema rebuilds,
   no table deletions, and no foreign-key disabling.
4. Check `fixture_preflight` is READY and `fixture_result` is TEST DATA APPLIED.
   A later import reports ALREADY APPLIED and leaves test edits untouched. A
   failed preflight performs no writes. Use `SELECT DATABASE();` if unsure of
   the target. No database credentials are included in the migration.
5. Refresh customer My Orders, admin Orders/Payments/Returns/Inventory, rider
   delivery tasks, and product reviews. Importing this SQL is separate from
   deploying PHP code. Your remote database has NOT been changed automatically.

The migration finds the existing customer by `jasjoan16@gmail.com` (customer role)
and uses the first active admin, staff and rider. It requires active products
PRD-000001 through PRD-000012 with at least 10 units in each selected variant.
It uses real catalog prices and resolves IDs in the target database. It never
creates/replaces users or changes their security/lockout/Authenticator records.

## Included scenarios

- 20 orders covering pending, confirmed, processing, shipping, delivered,
  completed and cancelled; 26 purchased line items, including multi-item orders.
- 20 simulated COD/online payment records covering pending, paid, failed and
  refunded. References begin TEST-NOT-REAL. These are not PayPal captures. No
  PayPal checkout/session/webhook is fabricated and no API is called. Test real
  PayPal approval/capture separately through Sandbox checkout.
- 16 rider delivery records, including assigned, out-for-delivery, failed and
  delivered scenarios. There are three tasks for the existing rider.
- 5 returns covering pending, approved, rejected, completed replacement and
  completed refund; courier/drop-off options. Evidence is empty, not fake files.
  Damaged returns are not restored to sellable stock. Completed resolutions
  have synthetic references and must never trigger a real refund or shipment.
- Up to 8 synthetic reviews: 6 approved, 1 pending, 1 rejected. Existing reviews
  for that customer's product are preserved rather than replaced. Reviews are
  explicitly marked TEST DATA and not marked verified-purchase endorsements.
- 30 stock-history entries: test purchases, cancellation restoration, a restock,
  and damaged-stock removal. Variant quantities and product stock totals change
  accordingly; existing thresholds and product statuses are preserved.
- One clearly labeled non-default synthetic address and two cart items.
  Existing addresses/cart quantities are preserved. The contact/address data is
  for testing only; do not send shipments to it.

No emails are sent by importing SQL. Actions you subsequently perform through
the application may still send normal notifications to the existing accounts.
No passwords, API secrets, new users, account locks, or authentication data are
included. No fake skin profile is assigned to the customer.

## Validation performed locally

Tested against a temporary copy of all local tables before applying locally:
order/item/payment arithmetic, return quantities, review eligibility, stock
ledger deltas, aggregate product stock and repeat-import idempotency. Account
and security table fingerprints remained unchanged. TiDB execution still needs
verification in your connected Workbench session; no remote access was used.
