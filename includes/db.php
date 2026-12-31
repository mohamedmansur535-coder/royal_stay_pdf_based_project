<?php
// XAMPP default MySQL settings. Change only if your MySQL password is different.
$host = "localhost";
$user = "root";
$password = "";
$database = "room_booking";
$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Database connection failed. Import database.sql using phpMyAdmin. " . htmlspecialchars($conn->connect_error));
}
$conn->set_charset("utf8mb4");
?>