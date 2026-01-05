<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ob_start();
session_start();
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register_page.php');
    exit;
}

/* ---------- INPUT ---------- */
$fullname = trim($_POST['fullname'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

$errors = [];

/* ---------- VALIDATION ---------- */
if (empty($fullname) || strlen($fullname) < 2) {
    $errors[] = "Full name must be at least 2 characters.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email address.";
}
if (!preg_match('/^\+?\d{10,15}$/', $phone)) {
    $errors[] = "Invalid phone number.";
}
if (strlen($password) < 8) {
    $errors[] = "Password must be at least 8 characters.";
}
if ($password !== $confirm) {
    $errors[] = "Passwords do not match.";
}
if (empty($_POST['terms'] ?? '')) {
    $errors[] = "You must agree to the Terms & Conditions.";
}

if (empty($errors)) {
    try {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $errors[] = "This email is already registered.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("
                INSERT INTO users (fullname, email, phone, password, created_at)
                VALUES (?, ?, ?, ?, NOW())
            ");
            $stmt->execute([$fullname, $email, $phone, $hashed]);

            $_SESSION['success_message'] = "Registration successful! You can now log in.";
            header('Location: login_page.php');
            exit;
        }
    } catch (PDOException $e) {
        $errors[] = "Database error. Please try again later.";
        // error_log($e->getMessage(), 3, '/path/to/error.log');
    }
}

/* ---------- ERRORS ---------- */
$_SESSION['error_messages'] = $errors;
$_SESSION['old_input']      = $_POST;
header('Location: register_page.php');
exit;