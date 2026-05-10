<?php
// admin/update_booking.php
session_start();
require_once '../config/db.php';

// Check if logged in
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['booking_id']) && isset($_POST['action'])) {
    $booking_id = $_POST['booking_id'];
    $action = $_POST['action'];

    try {
        if ($action === 'update_status' && isset($_POST['status'])) {
            $status = $_POST['status'];
            $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
            $stmt->execute([$status, $booking_id]);
            $_SESSION['msg'] = "Booking #$booking_id status updated to $status.";
        } 
        elseif ($action === 'update_payment') {
            $stmt = $pdo->prepare("UPDATE payments SET payment_status = 'Paid' WHERE booking_id = ?");
            $stmt->execute([$booking_id]);
            $_SESSION['msg'] = "Payment for Booking #$booking_id marked as Paid.";
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error updating database: " . $e->getMessage();
    }
}

header("Location: dashboard.php");
exit;
?>
