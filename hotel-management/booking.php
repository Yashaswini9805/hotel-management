<?php
session_start();
if (!isset($_SESSION['fullname'])) {
    echo "<script>
        alert('Please login first to book a room!');
        window.location.href='login.php';
    </script>";
    exit();
}
include 'db.php';

// Fetch available rooms from DB
$inventory = [];
$result = $conn->query("SELECT * FROM room_inventory ORDER BY id");
while($row = $result->fetch_assoc()){
    $inventory[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Luxury Hotel Booking</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .date-label {
            display: block;
            color: #ccc;
            font-size: 13px;
            margin-bottom: 4px;
            text-align: left;
            width: 100%;
        }
        .field-wrap {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            width: 300px;
        }
        .room-cards {
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 100%;
            margin-bottom: 20px;
        }
        .room-card {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,215,0,0.3);
            border-radius: 12px;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: white;
            transition: border 0.3s;
        }
        .room-card.selected {
            border: 2px solid gold;
            background: rgba(255,215,0,0.1);
        }
        .room-card.unavailable {
            opacity: 0.4;
            pointer-events: none;
        }
        .room-info h4 {
            color: gold;
            font-size: 16px;
            margin-bottom: 4px;
        }
        .room-info p {
            font-size: 13px;
            color: #ccc;
            margin: 0;
        }
        .room-info .avail {
            font-size: 12px;
            color: #aaa;
            margin-top: 3px;
        }
        .room-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .room-controls button {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1px solid gold;
            background: transparent;
            color: gold;
            font-size: 20px;
            cursor: pointer;
            line-height: 1;
            padding: 0;
        }
        .room-controls button:hover {
            background: gold;
            color: black;
        }
        .room-controls span {
            color: white;
            font-size: 18px;
            font-weight: bold;
            min-width: 24px;
            text-align: center;
        }
        .booking-summary {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,215,0,0.4);
            border-radius: 14px;
            padding: 20px 25px;
            margin-bottom: 25px;
            color: white;
            font-size: 15px;
            line-height: 2;
            text-align: left;
        }
        .booking-summary h3 {
            color: gold;
            margin-bottom: 8px;
            font-size: 18px;
        }
        .booking-summary span { color: gold; font-weight: bold; }
        .grand-total {
            font-size: 20px;
            color: gold;
            font-weight: bold;
            border-top: 1px solid rgba(255,215,0,0.3);
            padding-top: 8px;
            margin-top: 5px;
        }
    </style>
</head>
<body>

<header class="navbar">
    <div class="logo">✨ Luxury Hotel</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="experience.php">Experience</a>
        <span style="color:gold;font-weight:bold;">
            Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?>!
        </span>
        <a href="profile.php" style="color:white;">My Bookings</a>
        <a href="logout.php" class="join-btn">Logout</a>
    </nav>
</header>

<section class="booking-page">
<div class="booking-box">

    <div class="steps">
        <div class="step active">1. Choose Room</div>
        <div class="step">2. Personal Details</div>
        <div class="step">3. Payment</div>
    </div>

    <h1>Reserve Your Luxury Stay</h1>

    <!-- Live Summary -->
    <div class="booking-summary" id="summary" style="display:none;">
        <h3>📋 Your Selection</h3>
        <div>📅 Check-In: <span id="s_checkin">—</span></div>
        <div>📅 Check-Out: <span id="s_checkout">—</span></div>
        <div>🌙 Nights: <span id="s_nights">—</span></div>
        <div>👥 Guests: <span id="s_guests">—</span></div>
        <div id="s_room_list"></div>
        <div class="grand-total">💰 Grand Total: <span id="s_total">—</span></div>
    </div>

    <form action="details.php" method="POST" class="premium-form" id="bookingForm">

        <div class="field-wrap">
            <label class="date-label">Check-In Date</label>
            <input type="date" name="checkin" id="checkin"
                min="<?php echo date('Y-m-d'); ?>" required
                onchange="updateSummary()">
        </div>

        <div class="field-wrap">
            <label class="date-label">Check-Out Date</label>
            <input type="date" name="checkout" id="checkout"
                min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required
                onchange="updateSummary()">
        </div>

        <div class="field-wrap" style="width:100%;">
            <label class="date-label" style="width:100%; margin-bottom:10px;">
                Number of Guests
            </label>
            <input type="number" name="guests" id="guests"
                placeholder="Number of Guests"
                min="1" max="50" required
                oninput="updateSummary()"
                style="width:300px;">
        </div>

        <!-- Room Cards -->
        <div class="date-label" style="width:100%; margin-bottom:10px; font-size:15px;">
            🏨 Select Rooms:
        </div>
        <div class="room-cards">
            <?php foreach($inventory as $room): ?>
            <?php
                $key = str_replace(' ', '_', $room['room_type']);
                $avail = $room['available_rooms'];
                $unavail = $avail == 0 ? 'unavailable' : '';
            ?>
            <div class="room-card <?php echo $unavail; ?>" id="card_<?php echo $key; ?>">
                <div class="room-info">
                    <h4><?php echo $room['room_type']; ?></h4>
                    <p>₹<?php echo number_format($room['price'], 0); ?>/night</p>
                    <p class="avail">
                        <?php if($avail > 0): ?>
                            ✅ <?php echo $avail; ?> rooms available
                        <?php else: ?>
                            ❌ Not available
                        <?php endif; ?>
                    </p>
                </div>
                <div class="room-controls">
                    <button type="button"
                        onclick="changeCount('<?php echo $key; ?>', -1, <?php echo $avail; ?>, <?php echo $room['price']; ?>)">
                        −
                    </button>
                    <span id="count_<?php echo $key; ?>">0</span>
                    <button type="button"
                        onclick="changeCount('<?php echo $key; ?>', 1, <?php echo $avail; ?>, <?php echo $room['price']; ?>)">
                        +
                    </button>
                    <!-- Hidden inputs sent to details.php -->
                    <input type="hidden"
                        name="room_counts[<?php echo $room['room_type']; ?>]"
                        id="input_<?php echo $key; ?>"
                        value="0">
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <button type="submit" onclick="return validateForm()">Continue →</button>

    </form>

