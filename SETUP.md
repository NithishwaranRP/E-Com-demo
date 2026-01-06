# Ekomart Setup Guide

## Prerequisites

- PHP 8.1 or higher
- Composer
- Node.js 16+ and npm
- MySQL or MariaDB
- Git (optional)

## Step-by-Step Setup

### 1. Install PHP Dependencies

```bash
composer install
```

### 2. Install Node Dependencies

```bash
npm install
```

### 3. Environment Configuration

Copy the example environment file:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 4. Database Setup

Edit `.env` file and configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ekomart
DB_USERNAME=root
DB_PASSWORD=your_password
```

Create the database in MySQL:

```sql
CREATE DATABASE ekomart;
```

### 5. Run Migrations

```bash
php artisan migrate
```

### 6. Seed Admin User

```bash
php artisan db:seed
```

This creates an admin user with:
- **Email:** admin@ekomart.com
- **Password:** password

### 7. Create Storage Link

```bash
php artisan storage:link
```

This creates a symbolic link from `public/storage` to `storage/app/public` for file uploads.

### 8. Build Assets

For development (with hot reload):
```bash
npm run dev
```

For production:
```bash
npm run build
```

### 9. Start the Application

Open a terminal and run:

```bash
php artisan serve
```

The application will be available at: `http://localhost:8000`

**Important:** If you're running `npm run dev` for development, keep that terminal open. You'll need two terminals:
- Terminal 1: `php artisan serve` (Laravel server)
- Terminal 2: `npm run dev` (Vite dev server for React)

## Access Points

- **Frontend:** http://localhost:8000
- **Admin Panel:** http://localhost:8000/admin/login
  - Email: `admin@ekomart.com`
  - Password: `password`

## Quick Start (All Commands)

```bash
# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Configure database in .env file, then:
php artisan migrate
php artisan db:seed
php artisan storage:link

# Build assets (choose one)
npm run dev    # Development mode
# OR
npm run build  # Production mode

# Start server
php artisan serve
```

## Troubleshooting

### Issue: "Class 'App\Http\Middleware\EncryptCookies' not found"

Run:
```bash
composer dump-autoload
```

### Issue: "Storage link already exists"

Remove and recreate:
```bash
php artisan storage:link --force
```

### Issue: "Vite manifest not found"

Make sure you've run:
```bash
npm run build
```
or
```bash
npm run dev
```

### Issue: Database connection error

- Check your `.env` database credentials
- Ensure MySQL is running
- Verify the database exists

### Issue: React components not loading

- Ensure Vite dev server is running (`npm run dev`)
- Check browser console for errors
- Verify `resources/js/app.jsx` is properly configured

## Development Workflow

1. **Backend changes:** Just refresh the browser (Laravel auto-reloads)
2. **Frontend/React changes:** Vite will hot-reload automatically
3. **Blade template changes:** Refresh the browser

## Production Deployment

1. Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`
2. Run `npm run build` to compile assets
3. Run `php artisan config:cache` and `php artisan route:cache`
4. Deploy to your server

