<?php 
error_reporting(E_ALL);
ini_set('display_error', 1);
session_start();

    require('connection_bdd.php');

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['inscription'])) {

        if (!empty($_POST['pseudo']) && !empty($_POST['email']) && !empty($_POST['password']) && !empty($_POST['confirm_password'])  
             && !empty($_POST['tel']) && !empty($_POST['adresse'])) {
            
                $pseudo = trim($_POST['pseudo']);
                $email = trim($_POST['email']);
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $tel = trim($_POST['tel']);
                $adresse = trim($_POST['adresse']);
                $admin = $_POST['admin'];

                //TEST SI LES MOTS DE PASSES SAISIS CORRESPONDES
                if ($_POST['password'] !== $_POST['confirm_password']) {
                    header('location: inscription.php?error=1&pass=1');
                    exit();
                }

                //TEST SI EMAIL UTILISE
        $rq = $bd->prepare('SELECT count(*) as numberEmail FROM utilisateurs WHERE email = ?');
        $rq->execute(array($email));

        while ($email_verification = $rq->fetch()) {
            if ($email_verification['numberEmail'] != 0) {
                header('location: inscription.php?error=1&email=1');
                exit();
            }
        }

            //HASH DE EMAIL
        $secret = sha1($email).time();
        $secret = sha1($secret).time().time();
        

        //ENVOIE DE LA REQUETE
        $req = $bd->prepare('INSERT INTO utilisateurs(pseudo, email, secret, password, tel, adresse, date_inscription, admin)
                             VALUES(?, ?, ?, ?, ?, ?, NOW(), ?)') or die(print_r($bd->errorInfo()));
        $req->execute(array($pseudo, $email, $secret, $password, $tel, $adresse, $admin));

         if($admin == 1){
                    header('location: dashboard.php');
                    exit();
                    echo '<script>alert("Bienvenu chers administrateur")</script>';

                }else{

        header('location: index.php?success_inscrip=1');
        exit(); }

        }

       
    }


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INSCRIPTION</title>
    <link rel="stylesheet" href="./design/inscrire.css">
</head>
<body>

     
     <div class="container">

        <h1>Rejoignez notre communauté de joueurs🎮</h1>

        <form action="inscription.php" method="post">

        <label for="pseudo">Pseudo: </label>
        <input type="text" name="pseudo" placeholder="entrer votre nom" required><br><br>

        <label for="email">E-mail: </label>
        <input type="email" name="email" placeholder="entrer votre email" required><br><br>

        <label for="mot de passe">Mot de passe: </label>
        <input type="password" name="password" placeholder="******" required><br><br>
        <label for="confirmer mot de passe">Confirmer le mot de passe: </label>
        <input type="password" name="confirm_password" placeholder="******" required><br><br>
        
        <label for="tel">Tel: </label>
        <input type="tel" name="tel" placeholder="+xxx xxxxxxxxx" required><br><br>

         <label for="adresse">Adresse: </label>
        <input type="text" name="adresse"  required><br><br>

        <input type="hidden" name="admin" value="0">

        <button type="submit" name="inscription">S'inscrire</button><br>

        <p>Vous avez déja un compte?<br> <a href="connexion.php">connectez-vous!</a></p>

        <?php 
           if (isset($_GET['error'])) {
             if (isset($_GET['pass'])) {
                 echo '<p id="error">❌Les mots de passes ne sont pas identiques.</p>';
                 
             }elseif (isset($_GET['email'])) {
                  echo '<p id="error">⚠️ Cette adresse email est deja prise.</p>';
            }
           }
          /* elseif (isset($_GET['success'])) {
               echo '<p id="success">✅ Inscription prise correctement en compte.</p>';
           } */
        
        ?>
        </form>
     </div>
    
</body>
</html>