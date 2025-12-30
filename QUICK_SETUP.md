# Quick Setup Guide - Feature #16 Deployment

Your Laravel project is almost ready! Here's a simple 3-step process to complete the setup:

## Step 1: Enable ZIP Extension in PHP (XAMPP)

The Composer installation needs the ZIP extension. Here's how to enable it:

1. **Stop XAMPP** (if running)
2. **Edit PHP configuration:**
   - Open: `C:\xampp\php\php.ini`
   - Find the line: `;extension=zip`
   - Remove the semicolon to make it: `extension=zip`
   - Save the file

3. **Restart XAMPP**

## Step 2: Install Dependencies

Open PowerShell in this directory and run:

```powershell
C:\xampp\php\php.exe composer.phar install
```

This will install all Laravel dependencies (takes 2-5 minutes).

## Step 3: Run the Migration

After dependencies are installed, run:

```powershell
C:\xampp\php\php.exe artisan migrate
```

**Done!** Your Feature #16 Dual Rating System is now active in your database.

---

## If You Have Issues:

### `composer.phar` not found
Make sure you're in the correct directory:
```powershell
cd "CSE470_Car-parking-and-rental--main"  # The inner folder
Get-ChildItem -Filter "composer.phar"     # Should show the file
```

### `php` not recognized
XAMPP PHP path:
```powershell
C:\xampp\php\php.exe artisan migrate
```

### ZIP extension still not working
Try installing with git instead of zip:
```powershell
C:\xampp\php\php.exe composer.phar install --prefer-source
```

---

## What Gets Installed

✅ All Laravel packages (130+ dependencies)
✅ Rating system database table
✅ Rating controller, models, views
✅ Authorization policies
✅ Form validation rules

## Next Steps After Installation

1. Review your `.env` file and set database credentials
2. Test the rating system in your browser
3. Integrate "Rate Your Experience" button into booking pages
4. See `FEATURE_16_README.md` for usage examples

Good luck! 🚀
