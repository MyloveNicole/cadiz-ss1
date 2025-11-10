<?php
$servername = "localhost";   // Server name (XAMPP default)
$username   = "root";        // Default MySQL username
$password   = "";            // Default password (usually empty)
$database   = "cleanupdb";   // ✅ Your actual database name in phpMyAdmin

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
?>
