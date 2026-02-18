<?php
// config.php - database connection
// use mysqli with prepared statements

$host = 'localhost';
$db   = 'musanzerent';
$user = 'root';
$pass = '';

// Create connection
$conn = new mysqli($host, $user, $pass, $db);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8");
?>