</div>
</section>

<script>
// Store counts and prices
const counts = {};
const maxAvail = {};
const roomPrices = {};

// Initialize from PHP
<?php foreach($inventory as $room): ?>
<?php $key = str_replace(' ', '_', $room['room_type']); ?>
counts["<?php echo $key; ?>"]     = 0;
maxAvail["<?php echo $key; ?>"]   = <?php echo $room['available_rooms']; ?>;
roomPrices["<?php echo $key; ?>"] = <?php echo $room['price']; ?>;
<?php endforeach; ?>

function changeCount(key, delta, maxRooms, price) {
    let current = counts[key] || 0;
    let newVal   = current + delta;

    if (newVal < 0) newVal = 0;
    if (newVal > maxRooms) {
        alert('Only ' + maxRooms + ' rooms available for this type!');
        return;
    }

    counts[key] = newVal;
    document.getElementById('count_' + key).textContent  = newVal;
    document.getElementById('input_' + key).value        = newVal;

    // Highlight card if selected
    const card = document.getElementById('card_' + key);
    if (newVal > 0) {
        card.classList.add('selected');
    } else {
        card.classList.remove('selected');
    }

    updateSummary();
}

function updateSummary() {
    const checkin  = document.getElementById('checkin').value;
    const checkout = document.getElementById('checkout').value;
    const guests   = document.getElementById('guests').value;

    // Check if any room selected
    let totalRooms = 0;
    Object.keys(counts).forEach(k => { totalRooms += counts[k]; });

    if (!checkin || !checkout || !guests || totalRooms === 0) {
        document.getElementById('summary').style.display = 'none';
        return;
    }

    const d1 = new Date(checkin);
    const d2 = new Date(checkout);
    if (d2 <= d1) {
        document.getElementById('checkout').setCustomValidity('Check-out must be after check-in');
        document.getElementById('summary').style.display = 'none';
        return;
    }
    document.getElementById('checkout').setCustomValidity('');

    const nights = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));

    // Build room list and calculate total
    let total    = 0;
    let roomHTML = '';

    Object.keys(counts).forEach(key => {
        if (counts[key] > 0) {
            const roomName = key.replace(/_/g, ' ');
            const subtotal = counts[key] * roomPrices[key] * nights;
            total += subtotal;
            roomHTML += `<div>🛏️ ${roomName} × ${counts[key]} = 
                <span>₹${subtotal.toLocaleString('en-IN')}</span></div>`;
        }
    });

    document.getElementById('s_checkin').textContent  = checkin;
    document.getElementById('s_checkout').textContent = checkout;
    document.getElementById('s_nights').textContent   = nights + ' night(s)';
    document.getElementById('s_guests').textContent   = guests;
    document.getElementById('s_room_list').innerHTML  = roomHTML;
    document.getElementById('s_total').textContent    = '₹' + total.toLocaleString('en-IN');

    document.getElementById('summary').style.display = 'block';
}

function validateForm() {
    const checkin  = document.getElementById('checkin').value;
    const checkout = document.getElementById('checkout').value;
    const guests   = document.getElementById('guests').value;

    if (!checkin || !checkout || !guests) {
        alert('Please fill all fields!');
        return false;
    }

    let totalRooms = 0;
    Object.keys(counts).forEach(k => { totalRooms += counts[k]; });

    if (totalRooms === 0) {
        alert('Please select at least one room!');
        return false;
    }
    return true;
}
</script>

</body>
</html>