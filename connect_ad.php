<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Se Connecter</title>

    <!-- Custom CSS for Layout -->
    <style>
        /* General Page Styling */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            color: #f0f0f0; /* Light gray text for readability */
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('slider7.jpg') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
        }

        /* Container for Login */
        .container {
            max-width: 450px;
            margin: 100px auto;
            background-color: #ffffff; /* White container for contrast */
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        /* Avatar Image */
        .avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin-bottom: 20px;
        }

        /* Form Container */
        .form-container {
            color: #3a7bbd; /* Lighter blue for text */
        }

        /* Form Styling */
        .form-container h2, .form-container h3 {
            text-align: center;
            color: #0d4b72; /* Darker blue for headings */
        }

        .form-container label {
            display: block;
            font-size: 14px;
            color: #555; /* Dark gray for labels */
            margin-bottom: 5px;
        }

        .form-container input {
            width: 100%;
            padding: 12px;
            border-radius: 4px;
            border: 1px solid #ddd;
            margin-bottom: 15px;
            background-color: #f4f4f4; /* Light background for inputs */
            color: #333; /* Dark text inside input */
        }

        .form-container input:focus {
            border-color: #0d4b72; /* Dark blue focus border */
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
        }

        /* Button Styling */
        .form-container button {
            width: 100%;
            padding: 12px;
            background-color: #0d4b72; /* Dark blue for buttons */
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        .form-container button:hover {
            background-color: #08324d; /* Darker blue on hover */
        }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #bbb; /* Light gray color for footer text */
        }

        .footer a {
            text-decoration: none;
            color: #5b8bbd; /* Soft blue for footer links */
        }

        .footer a:hover {
            text-decoration: underline;
        }

        /* Switch to Register Text */
        .switch-form {
            text-align: center;
            margin-top: 20px;
        }

        .switch-form a {
            color: #0d4b72; /* Dark blue links */
            text-decoration: none;
        }

        .switch-form a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<!-- Main Container -->
<<!-- Main Container -->
<div class="container">
    <div class="text-center">
        <img src="businessman.svg" alt="Avatar" class="avatar">
    </div>

    <!-- Login Form -->
    <div class="form-container">
        <h2>Espace Administratif</h2>
        <h3>Se Connecter</h3>
        

        <form action="connect_admin.php" method="post">
            <!-- Email Input -->
            <label for="email">Email</label>
            <input type="text" id="email" name="email" placeholder="Entrez votre adresse email" required>

            <!-- Password Input -->
            <label for="password">Mot de Passe</label>
            <input type="password" id="password" name="password" placeholder="Entrez votre mot de passe" required>

            <!-- Login Button -->
            <button type="submit">Se Connecter</button>
        </form>

        <!-- Forgot Password Link -->
        <div class="switch-form">
            <a href="reset_password.php">Mot de passe oublié ?</a>
        </div>

        <!-- Quit Button -->
        <div class="switch-form">
            <a href="index.html">Quitter</a>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; 2024 - Faculté des Nouvelles Technologies de l'Information et de la Communication. Tous droits réservés.</p>
    </div>
</div>
<!-- Result Message (Message d'erreur ici) -->
<!-- Result Message (Message d'erreur ici) -->
        <?php if (isset($error_message) && $error_message != ''): ?>
            <div class="alert alert-danger">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>