<?php
session_start();
require 'db_connect.php';
$userActive = [];
$userConfirmed = [];

if (isset($_SESSION['user_id'])) {
    // Active bookings (not confirmed/cancelled)
    $stmt = $pdo->prepare("
        SELECT id, room, checkin, checkout 
        FROM bookings 
        WHERE user_id = :uid AND status = 'active'
        ORDER BY checkin ASC
    ");
    $stmt->execute([':uid' => $_SESSION['user_id']]);
    $userActive = $stmt->fetchAll();

    // Confirmed bookings
    $stmt2 = $pdo->prepare("
        SELECT room, checkin, checkout 
        FROM bookings 
        WHERE user_id = :uid AND status = 'confirmed'
        ORDER BY checkin ASC
    ");
    $stmt2->execute([':uid' => $_SESSION['user_id']]);
    $userConfirmed = $stmt2->fetchAll();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Yoru Hotel</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">

<style>
  :root {
    --bg-light: #f9f9f9;
    --bg-white: #ffffff;
    --text-dark: #2f2f2f;
    --text-muted: #555;
    --border-color: #ddd;
    --card-bg: #ffffff;
  }

  body {
    font-family: 'Montserrat', sans-serif;
    scroll-behavior: smooth;
    background-color: var(--bg-light);
    overflow-x: hidden;
    transition: background-color 0.4s ease;
  }

  body.dark-mode {
    --bg-light: #0f0f0f;
    --bg-white: #1a1a1a;
    --text-dark: #f0f0f0;
    --text-muted: #bbbbbb;
    --border-color: #333;
    --card-bg: #222222;
    background-color: #0f0f0f;
    color: #e0e0e0;
  }

  /* Navbar */
  .navbar {
    transition: all 0.4s ease;
  }
  .navbar.scrolled {
    background-color: rgba(0,0,0,0.95) !important;
    box-shadow: 0 4px 20px rgba(0,0,0,0.5);
  }
  .navbar a.nav-link.active {
    color: #fbe8a6 !important;
    text-shadow: 0 0 8px rgba(251,232,166,0.8);
  }

  /* Dark mode adjustments */
  body.dark-mode .navbar {
    background-color: #111 !important;
  }
  body.dark-mode .bg-light {
    background-color: #1a1a1a !important;
  }
  body.dark-mode .bg-white {
    background-color: #222 !important;
  }
  body.dark-mode hr {
    border-color: #333 !important;
  }
  body.dark-mode .form-control {
    background-color: #333;
    border-color: #444;
    color: #fff;
  }
  body.dark-mode .form-control::placeholder {
    color: #aaa;
  }
  body.dark-mode #contact form {
    background: #222;
    box-shadow: 0 8px 30px rgba(0,0,0,0.4);
  }

body.dark-mode #roomsCarousel h2,
body.dark-mode #roomsCarousel p,
body.dark-mode #roomsCarousel .lead,
body.dark-mode #roomsCarousel .text-muted {
  color: #fff9e4ff !important;
  text-shadow: 0 2px 10px rgba(0,0,0,0.6);
}

body.dark-mode #roomsCarousel .bg-white {
  background-color: #1a1a1a !important;
  border: 1px solid #333;
}

body.dark-mode #roomsCarousel .btn-book {
  background-color: #fbe8a6 !important;
  color: #000 !important;
  font-weight: 600;
}

body.dark-mode #roomsCarousel .btn-book:hover {
  background-color: #fff !important;
  transform: translateY(-3px);
  box-shadow: 0 12px 30px rgba(251, 232, 166, 0.3);
}

