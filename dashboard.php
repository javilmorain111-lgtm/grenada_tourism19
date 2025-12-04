<?php

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
?>

<h2>Admin Dashboard</h2>

<h3>Messages</h3>
<table>
    <tr><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th></tr>
    <?php
    $messages = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");
    while($msg = $messages->fetch_assoc()){
        echo "<tr>
                <td>{$msg['name']}</td>
                <td>{$msg['email']}</td>
                <td>{$msg['subject']}</td>
                <td>{$msg['message']}</td>
                <td>{$msg['created_at']}</td>
              </tr>";
    }
    ?>
</table>

<h3>Tour Bookings</h3>
<table>
    <tr><th>User ID</th><th>Tour</th><th>Participants</th><th>Date</th><th>Booked At</th></tr>
    <?php
    $bookings = $conn->query("SELECT * FROM bookings ORDER BY created_at DESC");
    while($b = $bookings->fetch_assoc()){
        echo "<tr>
                <td>{$b['user_id']}</td>
                <td>{$b['tour_name']}</td>
                <td>{$b['participants']}</td>
                <td>{$b['date']}</td>
                <td>{$b['created_at']}</td>
              </tr>";
    }
    ?>
</table>

<?php include 'includes/footer.php'; ?>
