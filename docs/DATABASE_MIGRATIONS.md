# Database Design & Migrations Guide — Project Luna

Project Luna uses MySQL 8 (`InnoDB`, `utf8mb4`, `utf8mb4_unicode_ci`) managed strictly through Laravel migrations.

## 1. Schema Overview

### Framework support tables (`0001_01_01_*`)
- `users`, `password_reset_tokens`, `sessions` (required by `SESSION_DRIVER=database`)
- `cache`, `cache_locks` (required by `CACHE_STORE=database`)
- `jobs`, `job_batches`, `failed_jobs` (required by `QUEUE_CONNECTION=database`)

### Domain tables (`2026_01_01_*`)
1. **`admin_users`** (`2026_01_01_000001_create_admin_users_table.php`)
   - `id` (`BIGINT UNSIGNED` PK)
   - `username` (`VARCHAR(100)` UNIQUE)
   - `email` (`VARCHAR(255)` UNIQUE)
   - `password` (`VARCHAR(255)`)
   - `created_at`, `updated_at` (`TIMESTAMP`)
2. **`confessions`** (`2026_01_01_000002_create_confessions_table.php`)
   - `id` (`BIGINT UNSIGNED` PK)
   - `title` (`VARCHAR(255)`)
   - `message` (`TEXT`)
   - `is_published` (`BOOLEAN`, indexed)
   - `published_at` (`TIMESTAMP NULL`, indexed)
   - `created_at`, `updated_at` (`TIMESTAMP`)
3. **`confession_responses`** (`2026_01_01_000003_create_confession_responses_table.php`)
   - `id` (`BIGINT UNSIGNED` PK)
   - `confession_id` (`BIGINT UNSIGNED` FK -> `confessions.id`, `RESTRICT ON DELETE`, `UNIQUE`)
   - `response` (`VARCHAR(30)`, indexed, MySQL/MariaDB `CHECK (response IN ('yes', 'no', 'need_time'))`)
   - `optional_message` (`TEXT NULL`)
   - `created_at`, `updated_at` (`TIMESTAMP`)

## 2. Business Rules Enforced at Schema Level

- **Single response per confession**: Enforced via unique index `uq_confession_responses_confession_id` on `confession_responses.confession_id`. Duplicate submissions (double-clicks, back-button resubmits, or concurrent requests) are caught gracefully by `ResponseController` (redirecting politely for HTML forms or returning `409 Conflict` for JSON clients) without overwriting the original answer.
- **Canonical response values**: Stored as `'yes'`, `'no'`, `'need_time'` (fitting safely within `VARCHAR(30)` and mapped in `ConfessionResponse::OPTIONS` to the exact respectful labels).
- **Deletion protection**: `restrictOnDelete()` prevents deleting a confession if a recipient response is attached, safeguarding stored responses from accidental removal.

## 3. Running Migrations Locally

```bash
php artisan migrate
php artisan luna:init-confession
```

## 4. Running Migrations in Production

Always run non-destructive forward migrations:

```bash
php artisan migrate --force
```

And initialize content only safely when empty:

```bash
php artisan luna:init-confession
php artisan luna:create-admin
```

**Never run in production:**
- `php artisan migrate:fresh`
- `php artisan migrate:reset`
- `php artisan db:wipe`
- Development seeders that truncate or overwrite rows.

## 5. Safe Schema Evolution

1. Create a new additive migration (`php artisan make:migration ...`).
2. Never edit already-deployed migration files.
3. Back up Aiven MySQL via Aiven Console automated backups before altering production columns.
4. Test `php artisan migrate` and `php artisan migrate:rollback --step=1` on staging before production deployment.
