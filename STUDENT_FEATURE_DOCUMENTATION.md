# Student Scholarship Claim Tracking & Analytics Dashboard

## Feature Overview

This feature provides a complete student portal for tracking and managing scholarship claims with built-in analytics.

### Key Features
- ✅ Google OAuth SSO login for students
- ✅ Student dashboard with scholarship list
- ✅ Claim status management (Claimed, Not Claimed, Pending)
- ✅ Analytics dashboard with charts
- ✅ Grouping by semester, year, and scholarship type
- ✅ Responsive design with modern UI

---

## Installation & Setup

### 1. Install Dependencies

```bash
composer require laravel/socialite
```

### 2. Publish Socialite Configuration

```bash
php artisan vendor:publish --provider="Laravel\Socialite\SocialiteServiceProvider"
```

### 3. Configure Google OAuth

Update `config/services.php`:

```php
'google' => [
    'client_id' => env('GOOGLE_CLIENT_ID'),
    'client_secret' => env('GOOGLE_CLIENT_SECRET'),
    'redirect' => env('GOOGLE_REDIRECT_URL'),
],
```

### 4. Update .env

```bash
GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URL=http://localhost:8000/auth/google/callback
```

### 5. Run Migrations

```bash
php artisan migrate
```

### 6. Register Middleware

Update `app/Http/Kernel.php`:

```php
protected $routeMiddleware = [
    // ... existing middleware
    'student' => \App\Http\Middleware\StudentMiddleware::class,
];
```

### 7. Clear Cache

```bash
php artisan config:cache
php artisan view:cache
```

---

## Database Schema

### `scholarship_claims` Table

```sql
- id: Primary Key
- student_id: Foreign Key (users table)
- scholarship_id: Foreign Key (scholarship_types table)
- claim_status: ENUM('claimed', 'not_claimed', 'pending')
- amount_received: Decimal(12,2)
- semester: TinyInteger (1 or 2)
- year: Year
- timestamps: created_at, updated_at
- unique: (student_id, scholarship_id, semester, year)
```

---

## Routes

### Student Routes (Protected with `auth` and `student` middleware)

| Method | Route | Controller Method | Purpose |
|--------|-------|-------------------|---------|
| GET | `/student/dashboard` | StudentDashboardController@index | Main dashboard |
| GET | `/student/analytics` | StudentDashboardController@analytics | Analytics page |
| POST | `/student/claims/{claim}/update` | StudentDashboardController@updateClaim | Update claim status (AJAX) |
| GET | `/student/years` | StudentDashboardController@getYears | Get available years (AJAX) |

### OAuth Routes

| Method | Route | Controller Method | Purpose |
|--------|-------|-------------------|---------|
| GET | `/auth/google` | GoogleOAuthController@redirect | Redirect to Google |
| GET | `/auth/google/callback` | GoogleOAuthController@callback | Handle Google callback |
| POST | `/auth/logout` | GoogleOAuthController@logout | Logout student |

---

## Models & Relationships

### User Model (Updated)

```php
- scholarshipClaims() // One-to-Many relationship with ScholarshipClaim
- isStudent() // Check if user is a student
- isAdmin() // Check if user is an admin
```

### ScholarshipClaim Model (New)

```php
- student() // Belongs-to User
- scholarship() // Belongs-to ScholarshipType
- forStudent($id) // Scope: filter by student
- byYear($year) // Scope: filter by year
- bySemester($semester) // Scope: filter by semester
- claimed() // Scope: filter by claimed status
```

---

## API Response Examples

### GET /student/dashboard

```json
{
  "student": { "id": 1, "name": "John Doe", "email": "john@school.edu" },
  "claims": [
    {
      "id": 1,
      "student_id": 1,
      "scholarship_id": 3,
      "claim_status": "claimed",
      "amount_received": 5000.00,
      "semester": 1,
      "year": 2024,
      "scholarship": { "name": "Academic Excellence", "description": "..." }
    }
  ],
  "currentYear": 2024,
  "currentSemester": 1
}
```

### POST /student/claims/{claim}/update

**Request:**
```json
{
  "claim_status": "claimed",
  "amount_received": 5000.00
}
```

**Response:**
```json
{
  "success": true,
  "claim": { ... },
  "message": "Claim status updated successfully."
}
```

### GET /student/analytics?year=2024&semester=1

