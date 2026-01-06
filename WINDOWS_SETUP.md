# Windows Setup Guide for Ekomart

## Step 1: Install PHP

### Option A: Using XAMPP (Recommended for Beginners)

1. **Download XAMPP:**
   - Go to https://www.apachefriends.org/download.html
   - Download XAMPP for Windows (PHP 8.1+)
   - Install it (usually to `C:\xampp`)

2. **Add PHP to PATH:**
   - Open System Properties → Environment Variables
   - Edit "Path" in System Variables
   - Add: `C:\xampp\php`
   - Click OK

3. **Verify Installation:**
   ```powershell
   php -v
   ```

### Option B: Using Laragon (Recommended for Laravel)

1. **Download Laragon:**
   - Go to https://laragon.org/download/
   - Download and install Laragon
   - It includes PHP, MySQL, Composer, and Node.js

2. **Laragon automatically sets up PATH** - no manual configuration needed!

3. **Verify Installation:**
   ```powershell
   php -v
   ```

### Option C: Manual PHP Installation

1. **Download PHP:**
   - Go to https://windows.php.net/download/
   - Download PHP 8.1+ Thread Safe version
   - Extract to `C:\php`

2. **Add to PATH:**
   - Open System Properties → Environment Variables
   - Edit "Path" in System Variables
   - Add: `C:\php`
   - Click OK

3. **Configure PHP:**
   - Copy `php.ini-development` to `php.ini` in PHP folder
   - Edit `php.ini` and uncomment:
     ```
     extension=mysqli
     extension=pdo_mysql
     extension=mbstring
     extension=openssl
     extension=fileinfo
     ```

4. **Verify Installation:**
   ```powershell
   php -v
   ```

## Step 2: Install Composer

1. **Download Composer:**
   - Go to https://getcomposer.org/download/
   - Download and run `Composer-Setup.exe`
   - It will automatically detect PHP

2. **Verify Installation:**
   ```powershell
   composer --version
   ```

## Step 3: Install Node.js

1. **Download Node.js:**
   - Go to https://nodejs.org/
   - Download LTS version (16+)
   - Install with default settings

2. **Verify Installation:**
   ```powershell
   node -v
   npm -v
   ```

## Step 4: Install MySQL

### If using XAMPP:
- MySQL is included, start it from XAMPP Control Panel

### If using Laragon:
- MySQL is included, start it from Laragon

### If installing separately:
1. Download MySQL from https://dev.mysql.com/downloads/installer/
2. Install MySQL Server
3. Remember the root password you set

## Step 5: Restart PowerShell

After installing PHP and adding to PATH:
1. **Close all PowerShell windows**
2. **Open a new PowerShell window**
3. Verify PHP works:
   ```powershell
   php -v
   ```

## Step 6: Continue with Ekomart Setup

Once PHP is working, continue with the main setup:

```powershell
# Navigate to project folder
cd "D:\New folder"

# Install dependencies
composer install
npm install

# Setup environment
copy .env.example .env
php artisan key:generate

# Configure database in .env file, then:
php artisan migrate
php artisan db:seed
php artisan storage:link

# Build assets
npm run dev

# Start server
php artisan serve
```

## Troubleshooting

### PHP still not recognized after adding to PATH

1. **Restart PowerShell** (close and reopen)
2. **Restart your computer** (sometimes needed)
3. **Check PATH manually:**
   ```powershell
   $env:Path -split ';' | Select-String php
   ```

### Alternative: Use Full Path

If PATH doesn't work, use full path:
```powershell
C:\xampp\php\php.exe artisan serve
```

### Check PHP Extensions

```powershell
php -m
```

Make sure these are listed:
- mysqli
- pdo_mysql
- mbstring
- openssl
- fileinfo

### Laragon Users

Laragon has a built-in terminal that's already configured:
1. Right-click Laragon icon
2. Select "Terminal"
3. Navigate to your project
4. Run commands normally

## Quick Check Commands

Run these to verify everything is installed:

```powershell
php -v          # Should show PHP version
composer --version  # Should show Composer version
node -v         # Should show Node version
npm -v          # Should show npm version
mysql --version # Should show MySQL version (if in PATH)
```

## Recommended Setup for Windows

**Best Option: Laragon**
- Includes PHP, MySQL, Composer, Node.js
- Auto-configured
- Perfect for Laravel development
- One-click start/stop

Download: https://laragon.org/download/

