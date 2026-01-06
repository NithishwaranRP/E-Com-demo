# Quick Start Guide - Running Both Servers

## Current Status
✅ Vite is running (npm run dev)  
❌ Laravel server is NOT running

## Solution: Start Laravel Server

You need **TWO terminals** running simultaneously:

### Terminal 1: Vite (Already Running ✅)
```bash
npm run dev
```
**Keep this running!**

### Terminal 2: Laravel Server (Start This Now)

**Option A: Using Laragon Terminal (Recommended)**
1. Open Laragon
2. Click "Terminal" button
3. Run:
   ```bash
   cd "D:\New folder"
   php artisan serve
   ```

**Option B: Using PowerShell with Full Path**
```powershell
C:\laragon\bin\php\php-8.3.28-Win32-vs16-x64\php.exe artisan serve
```

**Option C: Using the Batch File**
Double-click `run-laravel.bat` in your project folder

## After Starting Laravel Server

1. **Laravel will be at:** http://localhost:8000
2. **Vite will be at:** http://localhost:5173 (for HMR)

## Access Your Application

Open your browser and go to:
**http://localhost:8000**

The Vite dev server will automatically inject the React components and hot-reload changes.

## Fix "APP_URL undefined" Warning

If you see "APP_URL undefined", edit your `.env` file:

```env
APP_URL=http://localhost:8000
```

Then restart the Laravel server.

## Both Servers Must Run Together

- **Terminal 1:** `npm run dev` (Vite - React hot reload)
- **Terminal 2:** `php artisan serve` (Laravel - Backend)

Both must be running for the app to work!

## Stop Servers

- Press `Ctrl+C` in each terminal to stop
- Or close the terminal windows


