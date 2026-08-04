# Innovation Hub

A web platform for the Makueni Innovation Centre (MIC), a Makueni County Government initiative supporting innovation, incubation, and community learning programs.

## Features

- **User accounts** — registration, login, password reset (with email delivery via SMTP)
- **Admin dashboard** — role-based access for admins and super admins
- **News & events** — publish updates, manage a photo gallery
- **Room/venue booking** — book studio and training rooms, track booking status
- **Class registration** — register for classes, view class notes and certificates
- **Feedback system** — collect and manage user feedback
- **SMS notifications** — automated SMS alerts for bookings/updates

## Tech Stack

- PHP (vanilla)
- MySQL
- PHPMailer (for SMTP email)
- HTML/CSS/JavaScript
- XAMPP (local development environment)

## Setup

1. Clone the repo into your XAMPP `htdocs` folder:
   ```
   git clone https://github.com/WanjikuPurity/innovation_hub.git
   ```
2. Start Apache and MySQL via XAMPP.
3. Import the database (add your `.sql` file name here once you have one).
4. Copy `config/mail_config.example.php` to `config/mail_config.php` and fill in your own SMTP credentials:
   ```php
   define('SMTP_USERNAME', 'your-email@gmail.com');
   define('SMTP_PASSWORD', 'your-app-password');
   ```
5. Visit `http://localhost/innovation_hub` in your browser.

## Project Structure

```
innovation_hub/
├── admin/          # Admin dashboard & management pages
├── ajiry/          # Booking-related scripts
├── assets/         # CSS, JS, images
├── config/         # Database, mail, and SMS configuration
├── includes/       # Shared components (header, footer, auth, functions)
├── PHPMailer/       # Email sending library
├── user/           # User-facing dashboard pages
└── index.php       # Entry point
```

## Note

`config/mail_config.php` is excluded from this repo for security — see `config/mail_config.example.php` for the required format.
