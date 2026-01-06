# Fix APP_URL Warning

## Problem
Vite shows: `APP_URL: undefined`

## Solution

Add this line to your `.env` file:

```env
APP_URL=http://localhost:8000
```

## Where to add it?

1. **Open `.env` file** in your project root (`D:\New folder\.env`)

2. **Add this line:**
   ```env
   APP_URL=http://localhost:8000
   ```

3. **Save the file**

4. **Restart Vite** (if it's running):
   - Press `Ctrl+C` to stop
   - Run `npm run dev` again

## Why is this needed?

- Tells Laravel/Vite where your application is running
- Used for generating URLs
- Helps with asset loading
- Required for proper Vite integration

## After adding APP_URL

The warning will disappear and your app will work correctly!

