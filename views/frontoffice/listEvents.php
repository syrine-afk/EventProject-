<?php
// On inclut le header commun à tout le front-office
require_once '../views/frontoffice/layout/header.php';

// On récupère et efface le message flash s'il existe session securiter tantque sans login identification il n apas l acces
$message = $_SESSION['message'] ?? null;
unset($_SESSION['message']);
?>

<h1 class="page-title">Nos Événements à Venir</h1>
<form method="get" action="index.php" class="search-form">
    <input type="hidden" name="controller" value="front">
    <input type="hidden" name="action" value="search">
    <input type="text" name="q" placeholder="Rechercher un événement..." 
           value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
    <button type="submit">Rechercher</button>
</form>       
<?php if ($message): ?>
    <div class="flash-message">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<?php if (empty($events)): ?>
    <div class="welcome-card" style="text-align: center;">
        <h2>Aucun événement à venir pour le moment.</h2>
        <p>Revenez bientôt pour découvrir nos prochaines activités !</p>
    </div>
<?php else: ?>
    <div class="event-grid">
        <?php foreach ($events as $event): ?>
            <div class="event-card">
                <div class="event-card-content">
                    <h2><?= htmlspecialchars($event['titre']) ?></h2>
                    
                    <div class="info">
                        <div class="info-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                            <span><?= date('d/m/Y à H:i', strtotime($event['date_event'])) ?></span>
                        </div>
                        <div class="info-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <span><?= htmlspecialchars($event['lieu']) ?></span>
                        </div>
                        <div class="info-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            <span><strong><?= htmlspecialchars($event['places_disponibles']) ?></strong> places restantes</span>
                        </div>
                    </div>

                    <p class="description"><?= nl2br(htmlspecialchars($event['description'])) ?></p>
                </div>
                
                <div class="event-card-footer">
                    <?php if ($event['places_disponibles'] > 0): ?>
                        <a href="index.php?controller=front&action=participate&id=<?= $event['id_event'] ?>" class="btn-participate">Participer</a>
                    <?php else: ?>
                        <p class="event-full">COMPLET</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php
// On inclut le footer commun
require_once '../views/frontoffice/layout/footer.php';
?>