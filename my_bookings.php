<?php
session_start();
include 'includes/db.php'; // Database connection

// Redirect if not logged in
if(!isset($_SESSION['user_email'])){
    header("Location: login.php");
    exit;
}

$user_email = $_SESSION['user_email'];

// Fetch all bookings for the user
$stmt = $conn->prepare("SELECT tour_name, people, total_cost, booking_date FROM bookings WHERE user_email = ? ORDER BY booking_date DESC");
if(!$stmt){
    die("Database error: " . $conn->error);
}
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();

$bookings = [];
while($row = $result->fetch_assoc()){
    $bookings[] = $row;
}

$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Bookings | Discover Grenada</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto&display=swap" rel="stylesheet">
<style>
body { margin:0; font-family:'Roboto',sans-serif; background:#e0f7fa; color:#333; }
.navbar { display:flex; justify-content:space-between; align-items:center; padding:15px 30px; background:#003d7a; flex-wrap:wrap; box-shadow:0 2px 10px rgba(0,0,0,0.2); }
.navbar .logo img { height:50px; }
.navbar ul { list-style:none; display:flex; margin:0; padding:0; gap:20px; flex-wrap:wrap; }
.navbar ul li a { text-decoration:none; color:#fff; font-weight:600; padding:8px 12px; border-radius:5px; transition:0.3s; }
.navbar ul li a:hover { background:#00bcd4; color:#003d7a; }

.container { width:90%; max-width:900px; margin:50px auto; background:#fff; border-radius:12px; padding:30px; box-shadow:0 4px 20px rgba(0,0,0,0.2); }
h2 { color:#003d7a; margin-bottom:25px; text-align:center; }
.booking-card { background: rgba(255,255,255,0.95); border-radius:12px; padding:20px; margin-bottom:20px; box-shadow:0 4px 12px rgba(0,0,0,0.1); transition:0.3s; }
.booking-card:hover { transform:translateY(-3px) scale(1.01); box-shadow:0 8px 20px rgba(0,0,0,0.15); }
.booking-card h3 { margin:0 0 10px 0; color:#007BFF; }
.booking-card p { margin:5px 0; color:#004c8c; }
.no-bookings { text-align:center; color:#555; font-size:1.1rem; padding:20px; background:#f0f0f0; border-radius:10px; }

.back-btn { display:block; width:50%; max-width:200px; margin:30px auto 0; padding:12px; text-align:center; text-decoration:none; border-radius:8px; font-weight:bold; background:#007BFF; color:white; }
.back-btn:hover { background:#0056b3; }
</style>
</head>
<body>

<nav class="navbar">
    <div class="logo"><a href="index.php"><img src="images/grenada_logo.jpg" alt="Grenada Logo"></a></div>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="tours.php">Tours</a></li>
        <li><a href="beaches.php">Beaches</a></li>
        <li><a href="hotels.php">Hotels</a></li>
        <li><a href="waterfalls.php">Waterfalls</a></li>
        <li><a href="culture.php">Culture</a></li>
        <li><a href="volcanoes_and_mountains.php">Volcanoes & Mountains</a></li>
        <li><a href="contact.php">Contact</a></li>
    </ul>
</nav>

<div class="container">
    <h2>My Bookings</h2>

    <?php if(count($bookings) > 0): ?>
        <?php foreach($bookings as $booking): ?>
            <div class="booking-card">
                <h3><?php echo htmlspecialchars($booking['tour_name']); ?></h3>
                <p><strong>People:</strong> <?php echo htmlspecialchars($booking['people']); ?></p>
                <p><strong>Total Cost:</strong> $<?php echo htmlspecialchars($booking['total_cost']); ?> USD</p>
                <p><strong>Booking Date:</strong> <?php echo date("F j, Y, g:i a", strtotime($booking['booking_date'])); ?></p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="no-bookings">You have not booked any tours yet.</div>
    <?php endif; ?>

    <a href="tours.php" class="back-btn">← Back to Tours</a>
</div>

</body>
</html>
