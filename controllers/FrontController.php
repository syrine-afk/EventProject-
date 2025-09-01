<?php
require_once '../models/Event.php';

class FrontController {
    private $eventModel;

    public function __construct($db) {
        $this->eventModel = new Event($db);
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Affiche la liste des événements à venir
    public function listEvents() {
        $events = $this->eventModel->getUpcomingEvents();

        require '../views/frontoffice/listEvents.php';
    }

    public function search() {
    $query = $_GET['q'] ?? ''; //tjibli m views 
    $events = [];

    if (!empty($query)) {
        $events = $this->eventModel->searchByTitre($query);
    }

    require '../views/frontoffice/listEvents.php';
}
 public function home() {
        // Cette méthode charge simplement la vue de la page d'accueil.
        require '../views/frontoffice/home.php';
    }
    // Traite la demande de participation à un événement
    public function participate() {
    if (!isset($_SESSION['user'])) {
        header('Location: index.php?controller=auth&action=login');
        exit;
    }

    // Si le formulaire est soumis (POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        $id_event = $_POST['id_event'];
        $nombre_places = (int)$_POST['nombre_places'];
        $id_user = $_SESSION['user']['id'];
        
        if ($nombre_places > 0) {
            $result = $this->eventModel->addParticipation($id_event, $id_user, $nombre_places);

            if ($result === true) {
                $_SESSION['message'] = "Votre inscription de $nombre_places place(s) a bien été prise en compte !";
            } else {
                $_SESSION['message'] = $result; // Affiche le message d'erreur du modèle
            }
        } else {
             $_SESSION['message'] = "Le nombre de places doit être supérieur à zéro.";
        }
        
        header('Location: index.php?controller=front&action=listEvents');
        exit;
    }
    // Sinon, on affiche le formulaire (GET)
    else {
        $id_event = $_GET['id'] ?? null;
        if (!$id_event) {
            header('Location: index.php?controller=front&action=listEvents');
            exit;
        }
        
        // On récupère les détails de l'événement pour les afficher sur le formulaire
        $event = $this->eventModel->find($id_event);
        
        if ($event) {
            require '../views/frontoffice/participationForm.php';
        } else {
            // Gérer le cas où l'événement n'existe pas
            header('Location: index.php?controller=front&action=listEvents');
            exit;
        }
    }}
}