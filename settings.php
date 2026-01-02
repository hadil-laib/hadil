<?php
// Connexion à la base de données
$servername = "localhost";
$username = "hadil";   // Replace with your MySQL username
$password = "123456";  // Replace with your MySQL password
$dbname = "univ";   // Replace with your database name

// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Vérifier si l'email est soumis pour rechercher l'étudiant
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    $email = $_POST['email'];
  
    // Requête pour récupérer les informations de l'étudiant
    $sql = "SELECT * FROM etudiant WHERE email = '$email'";
    $result = $conn->query($sql);
   
    if ($result->num_rows > 0) {
        // Récupérer les données de l'étudiant
        $student = $result->fetch_assoc();
      
       
        ?>
         <!-- Sidebar menu button -->
    <div id="mainbox" onclick="openFunction()">&#9776; Menu
        <header>
         
        </header>
    </div>

    <!-- Sidebar -->
    <div id="menu">
        <a href="home.html"><h4>Étudiant</h4></a><br>

        <div class="container">
            <div class="navigation">
                <ul>
                    <li><a href="tableau de bord .html">dashboard</a></li>
                       <li><a href="login .html">Login</a></li>
                       <li><a href="postuler.html">Candidatures</a></li>
                       <li><a href="forme binome.html">Formulaire d'équipe</a></li>
                       <li><a href="les projets.html">Projets</a></li>
                       <li><a href="communication.html">Communication</a></li>
                       <li><a href="settings.html">Settings</a></li>
                      
                       <!-- Hidden Link -->
                     
                   </ul>
            </div>
        </div>

        <!-- Close button for the menu -->
        <a href="javascript:void(0)" class="closebtn" onclick="cloceFonction()">&times;</a>
    </div>
    <style>
  /* Sidebar menu styling */
  #menu {
            height: 100%;
            width: 0;
            position: fixed;
            z-index: 1;
            top: 0;
            left: 0;
            background-color: #34495e; /* Dark grey color for the sidebar */
            overflow-x: hidden;
            transition: width 0.5s ease;
            padding-top: 60px;
            color: white;
        }

        #menu a {
            color: white;
            padding: 8px 8px 8px 32px;
            text-decoration: none;
            font-size: 25px;
            display: block;
            transition: 0.3s;
        }

        #menu a:hover {
            background-color: #2980b9;
        }

        #menu .closebtn {
            position: absolute;
            top: 10px;
            right: 25px;
            font-size: 36px;
            margin-left: 50px;
        }

        /* Main menu toggle button */
        #mainbox {
            cursor: pointer;
            font-size: 30px;
            color: #2980b9;
            transition: color 0.3s ease;
        }
    </style>
    <script>
        // Open the sidebar menu
        function openFunction() {
            document.getElementById("menu").style.width = "250px"; // Set the width to 250px to open the sidebar
         
        }

        // Close the sidebar menu
        function cloceFonction() {
            document.getElementById("menu").style.width = "0"; // Set the width back to 0 to close the sidebar
           
        }
    </script>
        <!-- Formulaire pré-rempli avec les informations existantes -->
        <form action="settings.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
            
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" value="<?php echo $student['nom']; ?>" required>

            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" value="<?php echo $student['prenom']; ?>" required>

            <label for="email">Email :</label>
            <input type="email" id="email" name="email" value="<?php echo $student['email']; ?>" required readonly>

            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password">

            <label for="specialite">Spécialité :</label>
            <input type="text" id="specialite" name="specialite" value="<?php echo $student['spécialité']; ?>" required>

            <label for="classement">Classement :</label>
            <input type="number" id="classement" name="classement" value="<?php echo $student['classement']; ?>" required>

            <label for="sujet_id">Sujet ID :</label>
            <input type="number" id="sujet_id" name="sujet_id" value="<?php echo $student['sujet_id']; ?>" required>

            <label for="telephone">Téléphone :</label>
            <input type="tel" id="telephone" name="telephone" value="<?php echo $student['telephone']; ?>" required>

            <label for="domain">Domaine :</label>
            <input type="text" id="domain" name="domain" value="<?php echo $student['domain']; ?>" required>

            <label for="competences">Compétences :</label>
            <textarea id="competences" name="competences" rows="4"><?php echo $student['competences']; ?></textarea>

            <label for="photo">Photo :</label>
            <input type="file" id="photo" name="photo">

            <button type="submit">Mettre à jour l'étudiant</button>
        </form>
        <style>
/* General form styling */
form {
  background-color: #fff;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  max-width: 600px;
  margin: 0 auto;
}

form h2 {
  color: #34495e;
  font-size: 24px;
  margin-bottom: 20px;
  text-align: center;
}

form label {
  font-size: 16px;
  color: #2c3e50;
  margin-top: 10px;
  display: block;
}

form input, form textarea {
  width: 100%;
  padding: 12px;
  margin: 8px 0 20px;
  border: 1px solid #ccc;
  border-radius: 4px;
  font-size: 16px;
  box-sizing: border-box;
}

form textarea {
  resize: vertical; /* Allow users to resize the textarea vertically */
}

form input[type="file"] {
  padding: 8px;
}

form button {
  width: 100%;
  padding: 14px;
  background-color: #55adf0;
  color: #fff;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 16px;
  transition: background-color 0.3s ease;
}

form button:hover {
  background-color: #3a8fcb;
}

form input[readonly] {
  background-color: #f9f9f9;
  cursor: not-allowed;
}

form .error {
  color: red;
  font-size: 0.9em;
  margin-top: 5px;
}


            </style>>

        <?php
    } else {
        echo "Étudiant non trouvé avec cet email.";
    }
   
}

$conn->close();
?>
