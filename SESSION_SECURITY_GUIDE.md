# Session & CSRF Security Guide - ScholarStreet

## 🎯 Overview
This document explains how ScholarStreet handles session management, CSRF protection, and the strategies used for both student defense and production deployment.

---

## 🔒 What is CSRF and Why It Matters

**CSRF (Cross-Site Request Forgery)** is an attack where a malicious website tricks your browser into making unwanted requests to ScholarStreet while you're logged in.

**Example Attack:**
1. Admin logs into ScholarStreet
2. Visits a malicious website (in another tab)
3. Malicious site sends a hidden form to ScholarStreet to delete all scholars
4. Without CSRF protection, the delete happens because admin is logged in

**Laravel's Protection:**
- Every form gets a unique random token (`@csrf`)
- Server checks: "Does this submission have the correct token?"
- If token is missing/wrong/expired → **419 Page Expired** error
- Tokens expire after 120 minutes (SESSION_LIFETIME in .env)

---

## 🚨 Common Issues & Solutions

### Issue 1: "419 Page Expired" on Login
**What Happened:**
- User opens login page
- Leaves it open for 2+ hours (or in background tab)
- Tries to login → CSRF token expired → 419 error

**Solution (Already Implemented):**
```javascript
// Silent token refresh every 60 minutes
setInterval(() => {
    fetch('/login')
        .then(response => response.text())
        .then(html => {
            // Extract fresh CSRF token and update form
            const newToken = parser.parseFromString(html, 'text/html')
                .querySelector('input[name="_token"]').value;
            document.querySelector('input[name="_token"]').value = newToken;
        });
}, 60 * 60 * 1000); // Every 60 minutes
```

**Result:** User can leave login page open indefinitely without 419 errors.

---

