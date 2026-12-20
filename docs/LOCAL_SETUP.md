# Local Setup Guide — Project Luna

Follow these steps to run **Project Luna** locally on Windows, macOS, or Linux.

## 1. Required Software

- **PHP** `8.2+` (PHP `8.3` recommended; compatible with Laravel 12) with extensions:
  - `pdo_mysql`, `pdo_sqlite`, `openssl`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `zip`
- **Composer** `2.x`
- **Node.js** `20+` (or `22+`) and **npm**
- **MySQL** `8.0+` (or MariaDB `10.4+` via XAMPP, Docker, or native installation)
- **Git**

## 2. Project Setup

```bash
git clone <your-repository-url> project-luna
cd project-luna
composer install
npm install
```

> **Windows Note:** If PowerShell execution policy blocks `npm`, run `npm.cmd install` and `npm.cmd run build`. This repository uses `@rollup/wasm-node` in `package.json` overrides so Vite builds cleanly even under strict Windows Application Control policies.

## 3. Database Creation

Start your local MySQL server and create the `project_luna` database using `utf8mb4`:

```sql
CREATE DATABASE IF NOT EXISTS project_luna
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

## 4. Environment Configuration

Copy `.env.example` to `.env` and configure local values:

```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` for local HTTP development:

```dotenv
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=project_luna
DB_USERNAME=root
DB_PASSWORD=
MYSQL_ATTR_SSL_CA=

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=false
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
CACHE_STORE=database
QUEUE_CONNECTION=database
```

## 5. Run Migrations and Initialize Content

Run migrations, verify database readiness, initialize the canonical published confession, and create your first administrator account:

```bash
php artisan migrate --force
php artisan luna:db-verify
php artisan luna:init-confession
php artisan luna:create-admin
```

`php artisan luna:create-admin` prompts interactively for username, email, and a strong password (minimum 10 characters with letters and numbers). You can also supply `--username=... --email=...` and set `LUNA_ADMIN_PASSWORD` in your environment temporarily.

## 6. Build Frontend Assets

For production-style local assets:

```bash
npm run build
```

For hot-reloading during development:

```bash
npm run dev
```

## 7. Start the Local Application

```bash
php artisan serve
```

Visit:
- Landing page: `http://127.0.0.1:8000/`
- Confession & sakura animation: `http://127.0.0.1:8000/confession`
- Health check: `http://127.0.0.1:8000/health`
- Admin login: `http://127.0.0.1:8000/admin/login`

## 8. Run Automated Tests

PHPUnit tests run safely in isolated SQLite `:memory:` by default (configured in `phpunit.xml`) so local MySQL data is never overwritten:

```bash
php artisan test
```
