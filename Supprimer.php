<?php
session_start();
if(isset($_SESSION['utilisateur_connecte'])){
    header("Location: connexion.php");
    exit();
}
include("connexion.php");
$id = $_GET['id'];
$sql="DELETE FROM etudiant WHERE 
id=$id";
if(mysqli_query($conn, $sql)){
    header("Location: listing_final.php");
}
else{
    echo"erreur lors dela suppresion:" . 
    mysqli_error($conn);
}
?>