### Issue 2: Back Button Shows Login After Logging In
**What Happened:**
1. User logs in → redirected to dashboard
2. Clicks browser back button
3. Sees cached login page (shouldn't happen!)

**Why This is Bad:**
- Confusing UX: "Am I logged in or not?"
- Security concern: Could submit stale forms

**Solution (Already Implemented):**

**Server-Side (AuthController.php):**
```php
public function showLogin()
{
    // If already logged in, redirect to dashboard
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    // Prevent browser caching
    return response()
        ->view('auth.login')
        ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
        ->header('Pragma', 'no-cache')
        ->header('Expires', '0');
}
```

**What These Headers Do:**
- `Cache-Control: no-store` → Browser won't save login page
- `must-revalidate` → Always check server before showing page
- `Pragma: no-cache` → For older browsers (IE support)
- `Expires: 0` → Page expired immediately

**Result:** Clicking back button after login re-checks server → redirects to dashboard.

---

### Issue 3: "Invalid username or password" Not Showing
**Root Cause:** Same as Issue 1 - expired CSRF token prevents form submission.

**Solution:** Silent token refresh (already implemented).

---

## 📊 Defense Strategy (For Student Project)

### What Professors Will Test:

**Test 1: Normal Login Flow**
✅ Login works
✅ Dashboard loads
✅ Logout works

**Test 2: Wrong Credentials**
✅ Shows "Invalid username or password"
✅ Doesn't crash with 419 error

**Test 3: Back Button**
✅ After login, back button → redirects to dashboard
✅ Doesn't show login page

**Test 4: Session Security**
✅ After logout, can't access dashboard
✅ Direct URL access blocked

**Test 5: Long Session**
❓ "What if I leave it open overnight?"
✅ Answer: "CSRF token auto-refreshes every 60 minutes silently"

---

## 🏭 Production Strategy (For Real Clients)

### Current Settings (Good for Defense):
```env
SESSION_LIFETIME=120        # 2 hours
SESSION_DRIVER=database     # Persists across server restarts
QUEUE_CONNECTION=sync       # Immediate processing
```

### Recommended Production Settings:

```env
# Session Management
SESSION_LIFETIME=480        # 8 hours for admin work
SESSION_DRIVER=redis        # Faster than database
SESSION_EXPIRE_ON_CLOSE=false

# Queue System
QUEUE_CONNECTION=database   # Or redis for better performance

# Security Headers (add to .env)
SECURE_COOKIES=true         # HTTPS only (if you have SSL)
SAME_SITE_COOKIES=strict    # Prevent CSRF attacks
```

### Additional Production Features to Add Later:

**1. "Remember Me" Functionality**
- Already supported: `Auth::attempt($credentials, $request->boolean('remember'))`
- Add checkbox to login form
- Extends session to 2 weeks

**2. Auto-Logout Warning (Dashboard)**
```javascript
// Show warning 5 minutes before session expires
setTimeout(() => {
    if (confirm('Your session will expire in 5 minutes. Stay logged in?')) {
        fetch('/keep-alive'); // Ping server to refresh session
    }
}, (SESSION_LIFETIME - 5) * 60 * 1000);
```

**3. Activity Logging**
- Log every login/logout with IP address
- Track failed login attempts
- Alert admin after 5 failed attempts

**4. Two-Factor Authentication (2FA)**
- SMS OTP on login (you already have SMS system!)
- Google Authenticator integration

**5. IP Whitelisting**
- Only allow admin login from specific IP addresses
- Useful for LGU offices with static IPs

---

## 🔧 Current Implementation Summary

### ✅ What's Already Implemented:

**Login Page (`login.blade.php`):**
- ✅ Silent CSRF token refresh (every 60 min)
- ✅ Form double-submit protection
- ✅ Old username preservation on error
- ✅ Responsive design

**AuthController:**
- ✅ Redirect logged-in users away from login
- ✅ Cache prevention headers
- ✅ Session regeneration on login (prevents session fixation)
- ✅ Proper logout with session invalidation

**Error Handling:**
- ✅ Custom 419 error page with clear explanation
- ✅ User-friendly error messages

**Middleware:**
- ✅ AdminAuth middleware for protected routes
- ✅ CSRF protection on all POST requests

---

## 📝 Defense Talking Points

**When Professor Asks About Security:**

**Q: "How do you prevent CSRF attacks?"**
A: "Every form includes a CSRF token that Laravel validates. The token is unique per session and expires after 2 hours. We also implemented silent token refresh on the login page to prevent expiration issues."

**Q: "What if someone leaves the page open?"**
A: "The login page automatically refreshes the CSRF token every 60 minutes in the background, so users can leave it open without getting 419 errors. For the dashboard, sessions expire after 2 hours of inactivity, which is configurable."

**Q: "What about the back button after login?"**
A: "We set cache-control headers to prevent browsers from caching the login page. If a user clicks back after logging in, the browser re-checks the server, and we redirect them to the dashboard since they're already authenticated."

**Q: "How do you handle concurrent sessions?"**
A: "Sessions are stored in the database, so if an admin logs in from a different device, both sessions remain valid. For production, we could implement a 'force logout other devices' feature if the client requires single-session enforcement."

**Q: "What about password security?"**
A: "Passwords are hashed using bcrypt (Laravel's default), which is a slow, salted hashing algorithm resistant to brute-force attacks. We also regenerate the session ID on login to prevent session fixation attacks."

---

## 🎓 For Your Groupmates

**Default Credentials:**
- Email: admin@example.com
- Password: scholarship2025
- Phone: 09171234567

**If You Get 419 Error:**
1. Clear browser cache (Ctrl+Shift+Delete)
2. Close all ScholarStreet tabs
3. Reopen in new tab
4. Try logging in again

**If You See Login After Logging In:**
- Just navigate normally (don't use back button)
- Or click any menu item to continue

**Session Timeout:**
- You'll be auto-logged out after 2 hours of inactivity
- Just log back in (no data lost)

---

## 🚀 Future Enhancements (Post-Defense)

### For Real LGU Deployment:

1. **Activity Dashboard**
   - Show recent logins
   - Failed login attempts
   - User activity timeline

2. **Email Notifications**
   - New login from unknown device
   - Password changed
   - Account locked after failed attempts

3. **Rate Limiting**
   - Max 5 login attempts per 15 minutes
   - Temporary IP ban after 10 failed attempts

4. **Session Management Dashboard**
   - View all active sessions
   - Force logout specific devices
   - "Logout all other devices" button

5. **Audit Trail**
   - Log all CRUD operations
   - "Who changed what, when"
   - Export audit logs for compliance

---

## 📚 References

- [Laravel CSRF Protection](https://laravel.com/docs/11.x/csrf)
- [Session Configuration](https://laravel.com/docs/11.x/session)
- [OWASP CSRF Guide](https://owasp.org/www-community/attacks/csrf)

---

**Last Updated:** November 4, 2025  
**System:** ScholarStreet v1.0  
**Framework:** Laravel 12.31.1
