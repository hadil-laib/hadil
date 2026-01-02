<?php
// Start the session
session_start();

// Database connection settings
$servername = "localhost";
$username = "hadil";   // Replace with your MySQL username
$password = "123456";  // Replace with your MySQL password
$dbname = "univ";   // Replace with your database name

// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize an error message variable
$error = '';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepare SQL query to check user credentials
    $sql = "SELECT * FROM etudiant WHERE email = ? AND password = ?";
    $stmt = $conn->prepare($sql);  // Prepare statement
    $stmt->bind_param('ss', $email, $password);  // Bind parameters (email, password)

    // Execute the query
    $stmt->execute();
    $result = $stmt->get_result();  // Get the result of the query

    // Check if the user exists
    if ($result->num_rows > 0) {
        // User found, authenticate and start the session
        $_SESSION['user'] = $email;  // Store the email in the session
        header("Location: tableau de bord .html");  // Redirect to the dashboard
        exit();
    } else {
        // Authentication failed
        $error = "Invalid email or password.";
    }
}
?>