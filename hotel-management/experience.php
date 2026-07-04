<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Luxury Hotel - Experience</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="logo">✨ Luxury Hotel</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="experience.php">Experience</a>
        <?php if (isset($_SESSION['fullname'])): ?>
            <span style="color:gold;font-weight:bold;">
                Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?>!
            </span>
            <a href="profile.php" class="login-btn">My Bookings</a>
            <a href="logout.php" class="join-btn">Logout</a>
        <?php else: ?>
            <a href="login.php" class="login-btn">Login</a>
            <a href="register.php" class="join-btn">Join Now</a>
        <?php endif; ?>
    </nav>
</header>

<!-- ROOMS SECTION -->
<section class="section" style="padding-top:120px;">
    <h2>Luxury Rooms</h2>
    <div class="cards">

        <div class="card">
            <img src="images/room4.jpg" alt="Deluxe Room">
            <h3>Deluxe Room</h3>
            <p>₹4,999 / Night</p>
            <div style="padding-bottom:20px;">
                <a href="booking.php" class="btn" style="font-size:15px;padding:10px 22px;">Book Now</a>
            </div>
        </div>

        <div class="card">
            <img src="images/room3.jpg" alt="Executive Room">
            <h3>Executive Room</h3>
            <p>₹7,499 / Night</p>
            <div style="padding-bottom:20px;">
                <a href="booking.php" class="btn" style="font-size:15px;padding:10px 22px;">Book Now</a>
            </div>
        </div>

        <div class="card">
            <img src="images/room1.jpg" alt="Luxury Suite">
            <h3>Luxury Suite</h3>
            <p>₹11,999 / Night</p>
            <div style="padding-bottom:20px;">
                <a href="booking.php" class="btn" style="font-size:15px;padding:10px 22px;">Book Now</a>
            </div>
        </div>

        <div class="card">
            <img src="images/room2.jpg" alt="Presidential Suite">
            <h3>Presidential Suite</h3>
            <p>₹18,999 / Night</p>
            <div style="padding-bottom:20px;">
                <a href="booking.php" class="btn" style="font-size:15px;padding:10px 22px;">Book Now</a>
            </div>
        </div>

    </div>
</section>

<!-- HOTEL INFO -->
<section class="hotel-info">
    <h2>Luxury Hospitality</h2>
    <p>Experience world-class comfort, fine dining, premium spa treatments, infinity pools, and unforgettable luxury stays.</p>
    <p><strong>📍 Address:</strong> Tumkur, Karnataka</p>
    <p><strong>📞 Contact:</strong> +91 9353384234</p>
</section>

<!-- DINING -->
<section class="section dark">
    <h2>Dining Experience</h2>
    <div class="grid">
        <img src="images/restaurant.jpg" alt="Restaurant">
        <img src="images/restaurant1.jpg" alt="Restaurant 1">
        <img src="images/restaurant2.jpg" alt="Restaurant 2">
        <img src="images/restaurant3.jpg" alt="Restaurant 3">
    </div>
</section>

<!-- AMENITIES -->
<section class="section">
    <h2>Amenities</h2>
    <div class="grid">
        <img src="images/pool.jpg" alt="Pool">
        <img src="images/pool1.jpg" alt="Pool 2">
        <img src="images/spa.jpg" alt="Spa">
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <p>© 2026 Luxury Hotel | Tumkur, Karnataka</p>
    <p>📞 +91 9353384234</p>
</footer>

</body>
</html>
