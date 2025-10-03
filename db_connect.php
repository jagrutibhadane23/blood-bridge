<?php
$servername = "localhost"; // Usually 'localhost' for local development
$username = "root";        // Your MySQL username
$password = "";            // Your MySQL password (often blank for XAMPP/MAMP root)
$dbname = "bloodbridge_db"; // The name of your database

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // For production, you'd log this error, not display it.
    die("Connection failed: " . $conn->connect_error);
}
// Connection successful
?>