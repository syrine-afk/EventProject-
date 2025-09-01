<?php
// views/frontoffice/layout/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// GARDE DE SÉCURITÉ :
// Si l'utilisateur n'est pas connecté OU si son rôle n'est PAS 'participant',
// on le redirige vers la page de connexion.
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'participant') {
    header('Location: index.php?controller=auth&action=login');
    exit;
}

// Détermine la page active pour le style du menu
$current_action = $_GET['action'] ?? 'home';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Plateforme d'Événements</title>
    <!-- CORRECTION : Lier le BON fichier CSS pour le front-office -->
    <link rel="stylesheet" href="css/frontoffice.css">
</head>
<body>
    <nav class="navbar">
        <a href="index.php?controller=front&action=home" class="brand">EventPlatform</a>
        
        <div class="navbar-links">
            <a href="index.php?controller=front&action=home" class="<?= $current_action === 'home' ? 'active' : '' ?>">Accueil</a>
            <a href="index.php?controller=front&action=listEvents" class="<?= $current_action === 'listEvents' ? 'active' : '' ?>">Événements</a>
        </div>

        <div class="user-info">
            <strong><?= htmlspecialchars($_SESSION['user']['nom']) ?></strong>
            <a href="index.php?controller=auth&action=logout">Déconnexion</a>
        </div>
    </nav>
    
    <div class="main-container"> <!-- Conteneur principal pour le contenu -->