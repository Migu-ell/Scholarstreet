# 🎓 Laravel Basics - Quick Reference

**Emergency guide for understanding Laravel when you barely know it! 😅**

---

## 📚 What is Laravel?

**Simple Answer:**
> Laravel is a PHP framework - a collection of tools that makes building websites easier and faster.

**Think of it like:**
- **Plain PHP** = Building a house with individual bricks
- **Laravel** = Using pre-made walls, doors, and windows

---

## 🏗️ MVC Pattern (The Foundation)

Laravel follows **MVC = Model-View-Controller**

```
┌─────────────┐
│   Browser   │
└──────┬──────┘
       │
       ▼
┌─────────────┐      ┌─────────────┐      ┌─────────────┐
│  ROUTE      │─────▶│ CONTROLLER  │─────▶│    MODEL    │
│ (web.php)   │      │  (Logic)    │      │ (Database)  │
└─────────────┘      └──────┬──────┘      └─────────────┘
                            │
                            ▼
                     ┌─────────────┐
                     │    VIEW     │
                     │  (Blade)    │
                     └─────────────┘
```

### **Example Flow:**

1. **User visits:** `/scholars`
2. **Route says:** "Hey ScholarController, handle this!"
3. **Controller says:** "Let me get scholars from database"
4. **Model says:** "Here's the data from scholars table"
5. **Controller says:** "View, show this data to user"
6. **View says:** "Here's the HTML with the data"

---

## 📂 File Structure (Where Everything Lives)

```
scholarstreet/
│
├── app/
│   ├── Http/Controllers/          ← YOUR LOGIC HERE
│   │   ├── ScholarController.php  (handles /scholars page)
│   │   ├── NotificationController.php
│   │   └── AnalyticsController.php
│   │
│   ├── Models/                    ← DATABASE TABLES
│   │   ├── Scholar.php            (represents scholars table)
│   │   ├── User.php
│   │   └── Notification.php
│   │
│   └── Services/                  ← REUSABLE CODE
│       ├── UnifiedSMSService.php  (sends SMS)
│       └── GeocodingService.php   (geocoding)
│
├── database/migrations/           ← TABLE STRUCTURES
│   └── create_scholars_table.php
│
├── resources/views/               ← HTML PAGES
│   ├── scholars/
│   │   ├── index.blade.php       (list page)
│   │   └── create.blade.php      (add form)
│   └── layouts/
│       └── admin.blade.php
│
├── routes/web.php                 ← ALL URLS
│
└── .env                           ← SECRETS & CONFIG
```

---

## 🛣️ Routes (URLs)

**File:** `routes/web.php`

### Basic Routes:

```php
// When user visits /scholars, run index() in ScholarController
Route::get('/scholars', [ScholarController::class, 'index']);

// Show add form
Route::get('/scholars/create', [ScholarController::class, 'create']);

// Save new scholar (POST request)
Route::post('/scholars', [ScholarController::class, 'store']);

// Show single scholar
Route::get('/scholars/{id}', [ScholarController::class, 'show']);
```

### Resource Route (Shortcut):

```php
// This ONE line creates 7 routes automatically!
Route::resource('scholars', ScholarController::class);

// Creates:
// GET    /scholars           → index()   (list)
// GET    /scholars/create    → create()  (form)
// POST   /scholars           → store()   (save)
// GET    /scholars/{id}      → show()    (view)
// GET    /scholars/{id}/edit → edit()    (edit form)
// PUT    /scholars/{id}      → update()  (update)
// DELETE /scholars/{id}      → destroy() (delete)
```

---

## 🎮 Controllers (The Brain)

**File:** `app/Http/Controllers/ScholarController.php`

### Basic Controller:

