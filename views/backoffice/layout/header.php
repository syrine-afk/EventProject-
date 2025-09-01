<?php
// GARDE DE SÉCURITÉ POUR TOUT LE BACK-OFFICE
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si l'utilisateur n'est pas connecté OU n'est pas admin/organisateur, on le renvoie à la page de connexion
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] !== 'admin' && $_SESSION['user']['role'] !== 'organisateur')) {
    header('Location: index.php?controller=auth&action=login');
    exit;
}

// Détermine la page active pour le style du menu
$current_controller = $_GET['controller'] ?? 'dashboard';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Back-Office - Plateforme d'Événements</title>
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="css/backoffice.css">
</head>
<body class="with-sidebar">
    <aside class="sidebar">
        <div class="brand">
            <span class="brand-logo">E</span>
            <span class="brand-text">Events</span>
        </div>

        <nav class="menu">
            <a href="index.php?controller=backOffice" class="item <?= $current_controller === 'backOffice' ? 'active' : '' ?>">
                <svg class="icon" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8v-10h-8v10zm0-18v6h8V3h-8z"/></svg>
                <span>statistique</span>
            </a>
            <a href="index.php?controller=user&action=list" class="item <?= $current_controller === 'user' ? 'active' : '' ?>">
                <svg class="icon" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 3-1.34 3-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V20h14v-3.5C15 14.17 10.33 13 8 13zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.98 1.97 3.45V20h6v-3.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                <span>Utilisateurs</span>
            </a>
            <a href="index.php?controller=event&action=list" class="item <?= $current_controller === 'event' ? 'active' : '' ?>">
                <svg class="icon" viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5C3.9 4 3 4.9 3 6v13c0 1.1.9 2 2 2h14a2 2 0 0 0 2-2V6c0-1.1-.9-2-2-2zm0 15H5V10h14v9zm0-11H5V6h14v2z"/></svg>
                <span>Événements</span>
            </a>
            <a href="index.php?controller=participation&action=list" class="item <?= $current_controller === 'participation' ? 'active' : '' ?>">
                <svg class="icon" viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5C3.9 4 3 4.9 3 6v13c0 1.1.9 2 2 2h14a2 2 0 0 0 2-2V6c0-1.1-.9-2-2-2zm0 15H5V10h14v9zm0-11H5V6h14v2z"/></svg>
                <span>participations</span>
            </a>
        </nav>

        <div class="logout">
            <a href="index.php?controller=auth&action=logout" class="btn-logout">
                <svg class="icon" viewBox="0 0 24 24"><path d="M10 17l1.41-1.41L8.83 13H21v-2H8.83l2.58-2.59L10 7l-5 5 5 5zM4 19h6v2H4a2 2 0 0 1-2-2V5c0-1.1.9-2 2-2h6v2H4v14z"/></svg>
                <span>Déconnexion</span>
            </a>
        </div>
    </aside>