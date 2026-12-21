# Project Context (for AI assistants)

Companion to `README.md`. The README already covers features, tech stack, and
the hybrid storage split — this file deliberately does **not** repeat those.
It covers only what an assistant needs to work on the code safely: setup,
configuration, contracts, schemas, and known gotchas.

## Running / verifying

- Primary mode: `docker compose up -d` (MariaDB 11 + Apache/PHP 8.2 `web` +
  phpMyAdmin). Ports: app `8080`, phpMyAdmin `8081`, MySQL host `3307`
  (overridable via `APP_PORT`/`PHPMYADMIN_PORT`/`DB_PORT`).
- `web` bind-mounts `./` to `/var/www/html`, so PHP edits are live without
  rebuilds. There is no host-PHP requirement; lint inside the container:
  `docker compose exec web php -l <file>`, then `curl -s -o /dev/null -w '%{http_code}' http://localhost:8080/`.
- No test suite, no Composer autoload for app code. PHPMailer is vendored
  (duplicated copies under `assets/phpmailer/`) — do not edit vendor files.
- XAMPP/local alternative: point `DB_HOST=localhost` etc. in `.env` (see below).

## Configuration (env vars)

All config comes from the environment; there are no hardcoded credential
fallbacks. `env.php` loads a project-root `.env` file if present (skips
blank/`#` lines, splits on first `=`, trims surrounding quotes); variables
already set in the real environment win. Docker Compose passes the same
variables into `web` (see `docker-compose.yml` `environment:`).

| Var | Required by | Notes |
|---|---|---|
| `DB_HOST`, `DB_USER`, `DB_NAME` | `connection.php` | Missing/empty → dies with a clear error. Docker default host is `db`. |
| `DB_PASSWORD` | `connection.php` | Only "unset" is an error; an explicitly empty value is allowed (XAMPP). |
| `RECAPTCHA_SITE_KEY` | `index.php` signup modal | `index.php` does **not** include `connection.php`; it includes `env.php` directly. Don't couple the homepage to the DB. |
| `RECAPTCHA_SECRET_KEY` | `signup.php` | Empty → signup redirects with "CAPTCHA is not configured…". |
| `MAIL_HOST` (def. `smtp.gmail.com`), `MAIL_PORT` (def. `587`), `MAIL_FROM_NAME` (def. `PFRolex`) | `signup.php`, `send_reset.php` | Non-secret; code has fallbacks. |
| `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` | mail sending | Empty user/pass → guarded failure (below). `MAIL_FROM_ADDRESS` falls back to `MAIL_USERNAME`. |

Gotchas:

- `.env.example` currently has `DB_NAME=DB_NAME` as a literal placeholder —
  set the real name (`rolex_ng_mahirap`) in your `.env` after copying.
- Changing `DB_PASSWORD` after the MariaDB volume was first initialized does
  **not** change the existing DB password; wipe the `db_data` volume if the
  app suddenly cannot connect after a password change.
- `.env` is gitignored and is the only place secrets belong. Never commit it.

## Request map & contracts

Storefront is one page (`index.php`) with modals/drawers; these root-level
`.php` files are mostly form/AJAX handlers that redirect back to `index.php`
with `$_SESSION['error']` / `$_SESSION['success']` flash messages:

- `login.php` POST (email, password) — rejects unverified users before
  password check; sets `$_SESSION['user'] = [id, name, email]`.
- `signup.php` POST (fullname, email, password, `g-recaptcha-response`) —
  reCAPTCHA `siteverify` first, then inserts user with `is_verified=0` and a
  `bin2hex(random_bytes(16))` verification token, **then** sends mail. Mail
  failure still leaves the (unverified) account created.
- `verify.php` GET `?token=` — flips `is_verified=1`, clears token.
- `forgot_password.php` page → `send_reset.php` POST — 32-byte token,
  `reset_expires = now + 1 hour`, mail guarded (see Gotchas).
- `reset_password.php` GET `?token=` validates token + expiry and renders the
  form; `update_password.php` POST re-validates, `password_hash()`s, clears
  `reset_token`/`reset_expires`.
