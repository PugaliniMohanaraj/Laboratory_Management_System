# Laboratory Booking System

A web-based Laboratory Booking System developed using PHP and MySQL. This system enables students and staff to request laboratory bookings and equipment usage, while Lab Technical Officers (Lab TO) and Admins can approve or reject requests. The system also provides reports and scheduling features.

## Features

- User role management (Admin, Lab TO, Students, Instructors)
- Lab booking requests with approval workflow
- Equipment usage logging and approval
- View reports of lab usage and booking schedules
- Professional responsive UI with role-based dashboards
- Email notifications (optional, can be integrated)
- Secure session management and access control

## Technologies Used

- PHP
- MySQL
- Bootstrap 5
- JavaScript
- Apache / XAMPP

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/yourusername/Laboratory_Booking_System.git
   ```

2. Place the project in your XAMPP `htdocs` folder.

3. Import `sql/lab_booking.sql` into MySQL.

4. Configure database connection in `db.php`.

5. Start Apache and MySQL, then open:

   ```
   http://localhost/Laboratory_Booking_System/login.php
   ```

## UI Design

The application uses the **LabSync Engineering** design system (`css/app.css`) with **Light** and **Dark** themes:

- Toggle theme via the **moon/sun button** in the top bar, **sidebar theme buttons**, or **Help & Settings**
- Theme preference is saved in your browser and applies to login, dashboards, and all inner pages
- Dark teal login/register screens with centered card layout
- Playfair Display + Inter typography
- Light blue sidebar navigation with dark teal accents on dashboards

## Default Login Credentials

| Username   | Password | Role       |
|------------|----------|------------|
| admin      | 12345    | Admin      |
| instructor | 12345    | Instructor |
| labto      | 12345    | Lab TO     |
| student    | 12345    | Student    |
