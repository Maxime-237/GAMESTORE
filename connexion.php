<?php 

   session_start();

   error_reporting(E_ALL);
    ini_set('display_error', 1);

   require('connection_bdd.php');

    if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_POST['connect'])) {
        if (!empty($_POST['email']) && !empty($_POST['password'])) {
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);

            //REQUETE
            $req = $bd->prepare('SELECT * FROM utilisateurs WHERE email = ?');
            $req->execute(array($email));                     
            $user = $req->fetch();

            //VERIFICATION DU MDP
            if ($user && password_verify($password, $user['password'])) {
                             
                $_SESSION['user_id'] = $user['id'];
                // $_SESSION['admin'] = $user['admin'];  // ATTRIBUTION DE LA SESSION POUR L'ADMIN
                $_SESSION['email'] = $user['email'];
                
                if($_SESSION['admin'] == 1){
                    header('location: dashboard.php');
                    exit();
                    echo '<script>alert("Bienvenu chers administrateur")</script>';

                }else{
                header('location: index.php?success_connect=1');
                exit();
                }
                
            }else{
                header('location: connexion.php?error=1');
                exit();
            }
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONNEXION</title>
    <link rel="stylesheet" href="./design/connexion.css" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
</head>
<body>



<?php if(isset($_GET['error']) && $_GET['error'] == 1) : ?>

    <script> alert('Email ou mot de passe incorrect')</script>

<?php endif; ?>    

    <!-- <h1>Connexion</h1> -->

    <!-- <p>Bienvenu chers gamer! connectez-vous</p> -->

     <div class="container">
        <div class="welcome-text">
            <h2>WELCOME BACK! dear Gamer 🕹️</h2>
            <P>Already a member ? Please login</P>
        </div>
        <form action="connexion.php" method="post" class="login-box">
            
          
                <h2>Login</h2>
                <div class="input-box">
                    <i class="fa-solid fa-user icon"></i>
                    <input type="email" placeholder="email@gmail.com" name="email" required>
                    <label>Email</label>
                </div>
                <div class="input-box">
                    <i class="fa-solid fa-lock icon"></i>
                    <input type="password" placeholder="******" name="password" required>
                    <label>Password</label>
                </div>
                <button type="submit" class="login-button" name="connexion">Login</button>
                <div class="register-link">
                    <p>Don't have on account?
                        <a href="inscription.php">Sign up</a>
                    </p>
                    
                </div>
                
            
        </form>
        
    </div>

    <!-- <div class="container">
        <form action="connexion.php" method="post">
        <label for="email">E-mail: </label>
        <input type="email" name="email" placeholder="entrer votre email"><br><br><br>

        <label for="mot de passe">Mot de passe: </label>
        <input type="password" name="password" placeholder="******"><br><br>

        <button type="submit" name="connexion">connexion</button><br><br>
        <p>Vous n'avez pas de compte? <br> <a href="inscription.php">Inscrivez-vous</a></p>
    </form>

    </div> -->

    
</body>
</html>