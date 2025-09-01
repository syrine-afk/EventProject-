<?php

class User {
      public ?int $id_participation = null;
    public ?int $id_user = null;
    public ?int $id_event = null;
    public ?int $nombre_places = null;
    public ?string $date_reservation = null;

    // Attributs pour les jointures
    public ?string $user_nom_complet = null;
    public ?string $event_titre = null;


    private $db;
    


     public function __construct($db) {
        $this->db = $db;
    }

    // Récupérer tous les utilisateurs
    public function getAll() {
        $stmt = $this->db->query("SELECT id_user, nom, prenom, email, role FROM utilisateurs ORDER BY nom ASC");
        return $stmt->fetchAll();
    }
    
    // Créer un nouvel utilisateur
    // $data est un tableau associatif : ['nom' => 'Doe', 'prenom' => 'John', ...]
    public function create($data) {
        // SÉCURITÉ : Ne jamais stocker de mots de passe en clair !
        $hashedPassword = password_hash($data['mot_de_passe'], PASSWORD_BCRYPT);

        // SÉCURITÉ : Toujours utiliser des requêtes préparées pour éviter les injections SQL
        $sql = "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES (:nom, :prenom, :email, :mot_de_passe, :role)";
        $stmt = $this->db->prepare($sql);
        
        $stmt->execute([
            ':nom' => $data['nom'],
            ':prenom' => $data['prenom'],
            ':email' => $data['email'],
            ':mot_de_passe' => $hashedPassword,
            ':role' => $data['role']
        ]);
        
        return $this->db->lastInsertId(); // Retourne l'ID du nouvel utilisateur
    }

    // Supprimer un utilisateur par son ID
    public function delete($id) {
        $sql = "DELETE FROM utilisateurs WHERE id_user = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

     public function find($id) {
        $sql = "SELECT id_user, nom, prenom, email, role FROM utilisateurs WHERE id_user = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(); // fetch() car on attend un seul résultat
    }

    // Mettre à jour un utilisateur
    public function update($id, $data) {
        $sql = "UPDATE utilisateurs SET nom = :nom, prenom = :prenom, email = :email, role = :role";
        $params = [
            ':nom' => $data['nom'],
            ':prenom' => $data['prenom'],
            ':email' => $data['email'],
            ':role' => $data['role'],
            ':id' => $id
        ];

        // Mettre à jour le mot de passe SEULEMENT s'il est fourni
        if (!empty($data['mot_de_passe'])) {
            $sql .= ", mot_de_passe = :mot_de_passe";
            $params[':mot_de_passe'] = password_hash($data['mot_de_passe'], PASSWORD_BCRYPT);
        }

        $sql .= " WHERE id_user = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    public function getOrganizers() {
        $stmt = $this->db->query("SELECT id_user, nom, prenom FROM utilisateurs WHERE role = 'organisateur' ORDER BY nom ASC");
        return $stmt->fetchAll();
    }
     // Compter le nombre total d'utilisateurs
    public function countAll() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM utilisateurs");
        return $stmt->fetchColumn(); // fetchColumn() retourne la valeur de la première colonne
    }
     public function findByEmail($email) {
        $sql = "SELECT * FROM utilisateurs WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }
}