# ## 🚀 First Time Setup (5 minutes)

### Step 0: Start XAMPP
1. Open **XAMPP Control Panel**
2. Click **"Start"** for Apache
3. Click **"Start"** for MySQL
4. Wait until both show "Running" (green)

### Step 1: Install & Setup
```bash
composer install
php artisan migrate --seed
php artisan admin:setup
``` Start - For Client/Prof

## 🎯 First Time Setup (5 minutes)

### Step 1: Install & Setup
```bash
composer install
php artisan migrate --seed
php artisan admin:setup
```

When `admin:setup` asks:
- **Username:** Type your desired username (e.g., `admin`)
- **Email:** Type any email (e.g., `admin@scholarstreet.com`) - just for display
- **Password:** Type a secure password (minimum 8 characters)
- **Confirm Password:** Type the same password again
- **Phone:** Type your phone number in format `09XXXXXXXXX` (required for security OTP)

### Step 2: Run the System
```bash
php artisan serve
```

### Step 3: Login
- Open browser: http://localhost:8000
- Login with your username and password

---

## 💾 Backup Database (Do This Weekly!)

**IMPORTANT: MySQL must be running in XAMPP!**

### Method 1: Using Command (Fast)
```bash
php artisan db:backup
```

**Backup is saved to:** `storage/backups/` folder as `.sql` file

**If you get error:** Start MySQL in XAMPP Control Panel first!

### Method 2: Using phpMyAdmin (Visual)
1. Make sure XAMPP MySQL is running
2. Open http://localhost/phpmyadmin
3. Click `dbscholarstreet` database
4. Click "Export" tab
5. Click "Go" button
6. Save the `.sql` file

**IMPORTANT:** Copy this backup file to:
- ✅ USB drive
- ✅ Google Drive / OneDrive
- ✅ External hard drive

---

## 🔄 Restore Database (If Database Crashes)

### Method 1: Using Command Line
```bash
php artisan db:restore
```

This will:
1. Show you all available backups
2. Let you choose which one to restore
3. Automatically backup current database before restoring (just in case!)
4. Restore the selected backup

### Method 2: Using phpMyAdmin (Easier!)
1. Start XAMPP (Apache and MySQL must be running)
2. Open http://localhost/phpmyadmin
3. Click on `dbscholarstreet` database
4. Click "Import" tab at top
5. Click "Choose File" button
6. Select your `.sql` backup file
7. Scroll down and click "Go" button
8. Wait for import to complete
9. Done! ✅

---

## 🔑 Forgot Password?

**Contact your system administrator or developer.**

They can manually reset your password in the database if needed.

**Note:** For security, all password changes should be done through the Account Settings page with SMS OTP verification.

---

## ❓ Common Problems

### Problem: "Database not found"
**Solution:**
```bash
php artisan migrate --seed
php artisan admin:setup
```

### Problem: Forgot password or can't login
**Solution:**
Contact system administrator or developer for password reset.

---

### Problem: OTP SMS not sending
**Solution:** 
- Check phone number format (must be 09XXXXXXXXX)
- Check SMS balance in system
- Contact developer if issue persists

---

## 📋 Daily Commands

```bash
# Start XAMPP first! (Apache + MySQL)
# Then start Laravel server:
php artisan serve

# Create backup (do this before important changes!)
php artisan db:backup
```

## ⚙️ Account Management

Go to **Account Settings** page in the web interface to:
- **Update email** (requires password + Email OTP verification)
- **Change username** (requires password + SMS OTP verification)
- **Change password** (requires current password + SMS OTP verification)
- **Update phone number** (requires password confirmation)

**Security:**
- Email changes → OTP sent to your email (free)
- Username/Password changes → OTP sent to your phone (₱2.50 per SMS)
- All changes tracked in system logs

## 🔧 Alternative: phpMyAdmin Access

- **URL:** http://localhost/phpmyadmin
- **Database:** dbscholarstreet
- **Username:** root
- **Password:** (blank)

You can backup/restore database using phpMyAdmin interface!

---

## 📞 Need Help?

- **Full Guide:** See `ADMIN_GUIDE.md`
- **Setup Guide:** See `SETUP_GUIDE.md`
- **Contact Developer:** [Your contact]

---

**That's it! Keep it simple, backup regularly!** 🎓
