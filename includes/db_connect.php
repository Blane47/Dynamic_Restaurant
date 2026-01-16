<?php
/**
 * Database Connection
 * Saveurs du Cameroun
 */

// Database configuration
$host = 'localhost';
$dbname = 'restaurant_db';
$username = 'root';
$password = '';

// Create connection
$conn = mysqli_connect($host, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to handle special characters
mysqli_set_charset($conn, "utf8");
?>
