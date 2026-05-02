<?php
$host = "localhost";
$user = "root";        // default for XAMPP
$password = "";        // default is empty
$database = "church_gallery";

// Create connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set charset
$conn->set_charset("utf8mb4");
?>