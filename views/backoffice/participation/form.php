<?php 
require_once '../views/backoffice/layout/header.php';

// Détermine si on est en mode "modification" ou "ajout"
$isUpdate = isset($participation);
$formAction = $isUpdate ? 'index.php?controller=participation&action=update' : 'index.php?controller=participation&action=add';
$pageTitle = $isUpdate ? 'Modifier la Participation' : 'Ajouter une Participation';
$submitButtonText = $isUpdate ? 'Mettre à jour' : 'Enregistrer';
?>

<div class="form-card">
    <h1><?= $pageTitle ?></h1>
    <a href="index.php?controller=participation&action=list">Retour à la liste</a>
    
    <form action="<?= $formAction ?>" method="POST" style="margin-top: 20px;">
        
        <?php if ($isUpdate): ?>
            <input type="hidden" name="id_participation" value="<?= $participation['id_participation'] ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="id_user">Participant :</label>
            <select id="id_user" name="id_user" class="form-control" required>
                <option value="">-- Choisir un participant --</option>
                <?php foreach ($users as $user): ?>
                    <option value="<?= $user['id_user'] ?>" 
                        <?= ($isUpdate && $participation['id_user'] == $user['id_user']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="id_event">Événement :</label>
            <select id="id_event" name="id_event" class="form-control" required>
                <option value="">-- Choisir un événement --</option>
                <?php foreach ($events as $event): ?>
                    <option value="<?= $event['id_event'] ?>" 
                        <?= ($isUpdate && $participation['id_event'] == $event['id_event']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($event['titre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="nombre_places">Nombre de places :</label>
            <input type="number" id="nombre_places" name="nombre_places" class="form-control" required min="1" value="<?= $isUpdate ? htmlspecialchars($participation['nombre_places']) : '1' ?>">
        </div>
        
        <button type="submit" class="btn btn-submit"><?= $submitButtonText ?></button>
    </form>
</div>

<?php require_once '../views/backoffice/layout/footer.php'; ?>