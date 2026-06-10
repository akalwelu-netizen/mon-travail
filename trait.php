<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    var_dump($_POST);
    // Récupérer les données du formulaire
    $nom = isset($_POST['nom']) ? trim($_POST['nom']) : null;
    $postnom = isset($_POST['postnom']) ? trim($_POST['postnom']) : null;
    $date = isset($_POST['date']) ? trim($_POST['date']) : null;
    $password = isset($_POST['password']) ? trim($_POST['password']) : null;
    $confirmPassword = isset($_POST['confirmPassword']) ? trim($_POST['confirmPassword']) : null;

    // Vérifier que toutes les données nécessaires sont présentes
    if (!empty($nom) && !empty($postnom) && !empty($password) && !empty($confirmPassword)) {
        // Vérifier que les mots de passe correspondent
        if ($password === $confirmPassword) {
            // Connexion à la base de données
            $host = 'localhost';
            $user = 'root';
            $password_db = '';
            $dbname = 'inscription_bdd';

            $connection = new mysqli($host, $user, $password_db, $dbname);

            // Vérifier la connexion
            if ($connection->connect_error) {
                die("Échec de la connexion : " . $connection->connect_error);
            }

            // Hachage du mot de passe
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Insérer les données dans la base
            $stmt = $connection->prepare("INSERT INTO etudiant ( nom, postnom,date) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $nom, $postnom,$date);

            if ($stmt->execute()) {
              echo"<script>
                    alert(' Bonjour!! Votre inscription est un succes !');
                    window.location.href = 'listing_final.php';
                </script>";
                exit();
               
            } else {
                // Afficher un message d'erreur si l'insertion échoue
                echo " <script>alert('Erreur : " . addcslashes( $stmt->error)."');</script>";
            }

            $stmt->close();
            $connection->close();
        } else {
            // Message d'erreur si les mots de passe ne correspondent pas
            echo "<script>alert('Les mots de passe ne correspondent pas.');</script>";
        }
    } else {
        // Message d'erreur si les champs sont vides
        echo "<script>alert('Veuillez remplir tous les champs.');</script>";
    }
} else {
    // Rediriger si la page est accédée sans soumission de formulaire
    header("Location: inscription.php");
    exit();
}
?>