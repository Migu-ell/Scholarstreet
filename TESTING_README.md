# Testing Utilities

This folder contains test scripts for SMS functionality.

## Available Test Scripts

### 1. `test_sms.php` - Test Semaphore SMS
Tests SMS sending via Semaphore API.

**Usage:**
```bash
php test_sms.php
```

### 2. `test_movider_sms.php` - Test Movider SMS
Tests SMS sending via Movider API.

**Usage:**
```bash
php test_movider_sms.php
```

### 3. `test_sms_debug.php` - Debug SMS Configuration
Shows current SMS provider configuration and checks credentials.

**Usage:**
```bash
php test_sms_debug.php
```

---

## When to Use

**Before Defense:**
- Run `test_sms_debug.php` to verify configuration
- Run `test_movider_sms.php` or `test_sms.php` to test actual SMS delivery
- Verify SMS received on test phone numbers

**During Testing:**
- Use these scripts to test SMS without going through the full UI
- Faster than using the notifications page

**Troubleshooting:**
- If SMS not working, run `test_sms_debug.php` first
- Check which provider is active
- Verify API keys are set

---

## Note
These test files use your actual SMS credits, so use sparingly!
