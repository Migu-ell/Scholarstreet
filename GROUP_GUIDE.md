# Scholar Street - Simple Guide for Beginners

## 🚀 What Your Group Needs to Know

Coming from HTML/CSS/PHP? Don't worry! You only need to focus on these folders:

### 📂 **IMPORTANT FOLDERS** (Focus on these):

```
scholarstreet/
├── app/Http/Controllers/          ← Your PHP logic (like your old PHP files)
│   ├── ScholarController.php     ← Handles scholar operations
│   └── NotificationController.php
├── resources/views/               ← Your HTML files (but .blade.php)
│   ├── welcome.blade.php         ← Homepage
│   └── scholars/                 ← Scholar pages
│       ├── index.blade.php       ← List all scholars
│       ├── create.blade.php      ← Add new scholar form
│       ├── edit.blade.php        ← Edit scholar form
│       └── show.blade.php        ← View single scholar
├── routes/web.php                ← Your URL routes (like old index.php)
├── database/migrations/          ← Database table creation
└── .env                         ← Database settings
```

### 🚫 **IGNORE THESE FOLDERS** (Don't touch):
- `vendor/` ← Laravel's code (like node_modules)
- `storage/` ← Temporary files
- `bootstrap/` ← Laravel startup files
- `config/` ← Advanced settings
- `tests/` ← Testing files

## 🤔 Laravel vs Old Way Comparison:

| Old Way | Laravel Way | What It Does |
|---------|-------------|--------------|
| `index.php` | `routes/web.php` | Define what URLs do |
| `process.php` | `ScholarController.php` | Handle form submissions |
| `scholars.html` | `scholars/index.blade.php` | Display scholars list |
| `add_scholar.html` | `scholars/create.blade.php` | Add scholar form |
| MySQL queries | Models (`Scholar.php`) | Database operations |

## 🛠️ Simple Setup for Groupmates:

### 1. **Download the project:**
```bash
git clone https://github.com/Migu-ell/Scholarstreet.git
cd Scholarstreet
```

### 2. **Install Laravel stuff:**
```bash
composer install
```

### 3. **Copy settings file:**
```bash
copy .env.example .env
```

### 4. **Generate app key:**
```bash
php artisan key:generate
```

### 5. **Set up database:**
```bash
php artisan migrate
```

### 6. **Start the server:**
```bash
php artisan serve
```

### 7. **Open in browser:**
Go to: `http://localhost:8000`

## 📝 How to Make Changes:

### **Want to change the homepage?**
Edit: `resources/views/welcome.blade.php`

### **Want to modify scholar listing?**
Edit: `resources/views/scholars/index.blade.php`

### **Want to change how data is saved?**
Edit: `app/Http/Controllers/ScholarController.php`

### **Want to add new pages?**
1. Add route in `routes/web.php`
2. Create method in controller
3. Create .blade.php file in views

## 🎯 Focus Areas for Each Groupmate:

### **Person 1: Frontend/Views**
- Work in `resources/views/` folder
- Edit `.blade.php` files (they're just HTML with some extras)
- Use Bootstrap classes like before

### **Person 2: Backend Logic**
- Work in `app/Http/Controllers/` folder
- Edit `.php` files (similar to your old PHP processing files)

### **Person 3: Database/Models**
- Work in `app/Models/` folder
- Edit database migrations in `database/migrations/`

## 🆘 Common Questions:

**Q: Too many files, what do I ignore?**
A: Focus only on `Controllers`, `Views`, and `Routes`. Ignore everything else.

**Q: Where's the database?**
A: It's in `database/database.sqlite` - a simple file database.

**Q: How do I add CSS?**
A: Put it in `resources/css/app.css` or directly in your .blade.php files.

**Q: Laravel not working?**
A: Make sure XAMPP is running and you ran `php artisan serve`.

## 🚀 Next Steps:
1. Everyone clone the repo
2. Get it running locally
3. Each person pick a folder to focus on
4. Make small changes and test
5. Push changes to GitHub

Remember: **Laravel is just organized PHP!** You're still writing HTML, CSS, and PHP - it's just in different folders with some helpful features.