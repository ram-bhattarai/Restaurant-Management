<?php
// Database configuration for XAMPP
$host     = "localhost";
$username = "root";
$password = ""; // Default XAMPP password is empty
$database = "restaurant_db";

// Create connection using MySQLi
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set character encoding to support special characters
mysqli_set_charset($conn, "utf8mb4");
?>