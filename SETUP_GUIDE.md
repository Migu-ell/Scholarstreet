# 🎓 ScholarStreet - Team Setup Guide

**Quick guide to get ScholarStreet running on your computer**

---

## 📋 Prerequisites (What You Need)

1. **XAMPP** - Download from https://www.apachefriends.org/
2. **Composer** - Download from https://getcomposer.org/
3. **Git** (optional) - Download from https://git-scm.com/

---

## 🚀 Installation Steps

### Step 1: Get the Code

**Option A: If you have the ZIP file**
1. Extract the ZIP to `C:\xampp\htdocs\scholarstreet`

**Option B: If using Git**
```bash
cd C:\xampp\htdocs
git clone [repository-url] scholarstreet
cd scholarstreet
```

---

### Step 2: Install Dependencies

Open **Command Prompt** or **PowerShell** in the project folder:

```bash
cd C:\xampp\htdocs\scholarstreet
composer install
```

*(This will take 2-5 minutes - it downloads Laravel and other packages)*

---

### Step 3: Configure Environment

1. Copy the `.env.example` file and rename it to `.env`
   
   **OR** in command line:
   ```bash
   copy .env.example .env
   ```

2. Open `.env` file and update these settings:

```env
APP_NAME=ScholarStreet
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dbscholarstreet
DB_USERNAME=root
DB_PASSWORD=

# Email (SendGrid) - Ask team for API key
SENDGRID_API_KEY=your_sendgrid_key_here

# SMS Configuration (Choose one)
# Options: semaphore, movider, android, both
# For production: use 'semaphore' (professional sender name)
# For testing: use 'movider' (cheap backup)
# See SMS_PROVIDER_GUIDE.md for switching instructions
SMS_PROVIDER=semaphore

# Semaphore SMS (Primary) - Ask team for credentials
SEMAPHORE_API_KEY=your_semaphore_key_here
SEMAPHORE_SENDER_NAME=ScholarStreet

# Movider SMS (Backup) - Ask team for credentials
MOVIDER_API_KEY=your_movider_key_here
MOVIDER_API_SECRET=your_movider_secret_here
```

---

### Step 4: Generate Application Key

```bash
php artisan key:generate
```

---

### Step 5: Setup Database

1. **Start XAMPP**
   - Open XAMPP Control Panel
   - Start **Apache** and **MySQL**

2. **Create Database**
   - Open browser: http://localhost/phpmyadmin
   - Click "New" on left sidebar
   - Database name: `dbscholarstreet`
   - Click "Create"

3. **Run Migrations** (Creates tables)
   ```bash
   php artisan migrate
   ```

4. **Seed Database** (Optional - adds sample data)
   ```bash
   php artisan db:seed
   ```

---

### Step 6: Create Admin Account

Run this command:
```bash
php artisan tinker
```

Then paste this:
```php
\App\Models\User::create([
    'name' => 'admin',
    'email' => 'admin@scholarstreet.com',
    'password' => bcrypt('password123'),
    'phone_number' => '09171234567'
]);
exit
```

**Login Credentials:**
- Username: `admin`
- Password: `password123`

---

### Step 7: Start the Server

```bash
php artisan serve
```

Open browser and go to: **http://localhost:8000**

---

## 🎯 Quick Test Checklist

After setup, test these features:

- [ ] Login page loads
- [ ] Can login with admin credentials
- [ ] Dashboard shows statistics
- [ ] Can add a new scholar
- [ ] Can view scholars list
- [ ] Notifications page loads
- [ ] Analytics page loads

---

## 🆘 Common Issues & Fixes

### Issue 1: "Class not found" error
**Fix:** Run `composer install` again

### Issue 2: Database connection error
**Fix:** 
- Make sure MySQL is running in XAMPP
- Check `.env` file has correct database name (`dbscholarstreet`)
- Check DB_USERNAME is `root` and DB_PASSWORD is empty

### Issue 3: "No application encryption key"
**Fix:** Run `php artisan key:generate`

### Issue 4: CSS not loading
**Fix:** Make sure `APP_URL=http://localhost:8000` in `.env` (or whatever URL you're using)

### Issue 5: Permission errors
**Fix:** 
```bash
# Windows
icacls storage /grant Everyone:(OI)(CI)F /T
icacls bootstrap/cache /grant Everyone:(OI)(CI)F /T
```

---

## 📁 Project Structure

```
scholarstreet/
├── app/
│   ├── Http/Controllers/     ← Button clicks, form handling
│   ├── Models/               ← Database tables (Scholar, User, etc.)
│   └── Services/             ← Reusable functions (SMS, Email)
├── database/
│   └── migrations/           ← Database table structures
├── resources/views/          ← HTML pages (Blade templates)
├── routes/web.php            ← URLs/Routes
└── .env                      ← Configuration (passwords, API keys)
```

---

## 🔑 Important Files to Know

### For Backend:
- `routes/web.php` - All URLs
- `app/Http/Controllers/` - Request handling
- `app/Models/` - Database models
- `app/Services/` - Business logic

### For Frontend:
- `resources/views/` - HTML pages
- `public/` - Images, CSS, JS files

### For Database:
- `database/migrations/` - Table structures
- `.env` - Database credentials

---

## 🎓 Basic Laravel Commands

```bash
# Start development server
php artisan serve

# Create database tables
php artisan migrate

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Run database seeders
php artisan db:seed

# Open tinker (PHP console)
php artisan tinker

# View all routes
php artisan route:list

# View all artisan commands
php artisan list
```

---

## 📞 Team Contact

If you get stuck, contact:
- **Backend Lead:** [Name]
- **Data Analyst:** [Your Name]
- **Frontend:** [Name]

---

## 🔐 API Keys Needed

Ask team lead for these credentials:

1. **SendGrid API Key** (for email)
2. **Semaphore API Key** (for SMS - paid)
3. **Android SMS Gateway credentials** (for SMS - free)

---

## ✅ You're All Set!

Once everything is running, you should see:
- Login page at http://localhost:8000
- Dashboard after login
- All features working (scholars, notifications, analytics)

**Happy coding! 🚀**
