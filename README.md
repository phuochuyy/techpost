## Công Nghệ

- **Backend**: Laravel 12, PHP 8.2+
- **Frontend**: Blade Templates, Tailwind CSS 4, JavaScript
- **Database**: PostgreSQL 16
- **Cache**: Redis 7
- **Authentication**: Laravel Fortify (2FA, Email Verification)

## Yêu Cầu

- PHP 8.2+
- Composer
- Node.js 22+
- PostgreSQL 16
- Redis 7
- Docker & Docker Compose

## Cài Đặt

### 1. Clone repository
```bash
git clone <repository-url>
cd techpost
```

### 2. Cài đặt dependencies
```bash
composer install
npm install
```

### 3. Cấu hình môi trường
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Khởi động services (Docker)
```bash
docker compose up -d
```

### 5. Chạy migrations và seeders
```bash
php artisan migrate
php artisan db:seed
```

### 6. Build assets
```bash
npm run build
# hoặc cho development
npm run dev
```

### 7. Khởi động server
```bash
php artisan serve
```

Truy cập: http://localhost:8000

## Tính Năng

### Đã Hoàn Thành
- Authentication (Login, Register, 2FA, Email Verification)
- Homepage với featured articles, latest articles, popular articles
- Categories với nested structure
- Articles với tags, comments
- Search functionality
- User settings (Profile, Password, Appearance, 2FA)
- Responsive design

### Đang Phát Triển
- Comment system (CRUD)
- Like/Bookmark functionality
- Admin panel
- Article CRUD cho authors

## Testing

```bash
composer test
```

## Scripts

```bash
# Development
composer dev          # Start dev server với queue, logs, vite
npm run dev          # Vite dev server
npm run build        # Build production assets

# Code Quality
composer lint        # Laravel Pint
npm run lint         # ESLint
npm run format       # Prettier
```

## Cấu Hình

- Database: PostgreSQL (port 5432)
- Redis: Port 6379
- Cache: Redis (cấu hình trong `.env`)
