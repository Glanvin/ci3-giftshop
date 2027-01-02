# CU Official Giftshop — CodeIgniter 3 Conversion

A CodeIgniter 3 (CI3) MVC re-implementation of the procedural PHP giftshop
app found in the sibling `giftshop/` folder. Same look, same database, no
raw SQL in views.

## Requirements

- PHP 7.2+
- MySQL (tested on XAMPP: `127.0.0.1`, user `root`, empty password)
- Apache with `mod_rewrite` (the bundled root `.htaccess` provides the
  pretty URLs) — or run without rewriting via `index.php/shop`, etc.

## Setup

1. Install PHP dependencies with Composer:

   ```bash
   composer install
   ```

2. Create your local environment file from the sample and set your values:

   ```bash
   cp .env.sample .env
   ```

   `.env` is gitignored. Keys (used by `application/config/database.php` and `application/config/config.php`):

   ```env
   DB_HOST=127.0.0.1
   DB_USERNAME=root
   DB_PASSWORD=
   DB_NAME=db_CUGiftshop

   APP_BASE_URL=http://localhost/
   ```

3. Create the database and tables, then seed demo data. See
   [`sql/README.md`](sql/README.md) for step-by-step XAMPP/phpMyAdmin
   instructions, including how to drop an existing or outdated database first:

   ```sql
   -- run with your MySQL client / phpMyAdmin
   SOURCE sql/giftshop.sql;
   ```

   This creates `db_CUGiftshop` (categories, tags, products, users,
   reservations, reservation_items, inventory_logs) and loads demo users +
   sample products. Product images are stored in `uploads/products/` (paths
   in the DB are relative, so they already work — no CodeIgniter `/index.php`
   prefix needed).

4. If the site is NOT at `http://localhost/ci3-giftshop`, update
   `RewriteBase` in the root `.htaccess` (and `APP_BASE_URL` in `.env`).

5. Serve the app, e.g. via Apache VirtualHost pointing at this folder.

## Demo Accounts

| Role    | Email              | Password     |
|---------|--------------------|--------------|
| Student | student@cu.edu.ph  | password123  |
| Staff   | staff@cu.edu.ph    | password123  |
| Admin   | admin@g.cu.edu.ph  | admin123     |

Passwords are stored in plain text for behavior-compatibility with the
original app's database (do not do this in production).

## Routes

| URL                          | Controller / Method                 |
|------------------------------|-------------------------------------|
| `/`                          | `HomeController::index`             |
| `/auth/login` `/auth/signup` | `AuthController`                    |
| `/shop`                      | `ShopController::index` (public)    |
| `/shop/product/<id>`         | `ShopController::product` (public)  |
| `/shop/browse`               | `ShopController::browse` (logged-in)|
| `/user`                      | `UserController::dashboard`         |
| `/user/product/<id>`         | `UserController::product`           |
| `/user/reservations`         | `UserController::my_reservations`   |
| `/user/reservation/<id>`     | `UserController::view_reservation`  |
| `/user/upload_receipt`       | `UserController::upload_receipt`    |
| `/cart` `cart/add` `cart/*`  | `CartController` (CI3 Cart library) |
| `/staff` `staff/*`           | `StaffController` (staff/admin only)|

## Migrating from the old app

The upload script imports the *existing* `giftshop` database as-is:

- `users` — plaintext passwords are compared directly.
- `products.image_url` — product images are stored in `uploads/products/` and
  receipt images in `uploads/receipt/`. To migrate an existing database, move
  files from `product-images/` (and `Product-Images/`, if present) into
  `uploads/products/`, move files from `Receipts/` into `uploads/receipt/`,
  then run `sql/migrate_upload_paths.sql` to update the saved paths.
- The CI3 `Upload` library creates these folders when needed and writes new
  product images and receipts into their respective folders.
- `reservations` — a `receipt_image` column (absent in the original schema)
  is added by `sql/giftshop.sql`; `sql/giftshop.sql` targets a fresh
  database, so if a legacy `reservations` table already exists, run
  `ALTER TABLE reservations ADD COLUMN receipt_image VARCHAR(255) NULL`
  yourself.

## Notes

- `assets/` is served outside the CI3 `application` folder, mirroring the
  original project structure (CSS/JS copied verbatim).
- The old localStorage cart badge logic in `assets/js/main.js` was replaced
  by a server-rendered badge (`#cart-count`).
- Dead/left-over pages from the original (`user/userproductdetail.php`,
  `backend/tables/*`, `backend/db-create.php`, 0-byte `Images` file,
  `.gitattributes`, `forgot.php`) were not ported.
