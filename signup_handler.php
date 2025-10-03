<?php
// 1. Include the database connection
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 2. Collect and sanitize input data
    $fullName = $_POST['fullName'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 3. Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Default user type for simplicity here
    $user_type = 'simple_user'; 

    // 4. Prepare SQL statement (using prepared statements prevents SQL Injection)
    $stmt = $conn->prepare("INSERT INTO users (fullName, email, password, user_type) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $fullName, $email, $hashed_password, $user_type);

    // 5. Execute and check for success
    if ($stmt->execute()) {
        echo "New record created successfully. Redirecting to login...";
        // 6. Redirect to the login page
        header("Location: login.html");
        exit();
    } else {
        // Check for duplicate email error (Error code 1062 is common for duplicate unique key)
        if ($conn->errno == 1062) {
             echo "Error: This email is already registered.";
        } else {
             echo "Error: " . $stmt->error;
        }
    }

    // 7. Close statement and connection
    $stmt->close();
    $conn->close();
} else {
    // If accessed directly without POST
    header("Location: simple_user_signup.html");
    exit();
}
?>