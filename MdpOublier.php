<?php
session_start();

require_once __DIR__ . '/dao/utilisateur_dao.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = '';
    if (isset($_POST['identifiant'])) {
        $identifiant = $_POST['identifiant'];
    }

    $newmdp = '';
    if (isset($_POST['newmdp'])) {
        $newmdp = $_POST['newmdp'];
    }

    $mdpConfirm = '';
    if (isset($_POST['mdp_confirm'])) {
        $mdpConfirm = $_POST['mdp_confirm'];
    }
    if ($identifiant === '' || $newmdp === '' || $mdpConfirm === '') {
        $_SESSION['login_erreur'] = 'Veuillez remplir tous les champs.';
        $_SESSION['login_identifiant'] = $identifiant;
        header('Location: mdpOublier.php');
        exit;
    }

    if ($newmdp !== $mdpConfirm) {
        $_SESSION['login_erreur'] = 'Les deux mots de passe ne correspondent pas.';
        $_SESSION['login_identifiant'] = $identifiant;
        header('Location: mdpOublier.php');
        exit;
    }

    if (modifierMotDePasse($identifiant, $newmdp)) {
        $_SESSION['login_succes'] = 'Mot de passe modifié. Vous pouvez vous connecter.';
        header('Location: login.php');
        exit;
    }

    $_SESSION['login_erreur'] = 'Identifiant introuvable.';
    $_SESSION['login_identifiant'] = $identifiant;
    header('Location: mdpOublier.php');
    exit;
}

$erreur = '';
if (isset($_SESSION['login_erreur'])) {
    $erreur = $_SESSION['login_erreur'];
    unset($_SESSION['login_erreur']);
}

$ancienIdentifiant = '';
if (isset($_SESSION['login_identifiant'])) {
    $ancienIdentifiant = $_SESSION['login_identifiant'];
    unset($_SESSION['login_identifiant']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié — Gestion Équipe Basket</title>
    <link rel="stylesheet" href="pageCSS/StyleAuth.css">
</head>
<body>
    <header class="auth-topbar">
        <div class="auth-topbar-inner">
            <span class="brand-badge" aria-hidden="true">🏀</span>
            <span class="auth-topbar-title">Gestion Équipe Basket</span>
        </div>
    </header>

    <main class="auth-wrapper">
        <section class="auth-card">
            <div class="auth-header">
                <p class="eyebrow">Récupération de compte</p>
                <h1>Mot de passe oublié</h1>
                <p class="auth-subtitle">Saisissez votre identifiant pour réinitialiser votre accès entraîneur.</p>
            </div>

            <div class="auth-body">
                <?php if ($erreur !== ''): ?>
                    <p class="message erreur"><?php echo htmlspecialchars($erreur); ?></p>
                <?php endif; ?>

                <form method="post" action="mdpOublier.php" class="auth-form">
                    <div class="form-group">
                        <label for="identifiant">Identifiant</label>
                        <input type="text" id="identifiant" name="identifiant" required
                               value="<?php echo htmlspecialchars($ancienIdentifiant); ?>">
                    </div>
                    <div class="form-group">
                        <label for="newmdp">Nouveau mot de passe</label>
                        <input type="password" id="newmdp" name="newmdp" required>
                    </div>
                    <div class="form-group">
                        <label for="mdp_confirm">Confirmer le mot de passe</label>
                        <input type="password" id="mdp_confirm" name="mdp_confirm" required>
                    </div>
                    <button type="submit" class="btn-primary">Continuer</button>
                </form>

                <div class="auth-footer-link">
                    <p>Vous vous souvenez de vos accès ?</p>
                    <a class="btn-secondary-link" href="login.php">Retour à la connexion</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <p>Gestion Équipe Basket — Espace entraîneur</p>
    </footer>
</body>
</html>