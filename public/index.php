<?php



// 1. Démarrage de la session (essentiel et doit être au début)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Chargement de la configuration de la base de données
require_once '../config/database.php';

// 3. Initialisation de la Connexion à la BDD
try {
    // On récupère l'instance unique de la connexion PDO
    $db = Database::getInstance()->getConnection();
} catch (Exception $e) {
    // En cas d'échec critique, on arrête tout.
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// 4. Chargement des Modèles et Injection de la Dépendance BDD
// C'est seulement après avoir obtenu $db qu'on peut l'injecter dans nos modèles.
require_once '../models/User.php';
require_once '../models/Event.php';
require_once '../models/Participation.php';

// On "injecte" la connexion dans les classes Modèles pour qu'elles puissent l'utiliser.


// 5. Routage de la Requête

// On détermine le contrôleur et l'action à appeler depuis l'URL.
// Par défaut, on affiche la page d'accueil du front-office.
$controllerName = $_GET['controller'] ?? 'front';
$actionName = $_GET['action'] ?? 'index';

// On construit le nom du fichier du contrôleur (ex: 'user' -> 'UserController.php')
$controllerFile = '../controllers/' . ucfirst($controllerName) . 'Controller.php';

// On vérifie si le fichier du contrôleur existe
if (file_exists($controllerFile)) {
    require_once $controllerFile;

    // On construit le nom de la classe du contrôleur (ex: 'user' -> 'UserController')
    $className = ucfirst($controllerName) . 'Controller';

    // On vérifie si la classe existe dans le fichier chargé
    if (class_exists($className)) {
        
        // On instancie le contrôleur.
        // Avec la nouvelle architecture, on n'a plus besoin de lui passer $db.
       $controller = new $className($db);

        // On vérifie si la méthode (l'action) existe dans l'objet contrôleur
        if (method_exists($controller, $actionName)) {
            // Si tout est bon, on appelle la méthode demandée
            $controller->$actionName();
        } else {
            // Erreur si l'action n'existe pas
            http_response_code(404);
            echo "Erreur 404 : L'action '{$actionName}' n'existe pas dans le contrôleur '{$className}'.";
        }
    } else {
        // Erreur si la classe n'est pas trouvée
        http_response_code(404);
        echo "Erreur 404 : La classe du contrôleur '{$className}' n'a pas été trouvée.";
    }
} else {
    // Erreur si le fichier du contrôleur n'est pas trouvé
    http_response_code(404);
    echo "Erreur 404 : Le contrôleur '{$controllerName}' n'existe pas.";
}