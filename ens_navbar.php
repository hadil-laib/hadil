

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

</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="notifications.js"></script>
    <!-- Ajouter Font Awesome pour les icônes -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
<nav class="navbar navbar-expand-lg navbar-light" style="font-size:17px">
  <div class="container">
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
    
      <!-- Lien étudiant -->
      <a class="nav-link" href="prof_etudiant.php">
        <i class="fas fa-lg fa-user-graduate"></i> Les étudiants
      </a>
      
      <!-- Lien profil -->
      <a class="nav-link" href="prof_info.php">
        <i class="fas fa-lg fa-info-circle"></i> Profil
      </a>

      <!-- Lien déconnexion -->
      <a class="nav-link" href="index.html">
        <i class="fas fa-lg fa-sign-out-alt"></i> Déconnexion
      </a>
        <!-- Bouton pour afficher le nombre de nouvelles candidatures avec une icône -->
        <a id="newCandidatures" class="btn btn-primary">
            <i class="fas fa-file-alt"></i> <!-- Icône pour les candidatures -->
</a>
        
        <!-- Bouton pour afficher le nombre de nouveaux messages avec une icône -->
        <a id="newMessages" class="btn btn-success" href="notif_ens.php">
            <i class="fas fa-envelope"></i> <!-- Icône pour les messages -->
</a>
    </div>
  </div>
</nav>
