<?php
// confirmed_booking.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking Confirmed - Yoru Hotel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Montserrat', sans-serif;
        background-color: #f9f9f9;
        text-align: center;
    }
    .hero {
        position: relative;
        width: 100%;
        height: 60vh;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fbe8a6;
        text-align: center;
    }
    .hero::before {
        content: "";
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.5)),
                    url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?q=80&w=2070&auto=format&fit=crop') center/cover no-repeat;
        z-index: -1;
    }
    .hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: 4rem;
        text-shadow: 3px 3px 15px rgba(0,0,0,0.8);
    }
    .content {
        margin-top: -60px;
    }
    .card {
        border-radius: 20px;
        padding: 40px;
        background-color: #fff;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        display: inline-block;
        text-align: left;
        max-width: 500px;
    }
    .btn-home {
        background-color: #bfa05a;
        color: #fff;
        border: none;
        border-radius: 50px;
        padding: 12px 30px;
        font-weight: 600;
        transition: 0.3s;
        text-decoration: none;
    }
    .btn-home:hover {
        background-color: #fbe8a6;
        color: #000;
        transform: translateY(-3px);
    }
    footer {
        background-color: #111;
        color: #fbe8a6;
        padding: 40px 0;
        margin-top: 100px;
    }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="home.php">Yoru Hotel</a>
  </div>
</nav>

<section class="hero">
  <div>
    <h1>Booking Confirmed</h1>
    <p>Your night awaits under the Yoru sky ✨</p>
  </div>
</section>

<section class="content container text-center mt-5">
  <div class="card">
    <h3 class="mb-4 text-center">Thank You for Booking!</h3>
    <p>Your reservation has been successfully recorded.</p>
    <p class="text-muted">A confirmation email will be sent shortly.</p>
    <div class="text-center mt-4">
      <a href="index.php" class="btn-home">Return Home</a>
    </div>
  </div>
</section>

<footer>
  <div class="container">
    <p>&copy; <?php echo date('Y'); ?> Yoru Hotel. All rights reserved.</p>
  </div>
</footer>

</body>
</html>
