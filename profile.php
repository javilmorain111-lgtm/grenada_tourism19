<?php
session_start();
include 'includes/db.php'; // Database connection

// Protect page: only logged-in users can access
if(!isset($_SESSION['user_id'])){
    $_SESSION['redirect_after_login'] = 'profile.php';
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];

// Fetch user info
$stmt = $conn->prepare("SELECT email, created_at FROM users WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_info = $result->fetch_assoc();

// Fetch user bookings (optimized)
$stmt = $conn->prepare("SELECT booking_id, item_name, tour_date, num_people, item_cost, total_cost, booked_at FROM bookings WHERE user_id=? ORDER BY tour_date ASC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$bookings = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile - Spice Isle Tours</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto&display=swap" rel="stylesheet">
<style>
/* Base Styles */
body {
    font-family: 'Roboto', sans-serif;
    background: #f5f5f5;
    margin: 0;
    padding: 20px;
}
.container {
    max-width: 950px;
    width: 95%;
    margin: 20px auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}

/* Header */
h2 {
    color: #003d7a;
    font-family: 'Montserrat', sans-serif;
    text-align: center;
    margin-bottom: 20px;
}

/* Profile Card */
.profile-card {
    background: #007bff;
    color: white;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.profile-info p {
    margin: 4px 0;
}

/* Buttons */
.btn {
    display: inline-block;
    padding: 8px 12px;
    margin: 5px 0;
    text-decoration: none;
    border-radius: 4px;
    color: #fff;
    font-weight: bold;
}
.btn-book { background: #28a745; }
.btn-book:hover { background: #218838; }
.btn-logout { background: #dc3545; }
.btn-logout:hover { background: #c82333; }
.btn-cancel { background: #ff5722; font-size: 0.9rem; padding: 5px 10px; }
.btn-cancel:hover { background: #e64a19; }

/* Table Styles */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
table th, table td {
    padding: 12px 15px;
    border: 1px solid #ddd;
    text-align: left;
}
table th {
    background-color: #0056b3;
    color: white;
    font-family: 'Montserrat', sans-serif;
}
tr:nth-child(even) { background: #f1f5f9; }
tr:hover { background: #cfe2ff; cursor: pointer; }

/* Responsive */
@media(max-width:768px){
    table, th, td { font-size: 14px; }
    .profile-card { flex-direction: column; align-items: flex-start; }
}

/* Messages */
.success { color: green; text-align: center; margin: 10px 0; }
.error { color: red; text-align: center; margin: 10px 0; }

</style>
</head>
<body>
<div class="container">
    <div class="profile-card">
        <div class="profile-info">
            <h3><?= htmlspecialchars($full_name) ?></h3>
            <p>Email: <?= htmlspecialchars($user_info['email']) ?></p>
            <p>Member since: <?= date("F j, Y", strtotime($user_info['created_at'])) ?></p>
        </div>
        <a class="btn btn-logout" href="logout.php">Logout</a>
    </div>

    <h3>Your Bookings:</h3>
    <?php if($bookings->num_rows > 0): ?>
        <table>
            <tr>
                <th>Booking Name</th>
                <th>Tour Date</th>
                <th>Number of People</th>
                <th>Cost per Person</th>
                <th>Total Cost</th>
                <th>Booked At</th>
                <th>Action</th>
            </tr>
            <?php while($row = $bookings->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['item_name']) ?></td>
                    <td><?= htmlspecialchars($row['tour_date']) ?></td>
                    <td><?= htmlspecialchars($row['num_people']) ?></td>
                    <td>$<?= number_format($row['item_cost'],2) ?></td>
                    <td>$<?= number_format($row['total_cost'],2) ?></td>
                    <td><?= htmlspecialchars($row['booked_at']) ?></td>
                    <td>
                        <a href="cancel_booking.php?id=<?= $row['booking_id'] ?>" class="btn btn-cancel" onclick="return confirm('Are you sure you want to cancel this booking?')">Cancel</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>You have not booked any tours yet.</p>
    <?php endif; ?>

    <a class="btn btn-book" href="tours.php">Book a New Tour</a>
</div>
</body>
</html>
