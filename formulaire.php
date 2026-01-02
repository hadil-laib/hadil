<?php
// Database connection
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
    $groupType = $_POST["groupType"];
    $nom_groupe = "";
    $etudiant_id = 1; // Example student ID, replace with actual logic for the logged-in student

    // Handle different group types and their corresponding form fields
    if ($groupType == "monome") {
        $nom_groupe = $_POST["nom"] . " " . $_POST["prenom"];
    } elseif ($groupType == "binome") {
        $nom_groupe = $_POST["nom1"] . " " . $_POST["prenom1"] . " & " . $_POST["nom2"] . " " . $_POST["prenom2"];
    } elseif ($groupType == "trinome") {
        $nom_groupe = $_POST["nom1"] . " " . $_POST["prenom1"] . ", " . $_POST["nom2"] . " " . $_POST["prenom2"] . " & " . $_POST["nom3"] . " " . $_POST["prenom3"];
    }

    // Escape input to prevent SQL injection
    $nom_groupe = $conn->real_escape_string($nom_groupe);

    // Prepare SQL query to insert group
    $sql = "INSERT INTO groupes (nom_groupe, etudiant_id) VALUES ('$nom_groupe', '$etudiant_id')";

    // Execute query
    if ($conn->query($sql) === TRUE) {
        // Redirect to the login page after successful insertion
        header("Location: login .html");  // Redirect to login page
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
