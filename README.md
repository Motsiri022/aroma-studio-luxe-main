# The Aroma Studio - Luxury Fragrances E-commerce

A sophisticated e-commerce platform for luxury fragrances built with PHP, MySQL, Tailwind CSS, and JavaScript.

## Features

- **Product Catalog**: Browse luxury fragrances with advanced filtering and sorting
- **Shopping Cart**: Session-based cart with AJAX functionality
- **User Authentication**: Register, login, and profile management
- **Checkout System**: Complete order processing with shipping calculation
- **Admin Dashboard**: Manage products, orders, and users
- **Responsive Design**: Mobile-first approach with Tailwind CSS
- **Secure**: Password hashing, SQL injection prevention, XSS protection

## Tech Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 8.0+ (recommended for better JSON support)
- **Frontend**: HTML5, Tailwind CSS, JavaScript (ES6+)
- **Icons**: Lucide Icons
- **Fonts**: Playfair Display, Montserrat, Cormorant Garamond

## Installation

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher (MySQL 8.0+ recommended)
- Web server (Apache/Nginx)

### Setup Instructions

1. **Create Database**
   ```bash
   mysql -u root -p < database/schema.sql
   ```

2. **Configure Database Connection**
   Edit `includes/config.php` and update the database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_db_user');
   define('DB_PASS', 'your_db_password');
   define('DB_NAME', 'aroma_studio');
   ```

3. **Update Site URL**
   In `includes/config.php`, update the site URL to match your domain

4. **Access the Website**
   - Frontend: `http://your-domain.com`
   - Admin: Email: `admin@thearomastudio.co.za`, Password: `admin123`

## Database Schema

### Recommended: MySQL 8.0+

For the best experience and full JSON support for product notes, we recommend using **MySQL 8.0+**.

### Tables

- **users**: Customer and admin accounts
- **products**: Product catalog with JSON fields for fragrance notes
- **orders**: Order records
- **order_items**: Order line items
- **newsletter_subscribers**: Newsletter subscriptions

## Default Admin Credentials

- **Email**: admin@thearomastudio.co.za
- **Password**: admin123

**Important**: Change the admin password immediately after first login!

## Security Features

- Password hashing with bcrypt
- Prepared statements for SQL queries
- XSS protection with htmlspecialchars
- Session management

## Contact

- Email: info@thearomastudio.co.za
- Phone: +27 82 956 6758

---

© 2025 The Aroma Studio. "Not for the masses"
