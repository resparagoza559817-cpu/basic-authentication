<?php
session_start();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
  
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

  
    if (!empty($name) && !empty($email)) {
        
      
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;

     
    
        setcookie("user_name", $name, time() + 3600, "/");

       
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Both fields are required!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login Form</title>
</head>
<body>
    <h2>User Authentication Form</h2>
    
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST" action="form.php">
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <button type="submit">Submit and Login</button>
    </form>
</body>
</html>