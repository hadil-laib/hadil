<?php
// dashboard.php

// Start session to check if the user is logged in

require 'init.php';
// If the user is not logged in, redirect them to the login page
if (!isset($_SESSION['email'])) {
    header("Location: connect_prof.php"); // Redirect to login page if not logged in
    exit();
}

// Database connection (Make sure to include this or replace with your connection details)


// Query to get subjects from the database
$select = mysqli_query($link, "SELECT * FROM sujet ");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    
<header>
    <?php include 'ens_navbar.php'; ?>
</header>

    

   

    <!-- Main Content -->
    <div class="container">
        <h3>Liste des PFE</h3>
        

        <!-- Subjects Table -->
        <div class="container-fluid body">
            <table class="table table-striped" style="font-size:14px">
                
                <thead class="thead1">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">TITRE</th>
                        <th scope="col" style="width:40%;">RÉSUMÉ</th>
                        <th scope="col">DÉPARTEMENT</th>
                        <th scope="col">MOT-CLE</th>
                        <th scope="col" style="width:8%;">ETAT</th>
                        <th scope="col">ENSEIGNANT</th>
                        <th scope="col" style="width:10%;">OPTIONS</th>
                    </tr>
                </thead>
                <tbody class="tbody1">
                    <?php while ($result1 = mysqli_fetch_assoc($select)) {
                        $select1 = mysqli_query($link, "SELECT id, nom FROM enseignant WHERE id = '".$result1['enseignant_id']."'");
                        $result = mysqli_fetch_assoc($select1);
                    ?>
                    <tr>
                        <th scope="row"><?php echo $result1['id']; ?></th>
                        <td><b><?php echo $result1['titre']; ?></b></td>
                        <td><?php echo $result1['résumé']; ?></td>
                        <td><?php echo $result1['spécialité']; ?></td>
                        <td><?php echo $result1['mot_clé']; ?></td>
                        <td><p style="color:blue"><?php echo $result1['etat']; ?></p></td>
                        <td><?php echo $result['nom']; ?></td>
                        <td>
                            <div class="row">
                                
                                <div class="col-sm-auto" style="padding:2px;">
                                    <button type="button" class="btn btn-secondary btn-sm px-2">
                                        <a href="admin_sujet_edit.php?id=<?php echo $result1['id']; ?>"><img src="pencil-square.svg" title="Éditer le sujet" width="20" height="20"></a>
                                    </button>
                                </div>
                                <div class="col-sm-auto" style="padding:2px;">
                                    <button type="button" class="btn btn-danger btn-sm px-2">
                                        <a href="prof_sujet_delete.php?id=<?php echo $result1['id']; ?>"><img src="trash.svg" title="Supprimer le sujet" width="20" height="20"></a>
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

<div class="container">
    <h3>Ajouter un nouveau projet</h3>
    <form action="ajouter_projet.php" method="POST" class="form-container">
        <div class="form-group">
            <label for="titre">Titre du projet</label>
            <input type="text" class="form-control" id="titre" name="titre" required>
        </div>
        <div class="form-group">
            <label for="resume">Résumé</label>
            <textarea class="form-control" id="resume" name="resume" required></textarea>
        </div>
        <div class="form-group">
            <label for="specialite">Département</label>
            <input type="text" class="form-control" id="specialite" name="specialite" required>
        </div>
        <div class="form-group">
            <label for="mot_cle">Mot-clé</label>
            <input type="text" class="form-control" id="mot_cle" name="mot_cle" required>
        </div>
        <div class="form-group">
            <label for="enseignant_id">Enseignant</label>
            <select class="form-control" id="enseignant_id" name="enseignant_id" required>
                <?php
                    // Query to get teachers
                    $enseignant_query = mysqli_query($link, "SELECT id, nom FROM enseignant");
                    while ($enseignant = mysqli_fetch_assoc($enseignant_query)) {
                        echo "<option value='{$enseignant['id']}'>{$enseignant['nom']}</option>";
                    }
                ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Ajouter le projet</button>
    </form>
</div>

</body>
</html>
<style>
   

    .form-container {
  background: linear-gradient(to right,rgb(230, 232, 241),rgb(152, 181, 215),rgb(120, 176, 254)); 
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    max-width: 500px;
    margin: 40px auto;
}

.form-group label {
    font-size: 14px;
    color: #333;
    margin-bottom: 5px;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 5px;
    border: 1px solid #ccc;
    font-size: 14px;
}

.btn {
    background-color:rgb(124, 151, 209);
    color: white;
    padding: 10px;
    border-radius: 5px;
    cursor: pointer;
    width: 100%;
    border: none;
}

.btn:hover {
    background-color:rgb(187, 197, 197);
}

</style>
