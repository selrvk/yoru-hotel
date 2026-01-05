<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login_page.php?error=login_required");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking - Yoru Hotel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">

<style>
    body { font-family: 'Montserrat', sans-serif; background-color: #f9f9f9; }
    .navbar { transition: 0.3s; }
    .navbar.scrolled { background-color: rgba(0,0,0,0.9) !important; }
    .hero {
        position: relative; width: 100vw; height: 70vh;
        display: flex; align-items: center; justify-content: center;
        color: #fbe8a6; text-align: center;
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.5)),
            url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?q=80&w=2070&auto=format&fit=crop') center/cover no-repeat;
    }
    .hero h1 { font-family: 'Playfair Display', serif; font-size: 4rem; font-weight: 700; text-shadow: 3px 3px 15px rgba(0,0,0,0.8); }
    .hero p { font-size: 1.5rem; color: #fbe8a6; }
    .section { padding: 100px 0; }
    h2 { font-family: 'Playfair Display', serif; font-weight: 700; text-align: center; color: #333; margin-bottom: 50px; position: relative; }
    h2::after { content: ''; width: 60px; height: 3px; background-color: #fbe8a6; display: block; margin: 15px auto 0; border-radius: 2px; }
    .form-control, .form-select { border-radius: 12px; padding: 12px 16px; border: 1px solid #ddd; }
    .form-control:focus, .form-select:focus { border-color: #fbe8a6; box-shadow: 0 0 0 0.2rem rgba(251,232,166,0.25); }
    label { font-weight: 600; color: #333; margin-bottom: 8px; }
    .btn-book {
        background-color: #bfa05a; color: #fff; border: none;
        border-radius: 50px; padding: 14px 40px; font-weight: 600;
        font-size: 1.1rem; transition: 0.3s;
    }
    .btn-book:hover { background-color: #fbe8a6; color: #000; transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.3); }
    footer { background-color: #111; color: #fbe8a6; padding: 40px 0; text-align: center; }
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
        <li class="nav-item"><a class="nav-link" href="rooms.php">Rooms</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#contact">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero">
  <div>
    <h1>Reserve Your Night</h1>
    <p>Welcome back, <?php echo htmlspecialchars($_SESSION['fullname']); ?>.</p>
  </div>
</section>

<!-- Booking Form -->
<section class="section bg-light">
  <div class="container">
    <h2>Secure Your Stay</h2>
    <div class="row justify-content-center">
      <div class="col-lg-6 col-md-8">
        <form id="bookingForm" class="bg-white p-5 rounded-4 shadow-sm">
          <div class="row g-4">
            <div class="col-md-12">
              <label for="phone">Phone Number</label>
              <input type="tel" class="form-control" id="phone" name="phone" required>
            </div>

            <!-- Room Selection + Availability Box -->
            <div class="col-md-12 mb-4">
              <label for="room">Select Your Sanctuary</label>
              <select class="form-select" id="room" name="room" required>
                <option value="">Choose your night...</option>
                <option value="Moonlit Sanctuary">Moonlit Sanctuary</option>
                <option value="Midnight Horizon">Midnight Horizon</option>
                <option value="Stellar Executive">Stellar Executive</option>
                <option value="Lunar Presidential">Lunar Presidential</option>
                <option value="Nocturne Penthouse">Nocturne Penthouse</option>
                <option value="Eclipse Residence">Eclipse Residence</option>
              </select>

                
              <div class="row g-4 mt-0">
                <div class="col-md-6">
                    <label for="checkin">Check-in Date</label>
                    <input type="date" class="form-control" id="checkin" name="checkin" required>
                </div>

                <div class="col-md-6">
                    <label for="checkout">Check-out Date</label>
                    <input type="date" class="form-control" id="checkout" name="checkout" required>
                </div>
            </div>

            <!-- Room Availability Box (Always Visible) -->
            <div class="col-md-12 mt-4 mb-4">
                <div id="availabilityBox"
                    class="p-3 rounded-3 shadow-sm"
                    style="background:#fff; border-left:6px solid #bfa05a;">
                    <h6 id="availabilityRoom" class="fw-bold mb-1">Room Availability</h6>
                    <div id="availabilityStatus" class="small">Please choose room and dates.</div>

                    <div class="progress mt-2" style="height:10px;">
                        <div id="availabilityProgress" class="progress-bar bg-secondary" style="width:0%;"></div>
                    </div>
                </div>
            </div>


            <div class="col-md-12 mb-4">
              <label for="guests">Number of Guests</label>
              <input type="number" class="form-control" id="guests" name="guests" min="1" max="20" value="1" required>
            </div>

            <!-- PRICE BOX (Always Visible) -->
            <div class="col-md-12 mt-4 mb-4">
                <div id="priceBox"
                    class="p-3 rounded-3 shadow-sm"
                    style="background:#fff; border-left:6px solid #bfa05a;">
                    <h6 class="fw-bold mb-1">Booking Summary</h6>
                    <div id="priceDetails" class="small">Waiting for selection...</div>
                    <h5 id="totalPrice" class="fw-bold mt-2"></h5>
                </div>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-book px-5">Confirm Reservation</button>
            </div>
          </div>
        </form>

        <div class="text-center mt-4 text-muted small">
          <p>Questions? Contact our Night Concierge:
            <a href="mailto:vip@yoruhotel.com" style="color:#bfa05a;">vip@yoruhotel.com</a></p>
        </div>

      </div>
    </div>
  </div>
</section>

<footer>
  <div class="container">
    <p>&copy; <?php echo date('Y'); ?> Yoru Hotel. All rights reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
const roomPrices = {
    "Moonlit Sanctuary": 3500,
    "Midnight Horizon": 4200,
    "Stellar Executive": 5200,
    "Lunar Presidential": 6800,
    "Nocturne Penthouse": 8500,
    "Eclipse Residence": 15000
};

const roomGuestLimits = {
    "Moonlit Sanctuary": 2,
    "Midnight Horizon": 2,
    "Stellar Executive": 3,
    "Lunar Presidential": 4,
    "Nocturne Penthouse": 4,
    "Eclipse Residence": 10
};

function enforceGuestLimit() {
    const room = roomSelect.value;
    const guestInput = document.getElementById("guests");

    if (!room) {
        guestInput.setAttribute("max", 20);
        return;
    }

    const maxGuests = roomGuestLimits[room];
    guestInput.setAttribute("max", maxGuests);

    if (guestInput.value > maxGuests) {
        guestInput.value = maxGuests;
        alert(`Maximum guests for ${room} is ${maxGuests}.`);
    }
}

const roomSelect = document.getElementById("room");
const checkinInput = document.getElementById("checkin");
const checkoutInput = document.getElementById("checkout");

function checkAvailability() {
    const room = roomSelect.value;
    const checkin = checkinInput.value;
    const checkout = checkoutInput.value;

    const roomLabel = document.getElementById("availabilityRoom");
    const statusText = document.getElementById("availabilityStatus");
    const bar = document.getElementById("availabilityProgress");

    // If incomplete selection → show default message
    if (!room || !checkin || !checkout) {
        roomLabel.textContent = "Room Availability";
        statusText.textContent = "Please choose room and dates.";
        bar.style.width = "0%";
        bar.className = "progress-bar bg-secondary";
        return;
    }

    const formData = new FormData();
    formData.append("room", room);
    formData.append("checkin", checkin);
    formData.append("checkout", checkout);

    fetch("check_availability.php", { method: "POST", body: formData })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                const available = data.available;
                const capacity = data.capacity;
                const percent = Math.round((available / capacity) * 100);

                roomLabel.textContent = room;
                statusText.textContent = `${available} / ${capacity} rooms available`;

                bar.style.width = percent + "%";

                if (available === 0) {
                    bar.className = "progress-bar bg-danger";
                } else if (percent <= 40) {
                    bar.className = "progress-bar bg-warning";
                } else {
                    bar.className = "progress-bar bg-success";
                }
            }
        });
}

function calculatePrice() {
    const room = roomSelect.value;
    const checkin = new Date(checkinInput.value);
    const checkout = new Date(checkoutInput.value);

    const details = document.getElementById("priceDetails");
    const totalLabel = document.getElementById("totalPrice");

    if (!room || !checkinInput.value || !checkoutInput.value) {
        details.innerHTML = "Waiting for selection...";
        totalLabel.innerHTML = "";
        return;
    }

    const pricePerNight = roomPrices[room];

    const timeDiff = checkout - checkin;
    const nights = timeDiff / (1000 * 60 * 60 * 24);

    if (nights <= 0) {
        details.innerHTML = "Invalid date range selected.";
        totalLabel.innerHTML = "";
        return;
    }

    const total = pricePerNight * nights;

    details.innerHTML = `
        <div>Room: <strong>${room}</strong></div>
        <div>Rate: <strong>₱${pricePerNight.toLocaleString()}</strong> per night</div>
        <div>Nights: <strong>${nights}</strong></div>
    `;

    totalLabel.innerHTML = `Total: ₱${total.toLocaleString()}`;
}



roomSelect.addEventListener("change", checkAvailability);
checkinInput.addEventListener("change", checkAvailability);
checkoutInput.addEventListener("change", checkAvailability);
roomSelect.addEventListener("change", calculatePrice);
checkinInput.addEventListener("change", calculatePrice);
checkoutInput.addEventListener("change", calculatePrice);
roomSelect.addEventListener("change", enforceGuestLimit);


document.getElementById("guests").addEventListener("input", enforceGuestLimit);


document.getElementById("bookingForm").addEventListener("submit", function(e){
    e.preventDefault();
    const formData = new FormData(this);

    fetch("process_booking.php", { method: "POST", body: formData })
        .then(res => res.text())
        .then(() => {
            alert("Booking successful!");
            document.getElementById("bookingForm").reset();
        })
        .catch(() => alert("Error submitting booking."));
});

// Navbar scroll effect
window.addEventListener("scroll", function() {
    const navbar = document.querySelector(".navbar");
    if (window.scrollY > 50) navbar.classList.add("scrolled");
    else navbar.classList.remove("scrolled");
});

// Set min date
const today = new Date().toISOString().split("T")[0];
checkinInput.setAttribute("min", today);
checkoutInput.setAttribute("min", today);

// Make checkout always after checkin
checkinInput.addEventListener("change", function () {
    const checkinDate = new Date(checkinInput.value);

    if (!isNaN(checkinDate)) {
        // Create minimum checkout date = next day
        const minCheckout = new Date(checkinDate);
        minCheckout.setDate(minCheckout.getDate() + 1);

        const minDateStr = minCheckout.toISOString().split("T")[0];

        checkoutInput.setAttribute("min", minDateStr);

        // If the current checkout value is invalid → reset it
        if (checkoutInput.value <= checkinInput.value) {
            checkoutInput.value = "";
        }
    }

    calculatePrice();
    checkAvailability();
});

// Also update availability & price when checkout is changed
checkoutInput.addEventListener("change", function () {
    calculatePrice();
    checkAvailability();
});



</script>
</body>
</html>
