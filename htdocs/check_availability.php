<?php
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomType = $_POST['room'] ?? '';
    $checkin  = $_POST['checkin'] ?? '';
    $checkout = $_POST['checkout'] ?? '';

    if (empty($roomType) || empty($checkin) || empty($checkout)) {
        echo json_encode(['status' => 'error', 'message' => 'Missing fields']);
        exit;
    }

    // Correct overlap logic
    $stmt = $pdo->prepare("
        SELECT COUNT(*) AS count
        FROM bookings
        WHERE room = :room
        AND status = 'active'
        AND (
                (checkin <= :checkin AND checkout > :checkin)
                    OR
                (checkin < :checkout AND checkout >= :checkout)
            )
    ");

    $stmt->execute([
        ':room'     => $roomType,
        ':checkin'  => $checkin,
        ':checkout' => $checkout
    ]);

    $result = $stmt->fetch();

    // Room capacities
    $capacity = [
        'Moonlit Sanctuary' => 5,
        'Midnight Horizon' => 5,
        'Stellar Executive' => 3,
        'Lunar Presidential' => 2,
        'Nocturne Penthouse' => 2,
        'Eclipse Residence' => 1
    ];

    $available = max(0, ($capacity[$roomType] ?? 0) - $result['count']);

    echo json_encode([
        'status' => 'success',
        'available' => $available,
        'capacity' => $capacity[$roomType] ?? 0
    ]);
}
?>
