# AGENTS.md

Guidance for AI coding agents in this repository. Keep it short; see `README.md` for setup details.

## Project
- CodeIgniter **3.1.13** MVC e-commerce app (CU Official Giftshop), XAMPP-style PHP app sharing a DB with sibling `giftshop/`.
- PHP **7.2+** per README (`composer.json` allows `>=5.3.7`); MySQL/MariaDB via `mysqli`, database `db_CUGiftshop`.
- No npm/build step; static assets in `assets/`. Composer autoload is disabled; `system/` is CI3 core (do not hand-edit).

## Setup / Run
- Expected URL: `http://localhost/ci3-giftshop/` (root `.htaccess` sets `RewriteBase /ci3-giftshop/`).
- Import schema+seed: `SOURCE sql/giftshop.sql;` (creates `categories`, `tags`, `products`, `users`, `reservations`, `reservation_items`, `inventory_logs`). XAMPP import/drop guide: `sql/README.md`. Legacy helper: `sql/migrate_upload_paths.sql`.
- Config is in `application/config/*.php` (no `.env`): DB in `database.php` (default `127.0.0.1`, `root`, empty password), base URL in `config.php`, routes in `routes.php`.
- If the app path changes, update both `RewriteBase` (`.htaccess`) and `base_url` (`application/config/config.php`).

## Architecture / Conventions
- **Controllers**: PascalCase + `Controller` suffix (e.g. `ShopController`). Public routes are declared in `application/config/routes.php`; default controller is `HomeController`.
- **Models**: PascalCase + `_model` suffix. DB access uses CI Query Builder in models; keep controllers thin.
- **Views**: loaded individually via `$this->load->view()` (no layout engine). Page pattern: `templates/public_header|auth_header|user_header|staff_header` → page view → `templates/footer`.
- **Form validation**: rules are centralized in `application/config/form_rules.php` (custom config, loaded with `$this->config->load('form_rules')`, not `form_validation.php`). Custom callbacks live in `StaffController`.
- **Helpers**: `notification_helper` and `upload_path_helper` are autoloaded (`config/autoload.php`). `pricing_helper` (`giftshop_price_with_markup()`) is loaded manually where needed.
- **Notifications**: flash + PRG via `set_notification()` / `render_notifications()` (`notification_helper.php`).
- **DB naming**: snake_case tables/columns.

## Auth / Roles
- Session-based (`session` autoloaded). Session keys: `user_id`, `email`, `full_name`, `role`.
- `UserController` requires login; `StaffController` requires `User_model::is_staff()` (allows `staff` and `admin` only).

## Key Routes
| URL | Handler |
|---|---|
| `/` | `HomeController::index` |
| `/auth/login`, `/auth/signup`, `/auth/logout` | `AuthController` |
| `/shop`, `/shop/product/<id>` | `ShopController` (public) |
| `/shop/browse` | `ShopController::browse` (logged-in) |
| `/user`, `/user/reservation(s)/*` | `UserController` |
| `/cart`, `/cart/*` | `CartController` (CI3 Cart library) |
| `/staff`, `/staff/*` | `StaffController` (staff/admin) |

## Domain Gotchas
- **Plain-text passwords** are intentional for legacy DB compatibility. Do not “fix” without being asked.
- **CSRF is disabled** and global XSS filtering is off; escape output with `html_escape()`.
- `encryption_key` is empty; sessions use the files driver.
- **Uploads**: product images → `uploads/products/`, receipts → `uploads/receipt/` (jpg/png/gif/webp, max 5MB). Normalize/resolve paths with `upload_path_helper` functions; do not store absolute paths.
- Cart reservation submit is transactional: creates reservation + items, decrements stock atomically, sets product `status` to `out_of_stock` at zero. `reservation_items.price_at_time` is denormalized for history.
- Reservation codes are generated as `YYYY-LL-XXXXXX` (year + 2 letters from first product name + 6 alnum chars).
- Reports/inventory use MySQL-specific SQL (`IF`, `GREATEST`, boolean-sum patterns) — not portable as-is.
- `application/config/routes.php` has duplicate staff route entries near the bottom (including lowercase `staffController`) that conflict with earlier entries; verify routing before editing.

## Testing / Tooling
- Only real test: `php tests/pricing_test.php` (standalone, no framework bootstrap).
- PHPUnit is listed in `composer.json` but there is no working PHPUnit config (`test:coverage` points to missing `tests/travis/sqlite.phpunit.xml`). No linter/formatter config.
- Never commit secrets or credentials.
