<?php

/*
 * db.php — Database connection
 * Requires XAMPP (Apache + MySQL) to be running.
 * If XAMPP is off, the site cannot connect to the database.
 * See README_XAMPP.txt for the solution.
 */

$conn = new mysqli(
    "127.0.0.1",
    "root",
    "",
    "hotel_db",
    3307        // default MySQL port; change to 3307 if you changed it in XAMPP
);

if ($conn->connect_error) {
    die("
    <!DOCTYPE html><html><head>
    <title>Database Error</title>
    <style>
        body{font-family:Arial,sans-serif;background:#111;color:white;display:flex;
        justify-content:center;align-items:center;height:100vh;margin:0;}
        .box{background:#1a1a1a;border:2px solid gold;padding:40px;border-radius:15px;text-align:center;max-width:500px;}
        h2{color:gold;} p{color:#ccc;line-height:1.8;} code{background:#333;padding:4px 8px;border-radius:5px;color:#ffd700;}
    </style></head><body>
    <div class='box'>
        <h2>⚠️ Database Not Connected</h2>
        <p>Could not connect to MySQL.<br>
        Please make sure <strong>XAMPP is running</strong> with both
        <code>Apache</code> and <code>MySQL</code> turned ON.</p>
        <p>Error: " . htmlspecialchars($conn->connect_error) . "</p>
    </div></body></html>");
}

?>
