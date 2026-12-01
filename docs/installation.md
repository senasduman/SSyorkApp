# Installation

This guide sets up SSyork for local development. Do not use the demo configuration or seeded accounts in a production deployment.

## Requirements

- PHP 8.1 or later with `pdo_pgsql` and `pgsql` enabled
- Composer
- Node.js and npm
- PostgreSQL 15 for the bundled Windows helper, installed at `C:\Program Files\PostgreSQL\15\bin`

The helper script is Windows PowerShell-specific. On macOS or Linux, install and start PostgreSQL yourself, create a local database/user, and set the matching `DB_*` values in `.env`; then continue with the Laravel commands below.

## Windows quick start

From PowerShell in the cloned repository:

```powershell
# Install PHP and frontend dependencies
composer install
npm ci

# Create local environment configuration
Copy-Item .env.example .env
php artisan key:generate

# Initialize the project-local PostgreSQL cluster once, then start it
.\scripts\postgres.ps1 init
.\scripts\postgres.ps1 start

# Create the schema and local demo content
php artisan migrate --seed
php artisan storage:link

# Build assets and start the application
npm run build
php artisan serve
```

Visit <http://127.0.0.1:8000>.

Run `init` once for a fresh local cluster; subsequent starts only need `scripts/postgres.ps1 start`. The script expects PostgreSQL 15 executables at the path above. If PostgreSQL is installed elsewhere, update `$PgBin` in `scripts/postgres.ps1`. The cluster data is stored in `.pgdata/` and should remain local.

The helper configures PostgreSQL at `127.0.0.1:5433` with database `ssyork`, user `ssyork` and the development password shown in `.env.example`. These values are for local development only. Change them before connecting to any shared or deployed environment.

Other helper commands:

```powershell
.\scripts\postgres.ps1 status
.\scripts\postgres.ps1 stop
.\scripts\postgres.ps1 restart
.\scripts\postgres.ps1 psql
```

## macOS and Linux

The bundled PostgreSQL helper cannot initialize or manage PostgreSQL on these platforms. Install PostgreSQL using your OS package manager or an existing local installation, create a development database and user, and update the database connection in `.env` (for example, use the PostgreSQL service's port rather than the helper's port `5433`). Then run:

```sh
composer install
npm ci
cp .env.example .env
# Edit .env: set DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME and DB_PASSWORD.
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Ensure the PHP PostgreSQL extensions are enabled and the database is running before `php artisan migrate --seed`.

## Demo data and accounts

`DatabaseSeeder` invokes `DemoContentSeeder` only when `APP_ENV=local` and the database has no users. If a database already contains users, seed explicitly with:

```sh
php artisan db:seed --class=DemoContentSeeder
```

The sample accounts all use `password`; they are intended only for a local demo. Never expose them on a public instance. The checkout writes a demo order immediately and does not process a real payment.

## Verification

```sh
php artisan route:list --except-vendor
php artisan test
npm run build
```

The test suite is small and should not be interpreted as production-readiness or payment-flow certification.
