<?php
// login_process.php
session_start();
require_once 'db_connect.php'; // Make sure this file exists!

// Prevent direct access
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login_page.php");
    exit();
}

// Rate limiting: block after 5 failed attempts in 15 minutes
$max_attempts = 5;
$lockout_time = 15 * 60; // 15 minutes

$ip = $_SERVER['REMOTE_ADDR'];
$attempt_key = "login_attempts_" . md5($ip);

if (isset($_SESSION[$attempt_key]) && $_SESSION[$attempt_key]['count'] >= $max_attempts) {
    if (time() - $_SESSION[$attempt_key]['time'] < $lockout_time) {
        $_SESSION['error'] = "Too many failed attempts. Try again in 15 minutes.";
        header("Location: login_page.php");
        exit();
    } else {
        // Reset after lockout
        unset($_SESSION[$attempt_key]);
    }
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

$errors = [];

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email.";
}

if (empty($password)) {
    $errors[] = "Password is required.";
}

if (empty($errors)) {
    try {
        $stmt = $pdo->prepare("SELECT id, fullname, email, password FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Success! Reset attempts
            unset($_SESSION[$attempt_key]);

            // Regenerate session ID to prevent fixation
            session_regenerate_id(true);

            // Store user data in session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['logged_in'] = true;
            $_SESSION['login_time'] = time();

            // "Remember me" — secure cookie (optional)
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                $expiry = time() + (30 * 24 * 60 * 60); // 30 days

                // Store token in DB (you'd need a tokens table for production)
                // For now, we use a simple cookie (still better than plain text)
                setcookie('remember_user', $user['id'] . '|' . $token, $expiry, '/', '', true, true);
            }

            $_SESSION['success'] = "Welcome back, " . htmlspecialchars($user['fullname']) . "!";

            // Redirect to home or dashboard
            header("Location: index.php");
            exit();

        } else {
            $errors[] = "Invalid email or password.";
        }
    } catch (Exception $e) {
        $errors[] = "Login failed. Please try again.";
        // Log $e->getMessage() in production
    }
}

if ($valid_user) {
    $_SESSION['user_id'] = $user['id'];      
    $_SESSION['fullname'] = $user['fullname']; 
    header("Location: home.php");
    exit;
} else {
    echo "Invalid credentials.";
}

// Login failed — track attempt
if (!isset($_SESSION[$attempt_key])) {
    $_SESSION[$attempt_key] = ['count' => 1, 'time' => time()];
} else {
    $_SESSION[$attempt_key]['count']++;
    $_SESSION[$attempt_key]['time'] = time();
}

// Store errors and redirect back
$_SESSION['error'] = $errors[0] ?? "Login failed.";
$_SESSION['old_email'] = $email; // Repopulate email field
header("Location: login_page.php");
exit();
?>