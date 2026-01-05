<?php
// register.php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Yoru Hotel</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">

    <style>
        /* ==== BASIC RESET ==== */
        html, body { height: 100%; margin:0; padding:0; }
        body {
            font-family: 'Montserrat', sans-serif;
            background:#f9f9f9;
        }

        /* ==== FLEX PAGE LAYOUT ==== */
        .page-wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            padding-top: 56px;               /* height of fixed navbar */
        }
        .main-content { flex: 1; }

        /* ==== NAVBAR ==== */
        .navbar {
            transition: background-color .3s;
            z-index: 1030;
        }
        .navbar.scrolled { background-color: rgba(0,0,0,.9)!important; }

        /* ==== HERO SECTION ==== */
        .register-hero {
            flex: 1;
            position: relative;
            background: url('https://icosaka.com/wp-content/uploads/2023/11/2023MV_Web_Residence_720.jpg')
                        center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            color:rgb(0, 0, 0);
            overflow: hidden;
            padding: 30px;
            min-height: 100vh;
        }
        .register-hero::before {
            content:"";
            position:absolute;
            inset:0;
            background:rgba(0,0,0,.5);
            z-index:1;
        }

        /* ==== REGISTER CARD ==== */
        .register-card {
            position:relative;
            z-index:2;
            background:rgba(255,255,255,.95);
            border-radius:20px;
            padding:60px 40px;
            box-shadow:0 20px 50px rgba(0,0,0,.4);
            max-width:480px;
            width:90%;
            
        }
        .register-card h2 {
            font-family:'Playfair Display',serif;
            font-weight:700;
            color:#333;
            text-align:center;
            margin-bottom:30px;
            position:relative;
        }
        .register-card h2::after {
            content:'';
            width:60px;height:3px;
            background:#fbe8a6;
            display:block;
            margin:15px auto 0;
            border-radius:2px;
        }

        .form-control {
            border-radius:50px;
            padding:12px 20px;
            border:2px solid #ddd;
        }
        .form-control:focus {
            border-color:#fbe8a6;
            box-shadow:0 0 0 .2rem rgba(251,232,166,.25);
        }

        .btn-register {
            background:#bfa05a;
            border:none;
            color:#fff;
            border-radius:50px;
            padding:12px 40px;
            font-weight:600;
            font-size:1.1rem;
            transition:all .3s;
            width:100%;
        }
        .btn-register:hover {
            background:#fbe8a6;
            color:#000;
            transform:translateY(-3px);
            box-shadow:0 10px 25px rgba(0,0,0,.3);
        }

        .text-gold { color:#fbe8a6; }

        /* ==== ALERTS ==== */
        .alert {
            max-width:480px;
            width:90%;
            margin:20px auto;
            border-radius:10px;
            position:relative;
            z-index:3;
        }

        /* ==== FOOTER ==== */
        footer {
            background:rgba(17,17,17,.9);
            color:#fbe8a6;
            text-align:center;
            padding:15px 0;
            font-weight:500;
            z-index:2;
        }

        /* ==== RESPONSIVE ==== */
        @media (max-height:700px) {
            .register-card { padding:30px 25px; }
            .register-card h2 { margin-bottom:20px; }
        }
    </style>
</head>
<body>

<?php if (!empty($_SESSION['error_messages'])): ?>
    <div class="alert alert-danger">
        <?php foreach ($_SESSION['error_messages'] as $msg): ?>
            <p class="mb-0"><?= htmlspecialchars($msg) ?></p>
        <?php endforeach; unset($_SESSION['error_messages']); ?>
    </div>
<?php endif; ?>

<?php if (!empty($_SESSION['success_message'])): ?>
    <div class="alert alert-success">
        <p class="mb-0"><?= htmlspecialchars($_SESSION['success_message']) ?></p>
        <?php unset($_SESSION['success_message']); ?>
    </div>
<?php endif; ?>

<div class="page-wrapper">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="home.php">Yoru Hotel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#rooms">Rooms</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#contact">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="login_page.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <section class="register-hero">
            <div class="register-card">
                <h2>Create Account</h2>
                <form action="register_process.php" method="POST">
                    <div class="mb-3">
                        <label for="fullname" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="fullname" name="fullname" required placeholder="">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="email" name="email" required placeholder="you@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" name="phone" required placeholder="+63 9xx xxx xxxx">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required placeholder="Minimum 8 characters">
                    </div>
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required placeholder="Repeat password">
                    </div>
                    <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                        <label class="form-check-label" for="terms">
                            I agree to the <a href="#" class="text-gold">Terms & Conditions</a>
                        </label>
                    </div>
                    <button type="submit" class="btn btn-register">Register</button>
                </form>

                <div class="text-center mt-4">
                    <p>Already have an account? <a href="login_page.php" class="text-gold fw-bold">Login here</a></p>
                </div>
            </div>
        </section>
    </div>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Yoru Hotel. All rights reserved.</p>
        </div>
    </footer>

</div> <!-- /.page-wrapper -->

<!-- Bootstrap JS (unchanged) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Navbar scroll effect
    window.addEventListener('scroll', function () {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) navbar.classList.add('scrolled');
        else navbar.classList.remove('scrolled');
    });

    // Password match check
    document.querySelector('form').addEventListener('submit', function (e) {
        const pass = document.getElementById('password').value;
        const confirm = document.getElementById('confirm_password').value;
        if (pass !== confirm) {
            e.preventDefault();
            alert('Passwords do not match!');
        }
    });
</script>
</body>
</html>