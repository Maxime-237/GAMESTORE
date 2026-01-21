<?php 

 try{
    $bd = new PDO('mysql:host=localhost;dbname=gamestore;charset=utf8mb4', 'root', '');
 }catch(Exception $e){
    die('Ereur de connexion:'.$e->getMessage());
 }

?>