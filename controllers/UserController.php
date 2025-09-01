<?php
// On inclut le modèle User
require_once '../models/User.php';

class UserController {
    private $userModel;

    public function __construct($db) {
        $this->userModel = new User($db);
    }

    // Affiche la liste de tous les utilisateurs
    // CORRECTION : renommée de listUsers() en list()
    public function list() {
        $users = $this->userModel->getAll();
        // On charge la vue en lui passant les données
        require '../views/backoffice/users/list.php';
    }
    
    // Ajoute un nouvel utilisateur
    
     public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nom' => trim($_POST['nom']),
                'prenom' => trim($_POST['prenom']),
                'email' => trim($_POST['email']),
                'mot_de_passe' => trim($_POST['mot_de_passe']),
                'role' => $_POST['role']
            ];

            if (!empty($data['nom']) && !empty($data['email']) && !empty($data['mot_de_passe'])) {
                $newUserId = $this->userModel->create($data); // La méthode create() retourne l'ID

              
                if (session_status() === PHP_SESSION_NONE) { session_start(); }

                // Si c'est un admin qui crée le compte, on le renvoie au back-office
                if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
                    header('Location: index.php?controller=user&action=list');
                } else {
                    // Sinon, c'est un nouveau participant qui s'inscrit, on le connecte et on le redirige vers les événements
                    // On simule une reconnexion pour remplir la session
                    $user = $this->userModel->find($newUserId);
                    $_SESSION['user'] = [
                        'id' => $user['id_user'],
                        'nom' => $user['prenom'] . ' ' . $user['nom'],
                        'role' => $user['role']
                    ];
                    header('Location: index.php?controller=front&action=listEvents');
                }
                exit;
            }
        }
        
        // La vue du formulaire à afficher
        require '../views/backoffice/users/form.php';
    }

    // Supprime un utilisateur
    // CORRECTION : renommée de deleteUser() en delete()
    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->userModel->delete($id);
        }
        header('Location: index.php?controller=user&action=list');
        exit;
    }
    // Gère la mise à jour (affichage du formulaire + traitement)
    public function update() {
        // Si le formulaire est soumis (traitement)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id_user'];
            $data = [
                'nom' => trim($_POST['nom']),
                'prenom' => trim($_POST['prenom']),
                'email' => trim($_POST['email']),
                'mot_de_passe' => trim($_POST['mot_de_passe']), // Peut être vide
                'role' => $_POST['role']
            ];

            if (!empty($data['nom']) && !empty($data['email'])) {
                $this->userModel->update($id, $data);
                header('Location: index.php?controller=user&action=list');
                exit;
            }
        } 
        // Sinon, on affiche le formulaire pré-rempli
        else {
            $id = $_GET['id'] ?? null;
            if (!$id) {
                // Rediriger si pas d'ID
                header('Location: index.php?controller=user&action=list');
                exit;
            }
            // On récupère les données de l'utilisateur pour les passer à la vue
            $user = $this->userModel->find($id);
            require '../views/backoffice/users/form.php';
        }
    }
}