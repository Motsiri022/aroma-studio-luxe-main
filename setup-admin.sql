-- SQL Script to set an existing user as admin or create a new admin user
-- Run this in phpMyAdmin or MySQL command line

-- Option 1: Update an existing user to be an admin
-- Replace 'user@example.com' with the email of the user you want to make admin
UPDATE users SET is_admin = 1 WHERE email = 'user@example.com';

-- Option 2: Create a new admin user
-- Username: admin@thearomastudio.co.za
-- Password: Admin@123
-- (Change the password after first login!)
INSERT INTO users (first_name, last_name, email, password, is_admin, created_at)
VALUES (
    'Admin',
    'User',
    'admin@thearomastudio.co.za',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- Password: Admin@123
    1,
    NOW()
);

-- Verify the admin user was created/updated
SELECT id, first_name, last_name, email, is_admin FROM users WHERE is_admin = 1;
