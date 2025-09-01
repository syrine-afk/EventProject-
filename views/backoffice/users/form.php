<?php 
require_once '../views/backoffice/layout/header.php';

$isUpdate = isset($user);
$formAction = $isUpdate ? 'index.php?controller=user&action=update' : 'index.php?controller=user&action=add';
$pageTitle = $isUpdate ? 'Modifier l\'Utilisateur' : 'Ajouter un Utilisateur';
$submitButtonText = $isUpdate ? 'Mettre à jour' : 'Enregistrer';
?>

<div class="form-card">
    <h1><?= $pageTitle ?></h1>
    <a href="index.php?controller=user&action=list">Retour à la liste</a>
    
    <form action="<?= $formAction ?>" method="POST" style="margin-top: 20px;">
        
        <?php if ($isUpdate): ?>
            <input type="hidden" name="id_user" value="<?= $user['id_user'] ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" class="form-control" required value="<?= $isUpdate ? htmlspecialchars($user['nom']) : '' ?>">
        </div>
        
        <div class="form-group">
            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" class="form-control" required value="<?= $isUpdate ? htmlspecialchars($user['prenom']) : '' ?>">
        </div>
        
        <div class="form-group">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" class="form-control" required value="<?= $isUpdate ? htmlspecialchars($user['email']) : '' ?>">
        </div>
        
        <div class="form-group">
            <label for="mot_de_passe">Mot de passe :</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control" <?= !$isUpdate ? 'required' : '' ?> placeholder="<?= $isUpdate ? 'Laisser vide pour ne pas changer' : '' ?>">
        </div>
        
        <div class="form-group">
            <label for="role">Rôle :</label>
            <select id="role" name="role" class="form-control">
                <option value="participant" <?= ($isUpdate && $user['role'] == 'participant') ? 'selected' : '' ?>>Participant</option>
                <option value="organisateur" <?= ($isUpdate && $user['role'] == 'organisateur') ? 'selected' : '' ?>>Organisateur</option>
                <option value="admin" <?= ($isUpdate && $user['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-submit"><?= $submitButtonText ?></button>
    </form>
</div>

<?php require_once '../views/backoffice/layout/footer.php'; ?>