<?php
require_once 'connexiondb.php';
require_once 'etudiant.php';
if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $unEleve= new eleve($db);
    $unEleve=setMatricule($_POST['matricule']);
    $unEleve=setNom($_POST['nom']);
    $unEleve=setPrenom($_POST['prenom']);
    $unEleve=setAge($_POST['age']);
    $unEleve=setDatenais($_POST['datenais']);
    if($unEleve->inscrire())
    {
        echo"<script>
        alert('FELICITATION!!!l'étudiant a été inscrit avec succès')
        window.location.href='inscription.html'
              </script>";
    }
    else{
           echo"<script>
            alert('ERREUR:impossible d'enregistrer');
                 </script>";
    }
    else{
        header("location:inscription.html");
        exit();
    }
}


?>