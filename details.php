<?php 
    session_start();
    require('connection_bdd.php');
    
     if (isset($_GET['id']) && isset($_GET['type'])) {

        $id = $_GET['id'];
        $type = $_GET['type'];
          
         //REDIRIGEONS L'UTILISATEUR VERS LA PAGE DE CONNEXION S'IL N'EST PAS CONNECTE
     

    if (!isset($_SESSION['user_id'])) {
       header('location: connexion.php');
       exit();
    }

        //RECUPERATION DU PRODUIT
        switch ($type) {
          case 'jeu':
               $req = $bd->prepare('SELECT * FROM jeux WHERE id = ?');
               break;
          
          case 'console':
               $req = $bd->prepare('SELECT * FROM consoles WHERE id = ?');
               break;

          case 'accessoire':
               $req = $bd->prepare('SELECT * FROM accessoires WHERE id = ?');
               break;     
          
          default:
               
               break;
        }
       

     $req->execute(array($id));
     $produits = $req->fetch();
        
   }else{
     header('location: '.$_SERVER['HTTP_REFERER']);
     exit();
   }

?>

<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title><?= ($produits['nom'])?></title>
     <link rel="stylesheet" href="./design/details.css">
     <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
     <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>
     <div class="link">
          <a href="index.php" class="back">&larr;Retour aux produits</a><br>
     </div>
     <?php if($produits) : ?>

     <div class="container">
         <div class="img">
          <img src="upload/<?=$produits['image'] ?>" alt="<?=($produits['nom']) ?>">
         </div>

         <div class="info">
          <div class="badges">
               <span class="discount">-30%</span>
               <span class="statut"> En stock</span>
          </div>
          <h3><?=($produits['nom']) ?></h3>
          <p><?=htmlspecialchars($produits['marque'])?></p>
          <span class="tag">PC</span>
          <div class="price">
              <span class="old"><?=htmlspecialchars($produits['prix']) * 1.42 ?>€</span>
              <span class="new"><?=htmlspecialchars($produits['prix']) ?>€</span>
            </div>
            <p class="text-green">Vous économisez <?=htmlspecialchars($produits['prix']) * 0.42 ?>€</p>
            <div class="text">
               <p><?= $produits['description'] ?></p>
            </div>

            <form action="ajouter_panier.php" method="post">
               <input type="hidden" name="id_produit" value="<?=htmlspecialchars($produits['id']) ?>">
               <input type="hidden" name="type_produit" value="<?=htmlspecialchars($type) ?>">
               <input type="hidden" name="quantite" value="1"?>
               <input type="hidden" name="prix_unitaire" value="<?=htmlspecialchars($produits['prix']) ?>">
               <button type="submit" name="ajouter">🛒 Ajouter au panier</button>
            </form>
         </div>
     </div>

     <?php endif; ?>

     <script>
          //MASQUER LES PARAMETRES APRES CHARGEMENT
          // if(window.history.replaceState){
          //      const cleanUrl = window.location.origin + window.location.pathname;
          //      window.history.replaceState(null, null, cleanUrl);
          // }
     </script>
     <!-- CONFIRMATION D'AJOUT AU PANIER -->
    <?php if(isset($_GET['ajout']) && $_GET['ajout'] == 1) : ?>
      <script> alert('le produit <?=htmlspecialchars($produits['nom']); ?> a été ajouté au panier');</script>

    <?php endif; ?>
</body>
</html>