<?php
// views/frontoffice/home.php
require_once '../views/frontoffice/layout/header.php';

// Vous pouvez rendre ces données dynamiques plus tard en les récupérant depuis le controller
$upcomingEventsCount = 12; // Exemple
$totalParticipants = 345;  // Exemple
?>

<div class="welcome-card">
    <h1 class="welcome-title">Bienvenue, <?= htmlspecialchars(explode(' ', $_SESSION['user']['nom'])[0]) ?> !</h1>
    <p class="welcome-text">Nous sommes ravis de vous revoir. Explorez les derniers événements et trouvez votre prochaine aventure.</p>
</div>

<div class="stats-container">
    <div class="stat-card">
        <div class="stat-value"><?= $upcomingEventsCount ?></div>
        <div class="stat-label">Événements à Venir</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">Mes Inscriptions</div>
        <div class="stat-label">(Bientôt disponible)</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= $totalParticipants ?>+</div>
        <div class="stat-label">Participants Actifs</div>
    </div>
</div>

<div class="quick-links">
    <a href="index.php?controller=front&action=listEvents" class="btn-main-action">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
        Voir tous les événements
    </a>
</div>

<?php
// N'oubliez pas d'inclure le footer
require_once '../views/frontoffice/layout/footer.php'; 
?>