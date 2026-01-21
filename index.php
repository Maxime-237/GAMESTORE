<?php 
   session_start();
   error_reporting(E_ALL);
   ini_set('display_error', 1);
   require('connection_bdd.php');
   
     //RECUPERATION DE TOUS LES PRODUITS
   $jeux = $bd->query("SELECT id AS id, nom, description, prix, marque, image, 'jeu' AS type FROM jeux")->fetchAll(PDO::FETCH_ASSOC);
  

   $consoles = $bd->query("SELECT id AS id, nom, description, prix, marque, image, 'console' AS type FROM consoles")->fetchAll(PDO::FETCH_ASSOC);
  

   $accessoires = $bd->query("SELECT id AS id, nom, description, prix, marque, image, 'accessoire' AS type FROM accessoires")->fetchAll(PDO::FETCH_ASSOC);
   
   
   //FUSIONNER LES PRODUITS
   $produits = array_merge($jeux, $consoles, $accessoires);

   //nombre d'elements present dans $produits
   if (is_array($produits)) {
      $i = count($produits);
   }
   

?>

<!DOCTYPE html>
<html lang="fr">
<head>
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
        <a href="jeux.php">jeux</a>
        <a href="console.php" >Consoles</a>
        <a href="accessoires.php" >Accessoires</a>        
      </nav>

      <div class="nav-actions">

      <form action="recherche.php" method="get">
        <!--<button class="search-btn" type="submit">--><i class="fa-solid fa-Magnifying-Glass"></i><!--🔎</button>-->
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
      <h2>Tous les produits</h2>
      <p class="subtitle"><?= $i ?> produits trouvés</p>
  
       <div class="product-grid">

         <!-- Produits  -->
          <?php foreach($produits as $p) : ?>

         <div class="card">
          <div class="discount">-30%</div>

           <a href="details.php?id=<?=htmlspecialchars($p['id']) ?>&type=<?=htmlspecialchars($p['type'])?>"><img src="upload/<?=$p['image'] ?>" alt="<?=htmlspecialchars($p['nom']) ?>"> </a>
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


        <!-- Produit 1 -->
        <!-- <div class="card">

          <div class="discount">-33%</div>

          <img src="" alt="">
          <div class="info">
            <div class="tags">
              <span>PlayStation 5</span>
              <span>PC</span>
            </div>
            
            <h3>The Last of Us Part II Remastered</h3>
            <p>Action - Aventure</p>
            <div class="rating">⭐ 4.8 (1250)</div>

            <div class="price">
              <span class="old">59.99€</span>
              <span class="new">39.99€</span>
            </div>

            <button>Ajouter au panier</button>
          </div>
        </div> -->

        <!-- Produit 2 -->
        <!-- <div class="card">

            <div class="badge blue">NOUVEAU</div>
            <img src="" alt="">

            <div class="info">
              <div class="tags">
                <span>PlayStation 5</span>
              </div>

              <h3>PlayStation 5 Console</h3>
              <p>Sony</p>
              <div class="rating">⭐ 4.9 (890)</div>
              <div class="price">
                <span class="new">499.99€</span>
              </div>
              <button>Ajouter au panier</button>
            </div>
          </div> -->
    
          <!-- Produit 3 -->
          <!--<div class="card">
            <div class="discount">-25%</div>
            <img src="" alt="">
            <div class="info">
              <div class="tags">
                <span>PC</span>
                <span>PlayStation 5</span>
              </div>
              <h3>Casque Gaming HyperX Cloud III</h3>
              <p>HyperX</p>
              <div class="rating">⭐ 4.7 (650)</div>
              <div class="price">
                <span class="old">119.99€</span>
                <span class="new">89.99€</span>
            </div>
            <button>Ajouter au panier</button>
          </div>
        </div> -->
      </div> 
    </main>
  
    <!-- Footer simple -->
    <footer>
      <div class="links">
        <a href="index.php" class="active">Accueil</a>
        <a href="panier.php">Voir panier</a>
        <a href="a propos.html">A propos</a>
        <a href="auteurs.php">Les auteurs</a>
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

    <!-- CONFIRMATION DE CONNEXION DE L'UTILISATEUR -->
    <?php 
     if (isset($_GET['success_connect']) && $_GET['success_connect'] == 1) :  ?>   

       <script> alert('✅ Connexion réussie');</script>

    <?php endif; ?>
    
    <!-- CONFIRMATION D'INSCRIPTION DE L'UTILISATEUR -->
     <?php 
     if (isset($_GET['success_inscrip']) && $_GET['success_inscrip'] == 1) :  ?>   

       <script> alert('✅ Inscription prise correctement en compte');</script>

    <?php endif; ?>

    
</body>
</html>      