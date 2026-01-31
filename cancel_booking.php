<?php
session_start();
include 'connection.php'; // make sure $conn is your DB connection

if (isset($_POST['booking_id']) && isset($_SESSION['user_id'])) {
    $booking_id = intval($_POST['booking_id']);
    $user_id = intval($_SESSION['user_id']);

    // Secure prepared statement
    $sql = "UPDATE booking SET status = 'cancelled' 
            WHERE b_id = ? AND user_id = ? AND status = 'confirmed'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $booking_id, $user_id);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        echo "success";
    } else {
        echo "error";
    }

    $stmt->close();
}
?>
