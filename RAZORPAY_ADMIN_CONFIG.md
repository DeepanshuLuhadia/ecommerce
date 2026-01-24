# Razorpay Admin Configuration - Implementation Guide

## Overview

Razorpay payment gateway can now be configured from the admin panel, similar to Shiprocket. The system will use admin panel settings when enabled, otherwise it falls back to `.env` configuration.

---

## Features Implemented

### ✅ Admin Panel Configuration
- Configure Razorpay Key ID and Secret from admin panel
- Toggle between admin config and .env settings
- Test mode support for development/testing
- Test connection button to verify credentials

### ✅ Fallback Mechanism
- If admin config is disabled, system uses `.env` values
- Seamless switching between configurations
- No code changes required for switching

---

## How It Works

### Configuration Priority:
```
1. Check if "Use Admin Panel Configuration" is enabled
   ↓
2. If YES → Use admin panel Razorpay settings
   ↓
3. If NO → Use .env Razorpay settings (default)
```

---

## Admin Panel Setup

### Step 1: Access Settings
1. Login to admin panel: `http://your-domain.com/admin`
2. Navigate to **Settings** page (gear icon in sidebar)

### Step 2: Configure Razorpay
1. Scroll to **Payment Settings** section
2. Find **Razorpay Configuration** subsection
3. Enable **"Use Admin Panel Configuration"** toggle

### Step 3: Enter Credentials
Once enabled, you'll see:
- **Razorpay Key ID**: Your API Key ID from Razorpay Dashboard
- **Razorpay Secret Key**: Your API Secret Key (masked input)
- **Test Mode**: Toggle for test/production mode

### Step 4: Test Connection
1. Enter your Razorpay credentials
2. Click **"Test Razorpay Connection"** button
3. Wait for success/failure notification
4. If successful, click **"Save Settings"**

---

## Getting Razorpay Credentials

