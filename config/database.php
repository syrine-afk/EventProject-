<?php

// Fichier de configuration pour la base de données

// Paramètres de connexion
define('DB_HOST', 'localhost');      // Souvent 'localhost' ou '127.0.0.1'
define('DB_NAME', 'db_event');       // Le nom de votre base de données
define('DB_USER', 'root');           // L'utilisateur de la BDD (par défaut 'root' sur XAMPP)
define('DB_PASS', '');               // Le mot de passe (par défaut vide sur XAMPP)

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8';
        
        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS);
            // Configurer PDO pour qu'il lance des exceptions en cas d'erreur
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Configurer le mode de récupération par défaut en tableau associatif
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // En cas d'échec de la connexion, on arrête tout et on affiche l'erreur.
            die('Erreur de connexion à la base de données : ' . $e->getMessage());
        }
    }

    // Le Singleton Pattern : garantit qu'il n'y a qu'une seule instance de la connexion
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // Méthode pour obtenir la connexion PDO
    public function getConnection() {
        return $this->pdo;
    }
}