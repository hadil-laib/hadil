<?php 

require 'init.php';

if(empty($_SESSION['user']))
{

  header('Location:index.html');
  exit();
}


?>
<?php include 'admin_header.php'; ?>
<body>
	
  <?php include 'admin_navbar.php'; ?>
<!-- Add the following section within the <div class="row justify-content-between row align-items-center"> -->

<div class="col-sm-4" style="padding-left: 0;">
    <!-- Align the button and the title on the same line, with the button on the left -->
    <a href="admin_ajouter_prof.php" class="btn btn-primary" style="margin-left: 0;">Ajouter un Enseignant</a>
</div>


<div class="container search">
 <div class="row justify-content-between row align-items-center">
 	<div class="col-sm-4 " style="padding-left: 70px;">
 		<h3>Liste des enseignants</h3>
      </div>

	
	</div>


	</div>
  <link rel="stylesheet" type="text/css" href="table.css">
  <div class="container-fluid body">


   

<!--<table class="table table-light">-->

   <table id="myTable"   class="table table-striped"   
  data-toggle="table"  
  data-mobile-responsive="true"
  data-pagination="true"
     data-height="700"
     style="font-size:14px"
  >
  <caption>List des enseignnats </caption>
  <thead class="thead1">
    <tr>
      <th scope="col"style="width:12%;">ID-ENSEIGNANT</th>
      <th scope="col">PRENOM</th>
      <th scope="col">NOM</th>
      <th scope="col">EMAIL</th>
       <th scope="col">PFE</th>
       <th scope="col">ID-PFE</th>
       <th scope="col"style="width:10%;">OPTIONS</th>
       
    </tr>
  </thead>
  <tbody class="tbody1">
    <tr>
    <?php
      
      $select = mysqli_query($link, "SELECT * FROM enseignant ");
      while ($result1 = mysqli_fetch_assoc($select)) {
          // Récupérer les informations de la table sujet
          $select1 = mysqli_query($link, "SELECT id, titre FROM sujet WHERE enseignant_id = '".$result1['id']."'");
      
          // Vérifier si la requête retourne des résultats
          if ($result = mysqli_fetch_assoc($select1)) {
              // Si des données sont trouvées, afficher les informations du projet
              $titre = $result['titre'];
              $id_pfe = $result['id'];
          } else {
              // Si aucune donnée n'est trouvée, afficher des valeurs par défaut
              $titre = "Aucun projet";
              $id_pfe = "Non attribué";
          }
      
          // Affichage des informations de l'enseignant
          echo '<tr>';
          echo '<th scope="row">' . $result1['id'] . '</th>';
          echo '<td>' . $result1['prenom'] . '</td>';
          echo '<td>' . $result1['nom'] . '</td>';
          echo '<td>' . $result1['email'] . '</td>';
          echo '<td>' . $titre . '</td>';  // Affiche le titre du projet ou "Aucun projet"
          echo '<td>' . $id_pfe . '</td>';  // Affiche l'ID du projet ou "Non attribué"
          echo '<td>';
          echo '<div class="row">';
          echo '<div class="col-sm-auto " style="padding:2px;margin-left: 40px;">';
          echo '<button type="button" class="btn btn-danger btn-sm px-2">';
          echo '<a href="admin_prof_delete.php?id=' . $result1['id'] . '"><img src="trash.svg" title="supprimer le prof" width="20" height="20"></a>';
          echo '</button>';
          echo '</div>';
          echo '</div>';
          echo '</td>';
          echo '</tr>';
          
      }
      ?>
      
      
     
      </td>
    </tr>

<?php
   
    ?>


</table>
 
 



</div>



	</div>
</div>






      </div>
 
  <div class="container-fluid border" style="margin-top: 4px;background-color: #f9bc91">
  <div class="d-flex justify-content-center footer">
    <h3>footer</h3>
  </div>
      </div>
</div>



		<!-- JavaScript Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js" integrity="sha384-JEW9xMcG8R+pH31jmWH6WWP0WintQrMb4s7ZOdauHnUtxwoG2vI5DkLtS3qm9Ekf" crossorigin="anonymous"></script>
						
</body>
</html>
