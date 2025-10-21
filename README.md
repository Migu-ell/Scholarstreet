# 🎓 ScholarStreet - Scholarship Management System<p align="c# 🎓 ScholarStreet - Scholarship Management System



A comprehensive Laravel-based system for managing scholarships, tracking scholars, and sending automated notifications via Email and SMS.A comprehensive Laravel-based system for managing scholarships, tracking scholars, and sending automated notifications via Email and SMS.



---## ✨ Features



## ✨ Features- **Scholar Management** - Complete CRUD operations with profile tracking

- **Scholarship Types** - Academic Excellence, Athletic, Need-Based, Merit, STEM, Arts, Community Service, and more

- **Scholar Management** - Complete CRUD operations with profile tracking- **Email Notifications** - Professional emails via SendGrid

- **Scholarship Types** - Academic Excellence, Athletic, Need-Based, Merit, STEM, Arts, Community Service- **SMS Notifications** - Multi-provider SMS with automatic fallback (Semaphore, Movider, Android Gateway)

- **Email Notifications** - Professional emails via SendGrid- **OTP Security** - Password reset and phone verification via SMS

- **SMS Notifications** - Multi-provider with automatic fallback (Semaphore, Movider, Android Gateway)- **Analytics Dashboard** - Track scholarships, scholars, and notifications

- **OTP Security** - Password reset and phone verification via SMS- **Export Data** - Export scholar data to Excel/CSV

- **Analytics Dashboard** - Track scholarships, scholars, and notifications- **Notification History** - Track all sent emails and SMS with delivery status

- **Export Data** - Export scholar data to Excel/CSV

- **Google Maps Integration** - Scholar location tracking## 📋 Requirements

- **Responsive Design** - Works on all devices

- **PHP** 8.1 or higher

---- **Composer** (latest version)

- **XAMPP** or similar (Apache + MySQL)

## 📋 Requirements- **Laravel** 11.x (included)



- PHP 8.1 or higher## Laravelnter"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

- Composer

- XAMPP (Apache + MySQL)<p align="center">

- Laravel 11.x (included)<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>

<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>

---<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>

<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>

## 🚀 Quick Start</p>



See **SETUP_GUIDE.md** for detailed installation instructions.## About Laravel



### Basic Steps:Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:



```bash- [Simple, fast routing engine](https://laravel.com/docs/routing).

# 1. Install dependencies- [Powerful dependency injection container](https://laravel.com/docs/container).

composer install- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.

- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).

# 2. Setup environment- Database agnostic [schema migrations](https://laravel.com/docs/migrations).

copy .env.example .env- [Robust background job processing](https://laravel.com/docs/queues).

php artisan key:generate- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).



# 3. Configure database and SMS providers in .envLaravel is accessible, powerful, and provides tools required for large, robust applications.



# 4. Run migrations## Learning Laravel

php artisan migrate

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

# 5. Start server

php artisan serveYou may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

```

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

Default admin login:

- Username: `admin`## Laravel Sponsors

- Password: `password123`

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

---

### Premium Partners

## 📖 Documentation

- **[Vehikl](https://vehikl.com)**

- **SETUP_GUIDE.md** - Complete installation guide- **[Tighten Co.](https://tighten.co)**

- **SMS_PROVIDER_GUIDE.md** - SMS configuration and switching- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**

- **SMS_SETUP_SUMMARY.md** - Current SMS status- **[64 Robots](https://64robots.com)**

- **GROUP_GUIDE.md** - Team collaboration guide- **[Curotec](https://www.curotec.com/services/technologies/laravel)**

- **TESTING_README.md** - Test scripts- **[DevSquad](https://devsquad.com/hire-laravel-developers)**

- **[Redberry](https://redberry.international/laravel-development)**

---- **[Active Logic](https://activelogic.com)**



## 📱 SMS Configuration## Contributing



### Recommended: SemaphoreThank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

- Custom sender name "ScholarStreet"

- ₱560 minimum load (224 SMS)## Code of Conduct

- Professional appearance

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

### Backup: Movider

- $0.0065 per SMS## Security Vulnerabilities

- Sender: "GC-OTP"

- Good backup optionIf you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.



### Switch providers in `.env`:## License

```env

SMS_PROVIDER=semaphore  # or movider, android, bothThe Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

```

---

## 🧪 Testing

```bash
# Check SMS configuration
php test_sms_debug.php

# Test SMS sending
php test_sms.php
```

---

## 🔧 Troubleshooting

```bash
# Clear caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Regenerate autoload
composer dump-autoload
```

Check logs: `storage/logs/laravel.log`

---

## 🎯 Status

**Version:** 1.0.0  
**Status:** ✅ Production Ready  
**Last Updated:** October 21, 2025

---

**Built with Laravel 11 | Tailwind CSS | SendGrid | Semaphore SMS**
