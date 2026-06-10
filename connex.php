<?php
$connex=new PDO("mysql:host=localhost;dbname=authent_db;port=3306","root","");

if(!$connex){
    echo "Erreur de connexion";
}
else{
    echo "connexion kitokooooosss!";
}
?>