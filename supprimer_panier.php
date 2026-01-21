<?php 
    session_start();

    require('connection_bdd.php');

    if (isset($_POST['id_produit']) && isset($_POST['type_produit']) && isset($_SESSION['user_id'])) {
        $req = $bd->prepare('DELETE FROM panier_temp WHERE user_id = ? AND id_produit = ? AND type_produit = ?');
        $req->execute(array($_SESSION['user_id'], $_POST['id_produit'], $_POST['type_produit']));
    }
    header('location: panier.php');
    exit();

?>