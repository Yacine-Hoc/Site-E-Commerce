<?php
// models/user.php
class User {
    private $conn;
    private $table_name = "utilisateurs";

    // Propriétés de l'utilisateur
    public $id;
    public $email;
    public $password;
    public $nom;
    public $prenom;
    public $role;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Fonction pour créer un utilisateur (Inscription)
    public function create() {
        // Requête d'insertion
        $query = "INSERT INTO " . $this->table_name . " 
                  SET nom=:nom, prenom=:prenom, email=:email, mot_de_passe=:password, role='client'";

        $stmt = $this->conn->prepare($query);

        // Nettoyage des données
        $this->nom = htmlspecialchars(strip_tags($this->nom));
        $this->prenom = htmlspecialchars(strip_tags($this->prenom));
        $this->email = htmlspecialchars(strip_tags($this->email));
        
        // Hashage du mot de passe (Sécurité)
        $password_hash = password_hash($this->password, PASSWORD_DEFAULT);

        // Liaison des valeurs
        $stmt->bindParam(":nom", $this->nom);
        $stmt->bindParam(":prenom", $this->prenom);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password", $password_hash);

        // Exécution
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Fonction pour vérifier si l'email existe déjà
    public function emailExists() {
        $query = "SELECT id, nom, prenom, mot_de_passe, role FROM " . $this->table_name . " WHERE email = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->email);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->nom = $row['nom'];
            $this->prenom = $row['prenom'];
            $this->role = $row['role'];
            $this->password = $row['mot_de_passe']; // Le hash stocké en BDD
            return true;
        }
        return false;
    }
}
?>