```php
class ScholarController extends Controller
{
    // Show all scholars
    public function index()
    {
        // Get all scholars from database
        $scholars = Scholar::all();
        
        // Show the view and pass data
        return view('scholars.index', compact('scholars'));
    }
    
    // Show add form
    public function create()
    {
        return view('scholars.create');
    }
    
    // Save new scholar
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'first_name' => 'required',
            'email' => 'required|email',
        ]);
        
        // Save to database
        Scholar::create($request->all());
        
        // Redirect with success message
        return redirect()->route('scholars.index')
            ->with('success', 'Scholar added!');
    }
}
```

---

## 💾 Models (Database Magic)

**File:** `app/Models/Scholar.php`

### Basic Model:

```php
class Scholar extends Model
{
    // Table name (optional - Laravel auto-guesses)
    protected $table = 'scholars';
    
    // Fields you can mass-assign
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'status'
    ];
    
    // Relationship: Scholar has many notifications
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}
```

### Using Models (Eloquent ORM):

```php
// Get all scholars
$scholars = Scholar::all();

// Get active scholars only
$active = Scholar::where('status', 'active')->get();

// Get one scholar
$scholar = Scholar::find(1);

// Create new scholar
Scholar::create([
    'first_name' => 'John',
    'last_name' => 'Doe',
    'email' => 'john@example.com'
]);

// Update scholar
$scholar = Scholar::find(1);
$scholar->status = 'graduated';
$scholar->save();

// Delete scholar
$scholar = Scholar::find(1);
$scholar->delete();

// Count scholars
$count = Scholar::count();

// Search
$results = Scholar::where('first_name', 'LIKE', '%John%')->get();
```

---

## 🎨 Views (Blade Templates)

**File:** `resources/views/scholars/index.blade.php`

### Basic Blade:

```blade
{{-- This is a comment --}}

{{-- Display variable (auto-escaped) --}}
<h1>{{ $scholar->name }}</h1>

{{-- Display unescaped HTML (be careful!) --}}
{!! $htmlContent !!}

{{-- If statement --}}
@if($scholar->status === 'active')
    <span>Active</span>
@elseif($scholar->status === 'graduated')
    <span>Graduated</span>
@else
    <span>Inactive</span>
@endif

{{-- Loop through array --}}
@foreach($scholars as $scholar)
    <p>{{ $scholar->name }}</p>
@endforeach

{{-- Check if empty --}}
@forelse($scholars as $scholar)
    <p>{{ $scholar->name }}</p>
@empty
    <p>No scholars found</p>
@endforelse

{{-- Include another view --}}
@include('partials.header')

{{-- Extend layout --}}
@extends('layouts.admin')

@section('content')
    <h1>My Content</h1>
@endsection

{{-- Form with CSRF protection --}}
<form method="POST" action="/scholars">
    @csrf
    <input type="text" name="first_name">
    <button type="submit">Save</button>
</form>

{{-- Show validation errors --}}
@if($errors->any())
    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach
@endif

{{-- Show session message --}}
@if(session('success'))
    <p>{{ session('success') }}</p>
@endif
```

---

## 🗄️ Database (Migrations)

### Create Migration:

```bash
php artisan make:migration create_scholars_table
```

### Migration File:

```php
public function up()
{
    Schema::create('scholars', function (Blueprint $table) {
        $table->id();
        $table->string('first_name');
        $table->string('last_name');
        $table->string('email')->unique();
        $table->enum('status', ['active', 'graduated', 'inactive']);
        $table->timestamps(); // created_at, updated_at
    });
}

public function down()
{
    Schema::dropIfExists('scholars');
}
```

### Run Migrations:

```bash
php artisan migrate           # Create tables
php artisan migrate:rollback  # Undo last migration
php artisan migrate:fresh     # Drop all & recreate
```

---

## 🔐 Validation

```php
$request->validate([
    'first_name' => 'required|string|max:255',
    'email' => 'required|email|unique:scholars',
    'age' => 'required|integer|min:18|max:100',
    'status' => 'required|in:active,inactive,graduated',
    'phone' => 'nullable|regex:/^09[0-9]{9}$/',
]);
```

