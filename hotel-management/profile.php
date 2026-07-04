<?php
session_start();
if (!isset($_SESSION['fullname'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

// Search bookings by email instead of user_id
$email = $_SESSION['email'] ?? '';

$stmt = $conn->prepare("SELECT * FROM bookings WHERE email = ? ORDER BY id DESC");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Profile - Luxury Hotel</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * { color: white; }
        table { width:100%; border-collapse:collapse; margin-top:15px; background:#111; border-radius:10px; overflow:hidden; }
        th { background:gold; color:black !important; padding:12px 15px; text-align:left; }
        td { padding:12px 15px; border-bottom:1px solid #222; color:white !important; }
        tr:hover td { background:#1a1a1a; }
        .badge { background:green; color:white !important; padding:4px 12px; border-radius:20px; font-size:12px; }
        h1 { color:gold !important; text-align:center; margin-bottom:10px; }
        h2 { color:gold !important; text-align:center; margin-bottom:30px; }
    </style>
</head>
<body>

<header class="navbar">
    <div class="logo">✨ Luxury Hotel</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="booking.php">Book Again</a>
        <a href="logout.php" class="join-btn">Logout</a>
    </nav>
</header>

<section class="admin-page">
<div class="admin-box">

    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?> 👋</h1>
    <h2>Your Bookings</h2>

    <?php if($result->num_rows === 0): ?>
        <p style="color:white; text-align:center; font-size:20px;">
            No bookings yet.
            <a href="booking.php" style="color:gold;">Book a room now →</a>
        </p>
    <?php else: ?>
    <table>
        <tr>
            <th>#</th>
            <th>Room Type</th>
            <th>Check-In</th>
            <th>Check-Out</th>
            <th>Rooms</th>
            <th>Guests</th>
            <th>Status</th>
            <th>Transaction ID</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['room_type']); ?></td>
            <td><?php echo htmlspecialchars($row['checkin']); ?></td>
            <td><?php echo htmlspecialchars($row['checkout']); ?></td>
            <td><?php echo htmlspecialchars($row['rooms']); ?></td>
            <td><?php echo htmlspecialchars($row['guests']); ?></td>
            <td><span class="badge"><?php echo htmlspecialchars($row['payment_status']); ?></span></td>
            <td style="color:gold; font-size:13px;"><?php echo $row['transaction_id'] ?? 'N/A'; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php endif; ?>

    <?php $stmt->close(); ?>

</div>
</section>

</body>
</html>