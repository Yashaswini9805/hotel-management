<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);

    // Prepared statement — no SQL injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // password_verify works with password_hash (bcrypt)
        if (password_verify($_POST['password'], $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['email'] = $user['email'];
            $stmt->close();
            header("Location: index.php");
            exit();
        }
    }
    $stmt->close();
    echo "<script>alert('Invalid Email or Password');</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Luxury Hotel Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-bg">

<div class="auth-container" style="display:flex;justify-content:center;align-items:center;height:100vh;">
<div class="auth-box">

    <h1>Member Login</h1>
    <p class="auth-text">Access your luxury hotel account</p>

    <form method="POST">
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <div class="auth-bottom">
        Don't have an account?
        <a href="register.php">Join Now</a>
    </div>

</div>
</div>

</body>
</html>
