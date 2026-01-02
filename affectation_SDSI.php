<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js" integrity="sha384-JEW9xMcG8R+pH31jmWH6WWP0WintQrMb4s7ZOdauHnUtxwoG2vI5DkLtS3qm9Ekf" crossorigin="anonymous"></script>
<?php

require 'init.php';


if(empty($_SESSION['user']))
{

  header('Location:index.html');
  exit();

}
$select7 = mysqli_query($link, "select id from etudiant where classement='1' and spécialité ='SDSI'");
$data7 = mysqli_fetch_assoc($select7);

if ($data7) {
    $etudiant_id7 = $data7['id'];
} else {
    echo "No data found for student with classement 1 and spécialité 'SDSI'.";
    exit;
}

$select9 = mysqli_query($link, "select * from etudiant where spécialité ='SDSI' ORDER BY classement");
$data9 = mysqli_fetch_assoc($select9);
if ($data9) {
    $rowcount = mysqli_num_rows($select9);
} else {
    echo "No students found in the 'SDSI' specialization.";
    exit;
}

$select8 = mysqli_query($link, "select sujet_id from choix where etudiant_id=$etudiant_id7 and priorité='1'");
$data8 = mysqli_fetch_assoc($select8);
if ($data8) {
    $sujet_id8 = $data8['sujet_id'];
} else {
    echo "No subject found for student with ID: $etudiant_id7.";
    exit;
}

$update = mysqli_query($link, "update etudiant set sujet_id ='$sujet_id8' where classement='1' and spécialité ='INFORMATIQUE'");
$update3 = mysqli_query($link, "update sujet set etat ='affecté' where id ='$sujet_id8'");

// Continue with the rest of the logic...



 


//   $result='<div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
//   <div class="toast-header">
//     <img src="..." class="rounded mr-2" alt="...">
//     <strong class="mr-auto">Bootstrap</strong>
//     <small>11 mins ago</small>
//     <button type="button" class="ml-2 mb-1 close" data-dismiss="toast" aria-label="Close">
//       <span aria-hidden="true">&times;</span>
//     </button>
//   </div>
//   <div class="toast-body">
//     Hello, world! This is a toast message.
//   </div>
// </div>';




  // header("Location: http://$_SERVER[REQUEST_URI]");

  header("location:".$_SERVER['HTTP_REFERER']."?result=".urlencode($result));

  


  // header('Location: '.$_SERVER['PHP_SELF']);
  // header("Location: " . "http://" . $_SERVER['REQUEST_URI']."?result=".$result);

  // "?id=".$_GET['id']
    // $message="affectation avec success";
    // echo "<script type='text/javascript'>alert('$message');</script>";
    // echo "<script type='text/javascript'>document.location.href='{$_SERVER['HTTP_REFERER']}';</script>";

    // $result='<div class="alert alert-danger">il faut remplir tous les champs !</div>';
    // header("location?result=".urlencode($result));

    // $result='<div class="alert alert-danger">il faut remplir tous les champs !</div>';
    
    // echo date('H:i:s Y-m-d');
    // echo '<script type="text/JavaScript"> location.reload(); </script>';
  





?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js" integrity="sha384-JEW9xMcG8R+pH31jmWH6WWP0WintQrMb4s7ZOdauHnUtxwoG2vI5DkLtS3qm9Ekf" crossorigin="anonymous"></script>