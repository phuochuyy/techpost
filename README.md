# TechPost

## Tech Stack

- **Backend**: Laravel 13, PHP 8.4+
- **Frontend**: Blade Templates, Tailwind CSS 4, JavaScript, Vite 8
- **Database**: PostgreSQL 16
- **Authentication**: Laravel Fortify (2FA, Email Verification)
- **Authorization**: Spatie Laravel Permission

## Requirements

- PHP 8.4+ with the `pdo_pgsql`, `mbstring`, `xml`, `curl`, `zip`, `intl`, `bcmath` and `gd` extensions
- Composer
- Node.js 22.13+ (24 recommended)
- Docker & Docker Compose (runs PostgreSQL 16 and Redis 7)

## Installation

### 1. Clone the repository
```bash
git clone <repository-url>
cd techpost
```

### 2. Install dependencies
```bash
composer install
npm install
```

### 3. Configure the environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Start the services (Docker)
```bash
docker compose up -d
```

The `techpost_test` database used by the test suite is created when the
PostgreSQL volume is first initialised. If you already have an older volume,
create it once:

```bash
docker compose exec postgres createdb -U techpost techpost_test
```

### 5. Run migrations and seeders
```bash
php artisan migrate
php artisan db:seed
```

Link the public storage folder so that uploaded images are served:

```bash
php artisan storage:link
```

### 6. Build assets
```bash
npm run build
# or, for development
npm run dev
```

### 7. Start the server
```bash
php artisan serve
```

Open http://localhost:8000

New accounts must verify their email address. In development, mail is written
to `storage/logs/laravel.log` (`MAIL_MAILER=log`), so the verification link can
be copied from there. Seeded accounts are already verified.

## Features

### Completed
- Authentication (Login, Register, 2FA, Email Verification)
- Homepage with featured, latest and popular articles
- Nested categories
- Articles with tags and comments
- Search functionality
- User settings (Profile, Password, Appearance, 2FA)
- Responsive design
- Light, dark and system themes

- Comments with replies and moderation
- Admin panel for articles, categories and comments

### Planned
- Like/Bookmark functionality
- Article CRUD for authors

## Testing

Tests run against the `techpost_test` PostgreSQL database, so the Docker
services must be running.

```bash
composer test
```

## Scripts

```bash
# Development
composer dev          # Start the dev server with queue, logs and Vite
npm run dev           # Vite dev server
npm run build         # Build production assets

# Code quality
composer lint         # Laravel Pint
npm run lint          # ESLint
npm run format        # Prettier
```

## Configuration

- PostgreSQL: port 5434
- Redis: port 6380 (optional, not used by default)
- Cache, sessions and queue: database (set in `.env`)
