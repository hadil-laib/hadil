<?php
$result = '';
require 'crediantial.php';
$link = mysqli_connect("localhost", "hadil", "123456", "univ");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['email'])) {
        // Vérifier si l'email existe dans la base de données
        $email = mysqli_real_escape_string($link, $_POST['email']);
        $query = "SELECT * FROM admin WHERE email='$email'";
        $result_email = mysqli_query($link, $query);

        if (mysqli_num_rows($result_email) > 0) {
            // Si l'email existe, afficher les champs pour le nouveau mot de passe
            $result = "<div class='notification success'>Email trouvé! Veuillez entrer votre nouveau mot de passe.</div>";
            $show_password_fields = true;
        } else {
            // Si l'email n'est pas trouvé
            $result = "<div class='notification error'>Cet email n'existe pas dans notre base de données.</div>";
            $show_password_fields = false;
        }
    }

    if (isset($_POST['new_password']) && isset($_POST['confirm_password'])) {
        // Récupérer les nouveaux mots de passe
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        // Vérifier que les deux mots de passe sont identiques
        if ($new_password === $confirm_password) {
            // Hash du nouveau mot de passe
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Mettre à jour le mot de passe dans la base de données
            $email = mysqli_real_escape_string($link, $_POST['email']);
            $query = "UPDATE admin SET password='$hashed_password' WHERE email='$email'";
            if (mysqli_query($link, $query)) {
                $result = "<div class='notification success'>Mot de passe mis à jour avec succès!</div>";
            } else {
                $result = "<div class='notification error'>Erreur lors de la mise à jour du mot de passe.</div>";
            }
        } else {
            $result = "<div class='notification error'>Les mots de passe ne correspondent pas!</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperer Mot de Passe</title>
    
    <!-- Link to external CSS files -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="https://kit.fontawesome.com/0c03620f7c.js" crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>

    <style>
        /* Global styling */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-image: url('slider7.jpg'); /* Background image */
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
            background: rgba(255, 255, 255, 0.9); /* White with some transparency */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .imgcontainer img.avatar {
            width: 100px;
            height: 100px;
            margin-bottom: 20px;
        }

        input[type="email"], input[type="password"] {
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
    </style>
</head>

<body>
    <div class="form">
        <form action="reset_password.php" method="post">
            <div class="result">
                <?php echo $result; ?>
            </div>

            <div class="imgcontainer">
                <img src="businessman.svg" alt="Avatar" class="avatar">
            </div>

            <h4 class="text-center">Récupérer votre mot de passe</h4>

            <!-- Formulaire de l'email -->
            <div class="form-group">
                <label for="email"><b>Entrez votre adresse e-mail</b></label>
                <input type="email" class="form-control" name="email" placeholder="Entrez l'adresse e-mail" required>
            </div>

            <?php if (isset($show_password_fields) && $show_password_fields): ?>
                <!-- Formulaire pour le nouveau mot de passe -->
                <div class="form-group">
                    <label for="new_password"><b>Nouveau mot de passe</b></label>
                    <input type="password" class="form-control" name="new_password" placeholder="Nouveau mot de passe" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password"><b>Confirmer nouveau mot de passe</b></label>
                    <input type="password" class="form-control" name="confirm_password" placeholder="Confirmer nouveau mot de passe" required>
                </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary">Envoyer</button>

            <div class="d-flex justify-content-between mt-3">
                <a href="connect.php" class="btn btn-link">Se connecter</a>
                <a href="index.html" class="btn btn-link">Quitter</a>
            </div>
        </form>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
