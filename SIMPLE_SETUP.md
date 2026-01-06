# Simplest Setup Guide - Step by Step

## ✅ Step 1: Enable Zip Extension (DONE!)
The zip extension has been enabled. You're good to go!

## Step 2: Use Laragon Terminal

**IMPORTANT:** Use Laragon's built-in terminal - it has everything configured!

1. **Open Laragon**
2. **Click the "Terminal" button** at the bottom
3. **Navigate to your project:**
   ```bash
   cd "D:\New folder"
   ```

## Step 3: Install Dependencies

In Laragon Terminal, run:

```bash
# Install PHP packages
composer install

# Install Node packages
npm install
```

**Note:** If `composer` doesn't work, try:
```bash
php composer.phar install
```

Or download composer.phar:
```bash
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php composer-setup.php
php -r "unlink('composer-setup.php');"
php composer.phar install
```

## Step 4: Setup Environment

```bash
# Copy environment file
copy .env.example .env

# Generate app key
php artisan key:generate
```

## Step 5: Configure Database

1. **Edit `.env` file** and set:
   ```env
   DB_DATABASE=ekomart
   DB_USERNAME=root
   DB_PASSWORD=
   ```

2. **Create database in Laragon:**
   - Click "Database" button in Laragon
   - Create database named `ekomart`

## Step 6: Run Migrations

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

## Step 7: Build Assets

```bash
npm run dev
```

**Keep this terminal open!**

## Step 8: Start Laravel Server

Open **another Laragon Terminal** and run:

```bash
cd "D:\New folder"
php artisan serve
```

## Step 9: Access Application

Open browser: **http://localhost:8000**

Admin Panel: **http://localhost:8000/admin/login**
- Email: `admin@ekomart.com`
- Password: `password`

## Troubleshooting

### Composer Not Found
Use Laragon Terminal - it has composer pre-configured.

### Still Getting Zip Errors
1. Restart Laragon
2. Use Laragon Terminal (not regular PowerShell)
3. Try: `php -m | findstr zip` to verify

### Database Connection Error
1. Make sure MySQL is running in Laragon
2. Check database name in `.env` matches created database

## Why Laragon Terminal?

Laragon Terminal automatically has:
- ✅ PHP in PATH
- ✅ Composer in PATH  
- ✅ MySQL in PATH
- ✅ All extensions configured

**Just use Laragon Terminal for everything!**


