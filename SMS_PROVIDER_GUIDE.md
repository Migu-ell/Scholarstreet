# SMS Provider Configuration Guide

## Quick Switch Guide

To switch SMS providers, simply edit the `.env` file and change the `SMS_PROVIDER` value:

```env
SMS_PROVIDER=semaphore
```

### Available Options:

#### 1. **Semaphore (Recommended for Production)**
```env
SMS_PROVIDER=semaphore
```
- ✅ Reliable delivery to all PH carriers
- ✅ Custom sender name "ScholarStreet"
- ✅ Professional appearance
- 💰 Cost: ₱2.50 per SMS (₱560 minimum load = 224 SMS)
- ⏱️ Sender name approval: 1-3 business days
- 📊 Check balance: https://semaphore.co/account

**Setup:**
1. Load ₱560 to Semaphore account
2. Register sender name "ScholarStreet" 
3. Wait for approval (1-3 days)
4. Set `SMS_PROVIDER=semaphore` in .env

---

#### 2. **Movider (Backup/Testing)**
```env
SMS_PROVIDER=movider
```
- ✅ Very cheap ($0.0065 per SMS)
- ⚠️ Fixed sender ID "GC-OTP"
- ⚠️ May not deliver to some numbers/carriers
- ⚠️ Free trial has delivery limitations
- 💰 Cost: $0.0065 per SMS (~₱0.37)
- 📊 Check balance: https://movider.co/dashboard

**Best for:**
- Testing during development
- Backup if Semaphore fails

---

#### 3. **Android SMS Gateway (Emergency Only)**
```env
SMS_PROVIDER=android
```
- ✅ Completely FREE
- ✅ Unlimited sending
- ❌ Sender shows as your phone number (unprofessional)
- ❌ Requires Android app running 24/7
- ❌ Phone must have network connection
- ⚠️ Your professor rejected this option

**Setup:**
1. Install Android SMS Gateway app on your phone
2. Keep app running and phone connected to internet
3. Set `SMS_PROVIDER=android` in .env

**Best for:**
- Emergency backup only
- Personal testing

---

#### 4. **Both (Automatic Fallback)**
```env
SMS_PROVIDER=both
```
- Tries **Semaphore first**
- Falls back to **Movider** if Semaphore fails
- Best for maximum reliability

---

## Current Configuration

Your current setup (recommended for defense):
```env
SMS_PROVIDER=semaphore
SEMAPHORE_API_KEY=your_semaphore_api_key_here
SEMAPHORE_SENDER_NAME=ScholarStreet

# Backup provider
MOVIDER_API_KEY=your_movider_api_key_here
MOVIDER_API_SECRET=your_movider_api_secret_here
```

---

## Emergency Switch Scenarios

### Scenario 1: Semaphore is down during defense
**Quick fix:**
```env
SMS_PROVIDER=movider
```
- Restart server: `php artisan serve`
- SMS will use Movider backup

### Scenario 2: Both paid services fail
**Emergency fallback:**
```env
SMS_PROVIDER=android
```
- Make sure Android SMS Gateway app is running
- Explain to professor this is emergency backup

### Scenario 3: Want maximum reliability
**Use both:**
```env
SMS_PROVIDER=both
```
- Tries Semaphore first
- Automatically falls back to Movider if needed

---

## Testing After Switch

After changing `SMS_PROVIDER`, test it:

1. **Clear cache:**
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

2. **Test SMS from Notifications page:**
   - Go to Compose Notification
   - Send test SMS to your number
   - Verify delivery

3. **Check logs:**
   ```bash
   Get-Content storage/logs/laravel.log -Tail 50
   ```
   - Look for "SMS sent successfully" or error messages

---

## Troubleshooting

### "SMS shows sent but not received"
- **Semaphore:** Check if sender name is approved, check account balance
- **Movider:** Free trial limitation, some carriers may block "GC-OTP"
- **Android:** Check if app is running and phone has network

### "Invalid SMS provider configured"
- Check `.env` file has correct value
- Run `php artisan config:clear`
- Restart server

### "SMS service error"
- **Semaphore:** Check API key, check account balance
- **Movider:** Check API key and secret
- **Android:** Check app URL is correct

---

## Cost Comparison

| Provider | Cost per SMS | Minimum Load | Pros | Cons |
|----------|-------------|--------------|------|------|
| **Semaphore** | ₱2.50 | ₱560 (224 SMS) | Custom sender, reliable | Expensive |
| **Movider** | $0.0065 (~₱0.37) | $1.00 (~₱56) | Very cheap | Limited free trial |
| **Android** | FREE | ₱0 | Unlimited | Unprofessional sender |

---

## Recommendation for Your Group

**Before Defense:**
1. ✅ Load ₱560 to Semaphore (split ₱186.67 per member)
2. ✅ Register sender name "ScholarStreet"
3. ✅ Use `SMS_PROVIDER=semaphore`
4. ✅ Keep Movider as backup (already configured)

**During Defense:**
- Primary: Semaphore (professional sender name)
- Backup: Movider (if Semaphore fails)
- Emergency: Android SMS Gateway (if both fail)

**After loading Semaphore:**
- Send test SMS to all group members
- Verify "ScholarStreet" appears as sender
- Check account balance before defense

---

## Quick Reference

**Switch to Semaphore:**
```bash
# Edit .env
SMS_PROVIDER=semaphore

# Clear cache
php artisan config:clear
```

**Switch to Movider:**
```bash
# Edit .env
SMS_PROVIDER=movider

# Clear cache
php artisan config:clear
```

**Switch to Both (auto-fallback):**
```bash
# Edit .env
SMS_PROVIDER=both

# Clear cache
php artisan config:clear
```

---

**Note:** Always clear config cache after changing `.env` file!
