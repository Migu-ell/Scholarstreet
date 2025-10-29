# 🚀 ScholarStreet Setup Guide for Group Members

## ⚠️ IMPORTANT: Follow these steps in ORDER!

---

## 1️⃣ Prerequisites Check

Before you start, make sure you have:
- ✅ XAMPP installed (with Apache + MySQL running)
- ✅ Composer installed
- ✅ Git installed
- ✅ VSCode or PHPStorm

---

## 2️⃣ Clone the Repository

```bash
cd C:\xampp\htdocs
git clone <your-repo-url> scholarstreet
cd scholarstreet
```

---

## 3️⃣ Install Dependencies

```bash
composer install
```

If you get errors, run:
```bash
composer update
```

---

## 4️⃣ Create .env File

Copy the example environment file:
```bash
copy .env.example .env
```

Or manually create `.env` file in the project root with these settings:

```env
APP_NAME=ScholarStreet
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=UTC
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=scholarstreet
DB_USERNAME=root
DB_PASSWORD=

# SMS Provider Configuration
# Options: iprog, android, both (iProg with Android fallback)
SMS_PROVIDER=both

# iProg SMS API (Primary Provider)
IPROG_API_TOKEN=ee4bd040551e604dba28545d55e3c7f5a0ca8075

# Android SMS Gateway (Fallback Provider - Optional)
ANDROID_SMS_GATEWAY_URL=
ANDROID_SMS_GATEWAY_API_KEY=

# SendGrid Email API
SENDGRID_API_KEY=YOUR_SENDGRID_KEY_HERE

# Queue System (use 'sync' for simple setup, 'database' for background jobs)
QUEUE_CONNECTION=sync
```

---

## 5️⃣ Generate Application Key

```bash
php artisan key:generate
```

---

## 6️⃣ Create Database

1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Click "New" to create a database
3. Database name: **scholarstreet**
4. Collation: **utf8mb4_unicode_ci**
5. Click "Create"

---

## 7️⃣ Run Migrations

```bash
php artisan migrate
```

This will create all the tables:
- users
- scholars
- notifications
- otp_codes
- jobs (for queue system)
- failed_jobs
- cache tables

---

## 8️⃣ Seed Default Admin User

```bash
php artisan db:seed
```

This creates the default admin account:
- **Username**: Admin
- **Email**: admin@example.com
- **Password**: **scholarship2025**
- **Phone**: 09171234567

**⚠️ IMPORTANT: Use this password to login!**

---

## 9️⃣ Run Composer Dump Autoload

```bash
composer dump-autoload
```

This registers all the new classes (like IProgSMSService, job classes, etc.)

---

## 🔟 Start the Server

```bash
php artisan serve
```

The application will be available at: **http://localhost:8000**

---

## 🔐 First Login

1. Go to: http://localhost:8000
2. You'll be redirected to the login page
3. Enter credentials:
   - **Username**: Admin
   - **Password**: scholarship2025
4. Click "Login"

---

## 📱 Testing SMS (Optional)

### Option 1: Test iProg SMS

Create a test file `test_iprog_sms.php` in the project root:

```php
<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Services\IProgSMSService;

$smsService = new IProgSMSService();

// Test send SMS
$result = $smsService->sendSMS('09171234567', 'Test message from ScholarStreet!');

echo "Result:\n";
print_r($result);

// Check credits
$credits = $smsService->checkCredits();
echo "\nCredits:\n";
print_r($credits);
```

Run it:
```bash
php test_iprog_sms.php
```

### Option 2: Use the System

1. Login to the system
2. Go to Account Settings
3. Try changing your password (this will send OTP via SMS)
4. Check your phone for the OTP code

---

## 🔧 Troubleshooting

### Problem: "Class not found" errors

**Solution:**
```bash
composer dump-autoload
```

### Problem: "Database not found"

**Solution:**
1. Make sure MySQL is running in XAMPP
2. Create the database manually in phpMyAdmin
3. Check .env file has correct database name

### Problem: Wrong password when logging in

**Solution:**
```bash
php artisan migrate:fresh --seed
```
This will reset the database and create a fresh admin user.

### Problem: SMS not sending

**Solution:**
1. Check `.env` has correct `IPROG_API_TOKEN`
2. Check internet connection
3. Check iProg credits: https://sms.iprogtech.com
4. Check logs in `storage/logs/laravel.log`

### Problem: Email not sending

**Solution:**
1. Get SendGrid API key from: https://sendgrid.com
2. Add it to `.env` file: `SENDGRID_API_KEY=your_key_here`
3. Verify sender email in SendGrid dashboard

---

## 📊 Database Structure

After migration, you should have these tables:

| Table | Purpose |
|-------|---------|
| `users` | Admin accounts |
| `scholars` | Scholar records with location data |
| `notifications` | Notification history (email/SMS) |
| `otp_codes` | OTP codes for verification |
| `jobs` | Queue jobs (if using database queue) |
| `failed_jobs` | Failed queue jobs for retry |
| `cache` | Application cache |
| `password_reset_tokens` | Password reset tokens |
| `sessions` | User sessions |

---

## 🎯 Quick Test Checklist

After setup, test these features:

- [ ] Login with default credentials
- [ ] View dashboard
- [ ] Add a new scholar
- [ ] Send a test notification (email or SMS)
- [ ] View location analytics
- [ ] Export scholar data to Excel/PDF
- [ ] Change password (tests OTP SMS)
- [ ] Logout

---

## 🆘 Need Help?

1. Check `storage/logs/laravel.log` for errors
2. Enable debug mode in `.env`: `APP_DEBUG=true`
3. Clear cache: `php artisan cache:clear`
4. Clear config: `php artisan config:clear`

---

## 📝 Important Files to Know

- `.env` - Environment configuration
- `routes/web.php` - All routes
- `app/Services/` - SMS, Email, Geocoding services
- `app/Http/Controllers/` - All controllers
- `database/migrations/` - Database structure
- `resources/views/` - Blade templates
- `storage/logs/laravel.log` - Error logs

---

## 🔄 Pulling Latest Changes

When a team member makes changes:

```bash
git pull origin main
composer install
composer dump-autoload
php artisan migrate
php artisan config:clear
php artisan cache:clear
```

---

## ✅ Setup Complete!

You're now ready to work on the ScholarStreet project! 🎉

**Default Login:**
- Username: Admin
- Password: scholarship2025

**SMS Provider:** iProg SMS (100 credits purchased)
**Email Provider:** SendGrid
**Geocoding:** OpenStreetMap (free, no API key needed)

---

**Created:** October 29, 2025  
**Last Updated:** October 29, 2025  
**Team:** [Your Team Name]
