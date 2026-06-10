<?php
$conn =mysqli_connect("localhost","root","","inscription_bdd");
$id=isset($_GET['id']) ? $_GET['id'] : null;
if($id) {
    $req = mysqli_query($conn, "SELECT * FROM etudiant WHERE id='$id'");
    $row = mysqli_fetch_assoc($req);
    if($row){
       

    }
    else{
        echo"etudiant non trouver";
    }
}
    else{
        echo"aucun id specifie dans l url";
    }


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
           body {
            font-family: Arial;
            font-weight:bold;
            background: #003366;
           flex-direction:column;
            display: flex;
            padding-top:50px;
            align-items: center;
        }

        form {
            background: white;
            padding: 30px;
            border-radius:15px ;
            box-shadow: 0px 10px 25px rgba(0,0,0,0.2);
            width: 300px;
            
            
        }
        

        h2 {
            color: #d1d0dd;
            margin-bottom: 30px;
            text-decoration: none;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0 20px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            border: 1px solid #ccc;
            border-color:  rgb(32, 32, 103);
            box-sizing: border-box;
            cursor: pointer;
        }

        input:focus {
            border-color: red;
            outline: none;
        }
        label{
            font-size: 14px;
            text-align: right;
        }

        button {
            width: 50%;
            padding: 10px;
            background: #4facfe;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <?php if(isset($row) && $row) :?>
        <div class="container">
        <h2>Modifier les informartions</h2>
        <form action="update_traitement.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <label for="">Nom</label>
            <input type="text" name="nom" value="<?php echo htmlspecialchars($row['nom']);?>"><br><br>
            <label for="">postnom</label>
            <input type="text" name="postnom" value="<?php echo htmlspecialchars($row['postnom']);?>"><br><br>

            <button type="submit" name="Enregistrer">Enregistrer</button><br><br>
            <button type="submit" name="Supprimer">Supprimer</button>

        </form>
        </div>
        <?php else: ?>
            <p>etudiant introuvable</p>
            <?php endif; ?>
</body>
</html>