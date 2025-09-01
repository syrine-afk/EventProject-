<?php

class Event {
     public ?int $id_event = null;
    public ?string $titre = null;
    public ?string $description = null;
    public ?string $date_event = null;
    public ?string $lieu = null;
    public ?int $capacite_max = null;
    public ?int $places_disponibles = null;
    public ?int $id_organisateur = null;
    
    // Attributs pour les jointures
    public ?string $organisateur_nom = null;
    public ?string $organisateur_prenom = null;



 private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Récupérer tous les événements avec le nom de l'organisateur
    public function getAll() {
        $sql = "SELECT e.*, u.nom, u.prenom 
                FROM evenements AS e
                JOIN utilisateurs AS u ON e.id_organisateur = u.id_user
                ORDER BY e.date_event DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Récupérer un seul événement par son ID
    public function find($id) {
        $sql = "SELECT * FROM evenements WHERE id_event = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Créer un nouvel événement
    public function create($data) {
        // CORRECTION : Ajout du jeton :places_disponibles
        $sql = "INSERT INTO evenements (titre, description, date_event, lieu, capacite_max, places_disponibles, id_organisateur) 
                VALUES (:titre, :description, :date_event, :lieu, :capacite_max, :places_disponibles, :id_organisateur)";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            ':titre' => $data['titre'],
            ':description' => $data['description'],
            ':date_event' => $data['date_event'],
            ':lieu' => $data['lieu'],
            ':capacite_max' => $data['capacite_max'],
            // On initialise places_disponibles avec la même valeur que capacite_max
            ':places_disponibles' => $data['capacite_max'], 
            ':id_organisateur' => $data['id_organisateur']
        ]);
    }

    // Mettre à jour un événement
    public function update($id, $data) {
        // CORRECTION : Ajout de la mise à jour de places_disponibles
        $sql = "UPDATE evenements SET 
                    titre = :titre, 
                    description = :description, 
                    date_event = :date_event, 
                    lieu = :lieu, 
                    capacite_max = :capacite_max,
                    places_disponibles = :places_disponibles,
                    id_organisateur = :id_organisateur 
                WHERE id_event = :id";
        
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            ':titre' => $data['titre'],
            ':description' => $data['description'],
            ':date_event' => $data['date_event'],
            ':lieu' => $data['lieu'],
            ':capacite_max' => $data['capacite_max'],
            // Si on change la capacité max, on doit aussi mettre à jour les places dispo
            // Note : Une logique plus avancée calculerait places_disponibles = capacite_max - (places déjà réservées)
            // mais pour l'instant, c'est une simplification acceptable.
            ':places_disponibles' => $data['capacite_max'],
            ':id_organisateur' => $data['id_organisateur'],
            ':id' => $id
        ]);
    }

    // Supprimer un événement
    public function delete($id) {
        $sql = "DELETE FROM evenements WHERE id_event = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // Compter le nombre total d'événements
    public function countAll() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM evenements");
        return $stmt->fetchColumn();
    }

    // Compter le nombre total de participations
    public function countAllParticipations() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM participations");
        return $stmt->fetchColumn();
    }
    
    // Récupérer les événements à venir
    public function getUpcomingEvents() {
        $sql = "SELECT e.*, u.nom, u.prenom 
                FROM evenements AS e
                JOIN utilisateurs AS u ON e.id_organisateur = u.id_user
                WHERE e.date_event > NOW()
                ORDER BY e.date_event ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Gérer la participation avec une transaction sécurisée
    public function addParticipation($id_event, $id_user, $nombre_places) {
        $this->db->beginTransaction(); //ensemble d’opérations SQL qui sont exécutées comme une seule unité.
        try {
            $sqlCheck = "SELECT places_disponibles FROM evenements WHERE id_event = :id_event FOR UPDATE";
            $stmtCheck = $this->db->prepare($sqlCheck);
            $stmtCheck->execute([':id_event' => $id_event]); 
            $places_disponibles = $stmtCheck->fetchColumn(); //Recupere le nombre de places disponibles 

            if ($places_disponibles < $nombre_places) {
                $this->db->rollBack();
                return "Désolé, il n'y a pas assez de places disponibles.";
            }

            $sqlUpdate = "UPDATE evenements SET places_disponibles = places_disponibles - :nombre_places WHERE id_event = :id_event";
            $stmtUpdate = $this->db->prepare($sqlUpdate);
            $stmtUpdate->execute([':nombre_places' => $nombre_places, ':id_event' => $id_event]);

            $sqlInsert = "INSERT INTO participations (id_event, id_user, nombre_places) VALUES (:id_event, :id_user, :nombre_places)";
            $stmtInsert = $this->db->prepare($sqlInsert);
            $stmtInsert->execute([':id_event' => $id_event, ':id_user' => $id_user, ':nombre_places' => $nombre_places]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return "Une erreur technique est survenue. Veuillez réessayer.";
        }
    }
      public function home() {
        // Cette méthode charge simplement la vue de la page d'accueil.
        // Plus tard, vous pourriez y ajouter de la logique pour passer des
        // statistiques à la vue (ex: nombre de mes inscriptions, etc.).
        require '../views/frontoffice/home.php';
    }
   
   // Rechercher des événements par titre
public function searchByTitre($titre) {
    $sql = "SELECT e.*, u.nom, u.prenom 
            FROM evenements AS e
            JOIN utilisateurs AS u ON e.id_organisateur = u.id_user
            WHERE e.titre LIKE :titre
            ORDER BY e.date_event DESC";
    
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':titre' => "%$titre%"]);
    return $stmt->fetchAll();
}



}


