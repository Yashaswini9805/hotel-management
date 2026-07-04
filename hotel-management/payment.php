<?php
session_start();
if (!isset($_SESSION['fullname'])) {
    header("Location: login.php");
    exit();
}
if (isset($_POST['name'])) {
    $_SESSION['name']  = $_POST['name'];
    $_SESSION['email'] = $_POST['email'];
    $_SESSION['phone'] = $_POST['phone'];
}
if (empty($_SESSION['name'])) {
    header("Location: details.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Payment - Luxury Hotel</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .payment-methods {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }
        .pay-tab {
            padding: 12px 25px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 40px;
            background: rgba(255,255,255,0.1);
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .pay-tab:hover, .pay-tab.active {
            background: gold;
            color: black;
            border-color: gold;
        }
        .pay-section { display: none; }
        .pay-section.active { display: block; }
        .card-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .card-grid input {
            width: 300px;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
        }
        .confirm-btn {
            margin-top: 25px;
            padding: 16px 50px;
            border: none;
            background: gold;
            color: black;
            font-size: 18px;
            font-weight: bold;
            border-radius: 40px;
            cursor: pointer;
            transition: 0.3s;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
        .confirm-btn:hover { background: white; transform: scale(1.05); }
        .upi-inner { max-width: 420px; margin: 0 auto; }
        .upi-inner input {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            margin-bottom: 15px;
        }
        .qr-img {
            width: 200px;
            border-radius: 12px;
            background: white;
            padding: 8px;
            margin: 15px auto;
            display: block;
        }
        .upi-apps {
            display: flex;
            justify-content: center;
            gap: 18px;
            margin-top: 15px;
            flex-wrap: wrap;
        }
        .upi-apps img {
            width: 65px;
            height: 65px;
            border-radius: 14px;
            background: white;
            padding: 6px;
            object-fit: contain;
        }
        .upi-apps span {
            color: #ccc;
            font-size: 12px;
            display: block;
            text-align: center;
            margin-top: 4px;
        }
        .netbank-grid {
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }
        .bank-option {
            background: white;
            border-radius: 14px;
            padding: 18px 25px;
            text-align: center;
            cursor: pointer;
            border: 3px solid transparent;
            transition: 0.3s;
            width: 130px;
        }
        .bank-option:hover, .bank-option.selected {
            border-color: gold;
            transform: scale(1.05);
        }
        .bank-option img {
            width: 70px;
            height: 70px;
            object-fit: contain;
            display: block;
            margin: 0 auto 8px;
        }
        .bank-option span { font-size: 14px; font-weight: bold; color: #333; }
        .netbank-input {
            width: 300px;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            display: block;
            margin: 0 auto 15px;
        }
    </style>
</head>
<body>

<header class="navbar">
    <div class="logo">✨ Luxury Hotel</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="details.php">← Back</a>
    </nav>
</header>

<section class="booking-page">
<div class="booking-box">

    <div class="steps">
        <div class="step done">1. Choose Room</div>
        <div class="step done">2. Personal Details</div>
        <div class="step active">3. Payment</div>
    </div>

    <h1>Secure Payment</h1>

    <!-- Booking Summary -->
    <div style="background:rgba(255,255,255,0.12);border:1px solid rgba(255,215,0,0.4);
                border-radius:14px;padding:16px 28px;margin-bottom:30px;color:white;
                font-size:15px;line-height:2;text-align:center;">
        🏨 <?php echo htmlspecialchars($_SESSION['room_type']); ?> &nbsp;|&nbsp;
        📅 <?php echo htmlspecialchars($_SESSION['checkin']); ?> → <?php echo htmlspecialchars($_SESSION['checkout']); ?> &nbsp;|&nbsp;
        👤 <?php echo htmlspecialchars($_SESSION['name']); ?>
    </div>

    <!-- Payment Method Tabs -->
    <div class="payment-methods">
        <button class="pay-tab active" onclick="showMethod('upi', this)">📱 UPI</button>
        <button class="pay-tab" onclick="showMethod('credit', this)">💳 Credit Card</button>
        <button class="pay-tab" onclick="showMethod('debit', this)">🏧 Debit Card</button>
    </div>

    <!-- UPI -->
    <div id="upi" class="pay-section active">
        <div class="upi-inner">

           <p style="color:gold; font-size:22px; font-weight:bold; text-align:center;">
              💰 Amount to Pay:
              ₹<?php echo number_format($_SESSION['grand_total'] ?? 0, 0, '.', ','); ?>
           </p>

           <!-- Dynamic QR Code -->
           <?php
               $amount  = $_SESSION['grand_total'] ?? 0;
               $upi_id  = "YOUR_UPI_ID@upi";
               $name    = "LuxuryHotel";
               $note    = "HotelBooking";
               $upi_url = "upi://pay?pa={$upi_id}&pn={$name}&am={$amount}&cu=INR&tn={$note}";
               $qr_url  = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($upi_url);
            ?>

           <p style="color:#ccc; text-align:center; font-size:14px; margin-bottom:8px;">
              📷 Scan QR Code to Pay
           </p>
           <img src="<?php echo $qr_url; ?>" class="qr-img"
                alt="Scan to Pay ₹<?php echo $amount; ?>">

           <p style="color:#aaa; font-size:12px; text-align:center; margin-bottom:20px;">
              Scan with PhonePe / Google Pay / Paytm
           </p>

           <!-- UPI Apps -->
           <div class="upi-apps">
               <div>
                   <img src="images/phonepe.jpg" alt="PhonePe">
                   <span>PhonePe</span>
               </div>
               <div>
                   <img src="images/Google_Pay.jpg" alt="Google Pay">
                   <span>Google Pay</span>
               </div>
               <div>
                   <img src="images/paytm.jpg" alt="Paytm">
                   <span>Paytm</span>
               </div>
           </div>

           <div style="margin-top:20px; border-top:1px solid rgba(255,255,255,0.1); padding-top:20px;">
               <p style="color:#ccc; font-size:14px; text-align:center; margin-bottom:10px;">
                   OR enter your UPI ID to receive payment request
               </p>
               <input type="text" id="upi_id"
                      placeholder="e.g. name@paytm / name@ybl"
                      style="width:100%; padding:14px; border-radius:10px;
                             border:1px solid rgba(255,215,0,0.4);
                             background:#111; color:white; font-size:16px;
                             margin-bottom:15px;">
           </div>

           <button class="confirm-btn" onclick="processUPI()">
               Send Payment Request →
           </button>
       </div>
   </div>

    <!-- Credit Card -->
    <div id="credit" class="pay-section">
        <p style="color:#ccc;text-align:center;margin-bottom:20px;">Enter your Credit Card details</p>
        <div class="card-grid">
            <input type="text" id="cc_name" placeholder="Card Holder Name" required>
            <input type="text" id="cc_num" placeholder="Card Number (16 digits)"
                maxlength="19" oninput="formatCard(this)" required>
            <input type="text" id="cc_exp" placeholder="Expiry Date (MM/YY)"
                maxlength="5" oninput="formatExpiry(this)" required>
            <input type="text" id="cc_cvv" placeholder="CVV" maxlength="3" required>
        </div>
        <button class="confirm-btn" onclick="processCardPayment('credit')">Pay Now →</button>
    </div>

    <!-- Debit Card -->
    <div id="debit" class="pay-section">
        <p style="color:#ccc;text-align:center;margin-bottom:20px;">Enter your Debit Card details</p>
        <div class="card-grid">
            <input type="text" id="dc_name" placeholder="Card Holder Name" required>
            <input type="text" id="dc_num" placeholder="Card Number (16 digits)"
                maxlength="19" oninput="formatCard(this)" required>
            <input type="text" id="dc_exp" placeholder="Expiry Date (MM/YY)"
                maxlength="5" oninput="formatExpiry(this)" required>
            <input type="text" id="dc_cvv" placeholder="CVV" maxlength="3" required>
        </div>
        <button class="confirm-btn" onclick="processCardPayment('debit')">Pay Now →</button>
    </div>


</div>
</section>

<!-- Hidden form to submit to OTP -->
<form id="otpForm" action="otp.php" method="POST" style="display:none;">
    <input type="hidden" name="method" id="hidden_method">
</form>

<script>
function showMethod(id, btn) {
    document.querySelectorAll('.pay-section').forEach(s => s.classList.remove('active'));
    document.querySelectorAll('.pay-tab').forEach(b => b.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    btn.classList.add('active');
}

function formatCard(input) {
    let val = input.value.replace(/\D/g, '').substring(0, 16);
    input.value = val.replace(/(.{4})/g, '$1 ').trim();
}

function formatExpiry(input) {
    let val = input.value.replace(/\D/g, '').substring(0, 4);
    if (val.length >= 3) val = val.substring(0, 2) + '/' + val.substring(2);
    input.value = val;
}

let selectedBank = '';
function selectBank(el, name) {
    document.querySelectorAll('.bank-option').forEach(b => b.classList.remove('selected'));
    el.classList.add('selected');
    selectedBank = name;
}

function processCardPayment(type) {
    const prefix = type === 'credit' ? 'cc' : 'dc';
    const name   = document.getElementById(prefix + '_name').value.trim();
    const num    = document.getElementById(prefix + '_num').value.replace(/\s/g, '');
    const exp    = document.getElementById(prefix + '_exp').value.trim();
    const cvv    = document.getElementById(prefix + '_cvv').value.trim();

    if (!name || num.length < 16 || exp.length < 5 || cvv.length < 3) {
        alert('Please fill in all card details correctly.');
        return;
    }
    processPayment(type === 'credit' ? 'Credit Card' : 'Debit Card');
}

function processPayment(method) {
    if (method === 'Net Banking' && !selectedBank) {
        alert('Please select a bank first.');
        return;
    }
    if (method === 'UPI') {
        const upiId = document.getElementById('upi_id').value.trim();
        if (!upiId) {
            alert('Please enter your UPI ID or scan the QR code.');
            return;
        }
    }
    document.getElementById('hidden_method').value = method;
    document.getElementById('otpForm').submit();
}

function processUPI() {
    const upiId = document.getElementById('upi_id').value.trim();

    if (!upiId) {
        alert('Please enter your UPI ID or scan the QR code above.');
        return;
    }

    // Validate UPI ID format
    if (!upiId.includes('@')) {
        alert('Invalid UPI ID! It must contain @ (e.g. name@paytm)');
        return;
    }

    // Show processing popup
    showProcessing();
}

function showProcessing() {
    // Create overlay
    const overlay = document.createElement('div');
    overlay.style.cssText = `
        position:fixed; top:0; left:0; width:100%; height:100%;
        background:rgba(0,0,0,0.85); display:flex;
        justify-content:center; align-items:center;
        z-index:9999; flex-direction:column;
    `;

    overlay.innerHTML = `
        <div style="background:#1a1a1a; border:2px solid gold; border-radius:20px;
                    padding:40px; text-align:center; max-width:350px; width:90%;">
            <div id="step1">
                <div style="font-size:50px; margin-bottom:15px;">📱</div>
                <h2 style="color:gold; margin-bottom:10px;">Sending Request...</h2>
                <p style="color:#ccc;">Sending payment request to your UPI app</p>
                <div style="margin-top:20px;">
                    <div style="width:100%; background:#333; border-radius:10px; height:8px;">
                        <div id="progressBar" style="width:0%; background:gold;
                             height:8px; border-radius:10px;
                             transition:width 2s ease;"></div>
                    </div>
                </div>
            </div>
            <div id="step2" style="display:none;">
                <div style="font-size:60px; margin-bottom:15px;">✅</div>
                <h2 style="color:#00cc66; margin-bottom:10px;">Payment Successful!</h2>
                <p style="color:#ccc; margin-bottom:15px;">Transaction ID:</p>
                <p style="color:gold; font-size:18px; font-weight:bold; letter-spacing:2px;">
                    TXN${Math.floor(Math.random() * 9000000000 + 1000000000)}
                </p>
                <p style="color:#aaa; font-size:13px; margin-top:10px;">
                    Redirecting to OTP verification...
                </p>
            </div>
        </div>
    `;

    document.body.appendChild(overlay);

    // Animate progress bar
    setTimeout(() => {
        document.getElementById('progressBar').style.width = '100%';
    }, 100);

    // Show success after 2.5 seconds
    setTimeout(() => {
        document.getElementById('step1').style.display = 'none';
        document.getElementById('step2').style.display = 'block';
    }, 2500);

    // Go to OTP after 4 seconds
    setTimeout(() => {
        document.getElementById('hidden_method').value = 'UPI';
        document.getElementById('otpForm').submit();
    }, 4000);
}

</script>

</body>
</html>
