<?php
$host = 'localhost';
$dbname = 'ordinance_medikale';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $errorMsg = "Connection failed: " . $e->getMessage();
    $errorMsg .= "<br><br>Please make sure:";
    $errorMsg .= "<br>1. MySQL is running in XAMPP";
    $errorMsg .= "<br>2. The database 'ordinance_medikale' exists";
    $errorMsg .= "<br>3. Run <a href='setup.php'>setup.php</a> to create the database";
    die($errorMsg);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