body.dark-mode .carousel-item img {
  filter: brightness(0.75) contrast(1.1);
}

  /* Hero Section */
  .hero {
    position: relative;
    width: 100vw;
    height: 100vh;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: #fbe8a6;
  }
  .video-container {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    z-index: 0;
    overflow: hidden;
  }
  .video-container iframe {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    border: none;
    pointer-events: none;
  }
  .hero::before {
    content: "";
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.45);
    z-index: 1;
  }
  .hero-content {
    position: relative;
    z-index: 2;
    animation: fadeInUp 2s ease-out;
  }
  .hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: 4rem;
    font-weight: 700;
    text-shadow: 3px 3px 15px rgba(0,0,0,0.7);
  }
  .hero p {
    font-size: 1.5rem;
    margin-bottom: 30px;
    color: #fbe8a6;
  }
  .hero .btn {
    padding: 12px 35px;
    font-size: 1.1rem;
    border-radius: 50px;
    font-weight: 600;
    border: 2px solid #fbe8a6;
    color: #fff;
    background-color: transparent;
    transition: 0.3s;
  }
  .hero .btn:hover {
    background-color: #fbe8a6;
    color: #000;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
  }

  /* Fade-in */
  .fade-in {
    opacity: 0;
    transform: translateY(30px);
    transition: all 1.2s ease-out;
  }
  .fade-in.visible {
    opacity: 1;
    transform: translateY(0);
  }

  /* Section Title */
  .section-title h2 {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    font-weight: 600;
    letter-spacing: 2px;
    color: var(--text-dark);
  }
  .title-line {
    flex: 1;
    height: 1px;
    background-color: #cbb59d;
    max-width: 200px;
  }

  /* Carousel & Buttons */
  .btn-book {
    background-color: #bfa05a;
    color: #fff;
    border-radius: 50px;
    padding: 12px 35px;
    font-weight: 600;
    transition: 0.3s;
    border: none;
  }
  .btn-book:hover {
    background-color: #fbe8a6;
    color: #000;
    transform: translateY(-3px);
  }

  /* About & Contact */
  #about, #contact {
    background-color: var(--bg-light);
    transition: background-color 0.4s ease;
  }
  #about p, #contact {
    color: var(--text-muted);
  }

  /* Footer */
  footer {
    background-color: #111;
    color: #fbe8a6;
    padding: 40px 0;
  }
  body.dark-mode footer {
    background-color: #000;
  }

  /* Dark Mode Toggle Button */
  .theme-toggle {
    background: none;
    border: none;
    font-size: 1.4rem;
    color: #fbe8a6;
    cursor: pointer;
    padding: 8px 12px;
    border-radius: 50%;
    transition: all 0.3s ease;
  }
  .theme-toggle:hover {
    background-color: rgba(251, 232, 166, 0.2);
    transform: scale(1.1);
  }

  @keyframes fadeInUp {
    0% { opacity: 0; transform: translateY(40px); }
    100% { opacity: 1; transform: translateY(0); }
  }

  body.dark-mode #contact button {
    color: #fff !important;
    background-color: #333 !important;
    border: 1px solid #555 !important;
}
    #contact button:hover {
        background-color: #fbe8a6 !important;
        color: #000 !important;
        border-color: #fbe8a6 !important;
}


  .section { padding: 100px 0; }

  /* Dark Mode Text Fixes for Testimonials & FAQ */
body.dark-mode #testimonials .lead,
body.dark-mode #testimonials h5,
body.dark-mode #testimonials small,
body.dark-mode #testimonials .text-muted,
body.dark-mode #faq .accordion-button,
body.dark-mode #faq .accordion-body {
  color: #f0f0f0 !important;
}
/* Make testimonial muted text white in dark mode */
body.dark-mode #testimonials .text-muted {
  color: #ffffff !important;
  opacity: 0.85;
}
/* Custom carousel arrows for all carousels */

/* Light mode - darker gold arrows */
.carousel-control-prev-icon {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23d4af37' viewBox='0 0 16 16'%3E%3Cpath fill-rule='evenodd' d='M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z'/%3E%3C/svg%3E");
}

.carousel-control-next-icon {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23d4af37' viewBox='0 0 16 16'%3E%3Cpath fill-rule='evenodd' d='M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
}

/* Dark mode - white arrows */
body.dark-mode .carousel-control-prev-icon {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23ffffff' viewBox='0 0 16 16'%3E%3Cpath fill-rule='evenodd' d='M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z'/%3E%3C/svg%3E");
}

body.dark-mode .carousel-control-next-icon {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23ffffff' viewBox='0 0 16 16'%3E%3Cpath fill-rule='evenodd' d='M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
}




/* Dark mode text fix for FAQ section */
body.dark-mode #faq,
body.dark-mode #faq * {
  color: #ffffff !important;
}

/* Optional: Make accordion headers darker for better contrast */
body.dark-mode .accordion-button {
  background-color: #2c2c2c !important;
  color: #ffffff !important;
}

