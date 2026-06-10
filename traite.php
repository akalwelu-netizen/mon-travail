<?php
$login= trim($_POST["txtmail"]);
$PASS=trim($_POST["txtpass"]);
include_once "connex.php";
$req= "SELECT * FROM connex WHERE email='" . $login . "'";
$rep=$connex->query($req);
$idBDD ="";
$emailBDD ="";
$pwdBDD ="";
if($ligne=$rep->fetch())
{
    $idBDD=$ligne[0];
    $emailBDD=$ligne[1];
    $pwdBDD=$ligne[2];
}
if($login==$emailBDD  and  $PASS==$pwdBDD && $login != ""){
    header("Location: acceuil.html? msg=Bienvenue_ utilisateur_ " . $idBDD);
    exit();
}
else{
    header("Location: index.html");
    exit();
}
?>