<?php
session_start();
require 'db_connect.php'; // provides $pdo (PDO instance)

if (!isset($_SESSION['user_id'])) {
    header("Location: login_page.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php?error=invalid_request");
    exit;
}

$bookingId = (int) $_GET['id'];
$userId = (int) $_SESSION['user_id'];

try {
    // Update booking to 'cancelled' but ensure the booking belongs to logged-in user
    $stmt = $pdo->prepare("
        UPDATE bookings
        SET status = 'cancelled'
        WHERE id = :id AND user_id = :uid
    ");
    $stmt->execute([
        ':id'  => $bookingId,
        ':uid' => $userId
    ]);

    // If no rows affected, either booking doesn't exist or doesn't belong to user
    if ($stmt->rowCount() === 0) {
        header("Location: index.php?error=not_found_or_unauthorized");
        exit;
    }

    // success — redirect to main menu with flag
    header("Location: index.php?cancelled=1");
    exit;

} catch (PDOException $e) {
    // log error in server logs (don't expose DB error to users)
    error_log("Cancel booking error: " . $e->getMessage());
    header("Location: index.php?error=cancel_failed");
    exit;
}
?>