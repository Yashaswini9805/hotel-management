<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Booking Successful - Luxury Hotel</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #0a0a0a, #1a1a2e, #16213e);
            font-family: 'Segoe UI', Arial, sans-serif;
            color: white;
            text-align: center;
            padding: 20px;
        }

        .box {
            background: rgba(255,255,255,0.07);
            padding: 50px 60px;
            border-radius: 24px;
            border: 1px solid rgba(255,215,0,0.4);
            backdrop-filter: blur(10px);
            animation: fadeIn 0.8s ease-in-out;
            box-shadow: 0 10px 40px rgba(0,0,0,0.5);
            max-width: 550px;
            width: 100%;
        }

        .checkmark {
            font-size: 80px;
            margin-bottom: 20px;
            animation: pop 0.5s ease-in-out;
        }

        h1 {
            font-size: 42px;
            color: gold;
            margin-bottom: 15px;
        }

        .message {
            font-size: 17px;
            color: #ccc;
            line-height: 1.8;
            margin-bottom: 10px;
        }

        .highlight { color: gold; font-weight: bold; }

        .divider {
            border: none;
            border-top: 1px solid rgba(255,215,0,0.2);
            margin: 25px 0;
        }

        /* Booking details box */
        .booking-info {
            background: rgba(255,215,0,0.07);
            border: 1px solid rgba(255,215,0,0.3);
            border-radius: 14px;
            padding: 20px 25px;
            margin-bottom: 25px;
            text-align: left;
            font-size: 15px;
            line-height: 2.2;
            color: #ddd;
        }

        .booking-info span {
            color: gold;
            font-weight: bold;
        }

        .txn {
            background: rgba(0,204,102,0.1);
            border: 1px solid rgba(0,204,102,0.4);
            border-radius: 10px;
            padding: 12px 20px;
            color: #00cc66;
            font-size: 15px;
            margin-bottom: 25px;
            letter-spacing: 1px;
        }

        .home-btn {
            display: inline-block;
            padding: 16px 45px;
            background: gold;
            color: black;
            text-decoration: none;
            border-radius: 40px;
            font-weight: bold;
            font-size: 18px;
            transition: 0.3s;
            margin-top: 5px;
        }

        .home-btn:hover {
            background: white;
            transform: scale(1.05);
        }

        .sub-links {
            margin-top: 18px;
            font-size: 14px;
            color: #aaa;
        }

        .sub-links a {
            color: gold;
            text-decoration: underline;
            margin: 0 10px;
        }

        @keyframes fadeIn {
            from { opacity:0; transform:scale(0.85); }
            to   { opacity:1; transform:scale(1); }
        }

        @keyframes pop {
            0%   { transform:scale(0); }
            70%  { transform:scale(1.2); }
            100% { transform:scale(1); }
        }
    </style>
</head>
<body>
<div class="box">

    <div class="checkmark">🎉</div>

    <h1>Booking Confirmed!</h1>

    <p class="message">
        Thank you for choosing
        <span class="highlight">✨ Luxury Hotel</span><br>
        Your room has been successfully reserved!
    </p>

    <hr class="divider">

    <!-- Booking Details -->
    <?php if(isset($_SESSION['checkin'])): ?>
    <div class="booking-info">
        🏨 Room: <span><?php echo htmlspecialchars($_SESSION['room_type'] ?? 'N/A'); ?></span><br>
        📅 Check-In: <span><?php echo htmlspecialchars($_SESSION['checkin'] ?? 'N/A'); ?></span><br>
        📅 Check-Out: <span><?php echo htmlspecialchars($_SESSION['checkout'] ?? 'N/A'); ?></span><br>
        👤 Guest: <span><?php echo htmlspecialchars($_SESSION['name'] ?? $_SESSION['fullname'] ?? 'N/A'); ?></span><br>
        💰 Total Paid: <span>₹<?php echo number_format($_SESSION['grand_total'] ?? 0, 0, '.', ','); ?></span>
    </div>
    <?php endif; ?>

    <!-- Transaction ID -->
    <div class="txn">
        ✅ Transaction ID:
        <strong><?php echo $_SESSION['transaction_id'] ?? 'N/A'; ?></strong>
    </div>

    <p class="message" style="font-size:15px; color:#aaa;">
        We look forward to welcoming you!<br>
        Please arrive at the hotel with this confirmation.
    </p>

    <hr class="divider">

    <!-- Button stays until user clicks -->
    <a href="index.php" class="home-btn">🏠 Go to Home</a>

    <div class="sub-links">
        <a href="booking.php">Book Another Room</a> |
        <a href="profile.php">View My Bookings</a>
    </div>

</div>
</body>
</html>