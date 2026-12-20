# Production Environment Guide — Project Luna

This document covers production configuration, secret hygiene, and security controls for **Project Luna**.

## 1. Environment Variables Summary

```dotenv
APP_NAME="Project Luna"
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...
APP_URL=https://your-service.onrender.com

LOG_CHANNEL=stderr
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=your-service.aivencloud.com
DB_PORT=12345
DB_DATABASE=project_luna
DB_USERNAME=avnadmin
DB_PASSWORD=your-secret-password
MYSQL_ATTR_SSL_CA=/etc/secrets/aiven-ca.pem

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax

CACHE_STORE=database
QUEUE_CONNECTION=database
```

## 2. `APP_KEY` Management

- Always generate a cryptographically random 256-bit key with `php artisan key:generate --show`.
- Store `APP_KEY` solely in Render's secret environment variable UI.
- Keep `APP_KEY` stable across redeployments so encrypted session cookies remain valid.

## 3. HTTPS, Trusted Proxies, and Secure Cookies

Render terminates TLS at its edge proxy and forwards traffic over HTTP to the container with `X-Forwarded-*` headers.

- `bootstrap/app.php` configures `$middleware->trustProxies(at: '*');` so Laravel detects `https://` accurately for URL generation, redirects, and `Secure` cookies.
- `SESSION_SECURE_COOKIE=true` restricts session cookies to HTTPS.
- `SESSION_HTTP_ONLY=true` prevents client-side JavaScript from reading the session cookie.
- `SESSION_SAME_SITE=lax` protects against CSRF across third-party sites.

## 4. Logging and Privacy

- `LOG_CHANNEL=stderr` routes application logs directly to container standard error for Render log retention.
- `Nginx` writes access logs to `/dev/stdout` and errors to `/dev/stderr`.
- `APP_DEBUG=false` suppresses stack traces and environment variables from public error pages.
- `ResponseController` intentionally never logs `optional_message` content.
- `/health` never exposes database hosts, passwords, SQL error strings, or filesystem paths.

## 5. Administrator Security

- `AdminUser` uses a separate `admin` guard (`config/auth.php`) backed by `admin_users`.
- Passwords use Laravel's `hashed` cast (`bcrypt`, `BCRYPT_ROUNDS=12`).
- `AuthController` enforces `RateLimiter` throttling (5 attempts per 60 seconds per identifier + IP), regenerates session IDs on login, and invalidates sessions + regenerates CSRF tokens on logout.
- `EnsureAdmin` attaches `Cache-Control: no-store, no-cache, must-revalidate, private` to all protected admin responses.

## 6. Ephemeral Filesystem Rule

Render's container filesystem is ephemeral and resets on every deploy or restart. All persistent data (sessions, cache, confessions, responses, admin accounts) lives in **Aiven MySQL**.
