<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}
include 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: #0a0a0a;
            color: white;
            font-family: Arial, sans-serif;
            padding: 30px;
        }

        h1 {
            color: gold;
            text-align: center;
            font-size: 28px;
            margin-bottom: 25px;
        }

        h2 {
            color: gold;
            font-size: 20px;
            margin: 40px 0 12px 0;
        }

        .logout-btn {
            float: right;
            background: red;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .stats {
            text-align: center;
            margin: 20px 0 30px 0;
        }

        .count {
            background: #1a1a1a;
            border: 1px solid gold;
            padding: 15px 30px;
            border-radius: 10px;
            display: inline-block;
            margin: 5px 10px;
            min-width: 150px;
        }

        .count span {
            color: gold;
            font-size: 30px;
            font-weight: bold;
            display: block;
        }

        .count p {
            color: #ccc;
            font-size: 14px;
            margin-top: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background: #111;
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background: gold;
            color: black;
            padding: 12px 15px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #222;
            color: white;
            font-size: 14px;
        }

        tr:hover td { background: #1a1a1a; }

        .badge {
            background: green;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .delete-btn {
            background: red;
            color: white;
            padding: 5px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
        }

        .delete-btn:hover { background: darkred; }

        .empty {
            text-align: center;
            color: gray;
            padding: 20px;
        }

        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
    </style>
</head>
<body>

<div class="clearfix">
    <a href="admin_logout.php" class="logout-btn">Logout</a>
    <h1>✨ Luxury Hotel — Admin Panel</h1>
</div>

<!-- STATS -->
<?php
$total_bookings = $conn->query("SELECT COUNT(*) as c FROM bookings")->fetch_assoc()['c'];
$total_users    = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
?>
<div class="stats">
    <div class="count">
        <span><?php echo $total_bookings; ?></span>
        <p>Total Bookings</p>
    </div>
    <div class="count">
        <span><?php echo $total_users; ?></span>
        <p>Total Users</p>
    </div>
</div>

<!-- BOOKINGS TABLE -->
<h2>📋 All Bookings</h2>
<table>
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Check In</th>
        <th>Check Out</th>
        <th>Rooms</th>
        <th>Guests</th>
        <th>Room Type</th>
        <th>Status</th>
        <th>Transaction ID</th>
        <th>Action</th>
    </tr>
    <?php
    $bookings = $conn->query("SELECT * FROM bookings ORDER BY id DESC");
    if($bookings->num_rows > 0):
        while($row = $bookings->fetch_assoc()):
    ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td><?php echo htmlspecialchars($row['phone']); ?></td>
        <td><?php echo htmlspecialchars($row['checkin']); ?></td>
        <td><?php echo htmlspecialchars($row['checkout']); ?></td>
        <td><?php echo htmlspecialchars($row['rooms']); ?></td>
        <td><?php echo htmlspecialchars($row['guests']); ?></td>
        <td><?php echo htmlspecialchars($row['room_type']); ?></td>
        <td><span class="badge"><?php echo htmlspecialchars($row['payment_status']); ?></span></td>
        <td style="color:gold; font-size:13px;"><?php echo htmlspecialchars($row['transaction_id'] ?? 'N/A'); ?></td>
        <td>
            <a href="delete_booking.php?id=<?php echo $row['id']; ?>"
               class="delete-btn"
               onclick="return confirm('Are you sure you want to delete this booking? Room availability will be restored.')">
               🗑️ Delete
            </a>
        </td>
    </tr>
    <?php
        endwhile;
    else:
    ?>
    <tr><td colspan="12" class="empty">No bookings yet</td></tr>
    <?php endif; ?>
</table>

<!-- USERS TABLE -->
<h2>👥 All Registered Users</h2>
<table>
    <tr>
        <th>#</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Password</th>
    </tr>
    <?php
    $users = $conn->query("SELECT * FROM users ORDER BY id DESC");
    if($users->num_rows > 0):
        while($row = $users->fetch_assoc()):
    ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['fullname']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td><?php echo htmlspecialchars($row['password']); ?></td>
    </tr>
    <?php
        endwhile;
    else:
    ?>
    <tr><td colspan="4" class="empty">No users yet</td></tr>
    <?php endif; ?>
</table>

</body>
</html>