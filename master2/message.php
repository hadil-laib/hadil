<?php 
$host = 'localhost';      // Hôte (souvent localhost)
$dbname = 'univ';         // Nom de la base de données
$username = 'hadil';      // Nom d'utilisateur
$password = '123456';     // Mot de passe

try {
    // Connexion à la base de données avec PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_POST['valider'])) {
        // Vérification que les champs sont remplis
        if (!empty($_POST['pseudo']) && !empty($_POST['message'])) {
            // Protection contre les injections XSS
            $pseudo = htmlspecialchars($_POST['pseudo']);
            $message = nl2br(htmlspecialchars($_POST['message']));

            // Préparation et exécution de la requête d'insertion
            $insere_message = $pdo->prepare('INSERT INTO message(pseudo, message) VALUES (?, ?)');
            $insere_message->execute(array($pseudo, $message));
        } else {
            echo "Veuillez compléter tous les champs...";
        }
    }

    // Récupération des messages
    $recuperemessage = $pdo->query('SELECT * FROM message ORDER BY id DESC');
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <!-- Inclusion de jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <title>Messagerie Instantanée</title>
    <style>
        /* Styles généraux pour la page */
        body {
    background:rgb(166, 211, 235);  /* Bleu clair en fond */
    margin: 0;
    font-family: Arial, sans-serif;
}

.contact {
    text-align: center;
    background:rgb(146, 206, 238);
    padding: 30px;
    border-radius: 8px;
    width: 100%;
    max-width: 500px;
    color: white;
    margin: 50px auto;
}

/* Icône et titre */
.contact i {
    font-size: 40px;  /* Taille de l'icône */
    margin-bottom: 15px;
    color: #ffffff;  /* Icône en blanc */
}

.contact h2 {
    font-size: 24px;
    margin-bottom: 20px;
}

/* Style pour les groupes d'inputs (pseudo, message, destinataire) */
.input-group {
    text-align: left;
    margin-bottom: 20px;
}

.input-group label {
    font-size: 14px;
    color: white;
    display: block;
    margin-bottom: 5px;
}

.input-group input, .input-group textarea, .input-group select {
    width: 100%;
    padding: 12px;
    border-radius: 6px;
    border: none;
    margin-bottom: 15px;
    font-size: 14px;
    backgroun: rgb(168, 215, 238);
    color: bleu;
}

.input-group input[type="submit"] {
    background-color:rgb(193, 222, 236);
    color: rgb(193, 222, 236) ;
    padding: 12px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease;
    width: 100%;
}

.input-group input[type="submit"]:hover {
    background-color:rgb(175, 215, 236);
}


    </style>
</head>
<div class="contact">
    <i class="fas fa-lg fa-chalkboard-teacher"></i> <!-- Icône de tableau avec un enseignant -->
    <h2>Contactez-nous</h2>
    
    <form method="post" action="">
        <!-- Sélecteur pour choisir l'option (étudiant ou enseignant) -->
        <div class="input-group">
            <label for="destinataire">Envoyer à :</label>
            <select name="destinataire" id="destinataire" required>
                <option value="etudiant">Étudiant</option>
                <option value="enseignant">Enseignant</option>
            </select>
        </div>
        
        <!-- Champ pour le pseudo -->
        <div class="input-group">
            <label for="pseudo">Votre pseudo :</label>
            <input type="text" name="pseudo" id="pseudo" placeholder="Votre pseudo" required><br><br>
        </div>
        
        <!-- Champ pour le message -->
        <div class="input-group">
            <label for="message">Votre message :</label>
            <textarea name="message" id="message" placeholder="Votre message" required></textarea><br><br>
        </div>
        
        <!-- Bouton pour envoyer le message -->
        <input type="submit" name="valider" value="Envoyer">
    </form>
</div>


     <!-- <section id="message">
        <?php
        // Affichage des messages depuis la base de données
        // while ($message = $recuperemessage->fetch()) {
        //     echo '<div class="message">';
        //     echo '<h4>' . htmlspecialchars($message['pseudo']) . '</h4>';
        //     echo '<p>' . nl2br(htmlspecialchars($message['message'])) . '</p>';
        //     echo '</div>';
        // } -->
        ?>
    </section>

    <script>
        // Fonction pour recharger les messages à intervalle régulier
        setInterval(function() {
            $('#message').load('loadMessage.php'); // Cette page doit récupérer et afficher les messages
        }, 5000); // Actualiser tous les 5 secondes
    </script> -->
  
</body>
</html>
