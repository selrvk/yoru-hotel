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

// Update booking status to confirmed
$stmt = $pdo->prepare("
    UPDATE bookings 
    SET status = 'confirmed'
    WHERE id = :id AND user_id = :uid
");
$stmt->execute([
    ':id' => $bookingId,
    ':uid' => $_SESSION['user_id']
]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking Confirmed – Yoru Hotel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Montserrat', sans-serif;
    background-color: #f9f9f9;
}

.wrapper {
    padding-top: 150px;
    padding-bottom: 80px;
}

.card-confirm {
    background: #fff;
    max-width: 600px;
    margin: auto;
    padding: 40px 50px;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

.card-confirm h2 {
    font-family: 'Playfair Display', serif;
    margin-bottom: 20px;
}

.notice-box {
    background: #fff4c4;
    padding: 15px;
    border-radius: 12px;
    margin-top: 20px;
}

.btn-gold {
    background-color: #bfa05a;
    color: white;
    border-radius: 50px;
    padding: 12px 30px;
    font-weight: 600;
    border: none;
    margin-top: 25px;
}

.btn-gold:hover {
    background-color: #fbe8a6;
    color: #000;
}
</style>

</head>
<body>

<div class="wrapper">
    <div class="card-confirm">
        
        <h2>✔ Booking Confirmed</h2>
        <p>Your stay has been successfully confirmed.</p>

        <div class="notice-box">
            <strong>Online payment is not implemented yet.</strong><br>
            Please settle your payment upon arrival.
        </div>

        <a href="index.php" class="btn btn-gold">Back to Main Menu</a>

    </div>
</div>

</body>
</html>
