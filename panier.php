<?php 

   session_start();
   require('connection_bdd.php');

   echo ' <!-- Navbar -->
    <header class="navbar">
      <div class="logo"><span class="blue">🎮 GAME</span>STORE</div>

      <nav>
        <a href="jeux.php">jeux</a>
        <a href="console.php">Consoles</a>
        <a href="accessoires.php">Accessoires</a>        
      </nav>

      <div class="nav-actions">

        <form action="recherche.php" method="get">
          <button class="search-btn" type="submit"><!--<i class="fa-solid fa-Magnifying-Glass"></i>-->🔎</button>
          <input type="text" name="q" placeholder="Rechercher jeux, consoles..." class="search" />
        </form> 
        <a href="panier.php" class="icon">🛒</a>
        
        <form action="connexion.php" method="post">
          <button class="login-btn" type="submit" name="connect">Connexion</button>
        </form>
        <form action="deconnexion.php" method="post">
          <button class="login-btn-red" type="submit" name="deconnect">Deconnexion</button>
        </form>
        
      </div>
    </header>';


    //FONCTION AFFICHER PANIER

    function afficherPanier($bd, $user_id){

        $req = $bd->prepare("SELECT * FROM panier_temp WHERE user_id = ?");
        $req->execute(array($user_id));
        $panier = $req->fetchAll();
        if(empty($panier)){
            echo '<p>Votre panier est vide.</p>';
        }else{

        echo '<div class="panier">';
         echo '<table border="0" cellspacing="0" cellpadding="8">';
         echo '<tr>
              <th>Produit</th>
              <th>Nom</th>
              <th>Type</th>
              <th>Quantité</th>
              <th>Prix unitaire</th>
             <th>Total</th>
            </tr>';

        foreach ($panier as $item) {
            $type = $item['type_produit'];
            $id = $item['id_produit'];
            $quantite = $item['quantite'];
            $prix = $item['prix_unitaire'];

            //DETERMINATION DE LA TABLE SELON LE TYPE DE PRODUITS

            switch ($type) {
                case 'jeu':
                    $sql = $bd->prepare('SELECT nom, image FROM jeux WHERE id = ? ');
                    break;
                case 'console':
                    $sql = $bd->prepare('SELECT nom, image FROM consoles WHERE id = ? ')  ;
                    break;
                case 'accessoire':
                    $sql = $bd->prepare('SELECT nom, image FROM accessoires WHERE id = ? ');
                    break;   
                
                default:
                    continue 2;
            }
            $sql->execute(array($id));
            $produit = $sql->fetch();

            if ($produit) {
              echo '<tr>';
              echo '<td><img src="upload/' . ($produit['image']) . '" width="80" height="80"></td>';
              echo '<td>' . htmlspecialchars($produit['nom']) . '</td>';
              echo '<td>' . $type . '</td>';
              echo '<td>' .$quantite . '</td>';
              echo '<td>' . number_format($prix, 2, '.', ' ') . ' €</td>';
              echo '<td>' . number_format($prix * $quantite, 2, '.', ' ') . ' €</td>';
              echo '<td>
                    <form method="POST" action="supprimer_panier.php" onsubmit="return confirm(Śupprimer cet article du panier ?)́;">
                        <input type="hidden" name="id_produit" value="' .$id . '">
                        <input type="hidden" name="type_produit" value="' . $type . '">
                        <button type="submit" class="btn-out">🗑️</button>
                    </form>
                   </td>';
                echo '</tr>';
            }

        }
        echo '<tr><td colspan="7">

              <form method="POST" action="vider_panier.php" onsubmit="return confirm(\'Souhaitez-vous vider tout le panier 😢?\');">
                <input type="submit" value="Vider le panier" class="btn-off">
              </form>
              
              <form method="POST" action="valider_commande.php" onsubmit="return confirm(\'Souhaitez-vous valider votre commande ?\'); confirm(\'🎉 Votre commande a bien été enregistrée.\n Merci pour votre achat sur notre site\')">
                <input type="submit" value="Valider la commande" class="btn-on">
              </form>

              </td></tr>';
        echo '</table>';
        echo '</div>';

     }

    }

    echo '<head> <title> Votre Panier</title></head>';
    echo '<link rel="stylesheet" href="./design/panier.css" />';
    //REDIRIGEONS L'UTILISATEUR VERS LA PAGE DE CONNEXION S'IL N'EST PAS CONNECTE
    if (!isset($_SESSION['user_id'])) {
       header('location: connexion.php');
       exit();
    }
    

    $user_id = $_SESSION['user_id'];
    //AFFICHAGE DU PANIER
    echo'<a href="index.php" class="back">&larr;Retour aux produits</a>';
    echo '<h2>🛒Mon Panier</h2>';
    afficherPanier($bd, $user_id);

    // echo '<footer>
    //   <div class="links">
    //     <a href="index.php">Accueil</a>
    //     <a href="panier.php" class="active">Voir panier</a>
    //     <a href="a propos.html">A propos</a>
    //     <a href="#">Les auteurs</a>
    //   </div>
    //   <p>© 2025 GameStore. Tous droits réservés.</p>
    // </footer>';
    
?>