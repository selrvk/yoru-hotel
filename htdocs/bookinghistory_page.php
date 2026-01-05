<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_page.php");
    exit();
}

$userId = $_SESSION['user_id'];

// Get confirmed bookings
$stmt1 = $pdo->prepare("
    SELECT room, checkin, checkout, status
    FROM bookings 
    WHERE user_id = :uid AND status = 'confirmed'
    ORDER BY checkin DESC
");
$stmt1->execute([':uid' => $userId]);
$confirmed = $stmt1->fetchAll();

// Get cancelled bookings
$stmt2 = $pdo->prepare("
    SELECT room, checkin, checkout, status
    FROM bookings 
    WHERE user_id = :uid AND status = 'cancelled'
    ORDER BY checkin DESC
");
$stmt2->execute([':uid' => $userId]);
$cancelled = $stmt2->fetchAll();
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Booking History - Yoru Hotel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">

<style>
body {
    background-color: #f9f9f9;
    font-family: 'Montserrat', sans-serif;
}
.container-box {
    background: #fff;
    padding: 40px;
    margin-top: 120px;
    margin-bottom: 60px;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}
h2 {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    margin-bottom: 30px;
    text-align: center;
    color: #333;
}
.table thead {
    background-color: #bfa05a;
    color: #fff;
}
.badge-confirmed {
    background-color: #28a745;
}
.badge-cancelled {
    background-color: #dc3545;
}
.back-btn {
    background-color: #bfa05a;
    color: #fff;
    border-radius: 50px;
    padding: 10px 28px;
    border: none;
    transition: 0.3s;
}
.back-btn:hover {
    background-color: #fbe8a6;
    color: #000;
    transform: translateY(-2px);
}
</style>

</head>
<body>

<!-- NAVBAR (same as home page) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">Yoru Hotel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">

        <li class="nav-item"><a class="nav-link" href="index.php#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#rooms">Rooms</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#contact">Contact</a></li>

        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>

      </ul>
    </div>
  </div>
</nav>

<!-- MAIN CONTENT -->
<div class="container container-box">
    <h2>Booking History</h2>

    <!-- Confirmed Bookings -->
    <h4 class="mt-4 mb-3 text-success">Confirmed Bookings</h4>
    <?php if (empty($confirmed)): ?>
        <p class="text-muted">No confirmed bookings yet.</p>
    <?php else: ?>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Room</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($confirmed as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['room']) ?></td>
                    <td><?= $c['checkin'] ?></td>
                    <td><?= $c['checkout'] ?></td>
                    <td><span class="badge badge-confirmed">Confirmed</span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>


    <!-- Cancelled Bookings -->
    <h4 class="mt-5 mb-3 text-danger">Cancelled Bookings</h4>
    <?php if (empty($cancelled)): ?>
        <p class="text-muted">No cancelled bookings.</p>
    <?php else: ?>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Room</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($cancelled as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['room']) ?></td>
                    <td><?= $c['checkin'] ?></td>
                    <td><?= $c['checkout'] ?></td>
                    <td><span class="badge badge-cancelled">Cancelled</span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="index.php" class="btn back-btn">Back to Menu</a>
    </div>

</div>

</body>
</html>
