# Render Deployment Guide — Project Luna

Project Luna ships with a production multi-stage `Dockerfile` (Node 22 Vite build + Composer no-dev + PHP 8.3 FPM + Nginx) and a `render.yaml` Blueprint.

## 1. Prepare the Git Repository

Verify your repository is clean and contains no secrets:

```bash
git status
```

Ensure `.env`, `storage/certs/*.pem`, and `public/build` are **not** tracked in Git.

Push your branch to GitHub:

```bash
git push origin main
```

## 2. Create the Render Web Service

You can deploy either via **Blueprint** (`render.yaml`) or manually as a **Docker Web Service**:

1. Log in to [Render](https://render.com/).
2. Choose **New +** -> **Web Service** (or **Blueprint** if importing `render.yaml`).
3. Connect your GitHub repository.
4. Set **Runtime** to **Docker** (`Dockerfile` path: `./Dockerfile`).
5. Set **Health Check Path** to `/health`.
6. Set **Pre-Deploy Command** to:
   ```bash
   php artisan migrate --force && php artisan luna:db-verify --require-tls
   ```

## 3. Add the Aiven CA Secret File

Under **Environment** -> **Secret Files** on your Render service:
- **Filename**: `aiven-ca.pem`
- **Contents**: Paste the full PEM text of Aiven's `ca.pem`.

Render mounts this file at `/etc/secrets/aiven-ca.pem` during pre-deploy commands, container runtime, and Render Shell sessions.

## 4. Configure Environment Variables on Render

Generate an `APP_KEY` locally without printing it into Git:

```bash
php artisan key:generate --show
```

Set these environment variables in Render:

| Variable | Value |
|---|---|
| `APP_NAME` | `Project Luna` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | `base64:...` (output from `key:generate --show`) |
| `APP_URL` | `https://<your-service>.onrender.com` |
| `LOG_CHANNEL` | `stderr` |
| `LOG_LEVEL` | `warning` |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | `<aiven-host>` |
| `DB_PORT` | `<aiven-port>` |
| `DB_DATABASE` | `project_luna` |
| `DB_USERNAME` | `<aiven-user>` |
| `DB_PASSWORD` | `<aiven-password>` |
| `MYSQL_ATTR_SSL_CA` | `/etc/secrets/aiven-ca.pem` |
| `SESSION_DRIVER` | `database` |
| `SESSION_SECURE_COOKIE` | `true` |
| `SESSION_HTTP_ONLY` | `true` |
| `SESSION_SAME_SITE` | `lax` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `database` |

## 5. Deploy and Initialize First Production Data

1. Trigger **Manual Deploy** (or push to `main`).
2. Wait for the Docker build (`assets` -> `vendor` -> `php:8.3-fpm-alpine` + Nginx) and `Pre-Deploy Command` (`migrate --force` + `luna:db-verify --require-tls`) to succeed.
3. Open the Render **Shell** tab once after the first deployment and run:

```bash
php artisan luna:init-confession
php artisan luna:create-admin
```

> Never run `migrate:fresh`, `db:wipe`, or destructive seeders in production.

## 6. Verify the Live Deployment

1. Check `https://<your-service>.onrender.com/health` -> expects HTTP `200` `{"status":"ok","service":"project-luna"}`.
2. Open `/` on desktop and mobile -> verify moonlit scene and **"Begin the Journey"**.
3. Complete the sakura blooming animation -> confirm exact confession wording and submit a test or live response (if testing, clean up via a non-destructive row check or separate staging service).
4. Visit `/admin/login` -> sign in with the administrator account created in step 5 -> verify the dashboard displays stats and responses properly.
5. Check Render **Logs** (`stderr`) to ensure zero uncaught errors and zero exposed credentials or private messages.
6. Trigger a **Manual Deploy** / restart on Render and confirm submitted responses remain intact in Aiven MySQL.

Reference: [Render Docker docs](https://render.com/docs/docker) and [Render PHP docs](https://render.com/docs/deploy-php).
