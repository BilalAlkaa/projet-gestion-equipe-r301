<?php
session_start();
require_once __DIR__ . '/dao/utilisateur_dao.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = '';
    if (!empty($_POST['identifiant'])) {
        $identifiant = $_POST['identifiant'];
    }

    $mdp = '';
    if (!empty($_POST['mdp'])) {
        $mdp = $_POST['mdp'];
    }

    $mdpConfirm = '';
    if (!empty($_POST['mdp_confirm'])) {
        $mdpConfirm = $_POST['mdp_confirm'];
    }

    if ($identifiant === '' || $mdp === '' || $mdpConfirm === '') {
        $_SESSION['register_erreur'] = 'Veuillez remplir tous les champs.';
        $_SESSION['register_identifiant'] = $identifiant;
        header('Location: register.php');
        exit;
    }

    if ($mdp !== $mdpConfirm) {
        $_SESSION['register_erreur'] = 'Les deux mots de passe ne correspondent pas.';
        $_SESSION['register_identifiant'] = $identifiant;
        header('Location: register.php');
        exit;
    }

    $existant = trouverUtilisateurParIdentifiant($identifiant);
    if ($existant !== null) {
        $_SESSION['register_erreur'] = 'Cet identifiant est déjà utilisé.';
        $_SESSION['register_identifiant'] = $identifiant;
        header('Location: register.php');
        exit;
    }

    $mdpHache = password_hash($mdp, PASSWORD_DEFAULT);
    $ok = creerUtilisateur($identifiant, $mdpHache);

    if ($ok) {
        $_SESSION['login_succes'] = 'Compte créé avec succès. Vous pouvez vous connecter.';
        $_SESSION['login_identifiant'] = $identifiant;
        header('Location: login.php');
        exit;
    }

    $_SESSION['register_erreur'] = 'Erreur lors de la création du compte.';
    $_SESSION['register_identifiant'] = $identifiant;
    header('Location: register.php');
    exit;
}

$erreur = '';
if (!empty($_SESSION['register_erreur'])) {
    $erreur = $_SESSION['register_erreur'];
    unset($_SESSION['register_erreur']);
}

$ancienIdentifiant = '';
if (!empty($_SESSION['register_identifiant'])) {
    $ancienIdentifiant = $_SESSION['register_identifiant'];
    unset($_SESSION['register_identifiant']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte — Gestion Équipe Basket</title>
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
                <p class="eyebrow">Inscription</p>
                <h1>Créer un compte</h1>
                <p class="auth-subtitle">Ouvrez votre accès entraîneur pour gérer votre effectif.</p>
            </div>

            <div class="auth-body">
                <?php if ($erreur !== ''): ?>
                    <p class="message erreur"><?php echo htmlspecialchars($erreur); ?></p>
                <?php endif; ?>

                <form method="post" action="register.php" class="auth-form">
                    <div class="form-group">
                        <label for="identifiant">Identifiant</label>
                        <input type="text" id="identifiant" name="identifiant" required
                               value="<?php echo htmlspecialchars($ancienIdentifiant); ?>">
                    </div>
                    <div class="form-group">
                        <label for="mdp">Mot de passe</label>
                        <input type="password" id="mdp" name="mdp" required>
                    </div>
                    <div class="form-group">
                        <label for="mdp_confirm">Confirmer le mot de passe</label>
                        <input type="password" id="mdp_confirm" name="mdp_confirm" required>
                    </div>
                    <button type="submit" class="btn-primary">Créer le compte</button>
                </form>

                <div class="auth-footer-link">
                    <p>Vous avez déjà un compte ?</p>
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