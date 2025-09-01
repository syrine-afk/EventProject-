<?php

class Participation {
     public ?int $id_participation = null;
    public ?int $id_user = null;
    public ?int $id_event = null;
    public ?int $nombre_places = null;
    public ?string $date_reservation = null;

    // Attributs pour les jointures (utiles pour la clarté)
    public ?string $user_nom_complet = null;
    public ?string $event_titre = null;
    private $db;

    // AJOUT DU CONSTRUCTEUR (comme dans User.php)
    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Récupère toutes les participations avec les détails.
     * La méthode n'est plus statique.
     */
    public function getAllWithDetails() {
        $sql = "SELECT p.id_participation, p.nombre_places, p.date_reservation,
                       CONCAT(u.prenom, ' ', u.nom) as user_nom_complet,
                       e.titre as event_titre
                FROM participations p
                JOIN utilisateurs u ON p.id_user = u.id_user
                JOIN evenements e ON p.id_event = e.id_event
                ORDER BY p.date_reservation DESC";
        
        // On utilise $this->db au lieu de self::$db
        $stmt = $this->db->query($sql);
        // On retourne un tableau associatif pour être cohérent avec les autres modèles
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère une participation par son ID.
     */
    public function find($id) {
        $sql = "SELECT * FROM participations WHERE id_participation = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(); 
    }

    /**
     * Crée une nouvelle participation.
     */
    public function create($data) {
        $sql = "INSERT INTO participations (id_user, id_event, nombre_places) VALUES (:id_user, :id_event, :nombre_places)";
        $stmt = $this->db->prepare($sql);
        
        $stmt->execute([
            ':id_user' => $data['id_user'],
            ':id_event' => $data['id_event'],
            ':nombre_places' => $data['nombre_places']
        ]);
        
        return $this->db->lastInsertId();
    }

    /**
     * Met à jour une participation.
     */
    public function update($id, $data) {
        $sql = "UPDATE participations 
                SET id_user = :id_user, id_event = :id_event, nombre_places = :nombre_places
                WHERE id_participation = :id";
        
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            ':id_user' => $data['id_user'],
            ':id_event' => $data['id_event'],
            ':nombre_places' => $data['nombre_places'],
            ':id' => $id
        ]);
    }

    /**
     * Supprime une participation.
     */
    public function delete($id) {
        $sql = "DELETE FROM participations WHERE id_participation = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}