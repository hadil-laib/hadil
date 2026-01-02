<?php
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


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $phone = $_POST['phone'];
    $spécialité = $_POST['spécialité']; // Specialization
    $domain = $_POST['domain'];
    $skills = $_POST['skills'];
    $photo = $_FILES['photo']['name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["photo"]["name"]);

    // Check if passwords match
    if ($password != $confirm_password) {
        echo "Passwords do not match.";
        exit();
    }

    // Password hashing for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if photo is uploaded
    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
        echo "The file " . htmlspecialchars(basename($_FILES["photo"]["name"])) . " has been uploaded.";
    } else {
        echo "Sorry, there was an error uploading your file.";
        exit();
    }

    // Prepare SQL Query to insert data into database
    $sql = "INSERT INTO etudiant (nom, prenom, email, password, spécialité, classement, sujet_id, status, token, telephone, domain, competences, photo) 
            VALUES ('$first_name', '$last_name', '$email', '$hashed_password', '$spécialité', '0', '1', 'active', '', '$phone', '$domain', '$skills', '$photo')";

    // Execute query and check for errors
    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
        header("Location: tableau de bord.html"); 
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    

    // Close the database connection
    $conn->close();
}
?>
