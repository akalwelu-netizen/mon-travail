<?php

class StudentList {
    private $connection;

    // Constructeur pour initialiser la connexion à la base de données
    public function __construct($host, $user, $password, $dbname) {
        $this->connection = new mysqli($host, $user, $password, $dbname);

        // Vérifier la connexion
        if ($this->connection->connect_error) {
            die("Échec de la connexion : " . $this->connection->connect_error);
        }
    }

    // Méthode pour récupérer la liste des étudiants
    public function getStudents() {
        // Requête SQL pour sélectionner les colonnes sauf "genre"
        $sql = "SELECT id, nom, prenom, email FROM etudiants";
        $result = $this->connection->query($sql);

        // Vérifier si des résultats existent
        if ($result->num_rows > 0) {
            return $result->fetch_all(MYSQLI_ASSOC); // Retourne les résultats sous forme de tableau associatif
        } else {
            return []; // Retourne un tableau vide si aucun étudiant n'est trouvé
        }
    }
}
?>