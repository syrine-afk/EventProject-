<?php

// Inclure les modèles nécessaires
require_once '../models/Participation.php';
require_once '../models/User.php';
require_once '../models/Event.php'; // Assurez-vous d'avoir ce modèle

class ParticipationController {
    private $participationModel;
    private $userModel;
    private $eventModel;

    public function __construct($db) {
        $this->participationModel = new Participation($db);
        $this->userModel = new User($db);
        $this->eventModel = new Event($db); // Modèle pour les événements
    }

    /**
     * Affiche la liste de toutes les participations.
     */
    public function list() {
        $participations = $this->participationModel->getAllWithDetails();
        // --- CORRECTION APPLIQUÉE ICI ---
        require '../views/backoffice/participation/liste.php';
    }

    /**
     * Gère l'ajout d'une nouvelle participation (affichage formulaire + traitement).
     */
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'id_user' => $_POST['id_user'],
                'id_event' => $_POST['id_event'],
                'nombre_places' => trim($_POST['nombre_places'])
            ];

            if (!empty($data['id_user']) && !empty($data['id_event']) && !empty($data['nombre_places'])) {
                $this->participationModel->create($data);
                header('Location: index.php?controller=participation&action=list');
                exit;
            }
        }
        
        // Récupérer les utilisateurs et événements pour les listes déroulantes
        $users = $this->userModel->getAll();
        $events = $this->eventModel->getAll(); // Vous devez avoir une méthode getAll() dans Event.php
        
        require '../views/backoffice/participation/form.php'; // Le nom de ce fichier est correct
    }

    /**
     * Gère la mise à jour d'une participation.
     */
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id_participation'];
            $data = [
                'id_user' => $_POST['id_user'],
                'id_event' => $_POST['id_event'],
                'nombre_places' => trim($_POST['nombre_places'])
            ];

            if (!empty($data['id_user']) && !empty($data['id_event']) && !empty($data['nombre_places'])) {
                $this->participationModel->update($id, $data);
                header('Location: index.php?controller=participation&action=list');
                exit;
            }
        } else {
            $id = $_GET['id'] ?? null;
            if (!$id) {
                header('Location: index.php?controller=participation&action=list');
                exit;
            }
            
            // Récupérer la participation à modifier
            $participation = $this->participationModel->find($id);

            // Récupérer les utilisateurs et événements pour les listes déroulantes
            $users = $this->userModel->getAll();
            $events = $this->eventModel->getAll();

            require '../views/backoffice/participation/form.php'; // Le nom de ce fichier est correct
        }
    }

    /**
     * Supprime une participation.
     */
    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->participationModel->delete($id);
        }
        header('Location: index.php?controller=participation&action=list');
        exit;
    }
}