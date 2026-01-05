<?php
// login_page.php
session_start(); // If you plan to use sessions later
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Yoru Hotel</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
            height: 100vh;
        }

        /* Navbar - same as home.php */
        .navbar {
            transition: 0.3s;
        }
        .navbar.scrolled {
            background-color: rgba(0,0,0,0.9) !important;
        }

        /* Full-screen hero with your image */
        .login-hero {
            position: relative;
            width: 100vw;
            height: 100vh;
            background-image: url('https://icosaka.com/wp-content/uploads/2023/11/2023MV_Web_Residence_720.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            color:rgb(20, 18, 9);
            overflow: hidden;
        }

        /* Dark overlay */
        .login-hero::before {
            content: "";
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1;
        }

        /* Login card */
        .login-card {
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px 35px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
            max-width: 420px;
            width: 90%;
        }

        .login-card h2 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: #333;
            text-align: center;
            margin-bottom: 30px;
            position: relative;
        }
        .login-card h2::after {
            content: '';
            width: 60px;
            height: 3px;
            background-color: #fbe8a6;
            display: block;
            margin: 15px auto 0;
            border-radius: 2px;
        }

        .form-control {
            border-radius: 50px;
            padding: 12px 20px;
            border: 2px solid #ddd;
        }
        .form-control:focus {
            border-color: #fbe8a6;
            box-shadow: 0 0 0 0.2rem rgba(251, 232, 166, 0.25);
        }

        .btn-login {
            background-color: #bfa05a;
            border: none;
            color: #fff;
            border-radius: 50px;
            padding: 12px 40px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: 0.3s;
            width: 100%;
        }
        .btn-login:hover {
            background-color: #fbe8a6;
            color: #000;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        .text-gold {
            color:rgb(43, 39, 25);
        }

        /* Footer */
        footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            background-color: rgba(17, 17, 17, 0.9);
            color: #fbe8a6;
            text-align: center;
            padding: 15px 0;
            font-weight: 500;
            z-index: 2;
        }
    </style>
</head>
<body>

    <!-- Navbar (same as home) -->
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
                    <li class="nav-item"><a class="nav-link active" href="#">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero + Login Form -->
    <section class="login-hero">
        <div class="login-card">
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <h2>Welcome Back</h2>
            <form action="login_process.php" method="POST"> <!-- Change to your processing file -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="email" name="email" required placeholder="you@example.com">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required placeholder="••••••••">
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>
                <button type="submit" class="btn btn-login">Login</button>
            </form>

            <div class="text-center mt-4">
                <p class="mb-2">Don't have an account? <a href="register_page.php" class="text-gold fw-bold">Register</a></p>
                <p><a href="forgot.php" class="text-gold">Forgot password?</a></p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Yoru Hotel. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect (same as home)
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>