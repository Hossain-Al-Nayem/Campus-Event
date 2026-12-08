# Campus Event Registration System

Stack: HTML, CSS, JavaScript, PHP (PDO), MySQL.

## Setup
1. Start Apache and MySQL (e.g. XAMPP).
2. Copy this folder to `htdocs/campus-events`.
3. Import `database.sql` in phpMyAdmin (or `mysql -u root < database.sql`).
4. Edit credentials in `db.php` if needed.
5. Open http://localhost/campus-events/

## Admin panel
URL: http://localhost/campus-events/admin/login.php
Default login: username `admin`, password `admin123`
(To change the password, generate a new hash with `password_hash()` and update the `admins` table.)
