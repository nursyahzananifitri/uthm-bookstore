<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "uthm_bookstore";

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Initialize shopping cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

?>