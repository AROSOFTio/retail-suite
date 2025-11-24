# AROSOFT POS + Storefront (Plain PHP)

Plain-PHP MVC scaffold for a POS + storefront stack with Tailwind and vanilla JS.

## Requirements
- PHP 8+
- MySQL or MariaDB
- Composer not required (plain PHP)
- Local stack like Laragon/XAMPP

## Setup (Laragon/XAMPP)
1. Clone/copy the project into your web root (e.g. `C:\laragon\www\aropos`).
2. Create a database (e.g. `aropos`).
3. Copy `.env.example` to `.env` (or set env vars) and update DB credentials:
   - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
4. Point your vhost or site root to `public/` (rewrites send all traffic to `public/index.php`).

## Database
1. Import schema:
   ```sql
   SOURCE database/schema.sql;
   ```
2. Seed defaults (roles + Super Admin):
   ```sql
   SOURCE database/seed.sql;
   ```

Tables included: `users`, `roles`, `role_user`, `categories`, `products`, `suppliers`, `settings`, `audit_logs`.

## Routing
- Routes are registered inside `public/index.php` via the simple `Router`.
- Middleware per route is attached when adding routes (e.g. `['CsrfMiddleware', 'AuthMiddleware']`).
- Front controller dispatches every request through `public/index.php` (see `.htaccess`).

## Default Login
- **Email:** `superadmin@example.com`
- **Password:** `password`

## Branding
- Colors: `#05C069` (primary) and `#152228` (dark)
- Font: Poppins (loaded from Google Fonts)
