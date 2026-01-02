<?php
$host = 'localhost';      // Hôte (souvent localhost)
$dbname = 'univ';         // Nom de la base de données
$username = 'hadil';      // Nom d'utilisateur
$password = '123456';     // Mot de passe

try {
    // Connexion à la base de données avec PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupération des messages
    $recuperemessage = $pdo->query('SELECT * FROM message ORDER BY id DESC');

    // Affichage des messages
    while ($message = $recuperemessage->fetch()) {
        echo '<div class="message">';
        echo '<h4>' . htmlspecialchars($message['pseudo']) . '</h4>';
        echo '<p>' . nl2br(htmlspecialchars($message['message'])) . '</p>';
        echo '</div>';
    }
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
}
?>
