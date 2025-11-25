# ScholarStreet - Student & Admin Login Guide

## 🔐 Admin Credentials

Use the following credentials to login as an admin:

### Primary Admin Account
- **URL:** `http://localhost:8000/login`
- **Username:** `admin`
- **Password:** `admin123`
- **Role:** Administrator

### Alternative Admin Account
- **Username:** `superadmin`
- **Password:** `password`
- **Role:** Super Administrator

---

## 👨‍🎓 Student Login Options

### Option 1: Google OAuth (Recommended for GSuite/Gmail accounts)

1. **Go to Student Portal:** `http://localhost:8000/student/login`
2. **Click "Sign in with Google" button**
3. **Sign in with your Google/GSuite account**
4. **Authorize the application**
5. **Automatically logged in to dashboard**

### Option 2: Email OTP

1. **Go to Student Portal:** `http://localhost:8000/student/login`
2. **Enter your email address**
3. **Click "Continue with Email OTP"**
4. **Check your email for OTP code**
5. **Enter the code to verify**

### Option 3: Test Account (Development)

For testing without Google OAuth:
- **Name/Username:** `teststudent`
- **Password:** `password123`
- **URL:** `http://localhost:8000/login` (then will redirect to student dashboard)

---

## 🎯 Quick Access Links

| Role | URL | Username | Password |
|------|-----|----------|----------|
| Admin Login | `http://localhost:8000/login` | `admin` | `admin123` |
| Student Login | `http://localhost:8000/student/login` | - | - (Use Google or OTP) |
| Admin Dashboard | `http://localhost:8000/dashboard` | - | - (Login required) |
| Student Dashboard | `http://localhost:8000/student/dashboard` | - | - (Login required) |
| Student Analytics | `http://localhost:8000/student/analytics` | - | - (Login required) |

---

## 📋 Available Scholarship Types

Students can view and filter by these scholarship programs:

1. **120th Anniversary Financial Assistance Program**
2. **CHED Tulong Dunong Program**
3. **CHED Tertiary Education Subsidy**
4. **RA 7687 Scholarship**
5. **Junior Level Science Scholarships**
6. **PLDT-SMART Gabay Guro**

---

## ✨ Student Portal Features

✅ **Track Scholarship Claims** - View all your claim requests  
✅ **Claim Status Management** - Mark claims as Claimed, Pending, or Not Claimed  
✅ **Analytics Dashboard** - Visualize your claims with charts  
✅ **Filter & Sort** - Filter by year, semester, and scholarship type  
✅ **Real-time Updates** - All changes sync instantly  

---

## 🛠️ Admin Portal Features

✅ **Scholar Management** - Add, edit, delete scholar records  
✅ **Bulk Import** - Upload scholars via Excel/CSV  
✅ **Notifications** - Send announcements and SMS notifications  
✅ **Analytics** - View location-based analytics  
✅ **Scholarship Management** - Manage scholarship programs  
✅ **Account Settings** - Configure system preferences  

---

## 🔑 Environment Setup

If you need to reset credentials or set up new accounts:

1. **Access Laravel Tinker:**
   ```bash
   php artisan tinker
   ```

2. **Create Admin User:**
   ```php
   \App\Models\User::create([
       'name' => 'admin',
       'email' => 'admin@scholarstreet.local',
       'password' => bcrypt('admin123'),
       'user_type' => 'admin'
   ]);
   ```

3. **Create Student User:**
   ```php
   \App\Models\User::create([
       'name' => 'student_name',
       'email' => 'student@example.com',
       'password' => bcrypt('password'),
       'user_type' => 'student'
   ]);
   ```

---

## 🚀 Getting Started

### For Administrators:
1. Go to `http://localhost:8000/login`
2. Login with `admin` / `admin123`
3. Manage scholars, scholarships, and send notifications

### For Students:
1. Go to `http://localhost:8000/student/login`
2. Choose login method (Google OAuth or Email OTP)
3. Access your dashboard and analytics

---

## 📞 Support

For issues or questions:
- Check the `README.md` for general setup
- Review `SETUP_GUIDE.md` for environment configuration
- Contact the development team

---

**Last Updated:** November 25, 2025  
**Version:** 1.0  
**Status:** Production Ready
