<?php
session_start();
// Check if user is logged in AND is the correct user type
if (!isset($_SESSION['user_email']) || $_SESSION['user_type'] !== 'simple_user') {
    header("Location: login.html"); // Redirect to login page
    exit();
}
// You can now access user data using $_SESSION['user_email'] etc.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Saathi</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .dashboard-container {
            max-width: 900px;
        }
        .info-card {
            background-color: #fff;
            border-left: 5px solid #007BFF;
            padding: 1.5em;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 2em;
        }
        .info-card h3 {
            margin-top: 0;
            color: #1a2a4b;
        }
        .search-form {
            display: flex;
            gap: 1em;
            margin-bottom: 2em;
        }
        .search-form input, .search-form select, .search-form button {
            padding: 0.8em;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        .search-form input {
            flex: 2;
        }
        .search-form select {
            flex: 1;
        }
        .search-form button {
            flex: 0;
            cursor: pointer;
            background-color: #007BFF;
            color: white;
            border: none;
        }
        .logo-img {
             height:80px;
        }
    </style>
</head>
<body>
    <header class="header">
        <a href="index.html" class="logo">
        <img src="logo.png" alt="Saathi Logo" class="logo-img">
        </a>
        <nav class="nav">
            <a href="index.html" class="nav-link">Home</a>
            <a href="#" class="nav-link">Log Out</a>
            <a href="#" class="nav-link nav-button">Donate</a>
            <a href="#" class="nav-link">Profile</a>
        </nav>
    </header>
    <div class="container dashboard-container">
        <h1>Welcome, User!</h1>
        <div class="info-card">
            <h3>Find Blood</h3>
            <form class="search-form" id="blood-search-form">
                <input type="text" placeholder="Enter your location (e.g., Nashik)" required>
                <select required>
                    <option value="">Select Blood Type</option>
                    <option value="A+">A+</option>
                    <option value="A-">A-</option>
                    <option value="B+">B+</option>
                    <option value="B-">B-</option>
                    <option value="AB+">AB+</option>
                    <option value="AB-">AB-</option>
                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                </select>
                <button type="submit">Search</button>
            </form>
        </div>
        <p style="text-align: center;">You would see real-time search results here.</p>
    </div>
    <script>
        document.getElementById('blood-search-form').addEventListener('submit', function(event) {
            event.preventDefault();
            alert('Searching for blood... (Prototype function)');
        });
    </script>
</body>
</html>