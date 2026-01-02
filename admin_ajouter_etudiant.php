<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Etudiant</title>
  
</head>
<body>
<div class="wrapper">
        <div class="form-container">
            <!-- Bouton de déconnexion -->
            <div class="logout-btn">
                <a href="admin_etudiant.php" class="btn-logout">Déconnexion</a>
    <div class="container">
        <h2>Ajouter un Etudiant</h2>
<form action="admin_ajouter_etudiant.php" method="POST">
    <label for="nom">Nom</label>
    <input type="text" name="nom" id="nom" required>
    
    <label for="prenom">Prénom</label>
    <input type="text" name="prenom" id="prenom" required>
    
    <label for="email">Email</label>
    <input type="email" name="email" id="email" required>
    
    <label for="password">Mot de passe</label>
    <input type="password" name="password" id="password" required>
    
    <label for="specialite">Spécialité</label>
    <input type="text" name="specialite" id="specialite" required>
    
    <label for="classement">Classement</label>
    <input type="number" name="classement" id="classement" required>
    
    <button type="submit">Ajouter Etudiant</button>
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

/* Container principal */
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
    font-size: 24px;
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

/* Champs de saisie */
input {
    padding: 10px;
    border: none;
    border-radius: 4px;
    font-size: 14px;
    background: linear-gradient(145deg, #ffffff, #f0f0f0);
    color: #333;
    box-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
    width: 100%;
    margin-bottom: 10px; /* Ajout d'une marge sous les champs */
}

input:focus {
    outline: none;
    box-shadow: 0 0 5px rgb(197, 221, 247);
    background: linear-gradient(145deg, #e0f7ff, #d1e8ff);
}

/* Bouton d'envoi */
button {
    background-color: rgb(190, 211, 235);
    color: white;
    border: none;
    padding: 12px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease;
    margin-top: 10px;
}

button:hover {
    background-color: rgb(152, 176, 202);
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
    width: 100%;
    box-sizing: border-box;
}

/* Ajouter un style pour le formulaire spécifique */
form {
    margin-top: 20px;
}
</style>
<?php
require 'init.php';

if (empty($_SESSION['user'])) {
    header('Location:index.html');
    exit();
}

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer et valider les données
    $nom = isset($_POST['nom']) ? $_POST['nom'] : '';
    $prenom = isset($_POST['prenom']) ? $_POST['prenom'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $specialite = isset($_POST['specialite']) ? $_POST['specialite'] : '';
    $classement = isset($_POST['classement']) ? $_POST['classement'] : '';

    // Vérifier que tous les champs sont remplis
    if (!empty($nom) && !empty($prenom) && !empty($email) && !empty($password) && !empty($specialite) && !empty($classement)) {

        // Validation de l'email
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            
            // Vérifier si l'email existe déjà
            $select = mysqli_query($link, "SELECT * FROM etudiant WHERE email = '" . mysqli_real_escape_string($link, $email) . "'");
            if (mysqli_num_rows($select)) {
                echo 'Cet étudiant existe déjà';
            } else {
                
                // Préparer la requête d'insertion
                $sql = "INSERT INTO etudiant (nom, prenom, email, password, spécialité, classement) VALUES (?, ?, ?, ?, ?, ?)";
                
                if ($stmt = mysqli_prepare($link, $sql)) {
                    // Lier les variables à la requête préparée
                    mysqli_stmt_bind_param($stmt, "sssssi", $nom, $prenom, $email, $password, $specialite, $classement);
                    
                    // Exécuter la requête
                    if (mysqli_stmt_execute($stmt)) {
                        echo 'L\'étudiant a été ajouté avec succès';
                        // Optionnellement, rediriger vers une autre page après succès
                        // header("Location: success_page.php");
                        exit();  // Arrêter l'exécution après redirection
                    } else {
                        echo "Erreur : Impossible d'exécuter la requête.";
                    }
                } else {
                    echo "Erreur : Impossible de préparer la requête.";
                }
                
                // Fermer la déclaration préparée
                mysqli_stmt_close($stmt);
            }
        } else {
            echo "Adresse mail invalide !";
        }
    } else {
        echo "Tous les champs doivent être complétés !";
    }
} else {
    echo "Le formulaire n'a pas été soumis.";
}

// Fermer la connexion à la base de données
mysqli_close($link);
?>
