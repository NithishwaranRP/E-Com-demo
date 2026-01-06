# Create Database - Quick Guide

## Option 1: Using HeidiSQL (You Have It Open!)

1. **Connect to MySQL:**
   - Click "Open" in HeidiSQL
   - Or use the "Laragon.MySQL" session if it exists

2. **Create Database:**
   - Right-click in the left panel (database list)
   - Select "Create new" → "Database..."
   - Enter name: `ekomart`
   - Click "OK"

3. **Verify:**
   - You should see `ekomart` in the database list

## Option 2: Using Laragon Database Manager

1. **In Laragon, click "Database" button**
2. **HeidiSQL or phpMyAdmin will open**
3. **Create database named `ekomart`**

## Option 3: Using Command Line (Laragon Terminal)

```bash
mysql -u root -e "CREATE DATABASE ekomart;"
```

## Verify Database Connection Settings

Make sure your `.env` file has:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ekomart
DB_USERNAME=root
DB_PASSWORD=
```

(Empty password is fine for local Laragon setup)

## After Creating Database

Run migrations:

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

## Quick Test Connection

Test if database connection works:

```bash
php artisan tinker
```

Then in tinker:
```php
DB::connection()->getPdo();
```

If it returns the PDO object, connection is working! Type `exit` to leave tinker.

