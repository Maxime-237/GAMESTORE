<?php 
  session_start(); 
  session_unset(); 
  session_destroy(); 

  header('location: connexion.php'); //REDIRECTION VERS LA PAGE CONNEXION

?>