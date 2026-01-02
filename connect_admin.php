<?php
require 'init.php';

// Initialisation des variables d'email et de mot de passe
$email = isset($_REQUEST['email']) ? $_REQUEST['email'] : '';
$password = isset($_REQUEST['password']) ? $_REQUEST['password'] : '';

// Initialisation d'une variable pour stocker les messages d'erreur
$error_message = '';

if (!empty($email) && !empty($password)) {

    // Vérification de l'email dans la base de données
    $select = mysqli_query($link, "SELECT * FROM admin WHERE email = '$email' AND status='ACTIVE'");
    $result = mysqli_fetch_assoc($select);

    if (mysqli_num_rows($select)) {

        // Vérification du mot de passe
        $select = mysqli_query($link, "SELECT * FROM admin WHERE password = '$password'");
        
        if (mysqli_num_rows($select)) {
            // Si le mot de passe est correct, on crée la session et redirige vers le tableau de bord
            $_SESSION['user'] = $email;
            $_SESSION['id'] = $result['id'];
            header("Location: admin_panel.php");
            exit;
        } else {
            // Mot de passe incorrect
            $result = '<div class="alert alert-danger">Mot de passe incorrect!</div>';
            header("Location: connect.php");
           
        }

    } else {
        // Email incorrect
        $error_message = 'Adresse email incorrect !';
        header("Location: connect.php");
           
    }

} else {
    // Champs vides
    $error_message = 'Il faut remplir tous les champs !';
}

 
?>