/* Remove Bootstrap blue highlight when accordion is open */
body.dark-mode .accordion-button:not(.collapsed) {
  background-color: #3a3a3a !important;
  color: #ffffff !important;
}

/* FAQ answer text */
body.dark-mode .accordion-body {
  background-color: #2b2b2b !important;
  color: #f8f8f8 !important;
}

/* Ensure muted texts turn white too */
body.dark-mode .text-muted,
body.dark-mode small {
  color: #e0e0e0 !important;
}

/* Dark mode fix for FAQ section inside #about */
body.dark-mode #about .accordion-button,
body.dark-mode #about .accordion-button.collapsed {
  background-color: #2c2c2c !important;
  color: #ffffff !important;
}

/* When accordion is open */
body.dark-mode #about .accordion-button:not(.collapsed) {
  background-color: #3a3a3a !important;
  color: #ffffff !important;
  box-shadow: none !important;
}

/* FAQ answer text */
body.dark-mode #about .accordion-body {
  background-color: #2b2b2b !important;
  color: #f0f0f0 !important;
}

/* FAQ borders */
body.dark-mode #about .accordion-item {
  border-color: rgba(255, 255, 255, 0.3) !important;
}

/* Muted text becomes light */
body.dark-mode #about .text-muted {
  color: #e0e0e0 !important;
}



body.dark-mode #faq .accordion-button {
  background-color: #222 !important;
  border-color: #444 !important;
}

body.dark-mode #faq .accordion-button:not(.collapsed) {
  color: #fbe8a6 !important;
  background-color: rgba(251, 232, 166, 0.05);
}

body.dark-mode #faq .accordion-button:focus {
  box-shadow: 0 0 0 0.25rem rgba(251, 232, 166, 0.25);
}

body.dark-mode #faq .accordion-item {
  border-color: #444 !important;
}

/* Optional: Make testimonial carousel indicators gold in dark mode */
body.dark-mode .carousel-indicators [data-bs-target] {
  background-color: #666;
}
body.dark-mode .carousel-indicators .active {
  background-color: #fbe8a6;
}

</style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <li class="nav-item ms-3">
          <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode">
            <span id="themeIcon">🌙</span>
          </button>
        </li>
    <a class="navbar-brand" href="#">Y O R U</a>
    <!-- Dark Mode Toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-center">
        <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#rooms">Rooms</a></li>
        <li class="nav-item"><a class="nav-link" href="#amenities">Amenities</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>

        <?php if (isset($_SESSION['user_id'])): ?>
          <!-- BOOKINGS DROPDOWN -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="bookingsDropdown" role="button" data-bs-toggle="dropdown">
              Bookings
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bookingsDropdown">
              <li><h6 class="dropdown-header">Active Bookings</h6></li>
              <?php if (empty($userActive)): ?>
                <li><span class="dropdown-item-text text-muted">No active bookings</span></li>
              <?php else: ?>
                <?php foreach ($userActive as $b): ?>
                  <li class="px-3 py-2">
                    <strong><?= htmlspecialchars($b['room']); ?></strong><br>
                    <small><?= $b['checkin']; ?> → <?= $b['checkout']; ?></small><br>
                    <a href="checkout_page.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-primary mt-2">Manage</a>
                  </li>
                  <li><hr class="dropdown-divider"></li>
                <?php endforeach; ?>
              <?php endif; ?>
              <li class="text-center py-2">
                <a href="bookinghistory_page.php" class="btn btn-sm btn-dark w-75">Booking History</a>
              </li>
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login_page.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="register_page.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<section id="home" class="hero">
  <div class="video-container">
    <iframe src="https://www.youtube.com/embed/cdKx1Zv3YKs?start=1&end=30&autoplay=1&mute=1&rel=0&modestbranding=1&playsinline=1&loop=1&playlist=cdKx1Zv3YKs&controls=0&showinfo=0&iv_load_policy=3"></iframe>
  </div>

  <div class="hero-content">
    <?php if (isset($_SESSION['user_id'])): ?>
      <?php $first_name = explode(' ', trim($_SESSION['fullname']))[0]; ?>
      <h5 class="text-uppercase mb-3" style="letter-spacing:2px; color:#fbe8a6; font-weight:500;">
        Welcome back, <?php echo htmlspecialchars($first_name); ?>.
      </h5>
    <?php endif; ?>

    <h1>Yoru Hotel</h1>
    <p>Manila</p>
    <a href="rooms.php" class="btn btn-outline-light btn-section">Our Rooms</a>
    <a href="#about" class="btn btn-outline-light btn-section ms-2">About Us</a>
  </div>