```json
{
  "student": { ... },
  "totalAmount": 8000.00,
  "claimedCount": 2,
  "pendingCount": 1,
  "notClaimedCount": 0,
  "bySemester": {
    "Semester 1, 2024": { "semester": 1, "year": 2024, "total": 5000, "count": 1 },
    "Semester 2, 2024": { "semester": 2, "year": 2024, "total": 3000, "count": 1 }
  },
  "byCategory": {
    "Academic Excellence": { "name": "Academic Excellence", "total": 5000, "count": 1 },
    "Need-Based": { "name": "Need-Based", "total": 3000, "count": 1 }
  }
}
```

---

## Usage Examples

### 1. Access Student Dashboard

Navigate to `/student/dashboard` after login.

### 2. Update Claim Status

```javascript
fetch('/student/claims/1/update', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'X-CSRF-TOKEN': csrfToken
  },
  body: JSON.stringify({
    claim_status: 'claimed',
    amount_received: 5000
  })
})
.then(res => res.json())
.then(data => console.log(data));
```

### 3. Filter Analytics

Navigate to `/student/analytics?year=2024&semester=1`

---

## Helper Functions

Located in `app/Helpers/ScholarshipHelper.php`:

```php
ScholarshipHelper::getCurrentSemester(); // Get current semester (1 or 2)
ScholarshipHelper::getSemesterLabel(1, 2024); // "Semester 1, 2024"
ScholarshipHelper::formatPeso(5000); // "₱5,000.00"
ScholarshipHelper::getStatusBadge('claimed'); // HTML badge
ScholarshipHelper::calculateTotal($claims); // Sum all amounts
ScholarshipHelper::getPercentage(5000, 10000); // 50
```

---

## Security Considerations

### 1. Authentication
- Students must be authenticated via Google OAuth
- Email domain validation ensures only school email accounts
- Sessions expire after inactivity

### 2. Authorization
- `StudentMiddleware` ensures only students access student routes
- Policies can be added for fine-grained control
- Each student can only view their own claims

### 3. Data Protection
- Google tokens stored securely in database
- CSRF tokens on all forms and AJAX requests
- Validation on all inputs

---

## Optional Enhancements

### 1. Email Notifications

```php
// Send notification when scholarship claim is approved
Mail::send(new ScholarshipClaimedNotification($student, $claim));
```

### 2. Claim Reminders

Create a scheduled command:

```php
php artisan schedule:work
```

In `app/Console/Kernel.php`:

```php
$schedule->call(function () {
    ScholarshipClaim::where('claim_status', 'pending')
        ->where('year', now()->year)
        ->get()
        ->each(fn($claim) => Mail::send(new ClaimReminderNotification($claim)));
})->daily();
```

### 3. Admin Analytics Overview

Add admin route for overview of all student claims:

```php
Route::get('/admin/student-analytics', [AdminController::class, 'studentAnalytics'])
    ->middleware(['admin.auth']);
```

### 4. Export to PDF/CSV

```php
Route::get('/student/claims/export', [StudentDashboardController::class, 'export'])
    ->name('student.claims.export');
```

### 5. Two-Factor Authentication

Enhance security with 2FA for student accounts.

### 6. Audit Logging

Log all claim status changes for compliance.

---

## Troubleshooting

### Issue: Google OAuth redirect not working

**Solution:** Verify `GOOGLE_REDIRECT_URL` matches the one configured in Google Cloud Console.

### Issue: "Unauthorized access. Student login required."

**Solution:** Ensure user has `user_type = 'student'` in database and middleware is properly registered.

### Issue: Claims not showing in dashboard

**Solution:** Run migrations and ensure scholarships exist in `scholarship_types` table.

### Issue: Charts not rendering

**Solution:** Ensure Chart.js CDN is accessible and data is being passed correctly to the view.

---

## Files Generated

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── StudentDashboardController.php
│   │   └── GoogleOAuthController.php
│   └── Middleware/
│       └── StudentMiddleware.php
├── Models/
│   └── ScholarshipClaim.php (new)
├── Helpers/
│   └── ScholarshipHelper.php
database/
├── migrations/
│   ├── 2024_11_24_000000_create_scholarship_claims_table.php
│   └── 2024_11_24_000001_add_oauth_to_users_table.php
resources/
└── views/
    └── student/
        ├── login.blade.php
        └── dashboard/
            ├── index.blade.php
            └── analytics.blade.php
routes/
└── web.php (updated)
```

---

## Support & Next Steps

For additional features or customization:
1. Implement email notifications for claim status changes
2. Add SMS reminders for pending claims
3. Create admin dashboard for student claim overview
4. Export reports in PDF/Excel format
5. Implement push notifications

---

## Development Notes

- Uses Laravel 11 + Blade templating
- Chart.js for analytics visualization
- Tailwind CSS + custom styling
- Google Socialite for OAuth
- RESTful API design for AJAX endpoints

---

**Last Updated:** November 24, 2025
