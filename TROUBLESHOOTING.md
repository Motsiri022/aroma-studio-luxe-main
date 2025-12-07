# Troubleshooting Guide

## Issue 1: Policy Pages Showing 404 Error

The policy files exist in the root directory:
- `privacy-policy.php`
- `refund-policy.php`
- `shipping-policy.php`

### Possible Causes & Solutions:

1. **Apache Server Needs Restart**
   - Stop Apache
   - Start Apache again
   - Try accessing the policy pages

2. **Browser Cache**
   - Clear your browser cache
   - Try in incognito/private mode
   - Hard refresh: Ctrl+F5 (Windows) or Cmd+Shift+R (Mac)

3. **Wrong URL**
   - Make sure you're accessing: `http://localhost/aroma-studio-luxe-main/privacy-policy.php`
   - NOT: `http://localhost/privacy-policy.php`

4. **Test Page**
   - Visit: `http://localhost/aroma-studio-luxe-main/test-session.php`
   - This will show if the files exist and test the links

## Issue 2: Checkout Allows Access Without Login

The `requireLogin()` function has been added to `checkout.php` (line 5).

### Possible Causes & Solutions:

1. **Session Not Starting**
   - Visit `test-session.php` to check session status
   - Make sure `session_start()` is called in `config.php`

2. **Browser Cache**
   - Clear browser cache
   - Try in incognito/private mode

3. **File Not Saved Properly**
   - Check if `checkout.php` line 5 has: `requireLogin();`
   - Re-upload or save the file

4. **Session Cookie Issues**
   - Clear all cookies for localhost
   - Restart browser

## Issue 3: No Admin Access / Can't Login as Admin

### Steps to Create Admin Account:

1. **Open phpMyAdmin**
   - Go to: `http://localhost/phpmyadmin`

2. **Select Database**
   - Click on `aroma_studio` database

3. **Run SQL Script**
   - Click on "SQL" tab
   - Open `setup-admin.sql` file
   - Copy and paste the SQL commands
   - Choose ONE option:
     - Option 1: Update existing user to admin (change the email)
     - Option 2: Create new admin user

4. **Default Admin Credentials (if using Option 2)**
   - Email: `admin@thearomastudio.co.za`
   - Password: `Admin@123`
   - **IMPORTANT: Change password after first login!**

5. **Login**
   - Go to: `http://localhost/aroma-studio-luxe-main/login.php`
   - Enter admin credentials
   - After login, go to profile
   - You should see "Admin Panel" link in sidebar

6. **Access Admin Dashboard**
   - Click "Admin Panel" in profile sidebar
   - Or go directly to: `http://localhost/aroma-studio-luxe-main/admin/dashboard.php`

## Testing Everything

### Test Sequence:

1. **Test Policy Pages**
   ```
   http://localhost/aroma-studio-luxe-main/privacy-policy.php
   http://localhost/aroma-studio-luxe-main/refund-policy.php
   http://localhost/aroma-studio-luxe-main/shipping-policy.php
   ```

2. **Test Session System**
   ```
   http://localhost/aroma-studio-luxe-main/test-session.php
   ```
   This should show:
   - Session started: YES
   - Is Logged In: NO (before login)
   - Policy files exist: YES for all three

3. **Test Login Requirement**
   - Make sure you're logged out
   - Try to access: `http://localhost/aroma-studio-luxe-main/checkout.php`
   - You should be redirected to login page
   - If not, check `test-session.php` output

4. **Test Admin Login**
   - Login with admin credentials
   - Visit: `http://localhost/aroma-studio-luxe-main/profile.php`
   - You should see "Admin Panel" link
   - Click it or go to: `http://localhost/aroma-studio-luxe-main/admin/dashboard.php`

## Common Issues

### Apache/MySQL Not Running
- Start XAMPP/WAMP/MAMP control panel
- Start Apache and MySQL services

### Wrong PHP Version
- Make sure PHP 7.4 or higher is installed
- Check: `php -v` in command line

### Database Not Created
- Import the database SQL file in phpMyAdmin
- Make sure `aroma_studio` database exists
- Make sure `users` table has `is_admin` column

### File Permissions (if on Mac/Linux)
```bash
chmod -R 755 /path/to/aroma-studio-luxe-main
```

## Still Having Issues?

1. Check Apache error logs
2. Check PHP error logs
3. Enable error display in `config.php` (already enabled)
4. Visit `test-session.php` and share the output
5. Check browser console for JavaScript errors
