# Quick Testing Guide

## How to Test the New Features

### 1. Testing Product Listing Performance ⚡

**Steps:**
1. Open your browser and navigate to: `http://127.0.0.1:8000`
2. Observe the product listing page load time
3. Scroll down to trigger infinite scroll
4. Notice faster loading with optimized queries

**What to Check:**
- Products load quickly without delays
- Infinite scroll works smoothly
- No lag when scrolling through products
- Category filtering is responsive

---

### 2. Testing "Buy Now" Button 🛒

**Steps:**
1. Navigate to any product detail page (click on a product)
2. Look for the **"Buy Now"** button (orange/coral color with lightning icon)
3. It should be positioned next to the "Add to Cart" button
4. **Important:** You must be logged in to use this feature

**Test Flow:**
```
Product Detail Page
    ↓
Click "Buy Now"
    ↓
(If not logged in) → Redirect to Login
    ↓
(If logged in) → Cart cleared, product added
    ↓
Redirect to Checkout Page
```

**What to Check:**
- ✅ "Buy Now" button is visible and styled correctly
- ✅ Button has lightning icon
- ✅ Clicking redirects to checkout (when logged in)
- ✅ Only selected product appears in checkout
- ✅ Previous cart items are cleared

---

### 3. Testing Address Management 📍

#### Test Case A: First-Time User (No Saved Addresses)

**Steps:**
1. Login as a new user (or user with no saved addresses)
2. Add a product to cart and proceed to checkout
3. You should see:
   - No address dropdown (since no saved addresses)
   - Empty shipping information form
   - Checkbox: "Save this address for future orders"

4. Fill in the shipping information:
   - Full Name
   - Email
   - Mobile Number
   - Shipping Address
   - Postal Code
   - City

5. **Check the "Save this address" checkbox**
6. Complete the payment (use Razorpay test mode)
7. After successful payment, the address should be saved

**What to Check:**
- ✅ Form fields are empty initially
- ✅ "Save address" checkbox is visible
- ✅ Address is saved after successful payment

---

#### Test Case B: Returning User (With Saved Addresses)

**Steps:**
1. Login as a user who has saved addresses (from Test Case A)
2. Add a product to cart and proceed to checkout
3. You should see:
   - **Address dropdown** at the top
   - Default address pre-selected
   - Form fields auto-filled with default address
   - No "Save address" checkbox (using existing address)

4. Test the dropdown:
   - Click the dropdown
   - You should see all saved addresses
   - Default address shows "(Default)" label
   - "-- Enter New Address --" option at the top

5. Select different address from dropdown:
   - Form should auto-fill with selected address

6. Select "-- Enter New Address --":
   - Form fields should clear
   - "Save address" checkbox should appear

**What to Check:**
- ✅ Address dropdown appears
- ✅ Default address is pre-selected
- ✅ Form auto-fills when address is selected
- ✅ Can switch between saved addresses
- ✅ Can enter new address
- ✅ "Save address" checkbox appears only for new addresses

---

## Quick Test Commands

### Check if migration ran successfully:
```bash
php artisan migrate:status
```

### Check database for user_addresses table:
```bash
php artisan tinker
>>> Schema::hasTable('user_addresses')
# Should return: true
```

### Create a test user with address (optional):
```bash
php artisan tinker
>>> $user = User::find(1); // or your user ID
>>> $user->addresses()->create([
    'name' => 'John Doe',
    'mobile' => '1234567890',
    'address' => '123 Main Street, Apartment 4B',
    'city' => 'New York',
    'state' => 'NY',
    'postal_code' => '10001',
    'country' => 'India',
    'is_default' => true
]);
```

---

## Expected Results Summary

### ✅ Product Listing:
- Faster load times
- Smooth infinite scroll
- Optimized database queries

### ✅ Buy Now Feature:
- Visible "Buy Now" button on product detail page
- Direct checkout (bypasses cart page)
- Requires user login
- Clears cart and adds only selected product

### ✅ Address Management:
- **First-time users**: Can save address for future use
- **Returning users**: Can select from saved addresses
- Default address auto-selected
- Can add new addresses anytime
- Addresses persist across sessions

---

## Troubleshooting

### Issue: "Buy Now" button not visible
**Solution:** Clear browser cache and reload page

### Issue: Address dropdown not showing
**Solution:** Make sure user has at least one saved address

### Issue: Form not auto-filling
**Solution:** Check browser console for JavaScript errors

### Issue: Address not saving
**Solution:** 
1. Check if "Save address" checkbox is checked
2. Verify migration ran successfully
3. Check database for user_addresses table

---

## Browser Compatibility

Tested and working on:
- ✅ Chrome (latest)
- ✅ Firefox (latest)
- ✅ Safari (latest)
- ✅ Edge (latest)

---

## Mobile Testing

All features are mobile-responsive:
- Product listing: Grid adapts to screen size
- Buy Now button: Stacks vertically on mobile
- Address form: Single column layout on mobile
- Dropdown: Touch-friendly on mobile devices

---

## Need Help?

If you encounter any issues:
1. Check browser console for errors
2. Verify all migrations are run
3. Clear application cache: `php artisan cache:clear`
4. Check Laravel logs: `storage/logs/laravel.log`

---

**Happy Testing! 🚀**
