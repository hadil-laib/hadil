<?php
// Connection to the database
$servername = "localhost";
$username = "hadil";
$password = "123456";
$dbname = "univ";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = ''; // Initialize result variable

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capture form data
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email1 = $_POST['email1'];
    $email2 = $_POST['email2'];
    $password1 = $_POST['password1'];
    $password2 = $_POST['password2'];

    // Validate the data
    if ($email1 == $email2 && $password1 == $password2) {
        // Hash password for security
        $hashed_password = password_hash($password1, PASSWORD_DEFAULT);

        // Prepare the SQL statement
        $sql = "INSERT INTO admin (nom, prenom, email, password) VALUES ('$nom', '$prenom', '$email1', '$hashed_password')";

        if ($conn->query($sql) === TRUE) {
            $result = "<div class='notification success'>Inscription réussie!</div>";
        } else {
            $result = "Erreur: " . $sql . "<br>" . $conn->error;
        }
    } else {
        $result = "<div class='notification error'>Les emails ou les mots de passe ne correspondent pas!</div>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <style>
        /* Global styling */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-image: url('slider7.jpg'); /* Your background image */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.5); /* Apply a faded background */
        }

        .form {
            max-width: 600px;
            width: 100%;
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .imgcontainer img.avatar {
            width: 100px;
            height: 100px;
            margin-bottom: 20px;
        }

        input[type="text"], input[type="password"] {
            width: 96%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: rgb(19, 75, 136);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button[type="submit"]:hover {
            background-color: rgb(52, 106, 163);
        }

        .notification {
            text-align: center;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            font-size: 14px;
        }

        .success {
            background-color: #4CAF50;
            color: white;
        }

        .error {
            background-color: #f44336;
            color: white;
        }

        /* Styling for the 'Quitter' link */
        .quit-link {
            text-align: center;
            margin-top: 10px;
        }

        .quit-link a {
            color: rgb(19, 75, 136);
            text-decoration: none;
            font-size: 14px;
        }

        .quit-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form">
        <form action="inscription.php" method="post" onsubmit="return validatePassword()">
            <div class="result">
                <?php echo $result; ?>
            </div>

            <div class="imgcontainer">
                <img src="businessman.svg" alt="Avatar" class="avatar">
            </div>

            <label><b>Nom</b></label>
            <input type="text" placeholder="Enter Nom" name="nom" required>

            <label><b>Prenom</b></label>
            <input type="text" placeholder="Enter votre prenom" name="prenom" required>

            <label><b>Email</b></label>
            <input type="text" placeholder="Enter email" name="email1" required>

            <label><b>Confirmer email</b></label>
            <input type="text" placeholder="Enter email" name="email2" required>

            <label><b>Mot de passe</b></label>
            <input type="password" placeholder="Enter mot de passe" name="password1" id="password1" required>

            <label><b>Confirmer le mot de passe</b></label>
            <input type="password" placeholder="Entrer mot de passe" name="password2" id="password2" required>
             
            <button type="submit">S'inscrire</button>
        </form>

        <!-- Quitter link to return to connect.php -->
        <div class="quit-link">
            <a href="connect.php">Quitter</a>
        </div>
    </div>

    <script>
        function validatePassword() {
            var password1 = document.getElementById('password1').value;
            var password2 = document.getElementById('password2').value;
            if (password1 !== password2) {
                alert("Les mots de passe ne correspondent pas!");
                return false; // Prevent form submission
            }
            return true;
        }
    </script>
</body>
</html>
