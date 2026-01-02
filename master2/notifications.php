<?php
require 'init.php'; // Assurez-vous que votre fichier de connexion à la base de données est inclus

// Vérifier les nouvelles candidatures
$new_candidatures_query = "SELECT COUNT(*) FROM candidatures WHERE lu = 0";
$new_candidatures_result = mysqli_query($link, $new_candidatures_query);
$new_candidatures_count = mysqli_fetch_row($new_candidatures_result)[0];

// Vérifier les nouveaux messages
$new_messages_query = "SELECT COUNT(*) FROM messages WHERE lu = 0";
$new_messages_result = mysqli_query($link, $new_messages_query);
$new_messages_count = mysqli_fetch_row($new_messages_result)[0];

// Retourner les résultats sous forme de JSON
echo json_encode([
    'new_candidatures' => $new_candidatures_count,
    'new_messages' => $new_messages_count
]);
?>