</section>

<hr style="width:60%; margin:0 auto; border:0; border-top:1px solid var(--border-color);">

<!-- Section Title -->
<div class="section-title text-center py-5 fade-in">
  <div class="d-flex align-items-center justify-content-center">
    <div class="title-line"></div>
    <h2 class="mx-4">ROOMS & SUITES</h2>
    <div class="title-line"></div>
  </div>
</div>

<hr style="width:60%; margin:0 auto; border:0; border-top:1px solid var(--border-color);">

<!-- Rooms Carousel -->
<section id="rooms" class="section bg-light fade-in">
  <div class="container-fluid px-0">
    <div id="roomsCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="row g-0 align-items-center">
            <div class="col-md-6">
              <img src="https://icosaka.com/wp-content/uploads/2023/02/thumbnail-2bdr-residence-texg.jpg" class="img-fluid w-100" style="height:80vh; object-fit:cover;">
            </div>
            <div class="col-md-6 d-flex align-items-center justify-content-center bg-white p-5">
              <div class="text-center text-md-start" style="max-width:600px;">
                <h2 class="mb-4">Lunar Presidential Suite</h2>
                <p class="lead text-muted mb-4">
                  The pinnacle of refined comfort — blending soft lighting, natural wood, and tranquil design.
                </p>
                <a href="booking.php" class="btn btn-book">Book Now</a>
              </div>
            </div>
          </div>
        </div>
        <div class="carousel-item">
          <div class="row g-0 align-items-center">
            <div class="col-md-6">
              <img src="https://icosaka.com/wp-content/uploads/2023/02/TLOG_810x500.jpg" class="img-fluid w-100" style="height:80vh; object-fit:cover;">
            </div>
            <div class="col-md-6 d-flex align-items-center justify-content-center bg-white p-5">
              <div class="text-center text-md-start" style="max-width:600px;">
                <h2 class="mb-4">Stellar Executive Room</h2>
                <p class="lead text-muted mb-4">
                  A harmony of sophistication and comfort, offering a perfect retreat for both business and leisure.
                </p>
                <a href="booking.php" class="btn btn-book">Book Now</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#roomsCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#roomsCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>
  </div>
</section>

<hr style="width:60%; margin:0 auto; border:0; border-top:1px solid var(--border-color);">

<hr style="width:60%; margin:0 auto; border:0; border-top:1px solid var(--border-color);">

