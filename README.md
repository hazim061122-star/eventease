# EventEase — Hotel Event Management System
Built for: CSC2854 Project (Muhammad Hazim bin Hariri, BCS2402-037)
Stack: Laravel 11 + Blade + Tailwind CSS + MySQL + barryvdh/laravel-dompdf

---

## WHAT'S IN THIS ZIP

This is NOT a full Laravel installation — it's the custom-built files only
(controllers, models, migrations, views, routes, config). You must merge
these into a fresh Laravel 11 project. Steps below.

Folders included:
- app/Http/Controllers/   → 11 controllers
- app/Http/Middleware/    → CheckRole.php (RBAC), LogAudit.php (audit logging)
- app/Models/             → 9 Eloquent models
- database/migrations/    → 9 migration files (users + 8 feature tables)
- database/seeders/       → DatabaseSeeder.php (9 test users)
- resources/views/        → 28 Blade view files
- resources/css/app.css   → Tailwind directives
- resources/js/app.js     → minimal JS entry
- routes/web.php          → all application routes
- bootstrap/app.php       → middleware registration (Laravel 11 style)
- tailwind.config.js, vite.config.js, postcss.config.js

---

## STEP-BY-STEP SETUP

### 1. Create a fresh Laravel project (separate from this zip's contents)

```bash
composer create-project laravel/laravel eventease
cd eventease
```

### 2. Install the PDF package

```bash
composer require barryvdh/laravel-dompdf
```

### 3. Copy files from this zip INTO your new `eventease` project

Copy each folder from this zip, OVERWRITING the matching folder/files in
your fresh `eventease` project:

| From this zip                  | Goes to (inside your eventease project) |
|---------------------------------|------------------------------------------|
| app/Http/Controllers/*          | app/Http/Controllers/ (overwrite)        |
| app/Http/Middleware/*           | app/Http/Middleware/ (add new files)     |
| app/Models/*                    | app/Models/ (overwrite)                  |
| database/migrations/*           | database/migrations/ (DELETE the default 0001_01_01_000000_create_users_table.php first, then copy ours in) |
| database/seeders/DatabaseSeeder.php | database/seeders/ (overwrite)         |
| resources/views/*                | resources/views/ (overwrite entirely)   |
| resources/css/app.css            | resources/css/ (overwrite)              |
| resources/js/app.js              | resources/js/ (overwrite)               |
| routes/web.php                   | routes/ (overwrite)                     |
| bootstrap/app.php                 | bootstrap/ (overwrite)                  |
| tailwind.config.js, vite.config.js, postcss.config.js | project root (overwrite/add) |

> IMPORTANT: Laravel's default migration file
> `0001_01_01_000000_create_users_table.php` (and the default
> `create_cache_table` / `create_jobs_table` migrations) should be DELETED
> if they conflict. Keep only the ones from this zip plus Laravel's own
> `create_cache_table.php` and `create_jobs_table.php` (those are untouched
> and fine to keep).

### 4. Install Tailwind

```bash
npm install
npm install -D tailwindcss postcss autoprefixer
```

### 5. Configure your `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eventease
DB_USERNAME=root
DB_PASSWORD=
```

Create the database:
```bash
mysql -u root -p -e "CREATE DATABASE eventease;"
```

### 6. Create storage link (needed for BEO/report PDFs)

```bash
php artisan storage:link
```

### 7. Run migrations + seed test users

```bash
php artisan migrate
php artisan db:seed
```

### 8. Build front-end assets

```bash
npm run build
```
(or `npm run dev` while developing, in a separate terminal)

### 9. Start the server

```bash
php artisan serve
```

Visit: http://127.0.0.1:8000

---

## TEST LOGIN CREDENTIALS

All seeded users share the password: `password123`

| Username   | Role       | Department         |
|------------|------------|---------------------|
| admin      | Admin      | IT                  |
| daniel.c   | GM         | Management          |
| sarah.lim  | Sales      | Sales & Marketing   |
| aisha.r    | Accounts   | Finance             |
| nadia.h    | Operations | Operations          |
| ahmad.f    | Operations | F&B                 |
| aminah.y   | Operations | Housekeeping        |
| raj.k      | Operations | Banquet             |
| lee.cw     | Operations | Engineering         |

---

## FEATURE → ROUTE MAP (for your viva / demo)

| SRS Feature | Route | Role access |
|---|---|---|
| FR01 Event Booking | /events | GM, Sales, Admin |
| FR02/FR03 BEO Generate & Distribute | /beo | GM, Sales, Admin |
| FR04 Banquet Calendar | /calendar | GM, Sales, Operations, Admin |
| FR05 Payment Tracking | /payments | Accounts, GM, Admin |
| FR06 Notifications | /notifications | All roles |
| FR07 Management Reporting | /reports | GM, Accounts, Admin |
| FR08 Audit Log | /audit-log | GM, Admin |
| FR09 Department Readiness | /my-beos (Ops), /readiness (Sales/GM/Admin) | role-specific |
| FR10 RBAC | enforced via `role:` middleware on every route group | - |
| User Management | /users | Admin only |

---

## KNOWN LIMITATIONS / THINGS YOU CAN MENTION AS "FUTURE ENHANCEMENT"

- Email sending (SMTP) is NOT wired up — notifications are in-app/database
  only for now (matches your SRS Excluded scope reasoning re: cost/time).
  To add real email, configure `.env` MAIL_* settings and use Laravel's
  Notification classes.
- No automated tests included.
- Department Readiness "Need Changes" status doesn't auto-escalate to GM —
  could be a good "future enhancement" point in your viva.

---

## IF YOU HIT ERRORS

1. "Class not found" → run `composer dump-autoload`
2. Blade view not found → check file is in `resources/views/` exactly as
   named (Laravel is case-sensitive on Linux servers, less so on Windows)
3. "419 Page Expired" on login → clear cookies / run `php artisan config:clear`
4. Styling looks broken (no Tailwind) → make sure `npm run dev` or
   `npm run build` was run, and your `<head>` includes `@vite(...)`
5. PDF download 404 → run `php artisan storage:link` (step 6) — this is
   the most commonly missed step
