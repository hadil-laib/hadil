<?php

require 'init.php';

if (empty($_SESSION['email'])) {
    header('Location: dashboard.php');
    exit();
}

// Si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer les données du formulaire
    $nom = mysqli_real_escape_string($link, $_POST['nom']);
    $prenom = mysqli_real_escape_string($link, $_POST['prenom']);
    $email = mysqli_real_escape_string($link, $_POST['email']);
    $id = $_SESSION['id']; // Utilisez l'ID de la session pour cibler l'utilisateur actuel

    // Mettre à jour les données dans la base de données
    $update_query = "UPDATE enseignant SET nom = '$nom', prenom = '$prenom', email = '$email' WHERE id = '$id'";

    if (mysqli_query($link, $update_query)) {
        // Mettre à jour la session avec le nouveau email
        $_SESSION['email'] = $email;
        echo "<script>alert('Profil mis à jour avec succès');</script>";
    } else {
        echo "<script>alert('Erreur lors de la mise à jour du profil');</script>";
    }
}

// Récupérer les informations actuelles de l'utilisateur
$select = mysqli_query($link, "SELECT nom, prenom, email, id FROM enseignant WHERE id = '$_SESSION[id]'");
$result = mysqli_fetch_assoc($select);

?>

<style>
  /* Dégradé de fond allant du bleu clair au bleu foncé */
