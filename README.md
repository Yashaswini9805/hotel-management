================================================================
  LUXURY HOTEL — XAMPP SETUP & IMPORTANT NOTES
================================================================

Q: "If I turn off XAMPP (Apache + MySQL), will the site stop working?"
A: YES — and that is NORMAL. Here's why and what to do:

------------------------------------------------------------------
WHY XAMPP IS REQUIRED
------------------------------------------------------------------
This project is a PHP website that stores data (users, bookings)
in a MySQL database. Both Apache and MySQL must be ON for the
site to work because:

  • Apache  = runs the PHP files (your website engine)
  • MySQL   = stores all bookings, users, login data

If either is OFF, users will see a friendly error page instead
of crashing silently.

------------------------------------------------------------------
HOW TO START YOUR SITE (every time you open your PC)
------------------------------------------------------------------
1. Open XAMPP Control Panel
2. Click START next to Apache
3. Click START next to MySQL
4. Open browser → go to: http://localhost/hotel-management/

------------------------------------------------------------------
DATABASE SETUP (first time only)
------------------------------------------------------------------
1. Open http://localhost/phpmyadmin
2. Create a new database called:  hotel_db
3. Run this SQL (click the SQL tab):

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20),
    checkin DATE,
    checkout DATE,
    guests INT,
    rooms INT,
    room_type VARCHAR(100),
    payment_status VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Insert a default admin (username: admin, password: admin123)
INSERT INTO admins (username, password)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

------------------------------------------------------------------
ADMIN LOGIN
------------------------------------------------------------------
URL:      http://localhost/hotel-management/admin_login.php
Username: admin
Password: admin123

------------------------------------------------------------------
PORT NOTE
------------------------------------------------------------------
Default MySQL port in XAMPP is 3306.
If you changed it to 3307, update db.php line:
    $conn = new mysqli("127.0.0.1", "root", "", "hotel_db", 3307);

================================================================
