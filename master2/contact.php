<?php
require 'init.php';
require 'PHPMailerAutoload.php';


 // Assurez-vous que PHPMailer est correctement inclus

// Initialize the result message
$result = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Create a new PHPMailer instance
    $mail = new PHPMailer;

    // Configure PHPMailer
    $mail->isSMTP(); // Utiliser SMTP
    $mail->Host = 'smtp.gmail.com'; // Serveur SMTP de Gmail
    $mail->SMTPAuth = true; // Activer l'authentification SMTP
    $mail->Username = 'votre_email@gmail.com'; // Votre adresse Gmail
    $mail->Password = 'votre_mot_de_passe'; // Votre mot de passe Gmail
    $mail->SMTPSecure = 'tls'; // Sécuriser la connexion avec TLS
    $mail->Port = 587; // Port SMTP de Gmail

    // Configure l'email
    $mail->setFrom('votre_email@gmail.com', 'Nom'); // Votre adresse email
    $mail->addAddress('destinataire@example.com'); // Destinataire
    $mail->Subject = 'Message de contact';
    $mail->Body    = 'Email: ' . $email . "\n" . 'Message: ' . $message;

    // Vérifiez si l'envoi a réussi
    if ($mail->send()) {
        $result = "Message envoyé avec succès!";
    } else {
        $result = "Erreur lors de l'envoi du message: " . $mail->ErrorInfo;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contact</title>
    <link rel="stylesheet" href="connect.css">
    <link rel="stylesheet" href="css1/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container form">
        <div class="row justify-content-center">
            <div class="col-md-6 card">
                <form action="contact_form.php" method="POST" class="was-validated">
                    <div class="col-sm-12 col-sm-offset-4">
                        <p>
                            <?php if (isset($result) && $result != '') { echo $result; } ?>
                        </p>
                    </div>

                    <div class="imgcontainer">
                        <i class="fas fa-5x fa-envelope" style="color:#2c374c;"></i>
                    </div>

                    <div class="container">
                        <label for="uname"><b>Email</b></label>
                        <input type="text" placeholder="Entrez l'adresse mail" name="email" required>

                        <label for="psw"><b>Message</b></label>
                        <textarea class="form-control" style="height: 200px" id="validationTextarea" name="message" placeholder="Votre message ici" required></textarea>

                        <button class="btn btn-primary" type="submit">Envoyer</button>

                        <a class="btn btn-secondary" href="dashboard.php" role="button" style="margin-top: 4px;">Retour</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