### For Test Mode (Development):
1. Go to [Razorpay Dashboard](https://dashboard.razorpay.com/)
2. Login to your account
3. Navigate to **Settings** → **API Keys**
4. Under **Test Mode**, click **"Generate Test Key"**
5. Copy **Key ID** and **Key Secret**

### For Production Mode:
1. Complete KYC verification on Razorpay
2. Activate your account
3. Navigate to **Settings** → **API Keys**
4. Switch to **Live Mode**
5. Click **"Generate Live Key"**
6. Copy **Key ID** and **Key Secret**

⚠️ **Important**: Never share your Secret Key publicly!

---

## .env Configuration (Fallback)

If you prefer to use `.env` configuration, add these variables:

```env
RAZORPAY_KEY=your_razorpay_key_id
RAZORPAY_SECRET=your_razorpay_secret_key
RAZORPAY_TEST_MODE=true
```

Then in admin panel:
- Keep **"Use Admin Panel Configuration"** toggle **OFF**
- System will automatically use `.env` values

---

## Technical Implementation

### Files Created:
1. **`/app/Services/RazorpayService.php`**
   - Handles dynamic credential loading
   - Provides test connection functionality
   - Manages fallback to .env

### Files Modified:
1. **`/app/Filament/Pages/Settings.php`**
   - Added Razorpay configuration section
   - Added test connection method

2. **`/app/Livewire/CheckoutPage.php`**
   - Updated to use RazorpayService
   - Dynamic credential loading

3. **`/config/services.php`**
   - Added default .env values

4. **`/resources/views/livewire/checkout-page.blade.php`**
   - Updated to use RazorpayService for key

5. **`/resources/views/filament/pages/settings.blade.php`**
   - Added test connection button

---

## Usage in Code

### Getting Razorpay Credentials:
```php
use App\Services\RazorpayService;

// Get Key ID
$key = RazorpayService::getKey();

// Get Secret Key
$secret = RazorpayService::getSecret();

// Check if test mode
$isTestMode = RazorpayService::isTestMode();

// Get all config at once
$config = RazorpayService::getConfig();
// Returns: ['key' => '...', 'secret' => '...', 'test_mode' => true/false]
```

### Creating Razorpay Order:
```php
use App\Services\RazorpayService;
use Razorpay\Api\Api;

$config = RazorpayService::getConfig();
$api = new Api($config['key'], $config['secret']);

$order = $api->order->create([
    'receipt' => 'order_' . time(),
    'amount' => 50000, // Amount in paise (500.00 INR)
    'currency' => 'INR',
]);
```

---

## Testing

### Test Connection Feature:
1. Enter Razorpay credentials in admin panel
2. Click **"Test Razorpay Connection"** button
3. System will verify credentials with Razorpay API
4. Success message confirms credentials are valid
5. Error message shows what went wrong

### Test Payment Flow:
1. Enable **Test Mode** in admin panel
2. Use Razorpay test cards for payments:
   - Card: `4111 1111 1111 1111`
   - CVV: Any 3 digits
   - Expiry: Any future date
3. Complete test payment
4. Verify order creation

---

## Security Best Practices

### ✅ DO:
- Use test mode for development
- Store production keys securely
- Use admin panel for easy credential rotation
- Test connection before going live
- Enable HTTPS in production

### ❌ DON'T:
- Commit `.env` file to version control
- Share secret keys publicly
- Use production keys in development
- Store keys in frontend code

---

## Troubleshooting

### Issue: "Connection Failed" when testing
**Solutions:**
1. Verify Key ID and Secret are correct
2. Check if keys are for correct mode (test/live)
3. Ensure internet connection is active
4. Verify Razorpay account is active

### Issue: Payment fails on checkout
**Solutions:**
1. Check if correct mode is selected
2. Verify credentials are saved
3. Check browser console for errors
4. Ensure Razorpay script is loaded

### Issue: Admin config not working
**Solutions:**
1. Clear application cache: `php artisan cache:clear`
2. Clear config cache: `php artisan config:clear`
3. Verify "Use Admin Panel Configuration" is enabled
4. Check database `settings` table for saved values

---

## Database Structure

### Settings Table:
```
key: razorpay_use_admin_config
value: true/false

key: razorpay_key
value: rzp_test_xxxxx or rzp_live_xxxxx

key: razorpay_secret
value: your_secret_key

key: razorpay_test_mode
value: true/false
```

---

## Migration from .env to Admin Panel

### Step-by-Step:
1. Note your current `.env` Razorpay credentials
2. Login to admin panel
3. Go to Settings → Payment Settings
4. Enable "Use Admin Panel Configuration"
5. Enter your Razorpay credentials
6. Click "Test Razorpay Connection"
7. If successful, click "Save Settings"
8. Test a payment to confirm
9. (Optional) Remove Razorpay keys from `.env`

---

## Switching Between Configurations

### To Use Admin Panel Config:
1. Go to Settings
2. Enable "Use Admin Panel Configuration"
3. Enter credentials
4. Save

### To Use .env Config:
1. Go to Settings
2. Disable "Use Admin Panel Configuration"
3. Save
4. Ensure `.env` has Razorpay credentials

---

## Production Deployment Checklist

- [ ] Switch to Live Mode in admin panel
- [ ] Enter production Razorpay credentials
- [ ] Test connection with live keys
- [ ] Disable test mode
- [ ] Test with real payment (small amount)
- [ ] Verify order creation
- [ ] Enable HTTPS
- [ ] Monitor payment logs

---

## Support

### Razorpay Documentation:
- [API Documentation](https://razorpay.com/docs/api/)
- [Payment Gateway Integration](https://razorpay.com/docs/payment-gateway/)
- [Test Cards](https://razorpay.com/docs/payments/payments/test-card-details/)

### Common Razorpay Errors:
- `BAD_REQUEST_ERROR`: Invalid credentials or parameters
- `GATEWAY_ERROR`: Razorpay service issue
- `SERVER_ERROR`: Server-side issue

---

**Implementation Date**: January 19, 2026
**Status**: ✅ Complete and Ready for Use
