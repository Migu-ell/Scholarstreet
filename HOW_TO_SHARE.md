# 📦 How to Share ScholarStreet with Your Team

**3 Easy Ways to Share the Code**

---

## 🎯 Method 1: GitHub

### For You (Share the Link):
1. Go to your GitHub repo: https://github.com/Migu-ell/Scholarstreet
2. Copy the URL
3. Send to your team: "Clone this repo!"

### For Your Teammates:
```bash
# Open Command Prompt or PowerShell
cd C:\xampp\htdocs
git clone https://github.com/Migu-ell/Scholarstreet.git scholarstreet
cd scholarstreet
composer install
```

Then follow **SETUP_GUIDE.md**

---


### Step 3: Teammates Extract & Setup
1. Extract ZIP to `C:\xampp\htdocs\scholarstreet`
2. Open Command Prompt in that folder
3. Run: `composer install` (this re-downloads the vendor folder)
4. Follow **SETUP_GUIDE.md**

---

## 💾 Method 3: USB Drive (NO INTERNET NEEDED)

### What to Copy:
1. **Copy FULL folder** (including `vendor/`) to USB
2. Total size: ~200-300MB

### Your Teammates:
1. Copy from USB to `C:\xampp\htdocs\scholarstreet`
2. That's it! Just follow **SETUP_GUIDE.md**

---



```
=== ScholarStreet API Keys ===

DATABASE:
- Database Name: dbscholarstreet
- Username: root
- Password:

SENDGRID (Email):
- API Key: Ask me

SEMAPHORE (SMS - Paid):
- API Key: ask me

ANDROID SMS GATEWAY (SMS - Free):
- URL: https://api.sms-gate.app/3rdparty/v1
- Username: hidden
- Password: hidden
- Device ID: Phidden
- SIM Slot: 0

ADMIN LOGIN:
ask me

---

## ✅ Quick Checklist for Teammates

After getting the code, they should:

- [ ] Extract/clone to `C:\xampp\htdocs\scholarstreet`
- [ ] Run `composer install`
- [ ] Copy `.env.example` to `.env`
- [ ] Update `.env` with database and API keys
- [ ] Run `php artisan key:generate`
- [ ] Start XAMPP (Apache + MySQL)
- [ ] Create database `dbscholarstreet` in phpMyAdmin
- [ ] Run `php artisan migrate`
- [ ] Create admin account (see SETUP_GUIDE.md)
- [ ] Run `php artisan serve`
- [ ] Open http://localhost:8000

---

## 🆘 Common Questions

### Q: "vendor folder is missing!"
**A:** Run `composer install` in the project folder

### Q: "I can't login!"
**A:** Create admin account:
```bash
php artisan tinker
\App\Models\User::create(['name'=>'admin','email'=>'admin@test.com','password'=>bcrypt('password123')]);
exit
```

### Q: "Database error!"
**A:** 
1. Start MySQL in XAMPP
2. Create database `dbscholarstreet` in phpMyAdmin
3. Run `php artisan migrate`

### Q: "Too many files to upload!"
**A:** Delete `vendor/` folder before zipping, teammates will run `composer install`

---


## 🎯 What Files to Include

**MUST INCLUDE:**
```
✅ app/
✅ database/
✅ resources/
✅ routes/
✅ config/
✅ .env.example
✅ composer.json
✅ composer.lock
✅ SETUP_GUIDE.md
✅ LARAVEL_BASICS.md
```

**CAN DELETE (to save space):**
```
❌ vendor/ (teammates run `composer install`)
❌ node_modules/ (if exists)
❌ .git/ (if you want)
❌ storage/logs/*.log
❌ test_sms.php (optional test file)
```

---

