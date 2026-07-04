<?php
session_start();
include 'db.php';

// Generate OTP when page loads first time
if(!isset($_SESSION['otp'])){
    $_SESSION['otp'] = rand(100000, 999999);
}

// Resend OTP
if(isset($_GET['resend'])){
    $_SESSION['otp'] = rand(100000, 999999);
}

// Verify OTP
if(isset($_POST['verify'])){
    if($_POST['otp'] == $_SESSION['otp']){
        unset($_SESSION['otp']);
        header("Location: save_booking.php");
        exit();
    } else {
        $error = "❌ Wrong OTP! Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>OTP Verification</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: #0a0a0a;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .otp-box {
            background: #1a1a1a;
            padding: 40px;
            border-radius: 14px;
            text-align: center;
            border: 1px solid gold;
            width: 380px;
        }
        h1 { color: gold; margin-bottom: 8px; }
        .subtitle { color: #aaa; font-size: 14px; margin-bottom: 20px; }

        /* OTP display box */
        .otp-display {
            background: #111;
            border: 2px dashed gold;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .otp-display p {
            color: #aaa;
            font-size: 13px;
            margin-bottom: 6px;
        }
        .otp-display span {
            color: gold;
            font-size: 32px;
            font-weight: bold;
            letter-spacing: 8px;
        }

        .phone-display {
            color: #ccc;
            font-size: 14px;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 16px;
            border-radius: 10px;
            border: 2px solid #444;
            background: #111;
            color: white;
            font-size: 26px;
            text-align: center;
            letter-spacing: 8px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }
        input:focus { border-color: gold; outline: none; }

        button {
            width: 100%;
            padding: 14px;
            background: gold;
            color: black;
            font-weight: bold;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover { background: #e6c200; }

        .error   { color: red;     margin-bottom: 12px; font-size: 14px; }
        .resend  { display: block; color: gold; margin-top: 15px; font-size: 14px; text-decoration: underline; cursor: pointer; }
        .timer   { color: #aaa; font-size: 13px; margin-top: 8px; }
    </style>
</head>

<body>
<div class="otp-box">

    <h1>📱 OTP Verification</h1>
    <p class="subtitle">Enter the OTP to confirm your booking</p>

    <p class="phone-display">
        Sent to: +91 <?php echo $_SESSION['phone'] ?? 'xxxxxxxxxx'; ?>
    </p>

    <!-- TEST MODE: Show OTP on screen -->
    <div class="otp-display">
        <p>🔐 Your OTP (Test Mode)</p>
        <span><?php echo $_SESSION['otp']; ?></span>
    </div>

    <?php if(isset($error)): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="number"
               name="otp"
               placeholder="000000"
               maxlength="6"
               required
               autofocus>
        <button type="submit" name="verify">✅ Verify OTP</button>
    </form>

    <a class="resend" href="otp.php?resend=1">🔄 Resend OTP</a>
    <p class="timer">Resend in <span id="count">30</span>s</p>

</div>

<script>
let count = 30;
let timer = setInterval(() => {
    count--;
    document.getElementById('count').innerText = count;
    if(count <= 0){
        clearInterval(timer);
        document.getElementById('timer').style.display = 'none';
    }
}, 1000);
</script>

</body>
</html>