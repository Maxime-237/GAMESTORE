<?php 
    session_start();
    require('connection_bdd.php');

    $user_id = $_SESSION['user_id'] ?? null;
    if ($user_id) {

        //RECUPERER LES PRODUITS DU PANIER
        $panier = $bd->prepare("SELECT * FROM panier_temp WHERE user_id = ?");
        $panier->execute(array($user_id));
        $items = $panier->fetchAll();

        $total = $items['quantite'] * $items['prix_unitaire'];

        //CREATION DE LA COMMANDE
        $req = $bd->prepare('INSERT INTO commandes (user_id, total, date_commande) 
                             VALUES (?, ?, NOW())');
        $req->execute(array($user_id, $total));
        $commande_id = $bd->lastInsertId();

        // INSERER LES PRODUITS DANS LA TABLE commande_detail
        $detail = $bd->prepare("INSERT INTO commande_detail (id_commande, id_produit, type_produit, quantite, prix_unitaire) 
                                VALUES (?, ?, ?, ?, ?)");
        foreach ($items as $item) { 
            $detail->execute(array(
            $commande_id,
            $item['id_produit'],
            $item['type_produit'],
            $item['quantite'],
            $item['prix_unitaire']
            ));
        }

        //VIDER LE PANIER
        $rq = $bd->prepare("DELETE FROM panier_temp WHERE user_id = ?");
        $rq->execute([$user_id]);

        // //MESSAGE DE CONFIRMATION
        // $to = $_SESSION['email'];
        // $subject = "Confirmation de votre commande";
        // $message = "Bonjour, votre commande a bien été enregistrée.\n Merci pour votre achat sur notre site";
        // $headers = "From:no-reply@gamestore.com";

        // mail($to, $subject, $message, $headers);

        //NOTIF JAVASCRIPT
        echo '<script> alert("Votre commande a bien été enregistrée.\n Merci pour votre achat sur notre site"); </script>';
        
        header('location: panier.php');
        exit();
    }
   

?>