<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <!-- On peut réutiliser le CSS du backoffice pour un style cohérent -->
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <main class="container">
        <div class="form-card" style="max-width: 450px;">
            <h1>Connexion</h1>
            
            <?php if (isset($error)): ?>
                <p style="color: red;"><?= $error ?></p>
            <?php endif; ?>

            <form action="index.php?controller=auth&action=login" method="POST" style="margin-top: 20px;"> 
                <div class="form-group">
                    <label for="emaill">Email :</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe :</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-submit">Se connecter</button>
            </form>
            <!-- Optionnel : Lien pour créer un compte -->
             <p style="text-align: center; margin-top: 20px;">
                Pas encore de compte ? <a href="index.php?controller=auth&action=register">Inscrivez-vous</a>
            </p>
        </div>
    </main>
</body>
</html>