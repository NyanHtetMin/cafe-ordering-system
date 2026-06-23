# Online Cafe Ordering (Mei Cafe)

A web-based cafe ordering system built with PHP and MySQL. Customers can browse the menu, add items to a cart, place orders, and manage their profile. Admins can manage menu items, categories, orders, users, and site settings from a separate dashboard.

## Features

### Customer
- Browse cafe menu by category
- Search menu items
- Add items to cart and checkout
- View order history and order status
- User registration and profile management
- Contact page

### Admin
- Dashboard overview
- Manage menu items and categories
- Manage orders and order status
- Manage registered users
- Manage site details and contact messages

## Tech Stack

- **Frontend:** HTML, CSS, Bootstrap 4, JavaScript
- **Backend:** PHP
- **Database:** MySQL / MariaDB
- **Server:** XAMPP (Apache + MySQL)

## Requirements

- [XAMPP](https://www.apachefriends.org/) (or any Apache + PHP + MySQL stack)
- PHP 7.4+ (tested with PHP 8.2)
- MySQL / MariaDB

## Installation

1. **Clone or copy the project** into your XAMPP `htdocs` folder:
   ```
   c:\xampp\htdocs\OnlineCafeOrdering
   ```

2. **Start XAMPP** and run **Apache** and **MySQL**.

3. **Create the database:**
   - Open [phpMyAdmin](http://localhost/phpmyadmin)
   - Import the SQL file: `cafe (2).sql`
   - This creates the `cafe` database with all required tables and sample data

4. **Database configuration** (if needed):

   Default settings in `partials/_dbconnect.php` and `admin/partials/_dbconnect.php`:

   | Setting  | Value      |
   |----------|------------|
   | Server   | localhost  |
   | Username | root       |
   | Password | (empty)    |
   | Database | cafe       |

5. **Open the application in your browser:**
   - Customer site: [http://localhost/OnlineCafeOrdering/](http://localhost/OnlineCafeOrdering/)
   - Admin panel: [http://localhost/OnlineCafeOrdering/admin/login.php](http://localhost/OnlineCafeOrdering/admin/login.php)

## Demo Account

Use this admin account to test the system after setup.

| Field    | Value            |
|----------|------------------|
| Role     | Admin            |
| Username | John doe         |
| Password | 447nhm490586     |
| Login    | [Admin Login](http://localhost/OnlineCafeOrdering/admin/login.php) |

> **Note:** If this account is not in your database yet, create it through the admin user management panel. Admin accounts must have `userType = 1` in the `users` table.

## Project Structure

```
OnlineCafeOrdering/
├── admin/                 # Admin dashboard
│   ├── login.php          # Admin login page
│   ├── index.php          # Admin main layout
│   └── partials/          # Admin backend logic
├── assets/                # CSS, JS, vendor libraries
├── img/                   # Images and icons
├── partials/              # Shared components (nav, login, cart, etc.)
├── index.php              # Home page
├── menu.php               # Menu listing
├── viewCart.php           # Shopping cart
├── viewOrder.php          # Order history
├── contact.php            # Contact page
├── cafe (2).sql           # Database dump
└── README.md
```

## Usage

1. **Customer:** Open the home page, log in or sign up, browse the menu, add items to your cart, and place an order.
2. **Admin:** Log in at the admin panel to manage menu items, categories, orders, users, and site settings.

## Security Notice

The demo admin credentials above are for **local development and testing only**. Do not use these passwords in production. Change all default passwords before deploying the application publicly.

## License

This project is for educational purposes.
