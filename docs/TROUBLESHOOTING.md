# Troubleshooting Guide — Project Luna

## 1. Composer Dependency Errors
- **Symptom**: `Your PHP version (8.x) does not satisfy that requirement.`
- **Fix**: Project Luna targets Laravel 12 (`php: ^8.2`). Ensure PHP 8.2 or 8.3 CLI is active (`php -v`). In Docker, PHP 8.3 is pinned via `php:8.3-fpm-alpine`.

## 2. Missing PHP Extensions
- **Symptom**: `could not find driver` or `Call to undefined function mb_strlen()`.
- **Fix**: Enable `pdo_mysql`, `pdo_sqlite`, `openssl`, `mbstring`, `fileinfo`, `bcmath`, `intl`, and `zip` in `php.ini` (`php -m` to verify).

## 3. Vite Build Failures
- **Symptom (Windows)**: `ERR_DLOPEN_FAILED` / Application Control policy blocked `rollup.win32-x64-msvc.node`.
- **Fix**: Ensure `package.json` keeps `"overrides": { "rollup": "npm:@rollup/wasm-node@^4.34.0" }`, delete `node_modules`, run `npm.cmd install`, and run `npm.cmd run build`.
- **Symptom**: `@vite` throws `Vite manifest not found at public/build/manifest.json`.
- **Fix**: Run `npm run build` (or ensure the Docker multi-stage `assets` stage completed).

## 4. Database Connection Failures
- **Symptom**: `SQLSTATE[HY000] [2002] Connection refused`.
- **Fix**:
  - Locally: Verify MySQL/MariaDB is running on `DB_HOST`:`DB_PORT` and database `project_luna` exists.
  - On Render/Aiven: Verify `DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD`, and `DB_DATABASE` match Aiven Console exactly, and verify Aiven IP allowlist permits Render's outbound connections (default `0.0.0.0/0` with TLS + credentials on Aiven).

## 5. Aiven TLS Errors
- **Symptom**: `SSL operation failed` or `certificate verify failed` or `TLS session is NOT active`.
- **Fix**:
  - Confirm Aiven's `ca.pem` is mounted at `/etc/secrets/aiven-ca.pem` (or `MYSQL_ATTR_SSL_CA` points to the exact readable file path).
  - Verify `MYSQL_ATTR_SSL_CA` is NOT empty and points to the CA cert from the exact Aiven service.
  - Test with `php artisan luna:db-verify --require-tls`.

## 6. Render Startup Failures
- **Symptom**: `exec /usr/local/bin/luna-entrypoint.sh: no such file or directory`.
- **Fix**: Caused by Windows CRLF line endings; the `Dockerfile` already strips `\r` via `sed -i 's/\r$//'`. Confirm `.gitattributes` keeps LF.
- **Symptom**: Render health check fails on `/health`.
- **Fix**: Inspect Render logs (`stderr`). Ensure Nginx binds to `${PORT}` (handled automatically by `docker/entrypoint.sh`) and Aiven DB credentials are valid because `/health` verifies DB connectivity.

## 7. Permission Errors
- **Symptom**: `The stream or file ".../storage/logs/laravel.log" could not be opened`.
- **Fix**: Set `LOG_CHANNEL=stderr` in production and verify `storage/` and `bootstrap/cache/` are owned by `www-data` (handled automatically in `docker/entrypoint.sh`).

## 8. Laravel 500 Errors in Production
- **Fix**: Never enable `APP_DEBUG=true` in production. Inspect container `stderr` logs on Render or `storage/logs/laravel.log` locally. Verify `APP_KEY` starts with `base64:` and is 32 bytes decoded.

## 9. Migration Failures
- **Symptom**: `Table already exists` or `409`/constraint violation.
- **Fix**: Never run `migrate:fresh` on production. Run `php artisan migrate:status` to inspect applied migrations and `php artisan migrate --force` for pending migrations only.

## 10. Session & Authentication Issues
- **Symptom**: Redirect loop on `/admin/login` or `419 Page Expired` after login/form submit.
- **Fix**:
  - On local HTTP (`http://127.0.0.1:8000`): ensure `SESSION_SECURE_COOKIE=false` in local `.env`.
  - On Render HTTPS: ensure `SESSION_SECURE_COOKIE=true`, `APP_URL=https://...`, `trustProxies(at: '*')` is active in `bootstrap/app.php`, and the `sessions` table exists in MySQL (`php artisan migrate --force`).
  - Admin login locked out: wait 60 seconds for the rate limiter window to clear.
