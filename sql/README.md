# Database Setup (XAMPP / MySQL)

`giftshop.sql` creates and seeds `db_CUGiftshop` from scratch. Because it uses
`CREATE TABLE IF NOT EXISTS`, an older database will keep its outdated columns
and tables. **Drop the existing database first** to get the current schema
(including `tags`, `products.tag_id`, and foreign keys).

## 1. Start MySQL in XAMPP

Open the **XAMPP Control Panel** and start **Apache** and **MySQL**.

## 2. Remove an existing or outdated database

### Option A: phpMyAdmin (easiest)

1. Open <http://localhost/phpmyadmin>.
2. Select `db_CUGiftshop` in the left sidebar (or from the home page).
3. Open the **Operations** tab.
4. Under **Drop database**, click **Drop the database (DROP)** and confirm.

> Dropping the database deletes all existing users, products, and reservations.
> Export it first if you need to keep any data.

### Option B: MySQL command line

```bash
mysql -u root -e "DROP DATABASE IF EXISTS db_CUGiftshop;"
```

XAMPP's default `root` account has an empty password. If you set a password,
add `-p` and enter it when prompted.

## 3. Import `giftshop.sql`

### Option A: phpMyAdmin

1. Open <http://localhost/phpmyadmin>.
2. Click **Import** in the top menu.
3. Under **File to import**, choose `sql/giftshop.sql` from this project.
4. Leave the other options at their defaults and click **Go**.

You do **not** need to create the database manually — the script runs
`CREATE DATABASE IF NOT EXISTS db_CUGiftshop;` and `USE db_CUGiftshop;`.

### Option B: MySQL command line

From the project root folder:

```bash
mysql -u root < sql/giftshop.sql
```

Or from inside the MySQL prompt:

```sql
SOURCE sql/giftshop.sql;
```

Use the full path to `sql/giftshop.sql` if your current folder is different,
for example on Windows:

```sql
SOURCE C:/xampp/htdocs/ci3-giftshop/sql/giftshop.sql;
```

## 4. Verify

In phpMyAdmin, select `db_CUGiftshop` and check that these tables exist:

`categories`, `tags`, `products`, `users`, `reservations`,
`reservation_items`, `inventory_logs`

The script also inserts demo accounts and sample products. Product images live
in `uploads/products/` and are referenced by relative paths in the DB.

## 5. Connect the app

Check `application/config/database.php` (defaults: host `127.0.0.1`, user
`root`, password `''`, database `db_CUGiftshop`, driver `mysqli`), then open
<http://localhost/ci3-giftshop/>.
