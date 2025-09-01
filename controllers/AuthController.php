<?php
require_once '../models/User.php';

class AuthController {
    private $userModel;

    public function __construct($db) {
        $this->userModel = new User($db); //instance
    }

    // Affiche le formulaire de connexion ou traite la tentative de connexion
    public function login() {
        // Démarrer la session en haut de chaque action qui en a besoin
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') { //action poste lorsque user entre mail et  psw
            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = $this->userModel->findByEmail($_POST['email']);

            // password_verify() compare le mot de passe fourni avec le hash stocké
            if ($user && password_verify($password, $user['mot_de_passe'])) {
                // Le mot de passe est correct, on stocke l'utilisateur en session
                $_SESSION['user'] = [
                    'id' => $user['id_user'],
                    'nom' => $user['prenom'] . ' ' . $user['nom'],
                    'role' => $user['role']
                ];

                // --- LA REDIRECTION SELON LE RÔLE ---
                if ($user['role'] === 'admin' || $user['role'] === 'organisateur') {
                    header('Location: index.php?controller=backOffice');
                } else {
                    header('Location: index.php?controller=front&action=home');
                }
                exit;

            } else {
                $error = "Email ou mot de passe incorrect.";
            }
        }
        
        // Si ce n'est pas un POST ou si la connexion a échoué, on affiche la vue
        require '../views/auth/login.php';
    }
    
    // Déconnecte l'utilisateur
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        header('Location: index.php?controller=auth&action=login');
        exit;
    }
     public function register() {
        require '../views/auth/register.php';
    }
    public function saveUser() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nom' => trim($_POST['nom']),//sauvgarder le nom entré dans la vriable nom
                'prenom' => trim($_POST['prenom']),
                'email' => trim($_POST['email']),
                'mot_de_passe' => trim($_POST['mot_de_passe']),
                'role' => $_POST['role'] ?? 'participant' // Rôle par défaut si non fourni
            ];

            // Validation simple
            if (!empty($data['nom']) && !empty($data['email']) && !empty($data['mot_de_passe'])) {
                $newUserId = $this->userModel->create($data);

                // On connecte automatiquement l'utilisateur après l'inscription
                $user = $this->userModel->find($newUserId);
                $_SESSION['user'] = [
                    'id' => $user['id_user'],
                    'nom' => $user['prenom'] . ' ' . $user['nom'],
                    'role' => $user['role']
                ];
                
                // Redirection vers la page d'accueil des participants
                header('Location: index.php?controller=front&action=home');
                exit;
            }
        }
        // En cas d'erreur, on ré-affiche le formulaire
        $error = "Veuillez remplir tous les champs.";
        require '../views/auth/register.php';
    }
}