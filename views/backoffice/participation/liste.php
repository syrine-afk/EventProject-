<?php require_once '../views/backoffice/layout/header.php'; ?>

<div class="page-header">
    <h1>Liste des Participations</h1>
    <a href="index.php?controller=participation&action=add" class="btn btn-add">Ajouter une participation</a>
</div>

<table class="content-table">
    <thead>
        <tr>
            <th>Participant</th>
            <th>Événement</th>
            <th>Places Réservées</th>
            <th>Date de Réservation</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($participations as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['user_nom_complet']) ?></td>
            <td><?= htmlspecialchars($p['event_titre']) ?></td>
            <td><?= htmlspecialchars($p['nombre_places']) ?></td>
            <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($p['date_reservation']))) ?></td>
            <td class="action-links">
                <a href="index.php?controller=participation&action=update&id=<?= $p['id_participation'] ?>">Modifier</a>
                <a href="index.php?controller=participation&action=delete&id=<?= $p['id_participation'] ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette participation ?');">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../views/backoffice/layout/footer.php'; ?>