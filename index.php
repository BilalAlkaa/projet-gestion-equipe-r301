<?php
require_once __DIR__ . '/includes/auth_check.php';

$identifiant = '';
if (isset($_SESSION['identifiant'])) {
    $identifiant = $_SESSION['identifiant'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil — Gestion Équipe Basket</title>
    <link rel="stylesheet" href="pageCSS/StyleIndex.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <div class="brand">
                <span class="brand-badge" aria-hidden="true">🏀</span>
                <h1>Gestion Équipe Basket</h1>
            </div>
            <nav class="main-nav">
                <a href="index.php" class="active">Accueil</a>
                <a href="indexjoueur.php">Joueurs</a>
                <a href="rencontres.php">Matchs</a>
                <a href="feuille_match.php">Feuilles de match</a>
                <a href="statistiques.php">Statistiques</a>
                <a href="logout.php" class="nav-logout">Déconnexion</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="welcome-banner">
            <div>
                <p class="eyebrow">Tableau de bord coach</p>
                <h2>Bienvenue, <?php echo htmlspecialchars($identifiant); ?></h2>
                <p class="subtitle">Pilotez votre effectif, vos rencontres, vos compositions et le suivi des performances.</p>
            </div>
        </section>

        <section aria-label="Actions principales">
            <h3 class="section-title">Accès rapide</h3>
            <div class="cards-grid">
                <a href="indexjoueur.php" class="action-card">
                    <span class="card-icon" aria-hidden="true">👥</span>
                    <h4>Joueurs</h4>
                    <p>Gérer l'effectif, les profils et les évaluations des joueurs.</p>
                    <span class="card-link">Ouvrir →</span>
                </a>

                <a href="rencontres.php" class="action-card">
                    <span class="card-icon" aria-hidden="true">📅</span>
                    <h4>Matchs</h4>
                    <p>Gérer le calendrier des rencontres, lieux et résultats.</p>
                    <span class="card-link">Ouvrir →</span>
                </a>

                <a href="feuille_match.php" class="action-card">
                    <span class="card-icon" aria-hidden="true">📋</span>
                    <h4>Feuilles de match</h4>
                    <p>Constituer les groupes convoqués et le cinq de départ.</p>
                    <span class="card-link">Ouvrir →</span>
                </a>

                <a href="statistiques.php" class="action-card">
                    <span class="card-icon" aria-hidden="true">📊</span>
                    <h4>Statistiques</h4>
                    <p>Consulter le bilan collectif et les indicateurs de l'équipe.</p>
                    <span class="card-link">Ouvrir →</span>
                </a>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <p>Gestion Équipe Basket — Espace entraîneur</p>
    </footer>
</body>
</html>