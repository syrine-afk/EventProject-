<?php 
require_once '../views/frontoffice/layout/header.php';
?>

<div class="form-card">
    <div class="form-header">
        <h1 class="form-title">Confirmer votre participation</h1>
        <h2 class="form-subtitle"><?= htmlspecialchars($event['titre']) ?></h2>
    </div>
    
    <div class="info-box">
        Il reste <strong><?= htmlspecialchars($event['places_disponibles']) ?></strong> place(s) disponible(s).
    </div>

    <form action="index.php?controller=front&action=participate" method="POST"> 
        <input type="hidden" name="id_event" value="<?= $event['id_event'] ?>">

        <div class="form-group">
            <label for="nom">Participant (connecté en tant que) :</label>
            <input type="text" id="nom" name="nom" class="form-control" 
                   required value="<?= htmlspecialchars($_SESSION['user']['nom']) ?>" readonly>
        </div>
        
        <div class="form-group">
            <label for="nombre_places">Combien de places souhaitez-vous réserver ?</label>
            <input type="number" id="nombre_places" name="nombre_places" class="form-control" 
                   required value="1" min="1" max="<?= htmlspecialchars($event['places_disponibles']) ?>">
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                Confirmer ma participation
            </button>
            <a href="index.php?controller=front&action=listEvents" class="cancel-link">Annuler et retourner à la liste</a>
        </div>
    </form>
</div>

<?php 
require_once '../views/frontoffice/layout/footer.php'; 
?>