- `placeorder.php` POST **JSON body** `{"items":[{title, price, quantity, image?}]}` —
  requires `$_SESSION['user']`; appends an `<order>` (id `ORD-<time>-<md5:6>`,
  `status=pending`) to `database/orders.xml`; echoes plain text `success`.
  Prices/quantities are client-supplied and trusted as-is.
- AJAX GET endpoints: `get_products.php`, `filter_products.php` (`?page=`,
  6 per page), `search_products.php` (`?query=` → JSON, matches
  title/tag/category), `get_product_details.php` (`?id=` → modal content).

Admin (`admin/`, every file guards on `$_SESSION['admin_user']`, including
AJAX): `index.php` login (seeded dev admin in `docker/init.sql`; legacy
plaintext password is accepted once and rehashed), `admin_dashboard.php`
(pending/completed orders + total payments), `products.php` +
`upload_product.php`/`update_product.php`/`delete_product.php`/
`ajax_delete_product.php`, `users.php` + `delete_user.php`,
`add_category.php`/`delete_category.php`/`ajax_create_category.php`/
`ajax_assign_category.php`/`get_categories.php`, `done_order.php`
(POST `order_index` — positional, see Gotchas), `delete_order.php`.

## Data shapes

- MySQL `users`: `id, fullname, email (unique), password (hash), created_at,
  is_verified, verification_token, reset_token, reset_expires`.
  `admins`: `id, username, password`.
- `data.xml` root `<shop>` with three sections, each `<product>` =
  `title, price, tag, image, description, category{name, description}`:
  `featuredProducts` (Featured section), `products` (main grid; admin uploads
  append here only), and `cart` (legacy name — actually feeds the New
  Arrivals carousel in `index.php`). Product images live in `assets/img/...`;
  admin uploads go to `assets/img/products/`.
- `categories.xml`: `<categories><category><name><description>`. Contains
  test-junk rows (e.g. "Category test1") appended unformatted — data hygiene
  issue, not a schema feature.
- `database/orders.xml`: `<orders><order><orderid><username><timestamp>
  <status><item><image><title><price><quantity>`.
- `database/sold.xml`: mixed legacy shapes. Old rows have root `<sold>` and
  orders without `orderid`/`quantity`; `done_order.php` creates root
  `<orders>` when the file is missing. Dashboard iterates `$sold->order`
  either way.
- localStorage cart item: `{title, price, image, quantity}` (see `main.js`).

## Frontend JS map (`assets/js/`, loaded by `index.php`)

`main.js` (theme persistence, cart render/totals, product modal fetch,
Swiper init), `filter.js` (category/tag filtering, Gallery/List toggle),
`pagination.js` (AJAX paging), `search.js`, `cart-fix.js` and
`button-fix.js` (fix-up scripts that also write `pfrolex_cart` — cart logic
is duplicated across files; change totals/cart behavior in all of them or
consolidate carefully), `upload.js` (admin). CSS: `styles.css` (main) plus
`toast.css`, `loading.css`, `search.css`, `button-fix.css`.

## Known issues / gotchas (verified in code)

- **Mail credentials currently rejected by Gmail**: the `MAIL_PASSWORD` in
  `.env` is byte-identical to the former hardcoded app password, but live
  SMTP auth returns `535 Password command failed`. Regenerate a Gmail App
  Password (requires 2-Step Verification) and update only `.env`. Until
  then, verification/reset mail fails (guarded, no crash).
- `signup.php` sets `SMTPDebug = 2` with output to `phpmailer_debug.log` —
  a debug leftover; beware log contents if mail is exercised.
- Dashboard "Total Payments" sums `item->price` **once per item, ignoring
  `quantity`** (`admin/admin_dashboard.php`). `orders.xml` writes made by
  `done_order.php` use positional `order_index`, which is fragile if orders
  change between render and submit.
- All XML writes are whole-file DOMDocument load/save with no locking —
  concurrent checkout/admin actions can race.
- `test_mail.php` still contains hardcoded placeholder credentials
  (465/SMTPS variant) and was not migrated to env vars; treat as a dev
  scratch script.
- Branding is "PFRolex" in UI/mail vs. repo name RolexniMossing; currency is
  ₱ throughout. Style is plain procedural PHP with prepared statements in
  auth flows; keep new code consistent rather than introducing frameworks.
