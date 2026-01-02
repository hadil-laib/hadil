<?php

require 'init.php';
$id = $_GET['id'];

if(empty($_SESSION['email']))
{

  header('Location:index.html');
  exit();

}

// get id through query string

$select = mysqli_query($link,"select * from sujet where id='$id'"); // select query

$data = mysqli_fetch_assoc($select);

if(isset($_POST['update'])) // when click on Update button
{
    $titre = $_POST['titre'];
    $resume = $_POST['résumé'];
    $mot_cle = $_POST['mot_clé'];
    $specialite  = $_POST['spécialité'];
    $etat  = $_POST['etat'];

	
    $edit = mysqli_query($link,"update sujet set titre='$titre', résumé='$resume', mot_clé='$mot_cle', etat='$etat', spécialité='$specialite' where id='$id'");
	
    if($edit)
    {
        mysqli_close($link); // Close connection
        header("Location:{$_SERVER['HTTP_REFERER']}"); // redirects to all records page
        exit;
    }
    else
    {
        echo mysqli_error($link);
    }    	 
}


?>

<body class="admin_body">
	
<?php include 'admin_navbar.php'; ?>

<div class="container search">
 <div class="row justify-content-between row align-items-center">
	</div><div class="container admin_form">       

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                <div class="card" style="padding: 15px;">
                    <div class="card-header" >
                        <h3>
                          Modifier Paramettre Sujet
                        </h3>
                      </div> 
                   
                    <div class="card-body">
                      <form method="post">

              <div class="form-group">
            <label for="inputAddress">Titre</label>
              <input type="text" class="form-control" name="titre" value="<?php echo $data['titre'] ?>" placeholder="titre">
            </div>
            <div class="form-group">
              <label for="exampleInputclassement">Résumé</label>
              <textarea class="form-control" name="résumé" rows="7" placeholder="resume"> <?php echo $data['résumé'] ?></textarea>
            </div>
            <div class="form-group">
              <label for="exampleInputEmail1">Spécialité</label>
              <input type="text" class="form-control" name="spécialité" value="<?php echo $data['spécialité'] ?>" placeholder="specialite">
            </div>

            <div class="form-group">
              <label for="exampleInputspecialite">Mot-Clé</label>
              <input type="text" class="form-control" name="mot_clé" value="<?php echo $data['mot_clé'] ?>" placeholder="mot-cle">
            </div>

            <div class="form-group">
              <label for="exampleInputclassement">etat</label>
              <input type="text" class="form-control" name="etat" value="<?php echo $data['etat'] ?>" placeholder="etat">
            </div>
          
              <div class="d-flex justify-content-end ">
            
             <button type="submit" name="update" value="Update" class="btn btn-primary m-4 "> <img src="person-plus.svg" alt="créer" width="32" height="25"> créer </button>
           </div>
          </form>
</div>
              </div>          
</div>
</div>
</div>
</div>
	<!-- JavaScript Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js" integrity="sha384-JEW9xMcG8R+pH31jmWH6WWP0WintQrMb4s7ZOdauHnUtxwoG2vI5DkLtS3qm9Ekf" crossorigin="anonymous"></script>
	</body>
</html>
<style>
  /* Style pour le body */
.admin_body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(to right,rgb(230, 232, 241),rgb(152, 181, 215),rgb(120, 176, 254)); /
}

/* Conteneur principal */
.container.admin_form {
    max-width: 900px;
    margin: 30px auto;
    padding: 20px;
    background: linear-gradient(to right,rgb(230, 232, 241),rgb(152, 181, 215),rgb(120, 176, 254)); / /* Fond transparent */
    border-radius: 12px;
}

/* Carte avec un fond transparent */
.card {
  background: linear-gradient(to right,rgb(230, 232, 241),rgb(152, 181, 215),rgb(120, 176, 254)); / /* Légère opacité pour un fond blanc transparent */
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

/* Centralisation du titre */
.card-header h3 {
    text-align: center;
    font-size: 30px;
    font-weight: 600;
    color:rgb(26, 66, 120);
    margin-bottom: 20px;
}

/* Style des champs de texte (inputs et textarea) */
.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
    transition: border-color 0.3s ease;
}



/* Style des labels */
.form-group label {
    font-size: 16px;
    color: #333;
    font-weight: 600;
    margin-bottom: 10px;
    display: block;
}

/* Bouton d'envoi */
.btn {
  background: linear-gradient(to right,rgb(230, 232, 241),rgb(152, 181, 215),rgb(120, 176, 254)); /
    color: white;
    padding: 1px ;
    font-size: 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    width: auto;
    transition: background-color 0.3s ease, transform 0.2s ease;
    display: flex;
   
}

/* Animation au survol du bouton */
.btn:hover {
    background-color: #0097a7;
    transform: translateY(-3px);
}

/* Pour un meilleur espacement entre les éléments */
.form-group {
    margin-bottom: 20px;
}




</style>