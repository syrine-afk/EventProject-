<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - EventPlatform</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <main class="container">
        <div class="form-card" style="max-width: 500px;">
            <h1>Inscription</h1>
            
            <?php if (isset($error)): ?>
                <p style="color: red;"><?= $error ?></p>
            <?php endif; ?>

            <form action="index.php?controller=auth&action=saveuser" method="POST" style="margin-top: 20px;">
                <div class="form-group">
                    <label for="nom">Nom :</label>
                    <input type="text" id="nom" name="nom" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="prenom">Prénom :</label>
                    <input type="text" id="prenom" name="prenom" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email :</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe :</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="role">Rôle :</label>
                    <select id="role" name="role" class="form-control">
                        <option value="participant" selected>Participant</option>
                        <option value="organisateur">Organisateur</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-submit">S'inscrire</button>
            </form>
            
            <p style="text-align: center; margin-top: 20px;">
                Déjà un compte ? <a href="index.php?controller=auth&action=login">Connectez-vous</a>
            </p>
        </div>
    </main>
</body>
</html>
