<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo "Unauthorized.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'] ?? '';
    $fullname = $_SESSION['fullname'] ?? '';
    $email = $_SESSION['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $room = $_POST['room'] ?? '';
    $checkin = $_POST['checkin'] ?? '';
    $checkout = $_POST['checkout'] ?? '';
    $guests = $_POST['guests'] ?? 1;

    // Validate
    if (!$fullname || !$email || !$room || !$checkin || !$checkout || !$phone) {
        echo "Please fill in all required fields.";
        exit;
    }

    if ($checkout <= $checkin) {
        echo "Invalid date range.";
        exit;
    }

    // Check for overlap (USE `room` not `room_type`)
    $stmt = $pdo->prepare("
        SELECT COUNT(*) AS count
        FROM bookings
        WHERE room = :room
        AND (
            (checkin <= :checkin AND checkout > :checkin)
            OR
            (checkin < :checkout AND checkout >= :checkout)
        )
    ");
    $stmt->execute([
        ':room' => $room,
        ':checkin' => $checkin,
        ':checkout' => $checkout
    ]);
    $result = $stmt->fetch();

    $capacity = [
        'Moonlit Sanctuary' => 5,
        'Midnight Horizon' => 5,
        'Stellar Executive' => 3,
        'Lunar Presidential' => 2,
        'Nocturne Penthouse' => 1,
        'Eclipse Residence (Private Inquiry)' => 1
    ];

    if ($result['count'] >= ($capacity[$room] ?? 0)) {
        echo "Sorry, this room type is fully booked for your selected dates.";
        exit;
    }

    // Insert booking (USE `room`)
    $insert = $pdo->prepare("
        INSERT INTO bookings (user_id, name, email, phone, room, checkin, checkout, guests)
        VALUES (:user_id, :fullname, :email, :phone, :room, :checkin, :checkout, :guests)
    ");
    $success = $insert->execute([
        ':user_id' => $user_id,
        ':fullname' => $fullname,
        ':email' => $email,
        ':phone' => $phone,
        ':room' => $room,
        ':checkin' => $checkin,
        ':checkout' => $checkout,
        ':guests' => $guests
    ]);

    if ($success) {
        echo "Booking confirmed!";
    } else {
        echo "Error saving booking.";
    }
}
?>