body {
  background: linear-gradient(to right,rgb(230, 232, 241),rgb(152, 181, 215),rgb(120, 176, 254));
  font-family: 'Arial', sans-serif;
  color: #fff;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}

/* Centraliser le titre et l'agrandir avec un effet moderne */
h3 {
  text-align: center;
  font-size: 50px;
  font-weight: 700;
  text-transform: uppercase;
  margin-top: 80px;
  letter-spacing: 2px;
  color:rgb(74, 126, 209);
  text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
}

/* Style de la table avec des bordures et ombres modernes */
table {
  margin: 40px auto;
  width: 90%;
  border-collapse: collapse;
  background-color: rgba(255, 255, 255, 0.9);
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

/* Style des en-têtes de la table */
table th {
  background-color:rgb(116, 181, 247);
  color:rgb(15, 67, 91);
  padding: 15px 10px;
  text-align: center;
  font-size: 16px;
  border-top-left-radius: 8px;
  border-top-right-radius: 8px;
}

/* Style des lignes de données */
table td {
  padding: 12px;
  text-align: center;
  font-size: 14px;
  color: #333;
}

table tr:nth-child(even) {
  background-color: #f4f7ff;
}

table tr:nth-child(odd) {
  background-color: #e3e8ff;
}

/* Style pour les boutons */
.btn {
  padding: 8px 12px;
  font-size: 14px;
  border: none;
  cursor: pointer;
  transition: all 0.3s ease;
  border-radius: 5px;
}

.btn-secondary {
  background-color:rgb(188, 192, 196);
  color: #fff;
}

.btn-danger {
  background-color:rgb(199, 129, 135);
  color: #fff;
}

/* Effet de survol pour les boutons */
.btn:hover {
  opacity: 0.8;
  transform: translateY(-2px);
}

/* Espacement pour les boutons dans les cellules */
.col-sm-auto {
  margin: 5px;
}

/* Ajouter un peu d'espace autour de la table */
.container {
  padding: 20px;
}

</style>


<style>
  /* Le même style que précédemment */
</style>

<body>
  <div class="container search">
    <div class="row justify-content-between row align-items-center">
      <div class="col-sm-4 " style="padding-left: 70px;">
        <h3>Vos informations</h3>
      </div>
    </div>

    <div class="container-fluid body">
      <div class="row justify-content-center" style="margin-top:40px;">
        <div class="col-md-8">
          <div class="card" style="padding: 15px;">
            <div class="card-header">
              <h4>Informations Générales.</h4>
            </div>
            <div class="card-body" style="padding: 25px;">
              <!-- Affichage des informations actuelles de l'utilisateur -->
              <div class="row">
                <div class="col-sm-3">
                  <h6 class="mb-2"><b>Nom</b></h6>
                </div>
                <div class="col-sm-9 text-secondary">
                  <?php echo $result['nom']; ?>
                </div>
              </div>
              <hr>

              <div class="row">
                <div class="col-sm-3">
                  <h6 class="mb-2"><b>Prénom</b></h6>
                </div>
                <div class="col-sm-9 text-secondary">
                  <?php echo $result['prenom']; ?>
                </div>
              </div>
              <hr>

              <div class="row">
                <div class="col-sm-3">
                  <h6 class="mb-2"><b>Email</b></h6>
                </div>
                <div class="col-sm-9 text-secondary">
                  <?php echo $result['email']; ?>
                </div>
              </div>
              <hr>

              <!-- Bouton pour afficher le formulaire de mise à jour -->
              <div class="row">
                <div class="col-sm-12 text-center">
                  <button class="btn btn-primary" onclick="toggleForm()">modifier</button>
                </div>
              </div>

              <!-- Formulaire de mise à jour masqué par défaut -->
              <div id="updateForm" style="display:none; margin-top: 30px;">
                <form action="admin_profil.php" method="POST">
                  <div class="row">
                    <div class="col-sm-3">
                      <h6 class="mb-2"><b>Nom</b></h6>
                    </div>
                    <div class="col-sm-9 text-secondary">
                      <input type="text" class="form-control" name="nom" value="<?php echo $result['nom']; ?>" required>
                    </div>
                  </div>
                  <hr>

                  <div class="row">
                    <div class="col-sm-3">
                      <h6 class="mb-2"><b>Prénom</b></h6>
                    </div>
                    <div class="col-sm-9 text-secondary">
                      <input type="text" class="form-control" name="prenom" value="<?php echo $result['prenom']; ?>" required>
                    </div>
                  </div>
                  <hr>

                  <div class="row">
                    <div class="col-sm-3">
                      <h6 class="mb-2"><b>Email</b></h6>
                    </div>
                    <div class="col-sm-9 text-secondary">
                      <input type="email" class="form-control" name="email" value="<?php echo $result['email']; ?>" required>
                    </div>
                  </div>
                  <hr>

                  <div class="row">
                    <div class="col-sm-12 text-center">
                      <button type="submit" class="btn btn-success">modifier</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <style>
    /* Styles pour la carte et la page */
  </style>

  <!-- JavaScript Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js" integrity="sha384-JEW9xMcG8R+pH31jmWH6WWP0WintQrMb4s7ZOdauHnUtxwoG2vI5DkLtS3qm9Ekf" crossorigin="anonymous"></script>

  <script>
    // Fonction JavaScript pour afficher ou masquer le formulaire de mise à jour
    function toggleForm() {
      var form = document.getElementById('updateForm');
      if (form.style.display === "none") {
        form.style.display = "block";
      } else {
        form.style.display = "none";
      }
    }
  </script>
</body>
</html>


<style>
  
  /* Style général pour la carte */
  .card {
    border-radius: 15px;  /* Coins arrondis */
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);  /* Ombre douce pour la carte */
    background-color: transparent;  /* Fond blanc */
    margin-top: 40px;  /* Marge en haut */
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out; /* Transition fluide */
  }

  /* Effet de survol de la carte */
  .card:hover {
    transform: scale(1.02); /* Légère augmentation de la taille */
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2); /* Ombre plus marquée au survol */
  }

  /* En-tête de la carte */
  .card-header {
    background-color:rgb(162, 195, 228); /* Couleur de fond bleu */
    color:rgb(4, 74, 109); /* Texte en blanc */
    padding: 15px; /* Padding pour donner de l'espace */
    font-size: 1.2rem; /* Taille de la police */
    border-radius: 15px 15px 0 0; /* Coins arrondis en haut */
    font-weight: bold; /* Texte en gras */
  }

  /* Contenu de la carte */
  .card-body {
    padding: 25px; /* Padding interne */
  }

  /* Structure des lignes dans le corps de la carte */
  .row {
    margin-bottom: 15px; /* Espacement entre chaque ligne */
  }

  /* Style des titres des informations */
  .col-sm-3 h6 {
    font-size: 1rem; /* Taille de la police */
    color: #333; /* Couleur foncée */
    font-weight: bold; /* Mettre les titres en gras */
  }

  /* Texte des valeurs */
  .col-sm-9 {
    font-size: 1rem; /* Taille du texte */
    color: #555; /* Couleur secondaire, un peu plus clair */
  }

  /* Lignes de séparation */
  hr {
    border-top: 1px solid #eee;  /* Ligne fine et légère */
    margin-top: 10px;
    margin-bottom: 10px;
  }

  /* Couleur du texte pour certains éléments */
  .text-secondary {
    color: #666;  /* Couleur secondaire plus claire */
  }

  .text-dark {
    color: #333;  /* Couleur plus foncée pour des informations plus importantes */
  }

  /* Ajouter un peu d'espace aux bords de la carte */
  .col-sm-9, .col-sm-3 {
    padding-left: 15px;
    padding-right: 15px;
  }
</style>



		<!-- JavaScript Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js" integrity="sha384-JEW9xMcG8R+pH31jmWH6WWP0WintQrMb4s7ZOdauHnUtxwoG2vI5DkLtS3qm9Ekf" crossorigin="anonymous"></script>

</body>
</html>