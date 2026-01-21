<?php 
     session_start();
    require('connection_bdd.php');

    $mot = trim($_GET['q'] ?? '');

     if(empty($mot)) {

       echo '<script>alert("Aucun mot-clé entré.");</script>';
       
       
    }   

       $motCle = $mot."%";

    // Rechercher dans chaque table
     $requetes = array(
       'jeux'        => $bd->prepare("SELECT 'jeu' AS type, id AS id, nom, image, prix, marque FROM jeux WHERE nom LIKE ?"),
       'consoles'    => $bd->prepare("SELECT 'console' AS type, id AS id, nom, image, prix, marque FROM consoles WHERE nom LIKE ?"),
       'accessoires' => $bd->prepare("SELECT 'accessoire' AS type, id AS id, nom, image, prix, marque FROM accessoires WHERE nom LIKE ?")
    );
    $resultats = [];

    foreach ($requetes as $type => $traitement){
        $traitement->execute(array($motCle));
        $resultats = array_merge($resultats, $traitement->fetchAll());
    }

    //NOMBRE DE PRODUITS TROUVES
    if (is_array($resultats)) {
        $i = count($resultats);
    }

?>

<!DOCTYPE html>
<html lang="en">
<meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GameStore - L'univers Gaming</title>
  <link rel="stylesheet" href="./design/style.css" />
  
  <script src="script.js" defer></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <header class="navbar">
      <div class="logo"><span class="blue">🎮 GAME</span>STORE</div>

      <nav>
        <a href="jeux.php" class="<?php echo($_SERVER['PHP_SELF'] == '/jeux.php') ?  'active' : '';  ?>">jeux</a>
        <a href="console.php" class="<?php echo($_SERVER['PHP_SELF'] == '/console.php') ?  'active' : '';  ?>">Consoles</a>
        <a href="accessoires.php" class="<?php echo($_SERVER['PHP_SELF'] == '/accessoires.php') ?  'active' : '';  ?>">Accessoires</a>        
      </nav>

      <div class="nav-actions">

      <form action="recherche.php" method="get">
        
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
    </header>

    <!-- Section principale -->
    <section class="hero">
      <div class="overlay"></div>
      <div class="hero-content">
        <div class="badges">
          <span class="new">⚡ Nouveau</span>
          <span class="promo">🔥 Promo -30%</span>
        </div>
  
        <h1>L'univers <br><span>Gaming</span></h1>
        <p>
          Découvrez notre collection exceptionnelle de jeux vidéo, consoles next-gen et accessoires gaming.
          Des dernières exclusivités aux classiques intemporels.
        </p>
  
        <div class="stats">
          <div><strong>5000+</strong><br>Jeux disponibles</div>
          <div><strong>24h</strong><br>Livraison express</div>
          <div><strong>-70%</strong><br>Jusqu'à</div>
        </div>
  
        <div class="buttons">
          <a href="#" class="btn-primary">Découvrir maintenant →</a>
          <a href="#" class="btn-outline">En savoir plus</a>
        </div>
      </div>
    </section>

    <main class="content">
      <h2>Resultats pour : <?= htmlspecialchars($mot) ?></h2>
    <?php if($i === 0) : ?>
        <p class="subtitle">Aucun produit trouvé</p>
    <?php else : ?>
      <p class="subtitle"><?= $i ?> produits trouvés</p>
  
       <div class="product-grid">
        
    
        <?php foreach($resultats as $p) : ?>
          <div class="card">
          <div class="discount">-30%</div>

           <a href="details.php?id=<?=($p['id']) ?>&type=<?=$p['type'] ?>"><img src="upload/<?=$p['image'] ?>" alt="<?=htmlspecialchars($p['nom']) ?>"> </a>
           <div class="info">

             <div class="tags">
               <span>PlayStation 5</span>
               <span>PC</span>
             </div>
            
            <h3><?=htmlspecialchars($p['nom']) ?> </h3>
            <p><?=htmlspecialchars($p['marque'])?></p>
            
            <div class="rating">⭐ 4.8 (1250)</div>

            <div class="price">
              <span class="old"><?=htmlspecialchars($p['prix']) * 1.42 ?>€</span>
              <span class="new"><?=htmlspecialchars($p['prix']) ?>€</span>
            </div>

            <form action="ajouter_panier.php" method="post">
               <input type="hidden" name="id_produit" value="<?=htmlspecialchars($p['id']) ?>">
               <input type="hidden" name="type_produit" value="<?=htmlspecialchars($p['type']) ?>">
               <input type="hidden" name="quantite" value="1"?>
               <input type="hidden" name="prix_unitaire" value="<?=htmlspecialchars($p['prix']) ?>">
               <button type="submit" name="ajouter">Ajouter au panier</button>
            </form>
            
          </div>
        </div>

        <?php endforeach; ?>
    <?php  endif; ?><br>
    
     </div> 
    </main>
  
    <!-- Footer simple -->
    <footer>
      <div class="links">
        <a href="index.php">Accueil</a>
        <a href="panier.php">Voir panier</a>
        <a href="a propos.html">A propos</a>
        <a href="auteur.html">Les auteurs</a>
      </div>
      <p>© 2025 GameStore. Tous droits réservés.</p>
    </footer>

    <!--NOTIF DE BARRE DE RECHERCHE -->
    <?php if(isset($_GET['mot']) && $_GET['mot'] == 0) : ?>
       <script> alert("Aucun mot-clé entré."); </script>
    <?php endif; ?>
    
    <!-- CONFIRMATION D'AJOUT AU PANIER -->
    <?php if(isset($_GET['ajout']) && $_GET['ajout'] == 1) : ?>
      <script> alert('le produit <?=$_SESSION['nom_produit']; ?> a été ajouté au panier');</script>

    <?php endif; ?>

  
   
</body>
</html>