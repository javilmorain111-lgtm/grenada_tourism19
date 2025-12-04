<?php
session_start();

// Get user's name BEFORE destroying session
$full_name = $_SESSION['full_name'] ?? 'User';

// Handle logout confirmation
if(isset($_POST['confirm_logout'])){
    // Clear all session variables
    $_SESSION = array();

    // Destroy the session completely
    if (session_id() != "" || isset($_COOKIE[session_name()])) {
        session_destroy();
        setcookie(session_name(), '', time() - 42000, '/');
    }

    // Redirect to homepage with a logout message
    header("Location: index.php?logged_out=1");
    exit;
}

// If user is not logged in, redirect immediately
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Logout - Spice Isle Tours</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f5f5f5;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
.container {
    background: #fff;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    width: 90%;
    max-width: 450px;
    text-align: center;
}
h2 { color: #003d7a; margin-bottom: 25px; font-size: 1.5rem; }
.btn {
    padding: 12px 25px;
    margin: 10px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    color: #fff;
    font-size: 1em;
    font-weight: bold;
    display: inline-block;
    text-decoration: none;
}
.btn-yes { background: #dc3545; }
.btn-yes:hover { background: #c82333; }
.btn-no { background: #007bff; }
.btn-no:hover { background: #0056b3; }
</style>
</head>
<body>
<div class="container">
    <h2>Are you sure you want to logout, <?= htmlspecialchars($full_name) ?>?</h2>
    <form method="post" action="">
        <button type="submit" name="confirm_logout" class="btn btn-yes">Yes, Logout</button>
        <a href="index.php" class="btn btn-no">No, Stay Logged In</a>
    </form>
</div>
</body>
</html>
