# Project Luna

**Project Luna** is a moonlit, interactive confession web application built with **Laravel 12**, **MySQL 8 (Aiven TLS-ready)**, **Vite**, **Vanilla ES6+ JavaScript**, and **Nginx + PHP 8.3 FPM** for **Render** deployment.

> *"A quiet night, a blooming sakura, and feelings that finally find the courage to be expressed."*

---

## Experience Flow

1. **Moonlit Landing (`/`)** — Deep midnight-navy sky, luminous crescent moon, twinkling stars, drifting petals, and `"Some things are better revealed under the moonlight."`
2. **Sakura Blooming Sequence (`/confession`)** — Scoped 5-phase animated botanical growth (`sakura-bloom.js` + `sakura-animation.css`) featuring organic curved branches, serrated green foliage, grass blades, glowing `#FFE066` fireflies, floating hearts/petals, and authentic 5-petal notched cherry blossoms with stamens. Supports `window.replaySakuraAnimation()`, `prefers-reduced-motion`, and dispatches `sakuraBloomComplete` and `sakuraRevealComplete`.
3. **Confession Reveal** — Gentle petal convergence transition into the exact personal letter rendered in `Cormorant Garamond`.
4. **Voluntary Recipient Response (`POST /confession/respond`)** — Three equal, pressure-free response options (`Yes, I'd love to.`, `No, but thank you for telling me.`, `I need some time.`), optional 2,000-character personal message, private confirmation (`/response/submitted`), and database-enforced duplicate protection.
5. **Private Administrator Sanctuary (`/admin/login`, `/admin/dashboard`, `/admin/responses`)** — Dedicated `admin` auth guard (`AdminUser`), login rate limiting, session regeneration/invalidation, non-cacheable headers, response analytics, and detail inspection.

---

## Architecture & Key Paths

- **Controllers**: `app/Http/Controllers/{HomeController,ConfessionController,ResponseController,HealthController}.php`, `app/Http/Controllers/Admin/{AuthController,DashboardController}.php`
- **Form Request & Middleware**: `app/Http/Requests/StoreConfessionResponseRequest.php`, `app/Http/Middleware/EnsureAdmin.php`
- **Models**: `app/Models/{Confession,ConfessionResponse,AdminUser}.php`
- **Services & CLI**: `app/Services/DatabaseHealthService.php`, `php artisan luna:db-verify`, `php artisan luna:init-confession`, `php artisan luna:create-admin`
- **Sakura Component**: `resources/views/components/sakura-animation.blade.php`, `resources/css/sakura-animation.css`, `resources/js/sakura-bloom.js`
- **Deployment**: `Dockerfile`, `.dockerignore`, `render.yaml`, `docker/entrypoint.sh`, `docker/nginx/default.conf.template`

---

## Quick Start

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# Configure MySQL in .env (set SESSION_SECURE_COOKIE=false for local HTTP)
php artisan migrate --force
php artisan luna:init-confession
php artisan luna:create-admin
npm run build
php artisan serve
```

Run tests:

```bash
php artisan test
```

---

## Documentation

- [Local Setup](docs/LOCAL_SETUP.md)
- [Aiven MySQL TLS Setup](docs/AIVEN_SETUP.md)
- [Render Deployment](docs/RENDER_DEPLOYMENT.md)
- [Production Environment & Security](docs/PRODUCTION_ENVIRONMENT.md)
- [Database Design & Migrations](docs/DATABASE_MIGRATIONS.md)
- [Troubleshooting](docs/TROUBLESHOOTING.md)
- [Postman Verification Guide](postman/README.md)
