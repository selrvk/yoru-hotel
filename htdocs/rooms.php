<?php

session_start();

// Optional: extract first name for greeting
$first_name = '';
if (isset($_SESSION['fullname'])) {
    $first_name = explode(' ', trim($_SESSION['fullname']))[0];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rooms - Yoru Hotel</title>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Montserrat', sans-serif;
        scroll-behavior: smooth;
        background-color: #f9f9f9;
    }

    /* Navbar */
    .navbar {
        transition: 0.3s;
    }
    .navbar.scrolled {
        background-color: rgba(0,0,0,0.9) !important;
    }

    .hero {
    position: relative;
    width: 100%;
    height: 100vh; /* Taller so background is clearly visible */
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: #fbe8a6;
    padding-top: 80px;  /* prevent navbar overlap */
    overflow: hidden;
}

.hero::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;

    background-image:
        linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.4)),
        url("https://icosaka.com/wp-content/uploads/2023/02/thumbnail-guestroom.jpg");

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    /* Force visibility */
    opacity: 1;
}



    .hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: 4.5rem;
        font-weight: 700;
        text-shadow: 3px 3px 15px rgba(0,0,0,0.7);
    }
    .hero p {
        font-size: 1.6rem;
        margin-bottom: 30px;
        color: #fbe8a6;
    }

    /* Sections */
    .section {
        padding: 100px 0;
    }

    /* Section Headers */
    h2 {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        margin-bottom: 60px;
        text-align: center;
        color: #333;
        position: relative;
    }
    h2::after {
        content: '';
        width: 60px;
        height: 3px;
        background-color: #fbe8a6;
        display: block;
        margin: 15px auto 0;
        border-radius: 2px;
    }

    /* Room Cards */
    .card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
        background-color: #fff;
    }
    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }
    .card-img-top {
        height: 240px;
        object-fit: cover;
        transition: transform 0.4s;
    }
    .card:hover .card-img-top {
        transform: scale(1.05);
    }
    .card-title {
        font-weight: 600;
        font-size: 1.3rem;
        color: #333;
    }
    .card-text {
        color: #555;
        font-size: 0.95rem;
    }
    .card .btn {
        background-color: #bfa05a;
        border: none;
        color: #fff;
        border-radius: 50px;
        padding: 10px 30px;
        font-weight: 600;
        transition: 0.3s;
    }
    .card .btn:hover {
        background-color: #fbe8a6;
        color: #000;
        transform: translateY(-2px);
    }

    /* Footer */
    footer {
        background-color: #111;
        color: #fbe8a6;
        padding: 40px 0;
        text-align: center;
        font-weight: 500;
        font-size: 0.95rem;
    }

    /* Back to Top Button (optional luxury touch) */
    .back-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: #fbe8a6;
        color: #000;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        opacity: 0;
        visibility: hidden;
        transition: 0.3s;
        z-index: 1000;
    }
    .back-to-top.show {
        opacity: 1;
        visibility: visible;
    }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">Yoru Hotel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="rooms.php">Rooms</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#contact">Contact</a></li>

        <?php if (isset($_SESSION['user_id'])): ?>
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="login_page.php">Login</a></li>
            <li class="nav-item"><a class="nav-link" href="register_page.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div>
        <h1>Our Rooms</h1>
        <p>Discover luxury redefined in every detail</p>
    </div>
</section>

<!-- Rooms Grid -->
<section class="section bg-light">
    <div class="container">
        <h2>Exclusive Room Collection</h2>
        <div class="row g-5">
        <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="https://icosaka.com/wp-content/uploads/2023/02/XOTG_810x500.jpg" class="card-img-top" alt="Classic Room">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Eclipse Residence</h5>
                        <p class="card-text">Timeless comfort with premium bedding and serene garden or city views.</p>
                        <div class="mt-auto">
                            <a href="booking.php" class="btn w-100">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="https://icosaka.com/wp-content/uploads/2023/02/TARN_810x500.jpg" class="card-img-top" alt="Presidential Suite">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Nocturne Penthouse</h5>
                        <p class="card-text">The pinnacle of luxury with private terrace, panoramic ocean views, and a private jacuzzi.</p>
                        <div class="mt-auto">
                            <a href="booking.php" class="btn w-100">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="https://icosaka.com/wp-content/uploads/2023/02/thumbnail-2bdr-residence-texg.jpg" class="card-img-top" alt="Classic Room">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Lunar Presidential</h5>
                        <p class="card-text">Timeless comfort with premium bedding and serene garden or city views.</p>
                        <div class="mt-auto">
                            <a href="booking.php" class="btn w-100">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="https://icosaka.com/wp-content/uploads/2023/02/TLOG_810x500.jpg" class="card-img-top" alt="Classic Room">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Stellar Executive</h5>
                        <p class="card-text">Timeless comfort with premium bedding and serene garden or city views.</p>
                        <div class="mt-auto">
                            <a href="booking.php" class="btn w-100">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="https://icosaka.com/wp-content/uploads/2023/02/XDBG_810x500-1.jpg" class="card-img-top" alt="Deluxe Room">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Midnight Horizon</h5>
                        <p class="card-text">Elegant design with floor-to-ceiling windows and uninterrupted sea horizons.</p>
                        <div class="mt-auto">
                            <a href="booking.php" class="btn w-100">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="https://icosaka.com/wp-content/uploads/2023/02/thumbnail-1bdr-residence-city-view.jpg" class="card-img-top" alt="Classic Room">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Moonlight Sanctuary</h5>
                        <p class="card-text">Timeless comfort with premium bedding and serene garden or city views.</p>
                        <div class="mt-auto">
                            <a href="booking.php" class="btn w-100">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="booking.php" class="btn btn-section btn-outline-dark" style="padding: 14px 50px; font-size: 1.1rem;">View All Rooms & Rates</a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="container">
        <p>&copy; <?php echo date('Y'); ?> Yoru Hotel. All rights reserved.</p>
    </div>
</footer>

<!-- Back to Top Button -->
<a href="#" class="back-to-top">
    ↑
</a>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Back to top button
    const backToTop = document.querySelector('.back-to-top');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            backToTop.classList.add('show');
        } else {
            backToTop.classList.remove('show');
        }
    });
</script>
</body>
</html>