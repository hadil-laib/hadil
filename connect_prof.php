<?php
// connect_admin.php

// Start a session to store user data
session_start();

// Database connection settings
$servername = "localhost"; // Your database server
$username = "hadil";        // Your database username
$password = "123456";            // Your database password
$dbname = "univ";  // Your database name

// Create connection
$conn = new mysqli($localhost, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$email = $_POST['email'];
$password = $_POST['password'];

// Query the database to check if the email and password match
$sql = "SELECT * FROM enseignant WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

// If the user is found, create a session and redirect to the dashboard
if ($result->num_rows > 0) {
    $_SESSION['email'] = $email; // Store user email in session
    header("Location: dashboard.php"); // Redirect to the second page
} else {
    $result = "Incorrect email or password.";
    header("Location: index.html?result=$result"); // Redirect back with error message
}

$conn->close();
?>
