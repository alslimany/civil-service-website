# Civil Service Government Website

Production-oriented Laravel 11 + Inertia.js + React.js government website for the Libyan Ministry of Civil Service, built around the current [civil-service.gov.ly](https://civil-service.gov.ly/) visual identity and seeded from the live site structure/content.

## Stack

- Laravel 11
- Inertia.js + React 18
- Tailwind CSS
- Laravel Breeze authentication
- Spatie Media Library
- Spatie Permission
- Laravel Sanctum
- Inertia SSR

## Features

- Arabic and English UI with RTL/LTR support
- Public pages: Home, About, Laws, Services, Contact, Posts, Gallery, E-Magazine
- Protected `/admin` panel with CRUD for:
  - Posts
  - Laws and regulations
  - Gallery
  - E-magazine
  - Services
  - About page content
  - Contact settings
- Admin-only access with seeded admin role
- Contact form with validation, CSRF protection, throttling, honeypot field, and email sending
- SEO-friendly route structure and XML sitemap
- SSR-ready Inertia frontend
- Seeder/import command for the current civil-service.gov.ly website

## Default Admin

- Email: `admin@example.com`
- Password: `password`

## Setup

1. Install dependencies:

```bash
composer install
npm install
```

2. Create the environment file and generate the key:

```bash
cp .env.example .env
php artisan key:generate
```

3. Configure your database in `.env`.

SQLite example:

```bash
touch database/database.sqlite
```

MySQL/PostgreSQL example:

- Set `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`

4. Run migrations and seed the database:

```bash
php artisan migrate:fresh --seed
```

5. Link storage for uploaded media:

```bash
php artisan storage:link
```

6. Start the application in development:

```bash
php artisan serve
npm run dev
php artisan inertia:start-ssr
```

Open:

- Public site: `http://127.0.0.1:8000/ar`
- Admin: `http://127.0.0.1:8000/admin`

## Production Build

```bash
npm run build
php artisan optimize
php artisan inertia:start-ssr
```

You should run the SSR server under a process manager in production.

## Docker Deployment (PHP + Nginx + MySQL)

This repository now includes:

- `Dockerfile` (production image)
- `docker-compose.yml` (app + mysql + optional queue/scheduler)
- `docker/entrypoint.sh` (wait DB, migrate, optional seed)
- `docker/nginx/default.conf` (Nginx config)

### Runtime Requirements in the image

- PHP 8.3 (compatible with required `^8.2`)
- Nginx
- Required PHP extensions for this project: `bcmath`, `exif`, `gd`, `intl`, `opcache`, `pdo_mysql`, `zip`
- Composer install with `--no-dev`
- Frontend assets built with Vite (`npm run build`)

### 1. Build and run locally with Docker

```bash
docker compose build --no-cache
docker compose up -d
```

Open: `http://localhost:8080`

### 2. First-time run with seeding

Set seeding for first boot only:

```bash
RUN_SEEDER=true docker compose up -d
```

Or run seeder manually:

```bash
docker compose exec app php artisan db:seed --force
```

### 3. Useful production commands

```bash
docker compose exec app php artisan migrate --force
docker compose exec app php artisan optimize
docker compose exec app php artisan storage:link
docker compose logs -f app
```

Start queue/scheduler containers (optional):

```bash
docker compose --profile workers up -d
```

### 4. Build and push image to Docker Hub

Replace `DOCKERHUB_USER` with your account:

```bash
docker login
docker build -t DOCKERHUB_USER/civil-service-website:latest .
docker push DOCKERHUB_USER/civil-service-website:latest
```

Optional version tag:

```bash
docker tag DOCKERHUB_USER/civil-service-website:latest DOCKERHUB_USER/civil-service-website:v1.0.0
docker push DOCKERHUB_USER/civil-service-website:v1.0.0
```

### 5. Engineer run commands on server

```bash
docker pull DOCKERHUB_USER/civil-service-website:latest
docker compose up -d
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --force
```

If seeding should run only once, do not re-run `db:seed` on every deployment.

## Content Import

The project includes a live importer for the current ministry website:

```bash
php artisan civil-service:import
```

What it imports:

- Homepage slides and featured content structure
- About page text
- Laws and regulations list
- Contact information and map embeds
- News cards from the homepage
- Gallery seed images from the live site
- External/government service links

Notes:

- The importer reads from `https://civil-service.gov.ly/`
- If network access is unavailable, `CivilServiceSeeder` fails gracefully and keeps the app runnable
- Admin users can then refine content manually from `/admin`

## Admin Password Command

Change the seeded admin password with:

```bash
php artisan admin:password admin@example.com new-secure-password
```

Or run it interactively:

```bash
php artisan admin:password
```

## Verification

These checks pass in the prepared project:

```bash
php artisan test
npm run build
```

## Security Notes

- Public registration is disabled
- Admin routes are protected by `auth` + `role:admin`
- Laravel CSRF protection is enabled
- Inputs are validated server-side
- Contact form is rate-limited and honeypot protected
- HTTPS is forced automatically in production

## Important Files

- Public routes: `routes/web.php`
- Importer: `app/Services/CivilServiceImporter.php`
- Admin password command: `app/Console/Commands/ChangeAdminPassword.php`
- Seeders: `database/seeders`
- Public frontend pages: `resources/js/Pages/Public`
- Admin frontend pages: `resources/js/Pages/Admin`

