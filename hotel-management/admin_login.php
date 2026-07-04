<?php
session_start();

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Simple hardcoded admin check - no database needed
    if($username == "admin" && $password == "admin123"){

        $_SESSION['admin'] = true;
        header("Location: admin.php");
        exit();

    } else {

        $error = "Wrong Admin ID or Password!";

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: #0a0a0a; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .admin-box { background: #1a1a1a; padding: 40px; border-radius: 12px; width: 350px; text-align: center; border: 1px solid gold; }
        h1 { color: gold; margin-bottom: 5px; }
        p { color: gray; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 8px 0; border-radius: 8px; border: 1px solid #333; background: #111; color: white; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: gold; color: black; font-weight: bold; border: none; border-radius: 8px; cursor: pointer; margin-top: 10px; }
        .error { color: red; margin-bottom: 10px; }
    </style>
</head>

<body>

<div class="admin-box">

    <h1>🔐 Admin Login</h1>
    <p>Luxury Hotel Management</p>

    <?php if(isset($error)): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Admin ID" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

</div>

</body>
</html>