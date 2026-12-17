# Cresthaven Bank

A Laravel banking platform: member accounts, deposit requests with an admin review workflow, balance management, email templating, and a full administration console. Tagline: **Banking with confidence.**

## Tech stack

- PHP 8.3+ (developed on 8.5), Laravel 12
- Blade templates, Tailwind CSS 4, Vite
- SQLite by default (any Laravel-supported DB works)
- Inter font (self-hosted via Bunny Fonts)

## Requirements

- PHP >= 8.3 with `pdo_sqlite`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath` extensions
- Composer 2.x
- Node.js 20+ and npm (only needed to rebuild frontend assets; prebuilt assets are included in `public/build`)

## Installation

```bash
# 1. Install PHP dependencies
composer install --no-dev --optimize-autoloader

# 2. Install JS dependencies and build assets
#    (skip if you keep the prebuilt files in public/build)
npm ci
npm run build

# 3. Environment
cp .env.example .env
php artisan key:generate

# 4. Database (SQLite default — create the file if missing)
touch database/database.sqlite
php artisan migrate --seed

# 5. Permissions (Linux/macOS)
chmod -R 775 storage bootstrap/cache

# 6. Run
php artisan serve
```

Open http://127.0.0.1:8000

## Accounts

**Member area** — register any account at `/register` (no seeded members exist by design).

**Admin console** — seeded by `AdminSeeder`:

| Field    | Value                          |
| -------- | ------------------------------ |
| URL      | `/admin/login`                 |
| Email    | `admin@cresthaven.bank`        |
| Password | `KFB-3ba63546fdb2!aZ9`         |

> Change this password after first login (`/admin/settings`) before any real deployment. Member passwords are whatever each registrant chooses.

## How the request workflow works

1. Member submits a **deposit** request at `/transactions/new` → transaction is `pending`, balance unchanged, reference `CB-YYMMDD-XXXXXX` generated. (The customer request form is deposit-only; withdrawal transactions can still be recorded by admins via balance adjustments.)
2. Admin reviews at `/admin/transactions` (or the member's profile page).
3. **Approve** → balance applied atomically (`balance_before`/`balance_after` recorded), member emailed `BalanceChangedMail`.
4. **Reject** → status `rejected`, no balance change.
5. Admins can also adjust any member balance directly (`/admin/users/{id}`), which records an instant completed transaction and emails the member.

## Project structure

```
app/
  Http/Controllers/        Site, auth, member transactions, admin controllers
  Models/                  User, Admin, Transaction, EmailTemplate, EmailLog, Setting
  Mail/                    BalanceChangedMail, WelcomeMail, ContactMessageMail
resources/
  views/                   All Blade templates
    components/            Reusable status-badge, type-badge, method-badge, empty-state
    layouts/               site + admin layouts
    admin/                 Admin console pages
    auth/                  Login/register split-screen pages
    emails/                HTML email templates (navy/blue palette)
  css/site.css             Design system (~1,300 lines)
  js/app.js                Mobile nav, password toggles, reveals, sliders
database/
  migrations/  seeders/    Schema + admin/email-template seeds
routes/web.php             All routes (member `auth`+`active`, admin guard)
tests/                     PHPUnit feature + unit tests (50 tests)
public/build/              Compiled production assets (Vite)
```

## Testing & build

```bash
php artisan test --compact   # 50 tests, 195 assertions
npm run build                # production assets
```

## Production deployment checklist

1. `APP_ENV=production`, `APP_DEBUG=false`, correct `APP_URL`
2. Change the seeded admin password
3. Use a real database (MySQL/Postgres) — update `DB_*` in `.env`, run `php artisan migrate --seed`
4. Configure a real `MAIL_MAILER` if emails should be delivered (default `log` only writes to `storage/logs`)
5. `composer install --no-dev -o`, `npm ci && npm run build`
6. `php artisan config:cache route:cache view:cache`
7. Point the web root at `public/`; ensure `storage/` and `bootstrap/cache` are writable
8. The app sends `X-Robots-Tag: noindex` — remove `NoIndexRobots` middleware if the site should be indexable

## Compliance note

Cresthaven Bank branding is applied throughout, but this codebase does not itself provide banking licensure, deposit insurance, or payment-rail connectivity. Wire real payment processing, KYC, and regulatory compliance before claiming regulated banking services.
