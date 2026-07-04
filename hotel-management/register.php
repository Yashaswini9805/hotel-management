<?php
include 'db.php';

if (isset($_POST['register'])) {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // bcrypt

    // Check if email already exists — prepared statement
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $check->close();
        echo "<script>
            alert('Email already registered! Please Login.');
            window.location.href='login.php';
        </script>";
    } else {
        $check->close();
        $stmt = $conn->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $fullname, $email, $password);

        if ($stmt->execute()) {
            $stmt->close();
            echo "<script>
                alert('Registration Successful! Please login.');
                window.location.href='login.php';
            </script>";
        } else {
            echo "<script>alert('Something went wrong. Please try again.');</script>";
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Join Luxury Hotel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-bg">

<div style="display:flex;justify-content:center;align-items:center;height:100vh;">
<div class="auth-box">

    <h1>Join Luxury Hotel</h1>
    <p class="auth-text">Create your premium membership account</p>

    <form method="POST">
        <input type="text"     name="fullname" placeholder="Full Name"      required>
        <input type="email"    name="email"    placeholder="Email Address"   required>
        <input type="password" name="password" placeholder="Create Password" required minlength="6">
        <button type="submit" name="register">Create Account</button>
    </form>

    <div class="auth-bottom">
        Already have an account?
        <a href="login.php">Login</a>
    </div>

</div>
</div>

</body>
</html>
