# Fix: PHP Zip Extension Missing

## Problem
Composer installation fails with:
```
The zip extension and unzip/7z commands are both missing
```

## Solution: Enable Zip Extension

### Quick Fix (Already Done ✅)

The zip extension has been enabled in your php.ini file.

### Verify It's Working

Run this command to check:
```powershell
C:\laragon\bin\php\php-8.3.28-Win32-vs16-x64\php.exe -m | Select-String "zip"
```

You should see `zip` in the output.

### Now Try Composer Install Again

```powershell
composer install
```

It should work now!

## Manual Fix (If Needed)

If the automatic fix didn't work:

1. **Open php.ini:**
   ```
   C:\laragon\bin\php\php-8.3.28-Win32-vs16-x64\php.ini
   ```

2. **Find this line:**
   ```ini
   ;extension=zip
   ```

3. **Remove the semicolon (uncomment it):**
   ```ini
   extension=zip
   ```

4. **Save the file**

5. **Restart any running PHP processes**

## Alternative: Use Laragon's PHP Manager

1. Open Laragon
2. Right-click on Laragon icon
3. Go to PHP → php.ini
4. Search for `extension=zip`
5. Remove the semicolon
6. Save and restart Laragon


