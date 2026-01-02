<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Enseignant</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #d7efff; /* Light blue background */
            color: #2c3e50; /* Dark text color for readability */
            padding: 20px;
            line-height: 1.6;
        }

        header {
            text-align: center;
            margin-bottom: 40px;
        }

        h1 {
            font-size: 2.5rem;
            color: #2980b9; /* Blue color for header */
            font-weight: bold;
        }

        main {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 30px;
        }

        section {
            width: 100%;
            max-width: 600px;
            padding: 20px;
            background-color: #ffffff; /* White background for content */
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            color: #34495e; /* Dark grey text for section titles */
        }

        label {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: #34495e;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            margin-bottom: 15px;
            background-color: #f8f8f8;
        }

        button {
            background-color: #2980b9; /* Blue button */
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #3498db; /* Lighter blue on hover */
        }

        footer {
            text-align: center;
            margin-top: 40px;
            font-size: 0.9rem;
            color: #7f8c8d;
        }
    </style>
</head>

<body>

    <header>
        <h1>Système de Gestion des Choix de PFE</h1>
    </header>

    <main>
        <section>
            <h2>Login - Enseignant</h2>

            <!-- Login Form for Teacher -->
            <form action="connect_prof.php" method="POST">
                <label for="email">Email :</label>
                <input type="email" id="email" name="email" required>

                <label for="password">Password :</label>
                <input type="password" id="password" name="password" required>

                <button type="submit">Login</button>

                <p>Don't you have an account yet? <a href="inscription.php">Sign Up</a></p>
                <p><a href="reset_password.php">Forgot password?</a></p>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2024 Plateforme de Communication</p>
    </footer>

</body>

</html>
