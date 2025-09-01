<?php
require_once '../models/User.php';
require_once '../models/Event.php';

class backOfficeController {
    private $userModel;
    private $eventModel;

    public function __construct($db) {
        $this->userModel = new User($db);
        $this->eventModel = new Event($db);
    }

    // L'action par défaut pour afficher le tableau de bord
    public function index() {
       
        $stats = [
            'totalUsers' => $this->userModel->countAll(),
            'totalEvents' => $this->eventModel->countAll(),
            'totalParticipations' => $this->eventModel->countAllParticipations()
            // On pourrait ajouter plus de stats ici : événements à venir, derniers inscrits, etc.
        ];

        // Charger la vue du dashboard en lui passant les statistiques
        require '../views/backoffice/statistique.php';
    }
}