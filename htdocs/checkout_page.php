<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_page.php");
    exit;
}   

if (!isset($_GET['id'])) {
    die("Booking not found.");
}

$bookingId = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT * FROM bookings 
    WHERE id = :id AND user_id = :uid
    LIMIT 1
");
$stmt->execute([
    ':id' => $bookingId,
    ':uid' => $_SESSION['user_id']
]);

$booking = $stmt->fetch();

if (!$booking) {
    die("Booking not found or unauthorized.");
}

// Room prices
$roomPrices = [
    'Moonlit Sanctuary' => 3499,
    'Midnight Horizon' => 3799,
    'Stellar Executive' => 4599,
    'Lunar Presidential' => 5899,
    'Nocturne Penthouse' => 7299,
    'Eclipse Residence (Private Inquiry)' => 9999
];

$pricePerNight = $roomPrices[$booking['room']] ?? 0;

// Calculate nights
$checkin = new DateTime($booking['checkin']);
$checkout = new DateTime($booking['checkout']);
$nights = $checkin->diff($checkout)->days;

$total = $nights * $pricePerNight;

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout – Yoru Hotel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Montserrat', sans-serif;
    background-color: #f9f9f9;
}

/* Center card layout */
.checkout-wrapper {
    padding-top: 120px;
    padding-bottom: 80px;
}

/* Main card styling */
.checkout-card {
    background: #fff;
    border-radius: 20px;
    padding: 40px 50px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
}

/* Gold Section Title */
.section-header {
    border-left: 6px solid #bfa05a;
    padding-left: 15px;
    margin-bottom: 25px;
}

.section-header h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.6rem;
    margin: 0;
    color: #2f2f2f;
}

.info-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
}

.info-row span {
    font-size: 1rem;
}

.total-box {
    background: #fbe8a6;
    padding: 15px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1.2rem;
}

/* Buttons */
.btn-gold {
    background-color: #bfa05a;
    color: white;
    border-radius: 50px;
    padding: 12px 30px;
    font-weight: 600;
    border: none;
}

.btn-gold:hover {
    background-color: #fbe8a6;
    color: #000;
}

.btn-outline-dark {
    border-radius: 50px;
    padding: 12px 30px;
}

</style>
</head>

<body>

<div class="container checkout-wrapper">

    <div class="checkout-card mx-auto" style="max-width: 650px;">

        <!-- Title -->
        <div class="section-header">
            <h3>Review Your Booking</h3>
        </div>

        <!-- Booking Info -->
        <div class="info-row"><span><strong>Room:</strong></span><span><?= htmlspecialchars($booking['room']); ?></span></div>
        <div class="info-row"><span><strong>Check-in:</strong></span><span><?= $booking['checkin']; ?></span></div>
        <div class="info-row"><span><strong>Check-out:</strong></span><span><?= $booking['checkout']; ?></span></div>
        <div class="info-row"><span><strong>Guests:</strong></span><span><?= $booking['guests']; ?></span></div>
        <div class="info-row"><span><strong>Nights:</strong></span><span><?= $nights; ?></span></div>
        <div class="info-row"><span><strong>Price per night:</strong></span><span>₱<?= number_format($pricePerNight); ?></span></div>

        <hr>

        <!-- Total -->
        <div class="total-box text-center">
            Total: ₱<?= number_format($total); ?>
        </div>

        <hr>

        <!-- Buttons -->
        <div class="d-flex justify-content-between mt-4">

            <a href="index.php" class="btn btn-outline-dark">Back</a>

            <a href="cancel_booking.php?id=<?= $bookingId ?>" 
                class="btn btn-outline-dark"
                onclick="return confirm('Cancel this booking?');">
                Cancel
            </a>


            <a href="confirm_checkout.php?id=<?= $bookingId ?>" class="btn btn-gold">
                Confirm
            </a>

        </div>

    </div>
</div>

</body>
</html>
