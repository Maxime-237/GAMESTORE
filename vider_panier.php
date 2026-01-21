<?php 
    session_start();
    require('connection_bdd.php');

    if (isset($_SESSION['user_id'])){
        $req = $bd->prepare("DELETE FROM panier_temp WHERE user_id = ?");
        $req->execute([$_SESSION['user_id']]);
    }

       header('Location: panier.php'); 
       exit();

?>