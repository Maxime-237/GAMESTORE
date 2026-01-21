<?php 
  require('connection_bdd.php');
  
  if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (isset($_POST['nom']) && isset($_POST['description']) && isset($_POST['prix']) && isset($_FILES['image'] ) && $_FILES['image']['error'] == 0 && isset($_POST['ajouter'])) {
        $nom = $_POST['nom'];
        $description = $_POST['description'];
        $prix = $_POST['prix'];
        $marque = $_POST['marque'];
        $image = $_FILES['image']['name'];

        if(move_uploaded_file($_FILES['image']['tmp_name'], 'upload/'.basename($image))) {

             $req = $bd->prepare('INSERT INTO accessoires(nom, description, prix, marque, image, date_ajout)
                                  VALUES(?, ?, ?, ?, ?, NOW())') or die(print_r($bd->errorInfo()));
             $req->execute(array($nom, $description, $prix, $marque, $image));
        
             echo $nom.'<br>'.$description.'<br>'.$prix.'<br>' . $marque . '<br>'. $image.'<br><br><br>';
        }
    }
    
  }
   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>jeu</title>
</head>
<body>
  <h2>Ajouter un produit</h2>
    <form action="jeu.php" method="post" enctype="multipart/form-data">
        nom: <input type="text" name="nom" required><br><br>
        Description<textarea name="description" style="width: 180px;height:50px;"></textarea><br><br>
        prix: <input type="text" name="prix"  required><br><br>
        Marque: <input type="text" name="marque" required><br><br>
        image: <input type="file" accept="image/*" name="image" required><br><br>
        <button type="submit" name="ajouter">Ajouter</button>
    </form>
</body>
</html>