# PHP Login System

A modern PHP login system with user registration, secure login, password reset functionality, and a welcome dashboard. Built with a clean green theme and responsive design.

## Installation & Setup

Begin by installing PHP and MySQL on your system. Place this project in your web server root directory, for example `c:/xampp/htdocs/php-login-system`.

Create the database and users table using the SQL commands below:

```sql
CREATE DATABASE login CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE login;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  reset_token VARCHAR(255) DEFAULT NULL,
  reset_expires_at DATETIME DEFAULT NULL
);
```

If your database credentials differ from the defaults, update `config.php` with your actual host, database name, username, and password.

Install Composer dependencies by running the following command in the project directory:

```bash
cd c:/xampp/htdocs/php-login-system
composer install
```

## Dependencies & Requirements

The `vendor/` directory is required because the application uses Composer autoload in `config.php`. This allows the project to load the PHPMailer library for email functionality.

PHPMailer is included as a dependency in `composer.json` and is used to send password reset emails via Gmail SMTP. The email feature allows users who forget their password to request a reset link, which is sent securely to their registered email address.

If you do not need the email and password reset features, you can simplify the project by removing the following files and folders:
- `forgot_password.php` - Password reset request page
- `reset_password.php` - Password reset form page
- `test_smtp.php` - SMTP connection tester
- `vendor/` directory - Composer dependencies
- Remove the `phpmailer/phpmailer` requirement from `composer.json`

To disable Composer entirely, remove the `require_once __DIR__ . '/vendor/autoload.php';` line from `config.php`.

## Theme & Design

The application uses a modern green color scheme for a fresh and professional appearance. The color palette is as follows:

- Primary Color: `#10B981` - Used for main buttons and interactive elements
- Secondary Color: `#059669` - Used for hover states and accents
- Background: `#F0FDF4` - Light green background for the entire application
- Text Color: `#14532D` - Dark green for readable text
- Accent Color: `#6EE7B7` - Highlight accent for special elements

## Configuration Notes

The password reset feature is configured to use Gmail SMTP by default. You need to set up valid SMTP credentials in `config.php`. Update the following variables:

- `$smtpHost` - SMTP server address (default: smtp.gmail.com)
- `$smtpUsername` - Your Gmail address
- `$smtpPassword` - Your Gmail app-specific password (not your regular password)
- `$smtpPort` - SMTP port (default: 587 for TLS)
- `$mailFrom` - The sender email address
- `$mailFromName` - The sender display name

For Gmail, you will need to generate an app-specific password rather than using your account password directly. This is a security feature that prevents storing your main account password in the code.

## Running the Application

Start your XAMPP server to activate Apache and MySQL. Then open your browser and navigate to `login.php` or `register.php` to begin using the system.

New users can register by filling in their full name, email, username, and password on the registration page. Existing users can log in with their username or email address. The welcome page appears after successful login, and users can log out from there to return to the login page.
