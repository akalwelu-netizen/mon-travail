<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    body{
        font-family:Arial;
        margin: 50px;
        background-color: #003366;
        color: white;
    }
    a{
        display: inline-block;
        padding: 10px 20px;
        background-color:#4facfe;
        color:white;
        text-decoration: none;
        border-raduis: 5px;

}
</style>
<body>
    <?php
$conn= mysqli_connect("localhost","root","","inscription_bdd");
if(isset($_POST['Enregistrer'])){
    $id =$_POST['id'];
    $nom =$_POST['nom'];
    $postnom =$_POST['postnom'];
    $sql="UPDATE etudiant SET nom='$nom',postnom='$postnom' WHERE id='$id'";
    if(mysqli_query($conn, $sql)){
        echo"<h3>Succes !<h3>";
        echo"<p>les informations ont ete mis en jour.</p>";
        echo"<a href='listing_final.php?id=" .$id. "' >Retour a la liste</a>";
        
    }
    else{
        echo"erreur sql: "  .mysqli_error($conn);
    }
}
?>
</body>
</html>
