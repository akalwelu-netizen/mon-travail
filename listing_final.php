
<?php

$conn= mysqli_connect("localhost","root","","inscription_bdd");
 $sql="SELECT * FROM etudiant";
if(!isset($_GET['recherche'])&& !empty($_GET['recherche'])){
    $recherche=mysqli_real_escape_string($conn, $_GET['recherche']);
    $sql="SELECT * FROM etudiant WHERE nom LIKE'%$recherche%'";
}
else{
    $sql="SELECT * FROM etudiant";
}
$resultat=mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>nouvelle liste</title>

    <style>
        body{
            background-color: #003b76;
            font-family: Georgia, 'Times New Roman', Times, serif;
            color:white;
            padding: 40px; 
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
           


        }
        .stats-bar{
            text-align: right;
            font: size 0.9em;
            color:#aaa;
            margin-bottom: 20px;
            border-bottom: 1px solid #ffcc00;
            padding-bottom: 5px;

        }
        

        h2{
            color: #ffffff;
            text-shadow: 2px 2px 4px rgba(0 ,0,0,0.5);
            margin-bottom: 5px;
            text-transform:uppercase;
            letter-spacing: 2px;
            text-align:center;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            font-family:Arial;
            background-color: white;
            color:#333;
            box-shadow: 0 4px 8px rgba(0,0,0,O.1);
            border-radius: 8px;
            overflow: hidden; /* pour que les coins arrondis fonctionnent*/
        }
        th,td{
            border: 1px solid #ff0000;
            padding: 20px;
            text-align:left;

        }
        th{
            background-color: #003366;
            color: white;
            padding: 20px;
            text-align:left;
            width: 120px;
           
        }
        td{
            padding: 5px;
            border-bottom: 1px solid #eee;
            color:#555;
            text-align:center;

        }
        tr:hover{
            background-color:#f1f1f1;
            cursor: pointer; /* effect  au survol de la souris */ 
        }
        tr:nth-child(even){
            background-color:#fafafa;
        }
        
        .btn{
            display: inline-block;
            padding: 8px 12px;
            margin: 2px;
            border-radius: 5px;
            text-decoration: none;
            font-weight:bold;
            color: white;
            font-size: 14px;
            transition: background 0.3s; /*petit effect au survol */
            
              
        }

        .btn-supprimer{
            background-color: #a71d2a;
            color:blue;
            text-decoration:none;
        }
        .btn-supprimer:hover{
            background-color: #a71d2a;

        }
        .nav-links{
            margin-top:40px;
            text-align:center;
        }
        .btn-modifier{
            background-color:#007bff;
            
        }
        .btn-modifier:hover{
            background-color:while;
        }
        .btn:hover 
         {
            opacity: 0.8;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
          
        }
        .search-container{
            display: flex;
            justify-content: flex-start;
            margin-bottom:20px;
            width: 100%;
            padding-left: 20%;
            align-items: flex-start;
        }
        .search-container form{
            display: flex;
            gap:10px;
            
        }
        .btn-deconnexion{
            background-color: #6c757d;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-raduid: 5px;
            font-weight: bold;
        }
        .header-actions{
            position:absolute;
            top: 20px;
            right: 20px;
        }
    </style>
</head>
<body>
    <div class="search-container>
        <form method="GET" action="listing_final.php" style="margin-bottom: 20px;">
            <input type="text" name="recherche" placeholder="rechercher par nom.."style="padding: 8px;
            width: 250px; border-raduis:5px;">
            <button type="submit" class="recherche" style="padding: 8px; background-color:#007bff;color:white;" >Rechercher</button>
            <a href="listing_final.php" style ="margin-left: 10px; color: white; border-raduis: 5px;
             cursor: pointer; text-decoration: none; background-color:#9a0202; padding: 8px;">Actualiser</a>

               
    
        <a href="inscription.html" class="btn" 
        style="background-color:#ffcc00;color:#002244;
        padding: 10px 20px;text-decoration:none;">+ Inscrire un nouvel etudiant </a> 
        
        <a href="deconnextion.php" class="btn-deconnexion"
         style="background-color:#9a0202;color:white;
        padding: 10px 20px;text-decoration:none;border-radius : 10px;">Se deconnecter</a>

    </div>
        </form>
        </div>
    <div class="glass-panel">
      <div class="stats-bar">
   
    <h2>LISTE DES ETUDIANTS</h2>
    <p>Nombre
        d'enregistrement: <?php echo
        mysqli_num_rows($resultat);?>
    </p>
    </div>
    
    <table border="1">
        <thead></thead>
        <tr>
            <th>id</th>
            <th>nom</th>
            <th>postnom</th>
            <th>date</th>
            <th>action</th>
        </tr>
        <?php
        while ($row =
        mysqli_fetch_assoc($resultat)) {
            echo "<tr>" ;
            echo "<td>" . $row['id'] . "</td>" ;
            echo "<td>" . $row['nom'] . "</td>" ;
            echo "<td>" . $row['postnom'] . "</td>" ;
            echo "<td>" . $row['date'] . "</td>" ;
            echo"<td>
                  <a href='Modifier.php?
                  id=" . $row['id'] . "' class='btn-action
                  btn-modifier ' onclick='return confirm(\"Modifier cet etudiant?\")'style='color:white; text-decoration:none;padding: 3px ;
                  border-radius: 2px;'>Modifier</a> 
                  <a href='Supprimer.php?
                  id=" . $row['id'] . " ' class= 'btn-action  btn-supprimer ' onclick='return confirm(\"Supprimer cet etudiant?\")'style='color:white; border-radius: 2px;padding: 3px;'>Supprimer</a>
                  </td>";
                  echo"</tr>";
                  
                  
        }
        ?></thead>

    </table>
   
        

    </div> 
    </div>
</body>
</html>
