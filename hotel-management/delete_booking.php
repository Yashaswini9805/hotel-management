<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}
include 'db.php';

// Debug - see what's in the booking
$id = intval($_GET['id']);
$result  = $conn->query("SELECT * FROM bookings WHERE id = $id");
$booking = $result->fetch_assoc();

echo "<pre>";
print_r($booking);
echo "</pre>";
die(); // Stop here so we can see the data

$id = intval($_GET['id']);

// Get booking details before deleting
$result  = $conn->query("SELECT * FROM bookings WHERE id = $id");
$booking = $result->fetch_assoc();

if($booking){

    // Restore rooms back to inventory
    $room_counts = explode(', ', $booking['room_type']);
    foreach($room_counts as $item){
        // Format stored: "Deluxe Room x2" or "Deluxe Room"
        if(strpos($item, ' x') !== false){
            $parts = explode(' x', $item);
            $type  = trim($parts[0]);
            $count = intval($parts[1]);
        } else {
            $type  = trim($item);
            $count = intval($booking['rooms']);
        }
        $type = $conn->real_escape_string($type);
        $conn->query("UPDATE room_inventory 
                      SET available_rooms = available_rooms + $count 
                      WHERE room_type = '$type'");
    }

    // Now delete the booking
    $conn->query("DELETE FROM bookings WHERE id = $id");
}

header("Location: admin.php");
exit();
?>