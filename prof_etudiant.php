<?php

require 'init.php';

if(empty($_SESSION['email']))
{

  header('Location:index.html');
  exit();
}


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
<body>

<div class="container search">
 <div class="row justify-content-between row align-items-center">
 	<div class="col-sm-4 " style="padding-left: 70px;">
 		<h3>Liste des etudiants</h3>
      </div>



	</div>


  <div class="container-fluid body">
   <div class="row">
       

<div class="col-sm"> 

<!--<table class="table table-light">-->

   <table id="myTable"   class="table table-striped"   
  data-toggle="table"  
  data-mobile-responsive="true"
  data-pagination="true"
     data-height="460"
     style="font-size:15px"
  >
  
  <thead class="thead1">
    <tr>
      <th scope="col">ID</th>
      <th scope="col">NOM</th>
      <th scope="col">PRENOM</th>
      <th scope="col">EMAIL</th>
      <th scope="col">CLASSMENT</th>
      <th scope="col">OPTIONS</th>
 <!--      <th scope="col">SUJET AFFECTé</th>
       <th scope="col">SPÉCIALITÉ</th>
       <th scope="col">ENSEIGNANT</th>
       <th scope="col">OPTIONS</th> -->
       
    </tr>
  </thead>
  <tbody>
    <tr>
    <?php
      $select = mysqli_query($link, "SELECT * FROM etudiant ");
        while ($result1 = mysqli_fetch_assoc($select)){

    
          ?>
      <th scope="row"><?php echo $result1['id'];?></th>
      <td><?php echo $result1['nom'];?></td>
      <td><?php echo $result1['prenom'];?></td>
      <td><?php echo $result1['email'];?></td>
      <td><?php echo $result1['classement'];?></td>
       
       <td>
      
      <div class="row">
    
        <div class="col-sm-auto " style="padding:2px;">
      <button type="button" class="btn btn-secondary btn-sm px-2">
      <a href="admin_etudiant_edit.php?id=<?php echo $result1['id']; ?>"><img src="pencil-square.svg"  title="editer l'tudiant" width="20" height="20"></a>
        </button>
        </div>
        <div class="col-sm-auto " style="padding:2px;">
        
        <button type="button" class="btn btn-danger btn-sm px-2">
          <a href="admin_etudiant_delete.php?id=<?php echo $result1['id']; ?>"><img src="trash.svg" title="supprimer le sujet" width="20" height="20"></a>
        </button>
       </div>
       </div>
      </td>
    </tr>

<?php
    }
    ?>

</table>
 
 



</div>


	</div>




  </div>
</div>
</div>
		<!-- JavaScript Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js" integrity="sha384-JEW9xMcG8R+pH31jmWH6WWP0WintQrMb4s7ZOdauHnUtxwoG2vI5DkLtS3qm9Ekf" crossorigin="anonymous"></script>
						
</body>
</html>