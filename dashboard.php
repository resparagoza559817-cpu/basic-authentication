<?php

session_start();


if (!isset($_SESSION['name']) || !isset($_SESSION['email'])) {
    header("Location: form.php");
    exit(); 
}

$cookie_name = isset($_COOKIE['user_name']) ? $_COOKIE['user_name'] : "Cookie not found";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Protected Page</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; padding: 20px; }
        .success { color: green; font-weight: bold; }
        .cookie-box { border: 1px solid #ccc; padding: 10px; background: #f9f9f9; }
    </style>
</head>
<body>

    <h1>Dashboard</h1>
    <p class="success">Access Granted! Authentication successful.</p>

    <hr>

    <h3>Welcome Message (From Session)</h3>
    <p>Hello, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>!</p>
    <p>Your registered email is: <em><?php echo htmlspecialchars($_SESSION['email']); ?></em></p>

    <div class="cookie-box">
        <h3>Cookie Data (From Browser)</h3>
        <p>Stored Cookie Name: <strong><?php echo htmlspecialchars($cookie_name); ?></strong></p>
    </div>

    <br>
    <a href="logout.php">Logout and Clear Session</a>

</body>
</html>