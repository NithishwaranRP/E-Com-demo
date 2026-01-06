# Ekomart - Grocery E-commerce Application

A pixel-perfect Laravel + React e-commerce application for grocery shopping, inspired by the Ekomart design.

## Features

- **Frontend:**
  - Blade templates for most UI components (Header, Footer, Layouts)
  - React components for:
    - Product listing with filtering
    - Add to Cart functionality
    - Add to Wishlist functionality
    - Checkout process
  - Responsive design matching the reference site

- **Admin Panel:**
  - Admin authentication (login/logout)
  - CRUD operations for:
    - Products
    - Categories
    - Sliders
  - Dashboard with statistics

- **E-commerce Features:**
  - Product browsing and filtering
  - Shopping cart
  - Wishlist
  - Order management
  - Free shipping threshold ($125)

## Quick Start

### Prerequisites
- PHP 8.1+
- Composer
- Node.js 16+ and npm
- MySQL/MariaDB

### Installation Steps

1. **Install dependencies:**
   ```bash
   composer install
   npm install
   ```

2. **Setup environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Configure database in `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ekomart
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

4. **Create database:**
   ```sql
   CREATE DATABASE ekomart;
   ```

5. **Run migrations and seed:**
   ```bash
   php artisan migrate
   php artisan db:seed
   php artisan storage:link
   ```

6. **Build assets (choose one):**
   ```bash
   npm run dev    # Development with hot reload
   # OR
   npm run build  # Production build
   ```

7. **Start the server:**
   ```bash
   php artisan serve
   ```

### Access the Application

- **Frontend:** http://localhost:8000
- **Admin Panel:** http://localhost:8000/admin/login
  - Email: `admin@ekomart.com`
  - Password: `password`

### Development Mode

For development, you need **two terminals**:

**Terminal 1 (Laravel):**
```bash
php artisan serve
```

**Terminal 2 (Vite/React):**
```bash
npm run dev
```

> **Note:** See `SETUP.md` for detailed setup instructions and troubleshooting.

## Admin Panel

Access the admin panel at: `http://localhost:8000/admin/login`

## Project Structure

```
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/        # Admin controllers
│   │   │   └── Api/          # API controllers for React
│   │   └── Middleware/
│   └── Models/              # Eloquent models
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/            # Database seeders
├── resources/
│   ├── js/
│   │   ├── components/      # React components
│   │   └── app.jsx         # React entry point
│   ├── css/
│   │   └── app.css         # Tailwind CSS
│   └── views/
│       ├── layouts/        # Blade layouts
│       ├── partials/       # Blade partials (header, footer)
│       ├── admin/          # Admin panel views
│       └── *.blade.php     # Frontend views
└── routes/
    ├── web.php             # Web routes
    └── api.php             # API routes
```

## Technologies Used

- **Backend:** Laravel 10
- **Frontend:** React 18, Blade Templates
- **Styling:** Tailwind CSS
- **Build Tool:** Vite
- **Database:** MySQL

## License

MIT License

