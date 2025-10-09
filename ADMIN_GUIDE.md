# 🎓 ScholarStreet - Admin Guide

## 📋 Table of Contents
1. [Initial Setup](#initial-setup)
2. [Admin Account Management](#admin-account-management)
3. [Database Backup & Restore](#database-backup--restore)
4. [Troubleshooting](#troubleshooting)

---

## 🚀 Initial Setup

### First Time Installation

1. **Install Dependencies:**
```bash
composer install
npm install
```

2. **Setup Environment:**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Setup Database:**
```bash
php artisan migrate --seed
```

4. **Setup Admin Account:**
```bash
php artisan admin:setup
```

Follow the prompts to set:
- Username (default: admin)
- Email (for display only, e.g., admin@scholarstreet.local)
- Password (minimum 8 characters)
- Phone Number (09XXXXXXXXX format - required for OTP security)

5. **Start the Server:**
```bash
php artisan serve
```

6. **Access the System:**
- Open browser: `http://localhost:8000`
- Login with your username and password

---

## 👤 Admin Account Management

### Account Settings (Web Interface Only)

All admin account changes must be done through the web interface for security.

1. Login to ScholarStreet
2. Click **"Account Settings"** in navigation
3. You can update:
   - ✅ **Email** (requires password + Email OTP verification)
   - ✅ **Username** (requires password + SMS OTP verification)
   - ✅ **Password** (requires current password + SMS OTP verification)
   - ✅ **Phone Number** (requires current password)

**Security Features:**
- Email changes: Password confirmation + OTP code sent to current email
- Username changes: Password confirmation + SMS OTP verification
- Password changes: Current password + SMS OTP verification
- Phone changes: Current password confirmation only
- All changes tracked in system logs

**OTP Delivery:**
- Email OTP: Sent to your current email address (free)
- SMS OTP: Sent to your phone via SMS (₱2.50 per SMS)

**Important:** Make sure you have access to both your email and phone to receive OTP codes!

---

### Forgot Password?

If you're locked out and can't login:

1. **Contact System Administrator/Developer**
2. Developer can manually reset password in database
3. Or developer can temporarily update credentials via database

**Note:** The `php artisan admin:setup` command has been disabled for security consistency. All credential management must go through the web interface with proper verification.

### Forgot Password?

**Option 1: Reset via Command Line**
```bash
php artisan admin:setup
```
Choose to update the password when prompted.

**Option 2: Contact Developer**
If you don't have access to the command line, contact the developer to reset your password.

---

## 💾 Database Backup & Restore

### Why Backup?
- Protect against data loss
- Before making major changes
- Regular backups for safety
- Required when handing over to client

### Creating a Backup

**IMPORTANT: Start XAMPP MySQL First!**
Before backing up, ensure XAMPP Control Panel shows:
- ✅ Apache - Running (green)
- ✅ MySQL - Running (green)

**Method 1: Using Command Line (Easiest)**
```bash
php artisan db:backup
```

**Create a named backup:**
```bash
php artisan db:backup --name=before_graduation
```

**Backup Location:**
- Backups are saved to: `storage/backups/`
- Filename format: `backup_YYYY-MM-DD_HHMMSS.sql`
- Example: `backup_2025-10-09_143052.sql`

**Troubleshooting:**
- If you get "Can't connect to MySQL" error:
  1. Open XAMPP Control Panel
  2. Start MySQL service (click Start button)
  3. Try backup command again

**Method 2: Using phpMyAdmin (Alternative)**
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Click on `dbscholarstreet` database
3. Click **"Export"** tab at the top
4. Select **"Quick"** export method
5. Format: **SQL**
6. Click **"Go"** button
7. Save the `.sql` file to safe location

### Restoring a Backup

**Method 1: Using Command Line**
```bash
php artisan db:restore
```
This will:
1. Show all available backups
2. Let you choose which one to restore
3. Backup your current database before restoring (safety!)
4. Restore the selected backup

**Restore specific backup:**
```bash
php artisan db:restore backup_2025-10-09_143052.sql
```

**Method 2: Using phpMyAdmin (Alternative)**
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Click on `dbscholarstreet` database
3. Click **"Import"** tab at the top
4. Click **"Choose File"** button
5. Select your `.sql` backup file
6. Scroll down and click **"Go"** button
7. Wait for import to complete

**Safety Feature:**
Before restoring via command line, the system automatically creates a backup of your current database named `before_restore_YYYY-MM-DD_HHMMSS.sql`

---

## 📦 Handing Over to Client

### What to Give Them:

1. **The Entire Project Folder**
   - All code files
   - `.env` file (with database credentials)
   - Backups folder: `storage/backups/`

2. **Database Backup Files**
   - Create a final backup before handover:
     ```bash
     php artisan db:backup --name=final_handover
     ```
   - Give them the `.sql` file from `storage/backups/`

3. **This Guide (ADMIN_GUIDE.md)**

4. **Database Access Info**
   - Database name: `dbscholarstreet`
   - phpMyAdmin URL: http://localhost/phpmyadmin
   - Username: `root`
   - Password: (usually blank on XAMPP)

### Client Can Restore Database:

**Method 1: Using Command Line**
1. Open Command Prompt/Terminal
2. Navigate to project folder:
   ```bash
   cd path\to\scholarstreet
   ```
3. Run restore command:
   ```bash
   php artisan db:restore
   ```
4. Select the backup to restore

**Method 2: Using phpMyAdmin (Easier for non-technical users)**
1. Start XAMPP
2. Open phpMyAdmin: http://localhost/phpmyadmin
3. Click on `dbscholarstreet` database
4. Click "Import" tab
5. Choose the `.sql` backup file
6. Click "Go" button
7. Done!

### Client Don't Need You For:
✅ Backup database: `php artisan db:backup` or via phpMyAdmin  
✅ Restore database: `php artisan db:restore` or via phpMyAdmin  
✅ Change admin password: `php artisan admin:setup`  
✅ Run the system: Start XAMPP, then `php artisan serve`  
✅ View database: Open phpMyAdmin  

### Client Will Need You For:
❌ Code bugs or errors  
❌ Adding new features  
❌ Deploying to online server (if needed)  
❌ Installing on new computer (need XAMPP, PHP, Composer)  

---

## 🔧 Troubleshooting

### "Database file not found" Error

**Solution:**
```bash
php artisan migrate --seed
```

### "Admin account not found" at Login

**Solution:**
```bash
php artisan admin:setup
```

### Forgot Password?

**Solution:**
Contact system administrator or developer. They can manually reset your password in the database.

**For Developers:**
If needed, you can directly update the password in the database:
```sql
UPDATE users SET password = '$2y$12$...' WHERE id = 1;
```
Or use phpMyAdmin to update the password hash.

### Lost All Backups

**Prevention:**
- Always keep backups in multiple locations:
  - USB drive
  - Cloud storage (Google Drive, Dropbox)
  - External hard drive
  - Email to yourself

**If already lost:**
- If current database is working, create a new backup immediately:
  ```bash
  php artisan db:backup --name=emergency_backup
  ```

### Database Corrupted

**Solution:**
```bash
php artisan db:restore
```
Choose the most recent backup before corruption.

### OTP SMS Not Sending

**Check:**
1. Phone number is in correct format (09XXXXXXXXX)
2. SMS API keys are set in `.env` file
3. SMS balance is available (check in SMS Settings page)
4. Phone has signal to receive SMS

**If still not working:**
Contact developer for assistance with SMS configuration or password reset.

---

## 📞 Support

For technical issues or questions:
- **Developer Contact:** [Your contact info]
- **Documentation:** See `README.md` and `SETUP_GUIDE.md`

---

## ✅ Quick Command Reference

```bash
# Database Backup
php artisan db:backup                # Create backup
php artisan db:backup --name=custom  # Create named backup
php artisan db:restore               # Restore from backup (interactive)
php artisan db:restore filename      # Restore specific backup

# Development
php artisan serve                    # Start development server
php artisan migrate                  # Run migrations
php artisan migrate --seed           # Run migrations with sample data

# Maintenance
php artisan cache:clear              # Clear application cache
php artisan config:clear             # Clear configuration cache
```

**Note:** `php artisan admin:setup` has been disabled. Use Account Settings page instead.

---

**Last Updated:** October 2025  
**System Version:** ScholarStreet v1.0
