# App Structure Summary

This project is a Laravel 10 application with a POS/ERP-style backend, a REST API (mobile/third-party), and a modular system via `nwidart/laravel-modules`.

## High-level architecture
- **Backend framework:** Laravel (`composer.json`), PHP 8.2+.
- **Routing:** `routes/web.php` for web UI, `routes/api.php` for API.
- **Auth:** Laravel Auth routes + Sanctum for API; web routes protected by `auth`, `common`, `active` middleware.
- **Modularity:** `Modules/` contains feature modules (e.g., `Manufacturing`) with their own routes, controllers, views, assets, and migrations.
- **Assets:** Built with Laravel Mix (webpack) and stored in `public/`.

## Request lifecycle (web)
1. **Entry point:** `public/index.php` bootstraps Laravel.
2. **Route matching:** `routes/web.php` maps URLs to controllers.
3. **Middleware:** `auth`, `common`, `active`, role/permission checks applied.
4. **Controllers:** `app/Http/Controllers/*` handle business logic.
5. **Models/DB:** `app/Models/*` represent tables; migrations in `database/migrations`.
6. **Views:** Blade templates in `resources/views` render the UI.
7. **Assets:** CSS/JS served from `public/`.

## Request lifecycle (API)
1. **Entry point:** `routes/api.php` with `api` middleware.
2. **Auth:** `auth:sanctum` and custom `validate_mobile_token` for protected routes.
3. **Controllers:** `app/Http/Controllers/Api/*` implement REST resources.
4. **Responses:** JSON payloads, designed for mobile app/offline maps.

## Key directories
- `app/`  Core application logic
  - `Http/Controllers/`  Web and API controllers
  - `Http/Middleware/`  Auth, permissions, active checks
  - `Models/`  Eloquent models
  - `Services/`  Payment, printer, SMS services
  - `Mail/` and `Notifications/`  Messaging
  - `Console/Commands/`  Scheduled/CLI tasks
- `routes/`  Web + API routing
- `resources/`  Blade views and source assets (Sass/JS)
- `public/`  Compiled assets, vendor files, and static files
- `database/`  Migrations, seeders, factories
- `Modules/`  Feature modules (Manufacturing, etc.)
- `config/`  App configuration

## Notable functional areas (web routes)
- Inventory: products, categories, brands, units, warehouses
- Sales: POS, invoices, returns, customer displays
- Purchases, quotations, transfers, stock counts
- Accounting: accounts, money transfers, reports
- HRM: attendance, payroll, leave, holidays
- Settings: general, POS, SMS, mail, gateways, themes
- WhatsApp, notifications, barcode/labels

## Module system (example)
- `Modules/Manufacturing` includes its own:
  - `Routes/web.php` and `Routes/api.php`
  - Controllers, Views, Migrations, Assets
  - `module.json` and service provider

## Assets and theming
- Source assets: `resources/assets` and `resources/sass`
- Compiled assets: `public/css`, `public/js`, `public/vendor`
- Theme CSS is loaded from `public/css/custom-*.css` by backend layout.

## Install/Boot flow
- `routes/web.php` checks installation status; if not installed, routes redirect to installer steps.
- Once installed, installer routes are disabled and normal routes are active.

## Security & roles
- Role/permission management via `spatie/laravel-permission`.
- Protected routes grouped with middleware and role checks.

---
If you want a deeper analysis of a specific area (e.g., POS flow, payments, inventory), tell me which module or screen.