<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Luxury Hotel</title>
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
            <a href="profile.php" style="color:white;">My Bookings</a>
            <a href="logout.php" class="join-btn">Logout</a>
        <?php else: ?>
            <a href="login.php" class="login-btn">Login</a>
            <a href="register.php" class="join-btn">Join Now</a>
        <?php endif; ?>
    </nav>
</header>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <h1>Luxury Redefined</h1>
        <p>Experience the finest stay</p>
        <a href="booking.php" class="btn">Book Now</a>
    </div>
</section>

<!-- ABOUT -->
<section class="about">
    <h2>Welcome to Luxury Hotel</h2>
    <p>Enjoy world-class hospitality, premium rooms, and unforgettable experiences.</p>
</section>

<!-- HOTEL DETAILS -->
<section class="hotel-info">
    <h2>Visit Our Luxury Hotel</h2>
    <p>Experience premium hospitality, luxury rooms, fine dining, spa treatments, and unforgettable stays.</p>
    <p><strong>📍 Address:</strong> Sira Road, Tumkur, Karnataka - 572101</p>
    <p><strong>📞 Contact:</strong> +91 9353384234</p>
    <p><strong>✉ Email:</strong> luxuryhotel@gmail.com</p>
</section>

<!-- FEATURES -->
<section class="features">
    <div class="feature">🏨 Luxury Rooms</div>
    <div class="feature">🍽️ Fine Dining</div>
    <div class="feature">🏊 Infinity Pool</div>
    <div class="feature">💆 Spa & Wellness</div>
</section>

<footer>
    <p>© 2026 Luxury Hotel | Tumkur, Karnataka</p>
</footer>

</body>
</html>
