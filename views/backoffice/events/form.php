<?php
require_once '../views/backoffice/layout/header.php';

$isUpdate = isset($event);
$formAction = $isUpdate ? 'index.php?controller=event&action=update' : 'index.php?controller=event&action=add';
$pageTitle = $isUpdate ? 'Modifier l\'Événement' : 'Ajouter un Événement';
$submitButtonText = $isUpdate ? 'Mettre à jour' : 'Enregistrer';
?>

<main class="main-content">
    <div class="form-card">
        <h1><?= $pageTitle ?></h1>
        <a href="index.php?controller=event&action=list">Retour à la liste</a>

        <form action="<?= $formAction ?>" method="POST" style="margin-top: 20px;">
            <?php if ($isUpdate): ?>
                <input type="hidden" name="id_event" value="<?= $event['id_event'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="titre">Titre :</label>
                <input type="text" id="titre" name="titre" class="form-control" required value="<?= $isUpdate ? htmlspecialchars($event['titre']) : '' ?>">
            </div>
            
            <div class="form-group">
                <label for="description">Description :</label>
                <textarea id="description" name="description" class="form-control" rows="4"><?= $isUpdate ? htmlspecialchars($event['description']) : '' ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="date_event">Date et Heure :</label>
                <input type="datetime-local" id="date_event" name="date_event" class="form-control" required value="<?= $isUpdate ? date('Y-m-d\TH:i', strtotime($event['date_event'])) : '' ?>">
            </div>
            
            <div class="form-group">
                <label for="lieu">Lieu :</label>
                <input type="text" id="lieu" name="lieu" class="form-control" required value="<?= $isUpdate ? htmlspecialchars($event['lieu']) : '' ?>">
            </div>
            
            <div class="form-group">
                <label for="capacite_max">Capacité maximale :</label>
                <input type="number" id="capacite_max" name="capacite_max" class="form-control" required value="<?= $isUpdate ? htmlspecialchars($event['capacite_max']) : '' ?>">
            </div>
            
            <div class="form-group">
                <label for="id_organisateur">Organisateur :</label>
                <select id="id_organisateur" name="id_organisateur" class="form-control" required>
                    <option value="">-- Choisir un organisateur --</option>
                    <?php foreach ($organizers as $organizer): ?>
                        <option value="<?= $organizer['id_user'] ?>" <?= ($isUpdate && $event['id_organisateur'] == $organizer['id_user']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($organizer['prenom'] . ' ' . $organizer['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit" class="btn btn-submit"><?= $submitButtonText ?></button>
        </form>
    </div>
</main>