**Common Rules:**
- `required` - Must be filled
- `nullable` - Can be empty
- `string` - Must be text
- `integer` - Must be number
- `email` - Must be valid email
- `unique:table,column` - Must be unique
- `min:5` - Min length/value
- `max:100` - Max length/value
- `in:active,inactive` - Must be one of these
- `regex:/pattern/` - Match regex pattern

---

## 🛠️ Useful Artisan Commands

```bash
# Start dev server
php artisan serve

# Database
php artisan migrate                 # Create tables
php artisan migrate:fresh          # Drop & recreate
php artisan db:seed                # Add sample data

# Make stuff
php artisan make:controller ScholarController
php artisan make:model Scholar
php artisan make:migration create_scholars_table

# Cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Tinker (PHP console)
php artisan tinker

# List all routes
php artisan route:list

# List all commands
php artisan list
```

---

## 🔧 Common Patterns

### 1. Show List Page:

```php
// Controller
public function index()
{
    $scholars = Scholar::paginate(15);
    return view('scholars.index', compact('scholars'));
}
```

```blade
<!-- View -->
@foreach($scholars as $scholar)
    <p>{{ $scholar->name }}</p>
@endforeach
{{ $scholars->links() }}  <!-- Pagination -->
```

### 2. Show Form:

```php
// Controller
public function create()
{
    return view('scholars.create');
}
```

```blade
<!-- View -->
<form method="POST" action="{{ route('scholars.store') }}">
    @csrf
    <input type="text" name="first_name" value="{{ old('first_name') }}">
    @error('first_name')
        <p>{{ $message }}</p>
    @enderror
    <button>Save</button>
</form>
```

### 3. Save Data:

```php
// Controller
public function store(Request $request)
{
    $validated = $request->validate([
        'first_name' => 'required',
        'email' => 'required|email',
    ]);
    
    Scholar::create($validated);
    
    return redirect()->route('scholars.index')
        ->with('success', 'Scholar created!');
}
```

---

## 🆘 When Professor Asks...

### "What is Laravel?"
> "It's a PHP framework that provides tools for common web development tasks like database queries, form handling, and security. Think of it like Bootstrap for backend code."

### "Why use it?"
> "1) Built-in security features
> 2) Faster development 
> 3) Industry standard - many companies use it
> 4) Better code organization"

### "Explain MVC"
> "Model handles database, View shows HTML, Controller connects them. When user visits a page, the route calls a controller, controller gets data from model, then shows a view."

### "What's Eloquent?"
> "It's Laravel's database tool. Instead of writing SQL, we write PHP. Like `Scholar::where('status', 'active')->get()` instead of `SELECT * FROM scholars WHERE status='active'`"

### "What's Blade?"
> "It's Laravel's template engine for HTML. It lets us write `{{ $variable }}` instead of `<?php echo $variable ?>` and has shortcuts for loops and if statements."

---

## 💡 Quick Tips

1. **Don't panic** - Laravel is just organized PHP
2. **Google is your friend** - Search "Laravel [what you need]"
3. **Check Laravel docs** - https://laravel.com/docs
4. **Use `dd($variable)`** - Dumps variable and stops (for debugging)
5. **Use tinker** - Test code without creating files: `php artisan tinker`

---

## 🎯 Emergency Checklist for Defense

- [ ] Know MVC (Model-View-Controller)
- [ ] Know Routes → Controller → Model → View flow
- [ ] Know Eloquent basics (`.where()`, `.get()`, `.create()`)
- [ ] Know Blade basics (`{{ }}`, `@if`, `@foreach`)
- [ ] Know why you used Laravel (faster, secure, industry standard)
- [ ] Can explain one feature you built
- [ ] Know where your code is (Controllers, Models, Views)

---

**You got this! Laravel is scary until you understand the basics. Just remember: it's PHP with helpful tools! 💪**
