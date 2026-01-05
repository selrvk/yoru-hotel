<?php
$host = 'sql100.infinityfree.com';
$dbname = 'if0_40397637_yoru_hotel';  
$username = 'if0_40397637';      
$password = 'yoruhotel'; 

error_reporting(E_ALL);
ini_set('display_errors', 1);


try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>