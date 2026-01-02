<?php
require 'init.php';
if(empty($_SESSION['email'])) {
    header('Location:dashboard.php');
    exit();
}

// Récupération des informations du projet

$titre = $_REQUEST['titre'];
$résumé = $_REQUEST['resume'];
$spécialité = $_REQUEST['specialite'];
$mot_clé = $_REQUEST['mot_cle'];
$enseignant_id = $_REQUEST['enseignant_id']; // L'ID de l'enseignant assigné au projet

// Vérifier si les champs sont remplis
if (!empty($titre) AND !empty($résumé) AND !empty($spécialité) AND !empty($mot_clé) AND !empty($enseignant_id)) {

    // Préparer une requête d'insertion
    $sql = " INSERT INTO sujet (titre, résumé, spécialité, mot_clé, enseignant_id) VALUES (?, ?, ?, ?, ?)";

    if($stmt = mysqli_prepare($link, $sql)) {
        // Lier les variables aux paramètres de la requête préparée
        mysqli_stmt_bind_param($stmt, "ssssi", $titre, $résumé, $spécialité, $mot_clé, $enseignant_id);

        // Exécuter la requête préparée
        if(mysqli_stmt_execute($stmt)) {
            // Rediriger vers la page précédente si l'insertion est réussie
            header("Location:{$_SERVER['HTTP_REFERER']}");
            
        } else {
            echo "ERROR: Impossible d'exécuter la requête : $sql. " . mysqli_error($link);
        }
    } else {
        echo "ERROR: Impossible de préparer la requête : $sql. " . mysqli_error($link);
    }

    // Fermer la déclaration préparée
    mysqli_stmt_close($stmt);

} else {
    echo "Tous les champs doivent être complétés !";
}

// Fermer la connexion
mysqli_close($link);
?>
