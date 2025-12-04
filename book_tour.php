<?php
session_start();
include 'includes/db.php'; // Database connection

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php?redirect=book_tours.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// CSRF token
if(empty($_SESSION['csrf_token'])){
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$success = '';
$error = '';

// Get item details from GET parameters
$item_name = $_GET['name'] ?? '';
$item_type = $_GET['type'] ?? '';
$item_cost = $_GET['cost'] ?? 0;
$item_location = $_GET['location'] ?? '';
$item_activities = $_GET['activities'] ?? '';

// Handle booking submission
if(isset($_POST['book'])){
    if(!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']){
        $error = "Invalid request. Please try again.";
    } else {
        $num_people = (int)$_POST['num_people'];
        $tour_date = $_POST['tour_date'];

        if(empty($tour_date) || $num_people < 1){
            $error = "Please select a valid date and number of people.";
        } else {
         $stmt = $conn->prepare("INSERT INTO bookings (user_id, item_type, item_name, item_cost, num_people, tour_date, location, activities) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issdiiss", $user_id, $item_type, $item_name, $item_cost, $num_people, $tour_date, $location, $activities);
$stmt->execute();

            $stmt->bind_param(
                "issdisis", 
                $user_id, 
                $item_type, 
                $item_name, 
                $item_cost, 
                $num_people, 
                $tour_date, 
                $item_location, 
                $item_activities
            );

            if($stmt->execute()){
                $success = "Booking confirmed for <strong>".htmlspecialchars($item_name)."</strong> on ".htmlspecialchars($tour_date).".";
            } else {
                $error = "Booking failed. Database error: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Tour - <?= htmlspecialchars($item_name) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Roboto', sans-serif;
    background: #f0f4f8;
    margin: 0;
    padding: 20px;
}
.container {
    max-width: 700px;
    margin: 40px auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
    font-family: 'Montserrat', sans-serif;
    color: #003d7a;
}
form label {
    display: block;
    margin: 12px 0 4px;
    font-weight: bold;
}
input[type="date"], input[type="number"], input[type="text"], input[type="submit"] {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    margin-bottom: 15px;
    box-sizing: border-box;
}
input[type="submit"] {
    background: #003d7a;
    color: #fff;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}
input[type="submit"]:hover {
    background: #00bcd4;
    color: #003d7a;
}
.success { color: green; text-align: center; margin: 10px 0; }
.error { color: red; text-align: center; margin: 10px 0; }

/* Booking Table */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
table th, table td {
    padding: 12px 15px;
    border: 1px solid #ddd;
    text-align: left;
}
table th {
    background: #003d7a;
    color: #fff;
    font-family: 'Montserrat', sans-serif;
}
table tr:nth-child(even) {
    background: #f2f6fa;
}
</style>
<script>
function updateTotal(){
    const cost = parseFloat(document.getElementById('item_cost').value);
    const people = parseInt(document.getElementById('num_people').value);
    if(!isNaN(cost) && !isNaN(people)){
        document.getElementById('total').innerText = "$" + (cost*people).toFixed(2);
    }
}
</script>
</head>
<body>

<div class="container">
    <h2>Book: <?= htmlspecialchars($item_name) ?></h2>

    <?php if($success) echo "<p class='success'>$success</p>"; ?>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>

    <form method="post" action="">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        <input type="hidden" id="item_cost" name="item_cost" value="<?= htmlspecialchars($item_cost) ?>">
        <input type="hidden" name="item_name" value="<?= htmlspecialchars($item_name) ?>">
        <input type="hidden" name="item_type" value="<?= htmlspecialchars($item_type) ?>">
        <input type="hidden" name="item_location" value="<?= htmlspecialchars($item_location) ?>">
        <input type="hidden" name="item_activities" value="<?= htmlspecialchars($item_activities) ?>">

        <label for="tour_date">Select Date:</label>
        <input type="date" id="tour_date" name="tour_date" required min="<?= date('Y-m-d') ?>">

        <label for="num_people">Number of People:</label>
        <input type="number" id="num_people" name="num_people" value="1" min="1" onchange="updateTotal()" required>

        <p>Total Cost: <strong id="total">$<?= number_format($item_cost,2) ?></strong></p>

        <input type="submit" name="book" value="Confirm Booking">
    </form>

    <table>
        <tr>
            <th>Item Name</th>
            <th>Type</th>
            <th>Location</th>
            <th>Activities</th>
            <th>Cost per Person</th>
        </tr>
        <tr>
            <td><?= htmlspecialchars($item_name) ?></td>
            <td><?= htmlspecialchars($item_type) ?></td>
            <td><?= htmlspecialchars($item_location) ?></td>
            <td><?= htmlspecialchars($item_activities) ?></td>
            <td>$<?= number_format($item_cost,2) ?></td>
        </tr>
    </table>

    <p style="text-align:center; margin-top:20px;"><a href="tours.php" style="color:#003d7a; text-decoration:underline;">Back to Tours</a></p>
</div>

<script>updateTotal();</script>
</body>
</html>
