# 🔐 ScholarStreet - Complete Login Guide

## 📍 Quick Access

### Student Portal
- **URL:** `http://localhost:8000/student/login`
- **Features:** Google OAuth, Email OTP
- **Redirect:** Automatic to `/student/dashboard` on successful login

### Admin Portal
- **URL:** `http://localhost:8000/login`
- **Features:** Username/Password, OTP
- **Redirect:** Automatic to `/dashboard` on successful login

---

## 👨‍💼 Admin Login Instructions

### Method 1: Username & Password (Recommended)

**Primary Admin Account:**
- **Login URL:** `http://localhost:8000/login`
- **Username:** `admin`
- **Password:** `admin123`

**Secondary Admin Account:**
- **Login URL:** `http://localhost:8000/login`
- **Username:** `superadmin`
- **Password:** `password`

**Steps:**
1. Navigate to `http://localhost:8000/login`
2. Enter username and password
3. Click "Sign In"
4. You'll be redirected to the admin dashboard

### Method 2: OTP (One-Time Password)

1. On the login page, click "Login with OTP"
2. Enter your registered email
3. Check your email for the OTP code
4. Enter the code on the verification page
5. Click "Verify" to login

---

## 👨‍🎓 Student Login Instructions

### Method 1: Google OAuth (Recommended for GSuite)

**This is the PRIMARY method for student login - highly recommended!**

**Steps:**
1. Go to `http://localhost:8000/student/login`
2. Click the prominent **"Sign in with Google"** button (blue gradient button)
3. You'll be redirected to Google's login page
4. Sign in with your Google/GSuite account (e.g., yourname@school.edu)
5. Click "Allow" to authorize ScholarStreet to access your profile
6. **Automatic account creation** - A student account is created if it's your first login
7. You're automatically logged in and redirected to your student dashboard

**Benefits:**
✓ No password to remember
✓ Uses your school/organization Google account
✓ Secure authentication via Google
✓ One-click login process

### Method 2: Email OTP

**Alternative method for students without GSuite:**

**Steps:**
1. Go to `http://localhost:8000/student/login`
2. Click "Continue with Email OTP"
3. Enter your email address
4. Check your email for the OTP code
5. Enter the OTP code and submit
6. You're logged in to your student dashboard

### Method 3: Test Account (Development Only)

**For testing without Google OAuth setup:**
1. Go to `http://localhost:8000/login` (admin login page)
2. Username: `teststudent`
3. Password: `password123`
4. You'll be automatically redirected to the student dashboard

---

## 🎯 Complete Access URLs

| Purpose | URL | Auth Method |
|---------|-----|-------------|
| **Student Login** | `http://localhost:8000/student/login` | Google OAuth / OTP |
| **Student Dashboard** | `http://localhost:8000/student/dashboard` | Auto-redirect after login |
| **Student Analytics** | `http://localhost:8000/student/analytics` | Auto-redirect after login |
| **Admin Login** | `http://localhost:8000/login` | Username/Password or OTP |
| **Admin Dashboard** | `http://localhost:8000/dashboard` | Auto-redirect after login |
| **Home/Redirect** | `http://localhost:8000/` | Auto-detects user type |

---

## 📊 Available Student Dashboard Features

After logging in as a student, you can:

✅ **View Scholarship Claims** - See all your scholarship applications  
✅ **Check Claim Status** - Pending, Claimed, or Not Claimed  
✅ **Update Claims** - Mark claims as claimed or not claimed  
✅ **Analytics Dashboard** - Visual charts and statistics  
✅ **Filter Data** - By year, semester, and scholarship type  
✅ **Download Reports** - Export your analytics data  

### Scholarship Types Available:
- 120th Anniversary Financial Assistance Program
- CHED Tulong Dunong Program
- CHED Tertiary Education Subsidy
- RA 7687 Scholarship
- Junior Level Science Scholarships
- PLDT-SMART Gabay Guro

---

## 📋 Available Admin Dashboard Features

After logging in as an admin, you can:

✅ **Manage Scholars** - Add, edit, delete scholar records  
✅ **Bulk Import** - Upload scholar data via Excel  
✅ **Manage Scholarships** - Create and configure scholarship programs  
✅ **Send Notifications** - Email announcements to scholars  
✅ **SMS Features** - Send SMS notifications (SMS balance checking)  
✅ **View Analytics** - Location-based analytics reports  
✅ **Account Settings** - Configure system preferences  

---

## 🔑 User Account Management

### Create New Admin Account

```bash
php artisan tinker
```

```php
\App\Models\User::create([
    'name' => 'newadmin',
    'email' => 'newadmin@scholarstreet.local',
    'password' => bcrypt('securepassword'),
    'user_type' => 'admin'
]);
```

### Create New Student Account

```php
\App\Models\User::create([
    'name' => 'student_name',
    'email' => 'student@example.com',
    'password' => bcrypt('password'),
    'user_type' => 'student'
]);
```

### List All Users

```php
\App\Models\User::all(['id', 'name', 'email', 'user_type']);
```

### Reset Admin Password

```php
$admin = \App\Models\User::where('name', 'admin')->first();
$admin->update(['password' => bcrypt('newpassword')]);
```

---

## 🚀 Setup Instructions

### 1. Environment Configuration

Make sure `.env` file has:
```env
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_DATABASE=scholarstreet
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Database Setup

```bash
php artisan migrate
php artisan db:seed
```

### 3. Create Admin Accounts

Run the provided setup script or use tinker:
```bash
php setup_admin.php
```

Or manually via tinker (as shown above).

### 4. Google OAuth Setup (Optional)

To enable Google OAuth login for students:

1. Set up Google OAuth credentials in your Google Cloud Console
2. Add callback URL: `http://localhost:8000/auth/google/callback`
3. Add credentials to `.env` file:
   ```env
   GOOGLE_CLIENT_ID=your_client_id
   GOOGLE_CLIENT_SECRET=your_client_secret
   ```

---

## 🛡️ Security Notes

⚠️ **For Development Only:**
- The provided credentials are for development/demo purposes
- In production, use strong passwords and environment variables
- Never commit real credentials to version control
- Disable Google OAuth or use production OAuth credentials

⚠️ **Password Best Practices:**
- Change default passwords after first login
- Use strong, unique passwords for admin accounts
- Store sensitive credentials in `.env` file
- Rotate credentials regularly

---

## ❓ Troubleshooting

### "Invalid username or password"
- Check that you're using the correct username (not email)
- For students, try Google OAuth instead
- Verify user exists: `\App\Models\User::where('name', 'admin')->first();`

### "Call to a member function on null"
- Database might not be connected properly
- Ensure migrations have run: `php artisan migrate`
- Check database connection in `.env`

### "CSRF token mismatch"
- Clear browser cache
- Refresh the page
- Try in an incognito window

### Google OAuth Not Working
- Verify Google OAuth credentials are set in `.env`
- Check callback URL matches in Google Console
- Ensure you're using HTTPS in production

---

## 📞 Support & Documentation

- **Main README:** `README.md`
- **Setup Guide:** `SETUP_GUIDE.md`
- **Project Documentation:** `PROJECT_DOCUMENTATION.md`
- **Analytics Guide:** `ANALYTICS_GUIDE.md`

---

## 🎓 Development Team

ScholarStreet - BSU Scholarship Management System  
Version 1.0 - November 2025

**Last Updated:** November 25, 2025  
**Status:** ✅ Production Ready