<!-- Amenities Carousel -->
<section id="amenities" class="section bg-light fade-in">
  <div class="container-fluid px-0">
    <!-- Section Title -->
    <div class="section-title text-center py-5">
      <div class="d-flex align-items-center justify-content-center">
        <div class="title-line"></div>
        <h2 class="mx-4">AMENITIES</h2>
        <div class="title-line"></div>
      </div>
    </div>

    <div id="amenitiesCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5500">
      <div class="carousel-inner">

        <!-- Amenity 1 -->
        <div class="carousel-item active">
          <div class="row g-0 align-items-center">
            <div class="col-md-6 d-flex align-items-center justify-content-center bg-white p-5 order-md-1 order-2">
              <div class="text-center text-md-start" style="max-width:600px;">
                <h2 class="mb-4">Infinity Rooftop Pool</h2>
                <p class="lead text-muted mb-4">
                  Unwind with panoramic views of Manila skyline while enjoying our temperature-controlled infinity pool and poolside bar.
                </p>
                <ul class="list-unstyled text-muted">
                  <li>✔ Open 6 AM – 10 PM</li>
                  <li>✔ Complimentary towels & cabanas</li>
                  <li>✔ Signature cocktails available</li>
                </ul>
              </div>
            </div>
            <div class="col-md-6 order-md-2 order-1">
              <img src="https://images.pexels.com/photos/258154/pexels-photo-258154.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2" 
                   class="img-fluid w-100" style="height:80vh; object-fit:cover;" alt="Infinity Pool">
            </div>
          </div>
        </div>

        <!-- Amenity 2 -->
        <div class="carousel-item">
          <div class="row g-0 align-items-center">
            <div class="col-md-6 d-flex align-items-center justify-content-center bg-white p-5 order-md-1 order-2">
              <div class="text-center text-md-start" style="max-width:600px;">
                <h2 class="mb-4">Sakura Spa & Wellness</h2>
                <p class="lead text-muted mb-4">
                  A tranquil Japanese-inspired spa offering traditional Onsen baths, shiatsu massage, and holistic treatments.
                </p>
                <ul class="list-unstyled text-muted">
                  <li>✔ Private Onsen suites</li>
                  <li>✔ Organic skincare products</li>
                  <li>✔ Open daily 9 AM – 9 PM</li>
                </ul>
              </div>
            </div>
            <div class="col-md-6 order-md-2 order-1">
              <img src="https://images.pexels.com/photos/941861/pexels-photo-941861.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2" 
                   class="img-fluid w-100" style="height:80vh; object-fit:cover;" alt="Spa">
            </div>
          </div>
        </div>

        <!-- Amenity 3 -->
        <div class="carousel-item">
          <div class="row g-0 align-items-center">
            <div class="col-md-6 d-flex align-items-center justify-content-center bg-white p-5 order-md-1 order-2">
              <div class="text-center text-md-start" style="max-width:600px;">
                <h2 class="mb-4">Tsuki Fitness Center</h2>
                <p class="lead text-muted mb-4">
                  State-of-the-art gym with personal trainers, yoga studio, and meditation room overlooking the city.
                </p>
                <ul class="list-unstyled text-muted">
                  <li>✔ 24-hour access for in-house guests</li>
                  <li>✔ Technogym equipment</li>
                  <li>✔ Daily sunrise yoga classes</li>
                </ul>
              </div>
            </div>
            <div class="col-md-6 order-md-2 order-1">
              <img src="https://images.pexels.com/photos/1552242/pexels-photo-1552242.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2" 
                   class="img-fluid w-100" style="height:80vh; object-fit:cover;" alt="Gym">
            </div>
          </div>
        </div>

        <!-- Amenity 4 -->
        <div class="carousel-item">
          <div class="row g-0 align-items-center">
            <div class="col-md-6 d-flex align-items-center justify-content-center bg-white p-5 order-md-1 order-2">
              <div class="text-center text-md-start" style="max-width:600px;">
                <h2 class="mb-4">Yoru Rooftop Bar & Lounge</h2>
                <p class="lead text-muted mb-4">
                  Experience craft cocktails under the stars with live acoustic music and breathtaking night views.
                </p>
                <ul class="list-unstyled text-muted">
                  <li>✔ Open 5 PM – 2 AM</li>
                  <li>✔ Exclusive sake & whiskey selection</li>
                  <li>✔ Resident DJ on weekends</li>
                </ul>
              </div>
            </div>
            <div class="col-md-6 order-md-2 order-1">
              <img src="https://images.pexels.com/photos/260922/pexels-photo-260922.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2" 
                   class="img-fluid w-100" style="height:80vh; object-fit:cover;" alt="Rooftop Bar">
            </div>
          </div>
        </div>

      </div>

      <!-- Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#amenitiesCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#amenitiesCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>

      <!-- Indicators (optional) -->
      <div class="carousel-indicators position-relative mt-4">
        <button type="button" data-bs-target="#amenitiesCarousel" data-bs-slide-to="0" class="active" aria-current="true"></button>
        <button type="button" data-bs-target="#amenitiesCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#amenitiesCarousel" data-bs-slide-to="2"></button>
        <button type="button" data-bs-target="#amenitiesCarousel" data-bs-slide-to="3"></button>
      </div>
    </div>
  </div>
</section>

<hr style="width:60%; margin:0 auto; border:0; border-top:1px solid var(--border-color);">

<!-- About -->
<section id="about" class="section fade-in">
  <div class="container text-center">
  <div class="section-title text-center mb-5">
      <div class="d-flex align-items-center justify-content-center">
        <div class="title-line"></div>
        <h2 class="mx-4">ABOUT</h2>
        <div class="title-line"></div>
      </div>
    </div>
    <p>Yoru Hotel is a sanctuary of luxury and elegance, designed for those who value serenity, art, and refined living.
       Our mission is to offer guests an experience that transcends the ordinary — where every detail whispers comfort,
       sophistication, and tranquility.</p>
  </div>
