# Fix Database Connection

## Problem
Laravel is trying to connect with default 'forge' credentials instead of your database.

## Solution

Edit your `.env` file and make sure these lines are set:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ekomart
DB_USERNAME=root
DB_PASSWORD=
```

**Important:** 
- `DB_DATABASE=ekomart` (must match the database name you created in HeidiSQL)
- `DB_USERNAME=root` (default Laragon MySQL user)
- `DB_PASSWORD=` (empty if no password, or your MySQL root password)

## After updating .env

Run migrations again:
```bash
php artisan migrate
```

