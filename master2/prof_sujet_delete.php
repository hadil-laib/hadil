<?php
session_start();
require 'init.php';
$id = $_GET['id'];

if(empty($_SESSION['email']))
{

  header('Location:dashboard.php');
  exit();
}


$select = mysqli_query($link, "DELETE FROM sujet WHERE id = $id ");
if($select) {
    
    header("Location:{$_SERVER['HTTP_REFERER']}");
    exit;

}else{

    exit('operation impossibles');  
}


// Close connection
mysqli_close($link);

?>