</section>

<hr style="width:60%; margin:0 auto; border:0; border-top:1px solid var(--border-color);">

<!-- Testimonials -->
<section id="testimonials" class="section bg-light fade-in">
  <div class="container">
    <div class="section-title text-center mb-5">
      <div class="d-flex align-items-center justify-content-center">
        <div class="title-line"></div>
        <h2 class="mx-4">GUEST TESTIMONIALS</h2>
        <div class="title-line"></div>
      </div>
    </div>

    <div id="testimonialsCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="6000">
      <div class="carousel-inner text-center">
        <div class="carousel-item active">
          <div class="px-3">
            <p class="lead fst-italic text-muted mb-4">
              "An absolute hidden gem in Manila. The Lunar Presidential Suite felt like stepping into a dream — serene, luxurious, and impeccably designed. The staff made us feel like royalty."
            </p>
            <h5 class="mb-1">— Sophia Reyes</h5>
            <small class="text-muted">Stayed in Lunar Presidential Suite, October 2025</small>
          </div>
        </div>
        <div class="carousel-item">
          <div class="px-3">
            <p class="lead fst-italic text-muted mb-4">
              "The attention to detail is unmatched. From the ambient lighting to the curated art pieces, every corner of Yoru Hotel whispers elegance. Will definitely return."
            </p>
            <h5 class="mb-1">— Marcus & Leila Tan</h5>
            <small class="text-muted">Anniversary Stay, Stellar Executive Room</small>
          </div>
        </div>
        <div class="carousel-item">
          <div class="px-3">
            <p class="lead fst-italic text-muted mb-4">
              "Perfect blend of Japanese minimalism and Filipino warmth. The tranquility here helped me recharge completely after a hectic work trip."
            </p>
            <h5 class="mb-1">— David Lim</h5>
            <small class="text-muted">Business Traveler, Singapore</small>
          </div>
        </div>
      </div>

      <!-- Carousel Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#testimonialsCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#testimonialsCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>

      <!-- Indicators -->
      <div class="carousel-indicators mt-4">
        <button type="button" data-bs-target="#testimonialsCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Testimonial 1"></button>
        <button type="button" data-bs-target="#testimonialsCarousel" data-bs-slide-to="1" aria-label="Testimonial 2"></button>
        <button type="button" data-bs-target="#testimonialsCarousel" data-bs-slide-to="2" aria-label="Testimonial 3"></button>
      </div>
    </div>
  </div>
</section>

<hr style="width:60%; margin:0 auto; border:0; border-top:1px solid var(--border-color);">

<!-- FAQ Section -->
<section id="about" class="section fade-in">
  <div class="container">
    <div class="section-title text-center mb-5">
      <div class="d-flex align-items-center justify-content-center">
        <div class="title-line"></div>
        <h2 class="mx-4">FREQUENTLY ASKED QUESTIONS</h2>
        <div class="title-line"></div>
      </div>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="accordion accordion-flush" id="faqAccordion">

          <div class="accordion-item bg-transparent border-bottom border-top-0 border-start-0 border-end-0 border-2" style="border-color: var(--border-color) !important;">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                What are the check-in and check-out times?
              </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body text-muted">
                Check-in is at 3:00 PM and check-out is at 12:00 PM. Early check-in and late check-out are available upon request and subject to availability.
              </div>
            </div>
          </div>

          <div class="accordion-item bg-transparent border-bottom border-top-0 border-start-0 border-end-0 border-2" style="border-color: var(--border-color) !important;">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                Do you offer airport transfers?
              </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body text-muted">
                Yes, we provide complimentary airport pickup and drop-off for guests staying in our Presidential and Executive suites. For other room types, transfers can be arranged at an additional charge.
              </div>
            </div>
          </div>

          <div class="accordion-item bg-transparent border-bottom border-top-0 border-start-0 border-end-0 border-2" style="border-color: var(--border-color) !important;">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                Is breakfast included with the room rate?
              </button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body text-muted">
                Breakfast is included for all room bookings. We offer a fusion Japanese-Western breakfast menu served daily from 6:30 AM to 10:30 AM.
              </div>
            </div>
          </div>

          <div class="accordion-item bg-transparent border-bottom border-top-0 border-start-0 border-end-0 border-2" style="border-color: var(--border-color) !important;">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                What is your cancellation policy?
              </button>
            </h2>
            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body text-muted">
                Cancellations made 48 hours prior to arrival are free of charge. Cancellations within 48 hours will incur a one-night penalty.
              </div>
            </div>
          </div>

          <div class="accordion-item bg-transparent border-bottom border-top-0 border-start-0 border-end-0 border-2" style="border-color: var(--border-color) !important;">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                Do you have parking facilities?
              </button>
            </h2>
            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body text-muted">
                Yes, complimentary valet parking is available for all in-house guests. Self-parking is also offered in our secure underground garage.
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>

