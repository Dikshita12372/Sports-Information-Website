<?php
// Connect to MySQL server
$conn = mysqli_connect("localhost", "root", "");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS sport_contact";
mysqli_query($conn, $sql);

// Connect to database
$conn = mysqli_connect("localhost", "root", "", "sport_contact");

// Create table
$sql = "CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    rating VARCHAR(20),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

mysqli_query($conn, $sql);

echo "Database and table created successfully.";

mysqli_close($conn);
?>
