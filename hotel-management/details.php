<?php
session_start();
if (!isset($_SESSION['fullname'])) {
    echo "<script>
        alert('Please login first!');
        window.location.href='login.php';
    </script>";
    exit();
}

if (isset($_POST['checkin'])) {
    $_SESSION['checkin']     = $_POST['checkin'];
    $_SESSION['checkout']    = $_POST['checkout'];
    $_SESSION['guests']      = $_POST['guests'];
    $_SESSION['room_counts'] = $_POST['room_counts'] ?? [];

    // Build readable room type string and total rooms
    $room_counts = $_POST['room_counts'] ?? [];
    $types = [];
    $total_rooms = 0;
    foreach($room_counts as $type => $count){
        if($count > 0){
            $types[] = $type . ' x' . $count;
            $total_rooms += $count;
        }
    }
    $_SESSION['room_type'] = implode(', ', $types);
    $_SESSION['rooms']     = $total_rooms;
}

if (empty($_SESSION['checkin'])) {
    header("Location: booking.php");
    exit();
}

// Calculate grand total
$prices = [
    'Deluxe Room'       => 4999,
    'Executive Room'    => 7499,
    'Luxury Suite'      => 11999,
    'Presidential Suite'=> 18999
];

$checkin  = new DateTime($_SESSION['checkin']);
$checkout = new DateTime($_SESSION['checkout']);
$nights   = $checkin->diff($checkout)->days;

$grand_total = 0;
$room_counts = $_SESSION['room_counts'] ?? [];
foreach($room_counts as $type => $count){
    if($count > 0){
        $grand_total += ($prices[$type] ?? 0) * $count * $nights;
    }
}
$_SESSION['grand_total'] = $grand_total;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Personal Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">✨ Luxury Hotel</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="experience.php">Experience</a>
        <a href="booking.php">← Back to Booking</a>
        <a href="profile.php" style="color:white;">My Bookings</a>
    </nav>
</header>

<section class="booking-page">
<div class="booking-box">

    <div class="steps">
        <div class="step done">1. Choose Room</div>
        <div class="step active">2. Personal Details</div>
        <div class="step">3. Payment</div>
    </div>

    <h1>Guest Information</h1>

    <!-- Booking Summary -->
    <div style="background:rgba(255,255,255,0.12);border:1px solid rgba(255,215,0,0.4);
                border-radius:14px;padding:20px 25px;margin-bottom:30px;color:white;
                font-size:15px;line-height:2.2;">

        <strong style="color:gold;font-size:18px;">📋 Your Booking Summary</strong><br>

        📅 Check-In: <strong style="color:gold;"><?php echo $_SESSION['checkin']; ?></strong> &nbsp;
        📅 Check-Out: <strong style="color:gold;"><?php echo $_SESSION['checkout']; ?></strong><br>
        🌙 Nights: <strong style="color:gold;"><?php echo $nights; ?> night(s)</strong><br>
        👥 Guests: <strong style="color:gold;"><?php echo $_SESSION['guests']; ?></strong><br>

        <!-- Room breakdown -->
        <?php foreach($room_counts as $type => $count): ?>
            <?php if($count > 0): ?>
                🛏️ <?php echo $type; ?> ×<?php echo $count; ?> =
                <strong style="color:gold;">
                    ₹<?php echo number_format(($prices[$type] ?? 0) * $count * $nights, 0, '.', ','); ?>
                </strong><br>
            <?php endif; ?>
        <?php endforeach; ?>

        <hr style="border-color:rgba(255,215,0,0.3); margin:8px 0;">
        💰 Grand Total:
        <strong style="color:gold; font-size:22px;">
            ₹<?php echo number_format($grand_total, 0, '.', ','); ?>
        </strong>
    </div>

    <form action="payment.php" method="POST" class="premium-form">

        <input type="text" name="name"
            placeholder="Full Name" required
            value="<?php echo htmlspecialchars($_SESSION['fullname']); ?>">

        <input type="email" name="email"
            placeholder="Email Address" required>

        <input type="text" name="phone"
            placeholder="Phone Number" required
            pattern="[0-9]{10}"
            title="Enter a valid 10-digit phone number">

        <input type="text" name="city"
            placeholder="City" required>

        <textarea name="request"
            placeholder="Special Request (optional)"></textarea>

        <button type="submit">Proceed To Payment →</button>

    </form>

</div>
</section>

</body>
</html>