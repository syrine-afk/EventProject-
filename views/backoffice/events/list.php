<?php
require_once '../views/backoffice/layout/header.php';
?>

<main class="main-content">
    <div class="page-header">
        <h1>Liste des Événements</h1>
        <a href="index.php?controller=event&action=add" class="btn btn-add">Ajouter un événement</a>
    </div>

    <table class="content-table">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Date</th>
                <th>Lieu</th>
                <th>Organisateur</th>
                <th>Capacité</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($events as $event): ?>
            <tr>
                <td><?= htmlspecialchars($event['titre']) ?></td>
                <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($event['date_event']))) ?></td>
                <td><?= htmlspecialchars($event['lieu']) ?></td>
                <td><?= htmlspecialchars($event['prenom'] . ' ' . $event['nom']) ?></td>
                <td><?= htmlspecialchars($event['capacite_max']) ?></td>
                <td class="action-links">
                    <a href="index.php?controller=event&action=update&id=<?= $event['id_event'] ?>">Modifier</a>
                    <a href="index.php?controller=event&action=delete&id=<?= $event['id_event'] ?>" onclick="return confirm('Êtes-vous sûr ?');">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

