<?php require_once '../views/backoffice/layout/header.php'; ?>

    <!-- Le contenu de la page commence ici -->
    <h1>Tableau de Bord</h1>
    <p>Bienvenue sur le panneau d'administration de votre plateforme d'événements.</p>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Utilisateurs</h3>
            <p><?= $stats['totalUsers'] ?></p>
        </div>
        <div class="stat-card">
            <h3>Total Événements</h3>
            <p><?= $stats['totalEvents'] ?></p>
        </div>
        <div class="stat-card">
            <h3>Total Participations</h3>
            <p><?= $stats['totalParticipations'] ?></p>
        </div>
    </div>
    <!-- Le contenu de la page se termine ici -->

<?php require_once '../views/backoffice/layout/footer.php'; ?>