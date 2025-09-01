<?php require_once '../views/backoffice/layout/header.php'; ?>

<div class="page-header">
    <h1>Liste des Utilisateurs</h1>
    <a href="index.php?controller=user&action=add" class="btn btn-add">Ajouter un utilisateur</a>
</div>

<table class="content-table">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Rôle</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= htmlspecialchars($user['nom']) ?></td>
            <td><?= htmlspecialchars($user['prenom']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><?= htmlspecialchars($user['role']) ?></td>
            <td class="action-links">
                <a href="index.php?controller=user&action=update&id=<?= $user['id_user'] ?>">Modifier</a>
                <a href="index.php?controller=user&action=delete&id=<?= $user['id_user'] ?>" onclick="return confirm('Êtes-vous sûr ?');">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../views/backoffice/layout/footer.php'; ?>