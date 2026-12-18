<?php
session_start();
require_once __DIR__ . '/dao/utilisateur_dao.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {  //Vérifie que l'utilisateur a bien cliquer sur "se connecter"
    $identifiant = '';
    if (isset($_POST['identifiant'])) {
        $identifiant = $_POST['identifiant'];
    }

    $mdp = '';
    if (isset($_POST['mdp'])) {
        $mdp = $_POST['mdp'];
    }

    if ($identifiant === '' || $mdp === '') {
        $_SESSION['login_erreur'] = 'Veuillez remplir tous les champs.';
        $_SESSION['login_identifiant'] = $identifiant;
        header('Location: login.php');
        exit;
    }

    $utilisateur = trouverUtilisateurParIdentifiant($identifiant);

    if ($utilisateur !== null && password_verify($mdp, $utilisateur['mdp'])) {
        $_SESSION['user_id'] = $utilisateur['id_utilisateur'];
        $_SESSION['identifiant'] = $utilisateur['identifiant'];

        header('Location: index.php');
        exit;
    }

    $_SESSION['login_erreur'] = 'Identifiant ou mot de passe incorrect.';
    $_SESSION['login_identifiant'] = $identifiant;
    header('Location: login.php');
    exit;
}

$erreur = '';
if (isset($_SESSION['login_erreur'])) {
    $erreur = $_SESSION['login_erreur'];
    unset($_SESSION['login_erreur']);
}

$succes = '';
if (isset($_SESSION['login_succes'])) {
    $succes = $_SESSION['login_succes'];
    unset($_SESSION['login_succes']);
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
    <title>Connexion — Gestion Équipe Basket</title>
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
                <p class="eyebrow">Authentification</p>
                <h1>Espace Entraîneur</h1>
                <p class="auth-subtitle">Connectez-vous pour gérer l'équipe et les feuilles de match.</p>
            </div>

            <div class="auth-body">
                <?php if ($succes !== ''): ?>
                    <p class="message succes"><?php echo htmlspecialchars($succes); ?></p>
                <?php endif; ?>

                <?php if ($erreur !== ''): ?>
                    <p class="message erreur"><?php echo htmlspecialchars($erreur); ?></p>
                <?php endif; ?>

                <form method="post" action="login.php" class="auth-form">
                    <div class="form-group">
                        <label for="identifiant">Identifiant</label>
                        <input type="text" id="identifiant" name="identifiant" required
                               value="<?php echo htmlspecialchars($ancienIdentifiant); ?>">
                    </div>
                    <div class="form-group">
                        <label for="mdp">Mot de passe</label>
                        <input type="password" id="mdp" name="mdp" required>
                    </div>
                    <button type="submit" class="btn-primary">Se connecter</button>
                </form>

                <div class="auth-footer-link">
                    <p>Si vous n'avez pas de compte, veuillez en créer un :</p>
                    <a class="btn-secondary-link" href="register.php">Créer un compte</a>

                    <p>Si vous avez oublié votre mot de passe, cliquez ci-dessous :</p>
                    <a class="btn-secondary-link" href="mdpOublier.php">Mot de passe oublié</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <p>Gestion Équipe Basket — Espace entraîneur</p>
    </footer>
</body>
</html>