# College Events Management System

A PHP/MySQL web application where students can browse and register for college events, make simulated payments, and get receipts. Admins manage events and registrations through a separate panel.

## Features

### Student Portal
- **Browse Events** – View all upcoming college events with details
- **Student Registration & Login** – Create an account and log in securely
- **Event Registration** – Register for available events (seat tracking included)
- **Simulated Payment** – Enter test card details to complete a simulated payment
- **Payment Receipt** – View and print a detailed receipt after registration
- **My Events** – Dashboard showing all registered events and payment status

### Admin Panel
- **Admin Login** – Secure login for administrators
- **Dashboard** – Overview with statistics (total events, students, registrations, revenue)
- **Manage Events** – Create, edit, and delete events
- **View Registrations** – See all registrations with event filter and payment status

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- A web server (Apache, Nginx, or PHP built-in server)

## Setup

1. **Clone the repository:**
   ```bash
   git clone https://github.com/mahipatel4086/college_events.git
   cd college_events
   ```

2. **Create the database:**
   ```bash
   mysql -u root -p < database.sql
   ```

3. **Configure the database connection:**

   Edit `config/database.php` or set environment variables:
   ```bash
   export DB_HOST=localhost
   export DB_NAME=college_events
   export DB_USER=root
   export DB_PASS=your_password
   ```

4. **Start the development server:**
   ```bash
   php -S localhost:8000
   ```

5. **Open in browser:**
   - Student portal: [http://localhost:8000](http://localhost:8000)
   - Admin panel: [http://localhost:8000/admin/login.php](http://localhost:8000/admin/login.php)

## Default Admin Credentials

- **Username:** `admin`
- **Password:** `admin123`

## Project Structure

```
├── config/
│   └── database.php          # Database connection & helpers
├── includes/
│   ├── header.php            # Student site header/navigation
│   └── footer.php            # Student site footer
├── admin/
│   ├── admin_header.php      # Admin panel header/sidebar
│   ├── admin_footer.php      # Admin panel footer
│   ├── login.php             # Admin login
│   ├── logout.php            # Admin logout
│   ├── index.php             # Admin dashboard
│   ├── events.php            # List all events
│   ├── add_event.php         # Add new event
│   ├── edit_event.php        # Edit existing event
│   ├── delete_event.php      # Delete event
│   └── registrations.php     # View all registrations
├── assets/
│   └── css/
│       └── style.css         # Application styles
├── index.php                 # Home page (browse events)
├── event_details.php         # Event detail page
├── event_register.php        # Register for an event
├── register.php              # Student registration
├── login.php                 # Student login
├── logout.php                # Student logout
├── payment.php               # Simulated payment page
├── receipt.php               # Payment receipt
├── my_events.php             # Student's registered events
├── database.sql              # Database schema & seed data
└── README.md
```

## Security

- **Prepared statements** – All database queries use PDO prepared statements to prevent SQL injection
- **Password hashing** – Passwords are hashed with `password_hash()` (bcrypt)
- **CSRF protection** – All forms include CSRF tokens
- **XSS prevention** – All output is escaped with `htmlspecialchars()`
- **Input validation** – All user inputs are validated and sanitized