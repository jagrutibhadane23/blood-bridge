<?php
session_start();
// Check if user is logged in AND is the correct user type
if (!isset($_SESSION['user_email']) || $_SESSION['user_type'] !== 'blood_bank_admin') {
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
    <title>Blood Bank Admin Dashboard - Saathi</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .dashboard-container {
            max-width: 900px;
        }
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2em;
        }
        .dashboard-header h1 {
            margin: 0;
            color: #333;
        }
        .add-button {
            background-color: #007BFF;
            color: #fff;
            padding: 0.8em 1.5em;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
        }
        .add-button:hover {
            background-color: #0056b3;
        }
        .info-card {
            background-color: #e9f5ff;
            border-left: 5px solid #007BFF;
            padding: 1em;
            border-radius: 4px;
            margin-bottom: 1.5em;
        }
        .section-title {
            margin-top: 2em;
            margin-bottom: 1em;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1em;
        }
        th, td {
            padding: 1em;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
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
            <a href="#" class="nav-link">Log In</a>
            <a href="#" class="nav-link nav-button">Sign Up</a>
            <a href="#" class="nav-link">Profile</a>
        </nav>
    </header>
    <div class="container dashboard-container">
        <div class="dashboard-header">
            <h1>Blood Bank Dashboard</h1>
            <p>Logged in as: Sarah Jones</p>
        </div>
        <div class="info-card">
            <h3>Inventory Overview</h3>
            <p>Total Units: <strong>550</strong></p>
            <p>Urgent Need: <strong>O-Negative</strong> (12 units)</p>
        </div>
        <div class="section-title">
            <h3>Manage Employees</h3>
            <a href="#" class="add-button" id="addNewEmployee">
                + Add New Employee
            </a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Position</th>
                </tr>
            </thead>
            <tbody id="employees-table-body">
                </tbody>
        </table>
    </div>
    <script src="blood_bank_admin.js"></script>
</body>
</html>