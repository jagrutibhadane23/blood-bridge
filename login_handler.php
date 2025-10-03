<?php
// Set headers for JSON response
header('Content-Type: application/json');
require 'db_connect.php';

$response = ["success" => false, "message" => "Invalid email or password."];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // 1. Prepare and execute statement to retrieve user by email
    $stmt = $conn->prepare("SELECT password, user_type FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $hashed_password = $user['password'];

        // 2. Verify password
        if (password_verify($password, $hashed_password)) {
            // Password is correct, start a session and set session variables
            session_start();
            $_SESSION['user_email'] = $email;
            $_SESSION['user_type'] = $user['user_type'];

            $response["success"] = true;
            $response["message"] = "Login successful.";
            $response["user_type"] = $user['user_type']; // Send user type back to client
        }
    }

    $stmt->close();
    $conn->close();
}

// 3. Return JSON response
echo json_encode($response);
?>