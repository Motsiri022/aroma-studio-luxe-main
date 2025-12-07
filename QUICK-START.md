# Quick Start Guide - Admin Setup

## Step 1: Create Admin User

### Option A: Using phpMyAdmin (Recommended)

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Click on `aroma_studio` database
3. Click the "SQL" tab
4. Copy and paste this SQL:

```sql
-- If you already have a user account, use this (replace the email):
UPDATE users SET is_admin = 1 WHERE email = 'youremail@example.com';

-- OR create a new admin account:
INSERT INTO users (first_name, last_name, email, password, is_admin, created_at)
VALUES (
    'Admin',
    'User',
    'admin@thearomastudio.co.za',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    1,
    NOW()
);
```

5. Click "Go"

### Option B: Register and Manually Update

1. Go to: `http://localhost/aroma-studio-luxe-main/register.php`
2. Create a new account
3. In phpMyAdmin, go to `aroma_studio` database > `users` table
4. Find your user and change `is_admin` from `0` to `1`
5. Click "Go"

## Step 2: Login as Admin

1. Go to: `http://localhost/aroma-studio-luxe-main/login.php`

2. **If you created new admin account:**
   - Email: `admin@thearomastudio.co.za`
   - Password: `Admin@123`

3. **If you updated existing account:**
   - Use your existing email and password

## Step 3: Access Admin Dashboard

After logging in:

1. Click on the user icon in top navigation
2. You'll be taken to your profile
3. In the sidebar, you should see "Admin Panel" link
4. Click "Admin Panel"

OR go directly to: `http://localhost/aroma-studio-luxe-main/admin/dashboard.php`

## Step 4: Verify Everything Works

### Test Policy Pages:
- Click on "Privacy Policy" in footer
- Click on "Refund Policy" in footer
- Click on "Shipping Policy" in footer

All three should load without 404 errors.

### Test Checkout Login Requirement:
1. Logout (click user icon > Logout)
2. Try to go to: `http://localhost/aroma-studio-luxe-main/checkout.php`
3. You should be automatically redirected to login page

### Test Admin Dashboard:
1. Login with admin account
2. Visit: `http://localhost/aroma-studio-luxe-main/admin/dashboard.php`
3. You should see:
   - Statistics (total products, orders, revenue)
   - Recent orders
   - Low stock alerts
4. Try the navigation:
   - Products - Add, edit, delete products
   - Orders - View and update order status

## Troubleshooting

### Policy Pages Still Show 404?

**Clear your browser cache:**
- Chrome/Edge: Press `Ctrl + Shift + Delete`
- Firefox: Press `Ctrl + Shift + Delete`
- Or try in Incognito/Private mode

**Restart Apache:**
- Open XAMPP/WAMP control panel
- Stop Apache
- Start Apache

**Check the URL:**
Make sure you're using:
`http://localhost/aroma-studio-luxe-main/privacy-policy.php`

NOT:
`http://localhost/privacy-policy.php`

### Checkout Still Allows Access Without Login?

**Clear browser cache and cookies:**
1. Clear all browsing data
2. Close browser completely
3. Restart browser
4. Try again

**Verify the file was updated:**
1. Open `checkout.php` in your editor
2. Line 5 should have: `requireLogin();`
3. If not, the file didn't save properly

**Test session system:**
Visit: `http://localhost/aroma-studio-luxe-main/test-session.php`

This will show if sessions are working correctly.

### Can't See Admin Panel Link?

**Check if user is admin:**
1. Go to phpMyAdmin
2. Select `aroma_studio` database
3. Click on `users` table
4. Find your user
5. Make sure `is_admin` column is `1` (not `0`)

**Clear session:**
1. Logout
2. Clear cookies
3. Login again

## Need More Help?

See the full `TROUBLESHOOTING.md` file for detailed debugging steps.
