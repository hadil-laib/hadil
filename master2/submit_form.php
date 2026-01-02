<?php
// Connexion à la base de données
$host = 'localhost'; // Hôte de la base de données
$user = 'hadil'; // Nom d'utilisateur
$password = '123456'; // Mot de passe
$dbname = 'univ'; // Nom de la base de données

// Connexion MySQL avec la classe mysqli
$mysqli = new mysqli($host, $user, $password, $dbname);

// Vérification de la connexion
if ($mysqli->connect_error) {
    die("Échec de la connexion à la base de données: " . $mysqli->connect_error);
}

// Vérification si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer les données du formulaire
    $nom = mysqli_real_escape_string($mysqli, $_POST['nom']);
    $email = mysqli_real_escape_string($mysqli, $_POST['email']);

    // Récupérer les projets sélectionnés et les convertir en format JSON
    $projets = isset($_POST['projets']) ? json_encode($_POST['projets']) : NULL;

    // Préparer la requête d'insertion pour la candidature
    $query = "INSERT INTO candidature (nom, email, sujets) VALUES (?, ?, ?)";

    // Préparer la déclaration
    if ($stmt = $mysqli->prepare($query)) {
        // Lier les paramètres
        $stmt->bind_param("sss", $nom, $email, $projets);

        // Exécuter la requête
        if ($stmt->execute()) {
            // Notification : ajouter une notification dans la table 'notification'
            $notification_query = "INSERT INTO notification (notification_text, notification_date, lue, id_enseignant) VALUES (?, NOW(), 0, ?)";
            
            // Récupérer l'ID de l'enseignant (par exemple, vous pouvez définir une valeur statique ou dynamique)
            $enseignant_id = 1;  // Assurez-vous d'utiliser l'ID correct de l'enseignant

            // Préparer et exécuter la requête pour insérer la notification
            if ($notification_stmt = $mysqli->prepare($notification_query)) {
                $notification_text = "Une nouvelle candidature a été soumise par $nom pour les projets: " . implode(', ', $_POST['projets']);
                $notification_stmt->bind_param("si", $notification_text, $enseignant_id);
                $notification_stmt->execute();
                $notification_stmt->close();
            }

            echo "<script>alert('Candidature soumise avec succès');</script>";
        } else {
            echo "<script>alert('Erreur lors de la soumission de la candidature: " . $stmt->error . "');</script>";
        }

        // Fermer la déclaration
        $stmt->close();
    } else {
        echo "<script>alert('Erreur de préparation de la requête: " . $mysqli->error . "');</script>";
    }
}

// Fermer la connexion à la base de données
$mysqli->close();
?>
