<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Enseignant</title>
  
</head>
<body>
<div class="wrapper">
        <div class="form-container">
            <!-- Bouton de déconnexion -->
            <div class="logout-btn">
                <a href="admin_enseignant.php" class="btn-logout">Déconnexion</a>
    <div class="container">
        <h2>Ajouter un Enseignant</h2>
        <!-- Formulaire d'ajout d'enseignant -->
        <form action="admin_ajouter_prof.php" method="POST">
            <div class="input-group">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" required>
            </div>

            <div class="input-group">
                <label for="prenom">Prénom</label>
                <input type="text" name="prenom" id="prenom" required>
            </div>

            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" required>
            </div>

            <div class="input-group">
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" required>
            </div>

            <button type="submit">Ajouter</button>
        </form>
        </body>
</html>
<style>
  /* Styles globaux */
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to right,rgb(161, 194, 211),rgb(184, 212, 240)); /* Dégradé du fond de la page */
    margin: 0;
    padding: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.container {
    width: 100%;
    max-width: 600px;
    background: white;
    border-radius: 8px;
    padding: 30px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    background: linear-gradient(145deg,rgb(129, 153, 179),rgb(182, 214, 229)); /* Dégradé pour le container */
    color: white;
}

/* Titre */
h2 {
    text-align: center;
    margin-bottom: 20px;
}

/* Formulaire */
form {
    display: flex;
    flex-direction: column;
}

/* Groupes d'input */
.input-group {
    margin-bottom: 20px;
}

/* Labels et champs de saisie */
label {
    font-size: 14px;
    color: white;
    margin-bottom: 8px;
}

input {
    padding: 10px;
    border: none;
    border-radius: 4px;
    font-size: 14px;
    background: linear-gradient(145deg, #ffffff, #f0f0f0);
    color: #333;
    box-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
    width: 100%;
}

input:focus {
    outline: none;
    box-shadow: 0 0 5px rgb(197, 221, 247);
    background: linear-gradient(145deg, #e0f7ff, #d1e8ff);
}

/* Bouton d'envoi */
button {
    background-color:rgb(190, 211, 235);
    color: white;
    border: none;
    padding: 12px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color:rgb(152, 176, 202);
}

/* Message de succès */
.success-message {
    margin-top: 20px;
    padding: 10px;
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
    border-radius: 4px;
    text-align: center;
    font-size: 16px;
}

</style>
<?php
require 'init.php';

if(empty($_SESSION['user'])) {
  header('Location:index.html');
  exit();
}

// Vérification de la soumission du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Utilisation de $_POST au lieu de $_REQUEST
    $nom = isset($_POST['nom']) ? $_POST['nom'] : '';
    $prenom = isset($_POST['prenom']) ? $_POST['prenom'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // Vérification que tous les champs sont remplis
    if (!empty($nom) && !empty($prenom) && !empty($email) && !empty($password)) {
        // Vérification de la validité de l'email
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Vérification si l'enseignant existe déjà
            $select = mysqli_query($link, "SELECT * FROM enseignant WHERE email = '" . mysqli_real_escape_string($link, $email) . "'");
            
            if (mysqli_num_rows($select)) {
                exit('Cet enseignant existe déjà');
            } else {
                // Insertion dans la base de données
                $sql = "INSERT INTO enseignant (nom, prenom, email, password) VALUES (?, ?, ?, ?)";
                
                if ($stmt = mysqli_prepare($link, $sql)) {
                    // Lier les variables à la requête préparée
                    mysqli_stmt_bind_param($stmt, "ssss", $nom, $prenom, $email, $password);

                    // Exécuter la requête
                    if (mysqli_stmt_execute($stmt)) {
                        // Affichage d'un message de succès
                        echo "<div class='success-message'>L'enseignant a été inscrit avec succès !</div>";
                        // Vous pouvez également rediriger après un court délai, si nécessaire.
                        header("Location: admin_enseignant.php"); // Redirection vers la liste des enseignants ou autre page
                        exit();
                    } else {
                        echo "Erreur : Impossible d'exécuter la requête.";
                    }
                } else {
                    echo "Erreur : Impossible de préparer la requête.";
                }

                mysqli_stmt_close($stmt);
            }
        } else {
            echo "Adresse mail invalide !";
        }
    } else {
        echo "Tous les champs doivent être complétés !";
    }
}

mysqli_close($link);
?>

