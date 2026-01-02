<?php
// Database connection (replace with your own connection details)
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


// Get data from form
$sender_email = $_POST['sender_email'];  // Email of the sender
$target = $_POST['target'];  // Email of the recipient
$message = $_POST['message'];  // The message content
$status = 'unread';  // Default status
$timestamp = date("Y-m-d H:i:s");  // Current timestamp

// Check if the sender_email exists in the user table
$checkSenderSQL = "SELECT * FROM user WHERE email = '$sender_email'";
$result = $conn->query($checkSenderSQL);

if ($result->num_rows > 0) {
    // Sender email exists, proceed with message insertion

    // Prepare the SQL statement
    $sql = "INSERT INTO messages (sender_email, target, message, status, timestamp) 
            VALUES ('$sender_email', '$target', '$message', '$status', '$timestamp')";

    // Execute the query
    if ($conn->query($sql) === TRUE) {
        echo "Message sent successfully.";
        header("Location: tableau de bord.html"); 
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    // Sender email does not exist
    echo "Error: The sender's email does not exist in the user table.";
}

// Close connection
$conn->close();
?>
