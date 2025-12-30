# Installation Troubleshooting Guide - Feature #16

## Quick Start - Three Options

Choose one based on your situation:

### Option A: Automatic Setup (Recommended)
```batch
install.bat
```
This script handles everything automatically, including enabling ZIP extension.

### Option B: PowerShell Setup
```powershell
powershell -ExecutionPolicy Bypass -File setup.ps1
```
Interactive setup with detailed feedback.

### Option C: Manual Setup
Follow the steps below if automated scripts don't work.

---

## Manual Step-by-Step Setup

### Step 1: Enable ZIP Extension (One-time only)

**Why?** Composer needs ZIP to download dependencies efficiently.

**For XAMPP:**

1. Open: `C:\xampp\php\php.ini`
2. Find line: `;extension=zip` (around line 900)
3. Remove the semicolon: `extension=zip`
4. Save and restart XAMPP

**Verify it worked:**
```powershell
C:\xampp\php\php.exe -m | Select-String zip
# Should show: zip
```

### Step 2: Install Composer

Already done if you see `composer.phar` in this directory.

If not:
```powershell
C:\xampp\php\php.exe -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
C:\xampp\php\php.exe composer-setup.php
Remove-Item composer-setup.php
```

### Step 3: Install Laravel Dependencies

```powershell
C:\xampp\php\php.exe composer.phar install
```

**Wait 2-5 minutes.** You'll see:
```
Installing dependencies from lock file
Package operations: 127 installs...
...
[OK] Packages installed
```

**If ZIP errors appear:**
```powershell
C:\xampp\php\php.exe composer.phar install --prefer-source
```
This is slower but doesn't need ZIP.

### Step 4: Create .env File

```powershell
Copy-Item .env.example .env
```

**Edit .env and set your database:**
```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=parking_db
DB_USERNAME=root
DB_PASSWORD=
```

### Step 5: Generate App Key

```powershell
C:\xampp\php\php.exe artisan key:generate
```

### Step 6: Run Migration (Activates Feature #16)

```powershell
C:\xampp\php\php.exe artisan migrate
```

**Success looks like:**
```
Migration table created successfully.
Migrating: 2024_12_22_000000_create_ratings_table
Migrated:  2024_12_22_000000_create_ratings_table (234ms)
```

---

## Common Errors & Solutions

### ❌ "php is not recognized"
**Solution:** Use full path
```powershell
C:\xampp\php\php.exe artisan migrate
```

### ❌ "Could not open input file: artisan"
**Solution:** Wrong directory
```powershell
cd CSE470_Car-parking-and-rental--main  # The inner folder
C:\xampp\php\php.exe artisan migrate
```

### ❌ "Could not find driver"
**Problem:** Database connection failed

**Solution:**
1. Check `.env` file
2. Verify database exists
3. Check MySQL is running
4. Check credentials are correct

```powershell
# Test database connection
C:\xampp\php\php.exe artisan tinker
>>> DB::connection()->getPdo();
# Should show: PDOConnection object
```

### ❌ "The zip extension and unzip/7z commands are both missing"
**Solution:** Enable ZIP extension

1. Edit `C:\xampp\php\php.ini`
2. Find: `;extension=zip`
3. Change to: `extension=zip`
4. Save and restart XAMPP
5. Verify: `C:\xampp\php\php.exe -m | Select-String zip`

### ❌ "Call to undefined method..."
**Problem:** Vendor directory missing or incomplete

**Solution:**
```powershell
Remove-Item vendor -Recurse -Force
C:\xampp\php\php.exe composer.phar install
```

### ❌ "Class not found" error
**Solution:** Run migrate
```powershell
C:\xampp\php\php.exe artisan migrate
```

### ❌ "SQLSTATE[HY000]: General error: 1030"
**Problem:** Database disk space or permissions

**Solution:**
1. Check MySQL disk space: `SHOW STATUS LIKE 'Disk%';`
2. Check permissions on database folder
3. Restart MySQL/XAMPP

---

## Verification Checklist

After setup, verify everything works:

### ✓ Check vendor directory exists
```powershell
Test-Path "vendor" -PathType Container
# Should return: True
```

### ✓ Check database connection
```powershell
C:\xampp\php\php.exe artisan tinker
>>> DB::select('SELECT 1')
# Should return: Array with one item
```

### ✓ Check ratings table exists
```powershell
C:\xampp\php\php.exe artisan tinker
>>> Schema::hasTable('ratings')
# Should return: true
```

### ✓ Check Rating model loads
```powershell
C:\xampp\php\php.exe artisan tinker
>>> App\Models\Rating::count()
# Should return: 0 (no ratings yet)
```

---

## Performance Tips

**Slow downloads?**
- Use `--prefer-source` flag for git-based downloads
- Check internet connection
- Run during off-peak hours

**Running migrations?**
- For large databases, this can take time
- Don't interrupt the process
- Monitor MySQL logs if it hangs

**Space requirements:**
- vendor folder: ~500MB
- Database: ~10MB per 1000 ratings

---

## Need More Help?

1. **Check documentation:**
   - `FEATURE_16_README.md` - Overview
   - `FEATURE_16_IMPLEMENTATION.md` - Detailed guide
   - `RATING_SYSTEM_DOCUMENTATION.md` - Technical details

2. **Check Laravel logs:**
   ```powershell
   Get-Content storage/logs/laravel.log -Tail 50
   ```

3. **Check MySQL logs:**
   - For XAMPP: `C:\xampp\mysql\data\[hostname].err`

4. **Test with tinker:**
   ```powershell
   C:\xampp\php\php.exe artisan tinker
   # Try various commands to diagnose issues
   ```

---

## Success!

When you see:
```
Migrated:  2024_12_22_000000_create_ratings_table
Migration table created successfully.
```

Your Feature #16 Dual Rating System is active! 🎉

### Next Steps:

1. Start Laravel development server (if using PHP built-in)
2. Navigate to your application
3. Test the rating system
4. Review FEATURE_16_README.md for usage

Happy coding! 🚀