<hr style="width:60%; margin:0 auto; border:0; border-top:1px solid var(--border-color);">

<!-- Contact -->
<section id="contact" class="section bg-light fade-in">
  <div class="container text-center">
    <h2>Contact Us</h2>

    <div class="row justify-content-center align-items-start mt-4">

      <!-- Contact Form -->
      <div class="col-md-6 mb-4">
        <form>
          <div class="mb-3">
            <input type="text" class="form-control" placeholder="Your Name" required>
          </div>
          <div class="mb-3">
            <input type="input" class="form-control" placeholder="Your Email" required>
          </div>
          <div class="mb-3">
            <textarea class="form-control" rows="4" placeholder="Your Message" required></textarea>
          </div>
          <button type="submit" class="btn w-100">Send Message</button>
        </form>
      </div>

      <!-- Map Preview -->
      <div class="col-md-6 mb-4">
        <div class="rounded shadow-sm overflow-hidden" style="width:100%; height:100%; min-height:300px;">
          <iframe
            width="100%"
            height="350px"
            style="border:0;"
            loading="lazy"
            allowfullscreen
            referrerpolicy="no-referrer-when-downgrade"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3859.04374002068!2d120.98421967567877!3d14.582555877762993!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397ca1f0f088e8b%3A0x1bb3f461a7758882!2sManila%2C%20Metro%20Manila!5e0!3m2!1sen!2sph!4v1700000000000">
          </iframe>
        </div>
      </div>

    </div>

  </div>
</section>


<!-- Footer -->
<footer>
  <div class="container">
    <p>&copy; <?php echo date('Y'); ?> Yoru Hotel. All rights reserved.</p>
  </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Dark Mode Toggle with Persistence
document.addEventListener("DOMContentLoaded", () => {
  const body = document.body;
  const themeToggle = document.getElementById("themeToggle");
  const themeIcon = document.getElementById("themeIcon");

  // Check for saved theme
  if (localStorage.getItem("theme") === "dark" || 
      (!localStorage.getItem("theme") && window.matchMedia("(prefers-color-scheme: dark)").matches)) {
    body.classList.add("dark-mode");
    themeIcon.textContent = "☀️";
  } else {
    themeIcon.textContent = "🌙";
  }

  themeToggle.addEventListener("click", () => {
    body.classList.toggle("dark-mode");
    if (body.classList.contains("dark-mode")) {
      themeIcon.textContent = "☀️";
      localStorage.setItem("theme", "dark");
    } else {
      themeIcon.textContent = "🌙";
      localStorage.setItem("theme", "light");
    }
  });

  // Existing scripts (navbar scroll, fade-in, active link)
  const navbar = document.querySelector(".navbar");
  window.addEventListener("scroll", () => {
    navbar.classList.toggle("scrolled", window.scrollY > 50);
  });

  const fadeObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add("visible");
    });
  }, { threshold: 0.2 });
  document.querySelectorAll(".fade-in").forEach(el => fadeObserver.observe(el));

  const sections = document.querySelectorAll("section[id]");
  const navLinks = document.querySelectorAll(".navbar-nav .nav-link");
  const sectionObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        navLinks.forEach(link => link.classList.remove("active"));
        const activeLink = document.querySelector(`.navbar-nav a[href="#${entry.target.id}"]`);
        if (activeLink) activeLink.classList.add("active");
      }
    });
  }, { threshold: 0.6 });
  sections.forEach(section => sectionObserver.observe(section));
});
</script>

</body>
</html>