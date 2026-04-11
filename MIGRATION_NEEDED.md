# Migration Required

## Command to Run

```bash
cd gandumlestari
php artisan migrate
```

## What This Does

Adds two columns to the `orders` table:
- `price_before_tax` (integer)
- `price_including_tax` (integer)

## If Migration Fails

Run this raw SQL in SQLite (from phpMyAdmin or cli):

```sql
ALTER TABLE orders ADD COLUMN price_before_tax INTEGER DEFAULT 0 AFTER tax_total;
ALTER TABLE orders ADD COLUMN price_including_tax INTEGER DEFAULT 0 AFTER price_before_tax;
```

## Status

- [x] Migration file created: `database/migrations/2026_04_06_000000_add_price_fields_to_orders_table.php`
- [ ] Migration executed (PENDING - run php artisan migrate)
