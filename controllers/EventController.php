<?php
require_once '../models/Event.php';
require_once '../models/User.php'; // On a besoin de User pour la liste des organisateurs

class EventController {
    private $eventModel;
    private $userModel;

    public function __construct($db) {
        $this->eventModel = new Event($db);
        $this->userModel = new User($db);
    }

    // Action pour lister tous les événements
    public function list() {
        $events = $this->eventModel->getAll();
        require '../views/backoffice/events/list.php';
    }

    // Action pour ajouter un événement
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'titre' => $_POST['titre'],
                'description' => $_POST['description'],
                'date_event' => $_POST['date_event'],
                'lieu' => $_POST['lieu'],
                'capacite_max' => $_POST['capacite_max'],
                'id_organisateur' => $_POST['id_organisateur']
            ];
            $this->eventModel->create($data);
            header('Location: index.php?controller=event&action=list');
            exit;
        } else {
            // On récupère les organisateurs pour les afficher dans le formulaire
            $organizers = $this->userModel->getOrganizers();
            require '../views/backoffice/events/form.php';
        }
    }

    // Action pour modifier un événement
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id_event'];
            $data = [
                'titre' => $_POST['titre'],
                'description' => $_POST['description'],
                'date_event' => $_POST['date_event'],
                'lieu' => $_POST['lieu'],
                'capacite_max' => $_POST['capacite_max'],
                'id_organisateur' => $_POST['id_organisateur']
            ];
            $this->eventModel->update($id, $data); //utuliser methode update presente dans event model
            header('Location: index.php?controller=event&action=list');
            exit;
        } else {
            $id = $_GET['id'];
            $event = $this->eventModel->find($id); // Données de l'événement à modifier
            $organizers = $this->userModel->getOrganizers(); // Liste des organisateurs pour le dropdown
            require '../views/backoffice/events/form.php';
        }
    }

    // Action pour supprimer un événement
    public function delete() {
        $id = $_GET['id'];
        $this->eventModel->delete($id);
        header('Location: index.php?controller=event&action=list');
        exit;
    }
}