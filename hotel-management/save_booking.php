<?php
session_start();
include 'db.php';

$name      = $conn->real_escape_string($_SESSION['name']      ?? '');
$email     = $conn->real_escape_string($_SESSION['email']     ?? '');
$phone     = $conn->real_escape_string($_SESSION['phone']     ?? '');
$checkin   = $conn->real_escape_string($_SESSION['checkin']   ?? '');
$checkout  = $conn->real_escape_string($_SESSION['checkout']  ?? '');
$guests    = $conn->real_escape_string($_SESSION['guests']    ?? '');
$rooms     = $conn->real_escape_string($_SESSION['rooms']     ?? '');
$room_type = $conn->real_escape_string($_SESSION['room_type'] ?? '');

// Generate unique transaction ID
$transaction_id = 'TXN' . strtoupper(substr(md5(time() . rand()), 0, 10));
$_SESSION['transaction_id'] = $transaction_id;

$sql = "INSERT INTO bookings (name, email, phone, checkin, checkout, guests, rooms, room_type, payment_status, transaction_id)
        VALUES ('$name','$email','$phone','$checkin','$checkout','$guests','$rooms','$room_type','Confirmed','$transaction_id')";

if($conn->query($sql) === TRUE){

    // Reduce available rooms in inventory
    $room_counts = $_SESSION['room_counts'] ?? [];
    foreach($room_counts as $type => $count){
        if($count > 0){
            $count = intval($count);
            $type  = $conn->real_escape_string($type);
            // Remove price part from room type name before updating
            // "Deluxe Room - ₹4,999" → "Deluxe Room"
            $clean_type = trim(explode(' - ', $type)[0]);
            $clean_type = $conn->real_escape_string($clean_type);

            $conn->query("UPDATE room_inventory
                          SET available_rooms = available_rooms - $count 
                          WHERE room_type = '$clean_type' 
                          AND available_rooms >= $count");
        }
    }

    // Clear all session booking data
    unset($_SESSION['checkin'], $_SESSION['checkout'], $_SESSION['guests'],
          $_SESSION['rooms'], $_SESSION['room_type'], $_SESSION['name'],
          $_SESSION['email'], $_SESSION['phone'], $_SESSION['room_counts'],
          $_SESSION['grand_total']);

    header("Location: success.php");
    exit();

} else {
    echo "Error: " . $conn->error;
}
?>