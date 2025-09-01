Ce projet est une application web de gestion d'événements développée en PHP natif avec une architecture MVC (Modèle-Vue-Contrôleur) simple. Elle permet aux utilisateurs de parcourir les événements à venir, de s'y inscrire, tandis que les administrateurs peuvent gérer (ajouter, modifier, supprimer) les événements et les utilisateurs.

## Fonctionnalités

### Côté Front-Office (Utilisateur)
*   **Liste des événements à venir :** Affichage de tous les événements disponibles avec les détails (titre, date, lieu, places restantes).
*   **Recherche d'événements :** Possibilité de rechercher des événements par titre.
*   **Participation aux événements :** Les utilisateurs connectés peuvent s'inscrire à un événement en spécifiant le nombre de places. Le système gère la disponibilité des places.
*   **Authentification :** Inscription et connexion/déconnexion des utilisateurs.

### Côté Back-Office (Administrateur)
*   **Gestion des événements :**
    *   Ajouter de nouveaux événements (titre, description, date, lieu, capacité maximale, organisateur).
    *   Modifier les détails des événements existants.
    *   Supprimer des événements.
*   **Gestion des utilisateurs :**
    *   Visualiser la liste des utilisateurs.
    *   Modifier les rôles des utilisateurs (par exemple, promouvoir un utilisateur en organisateur).
    *   Supprimer des utilisateurs.
*   **Tableau de bord administrateur :** Vue d'ensemble des statistiques clés (nombre d'événements, d'utilisateurs, etc.).

## Technologies Utilisées

*   **Backend :** PHP 8.x
*   **Base de données :** MySQL (via PDO pour la connexion et les requêtes)
*   **Frontend :** HTML5, CSS3
*   **Architecture :** MVC (Modèle-Vue-Contrôleur)
*   **Gestion de dépendances (potentiel) :** Composer (pour d'éventuelles librairies futures, non utilisé intensivement ici)

## Prérequis

Avant de commencer, assurez-vous d'avoir les éléments suivants installés sur votre machine :

*   **Serveur Web :** Apache ou Nginx
*   **PHP :** Version 8.0 ou supérieure
*   **MySQL :** Version 5.7 ou supérieure
*   **Composer :** (Facultatif, mais recommandé pour la gestion des dépendances si le projet évolue)

## Installation

Suivez ces étapes pour mettre en place le projet localement :

1.  **Cloner le dépôt GitHub :**
    ```bash
    git clone https://github.com/votre-utilisateur/votre-repo.git
    cd votre-repo
    ```

2.  **Configuration de la base de données :**
    *   Créez une base de données MySQL vide pour le projet (par exemple, `events_db`).
    *   Importez le fichier `database.sql` (qui contient la structure des tables et des données de test) dans votre nouvelle base de données.
        Vous pouvez le faire via phpMyAdmin ou la ligne de commande :
        ```bash
        mysql -u votre_utilisateur_mysql -p votre_base_de_donnees < database.sql
        ```
    *   **Créez un fichier `config.php`** (ou `database.php` selon votre convention) dans le répertoire `config/` (ou équivalent) avec vos identifiants de connexion à la base de données. Voici un exemple :
        ```php
        <?php
        // config/database.php
        define('DB_HOST', 'localhost');
        define('DB_NAME', 'events_db'); // Remplacez par le nom de votre BDD
        define('DB_USER', 'root'); // Remplacez par votre utilisateur MySQL
        define('DB_PASS', ''); // Remplacez par votre mot de passe MySQL
        ```

3.  **Configuration du serveur web :**
    *   Configurez votre serveur web (Apache ou Nginx) pour pointer le répertoire racine du projet (souvent le répertoire `public/`) comme document root.
    *   Assurez-vous que les réécritures d'URL (mod_rewrite pour Apache) sont activées pour que l'architecture MVC fonctionne correctement.

    **Exemple pour Apache (.htaccess dans le répertoire `public/`) :**
    ```apache
    <IfModule mod_rewrite.c>
        RewriteEngine On
        RewriteBase /votre-repo/public/ # Adaptez ce chemin à votre configuration
        RewriteCond %{REQUEST_FILENAME} !-f
        RewriteCond %{REQUEST_FILENAME} !-d
        RewriteRule ^ index.php [QSA,L]
    </IfModule>
    ```

4.  **Accéder à l'application :**
    Ouvrez votre navigateur et accédez à l'URL configurée pour votre projet (par exemple, `http://localhost/votre-repo/public/` ou `http://events.test` si vous utilisez des hôtes virtuels).

## Utilisation

### Comptes par défaut (après importation de `database.sql`) :

*   **Administrateur :**
    *   Email : `admin@example.com`
    *   Mot de passe : `password` (à changer immédiatement en production !)
*   **Organisateur :**
    *   Email : `organizer@example.com`
    *   Mot de passe : `password`
*   **Utilisateur standard :**
    *   Email : `user@example.com`
    *   Mot de passe : `password`

## Structure du Projet
