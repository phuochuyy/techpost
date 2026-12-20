# TechPost

A tech news and blogging site built with Laravel: articles, nested categories, tags, comments and an admin panel.

## Features

- Sign-up and sign-in with Laravel Fortify: two-factor authentication and email verification
- Homepage with featured, latest and popular articles
- Articles with nested categories, tags, search, and comments with replies and moderation
- Admin panel for articles, categories and comments, with roles and permissions
- User settings: profile, password, appearance and 2FA
- Responsive layout with light, dark and system themes

## Tech stack

PHP 8.4, Laravel 13, Fortify, Spatie Laravel Permission, PostgreSQL 16, Blade, Tailwind CSS 4, Vite 8, Pest.

## Getting started

Prerequisites: PHP 8.4+ (with `pdo_pgsql`, `mbstring`, `xml`, `curl`, `zip`, `intl`, `bcmath`, `gd`), Composer, Node.js 22.13+, Docker.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
docker compose up -d            # PostgreSQL on 5434, Redis on 6380
php artisan migrate --seed
php artisan storage:link
composer dev                    # app, queue, logs and Vite: http://localhost:8000
```

New accounts must verify their email. In development, mail goes to `storage/logs/laravel.log`, so copy the link from there. Seeded accounts are already verified.

The test database `techpost_test` is created with the PostgreSQL volume. For an older volume, create it once with `docker compose exec postgres createdb -U techpost techpost_test`.

## Running tests

```bash
composer test         # Pint check, then the Pest suite (needs the Docker services)
composer lint         # Laravel Pint
npm run lint          # ESLint
npm run format:check  # Prettier
```

## Project structure

```
app/          controllers, models, policies, actions and services
resources/    Blade views, CSS and JavaScript
routes/       web, admin and settings routes
database/     migrations, factories and seeders
tests/        feature and unit tests
docker/       PostgreSQL init script
```
