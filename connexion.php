<?php
session_start();
if(isset($_SESSION['utilisateur_connecte'])){
    header("Location: listing_final.php");
    exit();
}
$conn=mysqli_connect("localhost","root","","inscription_bdd");


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background:
            linear-gradient(135deg, #1e3a8a 1%,#1e1b4b 100%) ;
            color: rgb(32, 32, 103);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            background: white;
            padding: 20px;
            border-radius:50px 10px;
            box-shadow: 0px 10px 25px rgba(0,0,0,0.2);
            width: 300px;
            text-align: center;
            margin: 80px;
            
        }
        

        h2 {
            color: #111;
            margin-bottom: 30px;
        }

        input {
            width: 100%;
            padding: 5px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            border-color:  rgb(32, 32, 103);
        }

        input:focus {
            border-color: ;
            outline: none;
        }
        label{
            font-size: 14px;
            text-align: right;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #4facfe;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

         button:hover {
            background: #00c6ff;
        }

        .footer {
            margin-top: 15px;
            font-size: 12px;
            color: #777;
        }

        .footer a {
            color: #4facfe;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="login-container">
    <u><h2>Connexion</h2></u>
    <form action="traite.php" method="POST">
        <label for="">Email</label><br>
        <input name="txtmail" type="text" placeholder="Email" required>
        <label for="">password</label>
        <input name="txtpass" type="pwd" placeholder="Mot de passe" required>
        <input type="submit" value="Se connecter"/>
    </form>
    <div class="footer">
        Pas de compte ? <a href="#">Inscrivez-vous</a>
    </div>
</div>

</body>
</html>