

<nav class="navbar navbar-expand-lg navbar-light navbar" style="font-size:17px">
  <div class="container">
    <img src="logoo.jpg" alt="" width="40" height="40" style="margin-right:10px;">
    <a class="navbar-brand" href="admin_panel.php">ESPACE ADMIN</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <!-- Projet Box -->
        <li class="nav-item box">
          <a class="nav-link active" aria-current="page" href="admin_panel.php"> <i class="fas fa-lg fa-book"></i> PROJET</a>
        </li>

        <!-- Enseignants Box -->
        <li class="nav-item box">
          <a class="nav-link" href="admin_enseignant.php"> <i class="fas fa-lg fa-chalkboard-teacher"></i> les enseignants</a>
        </li>

        <!-- Classement Dropdown Box -->
        <li class="nav-item box dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDarkDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-lg fa-sort-amount-up-alt"></i> classement
          </a>
          <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
            <li><a class="dropdown-item" href="classement_RSD.php"><i class="fas fa-lg fa-chart-line"></i> classement Reseaux et systeme de distribution</a></li>
            <li><a class="dropdown-item" href="classement_STIC.php"> <i class="fas fa-lg fa-cash-register"></i> classement Sciences et technologies de l'information et communication </a></li>
            <li><a class="dropdown-item" href="classement_GL.php"> <i class="fas fa-lg fa-tasks"></i> classement Genie logiciel </a></li>
            <li><a class="dropdown-item" href="classement_SDSI.php"> <i class="fas fa-lg fa-coins"></i> classement Sciences de donnees et systemes informatique</a></li>
          </ul>
        </li>

        <!-- Etudiants Box -->
        <li class="nav-item box">
          <a class="nav-link" href="admin_etudiant.php"><i class="fas fa-lg fa-user-graduate"></i>  les etudiants</a>
        </li>
      </ul>
      <li class="nav-item box">
          <a class="nav-link" href="message.php"> <i class="fas fa-lg fa-envelope"></i> contact</a>
        </li>

      <ul class="nav navbar-nav flex-fill justify-content-end">
        <!-- Settings Dropdown (No Box) -->
        <li class="nav-item">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDarkDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="gear.svg" alt="créer" width="23" height="20">
          </a>
          <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
            <li><a class="dropdown-item" href="admin_profil.php"> <i class="fas fa-lg fa-info-circle"></i> information génerales</a></li>
          </ul>
        </li>

        <!-- Logout Button (No Box) -->
        <li class="nav-item">
          <a class="nav-link" href="deconnexion.php"> <img src="box-arrow-left.svg" alt="créer" width="25" height="25"> Deconnexion.</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<style>
 
  

  /* Remove box styling for settings and quitter */
  .navbar-nav .nav-item a {
    background-color: transparent;
    padding: 10px;
    border-radius: 5px;
  }

  .navbar-nav .nav-item a:hover {
    background-color: #f1f1f1;
  }
</style> 
<style>
  /* Dégradé bleu et forme rectangulaire pour la navbar */
  .navbar {
    background: linear-gradient(to right,rgb(230, 232, 241),rgb(152, 181, 215),rgb(120, 176, 254)); /* Dégradé de bleu */
    border-radius: 0; /* Pas de coins arrondis pour un aspect rectangulaire */
    padding: 12px 0; /* Espacement vertical */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Ombre légère pour l'effet de profondeur */
  }

  /* Style des liens */
  .nav-link {
    color:rgb(25, 72, 94); /* Couleur du texte en blanc */
    font-size: 18px;
    text-decoration: none; /* Supprime le souligné */
    padding: 10px 20px; /* Espacement autour du texte */
    transition: color 0.3s, transform 0.3s; /* Transition douce */
    display: inline-flex;
    align-items: center;
  }

  /* Effet au survol des liens */
  .nav-link:hover {
    color:rgb(34, 79, 148); /* Couleur jaune au survol */
    transform: scale(1.05); /* Effet de zoom au survol */
  }

  /* Espacement entre les icônes et le texte */
  .nav-link i {
    margin-right: 8px; /* Espacement entre l'icône et le texte */
  }

</style>
