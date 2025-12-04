<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if(isset($_GET['id'])){
    $booking_id = (int)$_GET['id'];

    // Optional: verify the booking belongs to this user
    $stmt = $conn->prepare("DELETE FROM bookings WHERE booking_id=? AND user_id=?");
    $stmt->bind_param("ii", $booking_id, $user_id);
    if($stmt->execute()){
        $_SESSION['success'] = "Booking canceled successfully.";
    } else {
        $_SESSION['error'] = "Failed to cancel booking.";
    }
}

header("Location: profile.php");
exit;
?>
