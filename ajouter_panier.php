<?php 
    session_start();
    require('connection_bdd.php');

     //REDIRIGEONS L'UTILISATEUR VERS LA PAGE DE CONNEXION S'IL N'EST PAS CONNECTE

    if (isset($_POST['ajouter'])) {  

    if (!isset($_SESSION['user_id'])) {
       header('location: connexion.php');
       exit();
    }

    //S'IL EST CONNECTE
    $user_id = $_SESSION['user_id'];
    $id_produit = $_POST['id_produit'] ?? null;
    $type_produit = $_POST['type_produit'] ?? null;
    $quantite = $_POST['quantite'] ?? null;
    $prix_unit = $_POST['prix_unitaire'] ?? null;

    //VERFIER SI LE PRODUIT EST DEJA PRESENT DANS LE PANIER
    if ($id_produit && $type_produit) {

        $search = $bd->prepare('SELECT * FROM panier_temp WHERE user_id = ? AND id_produit = ? AND type_produit = ?');
        $search->execute(array($user_id, $id_produit, $type_produit));
        $existe = $search->fetch();
    
        //SI LE PRODUIT EST DEJA PRESENT LA QUANTITE SERA MIS A JOUR
        if ($existe) {
            $update = $bd->prepare('UPDATE panier_temp SET quantite = quantite + ? 
                                    WHERE user_id = ? AND id_produit = ? AND type_produit = ?');
            $update->execute(array($quantite, $user_id, $id_produit, $type_produit));   

        }else{

            //SINON ON INSERE TOUT SIMPLEMENT LE PRODUIT
            $insert = $bd->prepare('INSERT INTO panier_temp(user_id, id_produit, type_produit, quantite, prix_unitaire, date_ajout)
                                    VALUES(?, ?, ?, ?, ?, NOW())');
            $insert->execute(array($user_id, $id_produit, $type_produit, $quantite, $prix_unit));
        }
        //NOM DU PRODUIT AJOUTE AU PANIER
        switch ($type_produit) {
                case 'jeu':
                    $sql = $bd->prepare('SELECT nom FROM jeux WHERE id = ? ');
                    break;
                case 'console':
                    $sql = $bd->prepare('SELECT nom FROM consoles WHERE id = ? ')  ;
                    break;
                case 'accessoire':
                    $sql = $bd->prepare('SELECT nom FROM accessoires WHERE id = ? ');
                    break;   
                
                default:
                echo 'error';
                    break ;
            }
            $sql->execute(array($id_produit));
            $produit = $sql->fetch();

            $_SESSION['nom_produit'] = $produit['nom'];

        //REDIRECTION VERS LA PAGE PRECEDENTE
        if (strpos($_SERVER['HTTP_REFERER'], '?') !== false) {
            $redirectUrl = $_SERVER['HTTP_REFERER'].'&ajout=1';
        }else{
            $redirectUrl = $_SERVER['HTTP_REFERER'].'?ajout=1';
        }
        
        header('location: '.$redirectUrl);
        exit();

    }

    }

   
?>