<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/dao/joueur_dao.php';

$message = '';
$erreur = '';

$joueurs = listerJoueurs();
$joueursById = [];
foreach ($joueurs ?? [] as $j) {
    if (isset($j['id_joueur'])) {
        $joueursById[(int) $j['id_joueur']] = $j;
    }
}

if (!isset($_SESSION['joueurs_selectionnes']) || !is_array($_SESSION['joueurs_selectionnes'])) {
    $_SESSION['joueurs_selectionnes'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action_selection'])) {
        if ($_POST['action_selection'] === 'vider_selection') {
            $_SESSION['joueurs_selectionnes'] = [];
        } elseif ($_POST['action_selection'] === 'enregistrer_selection') {
            $idsChoisis = [];
            foreach ($_POST['joueurs_ids'] ?? [] as $idRaw) {
                $id = (int) $idRaw;
                if (isset($joueursById[$id]) && !in_array($id, $idsChoisis, true)) {
                    $idsChoisis[] = $id;
                }
            }
            $_SESSION['joueurs_selectionnes'] = $idsChoisis;
        }

        header('Location: indexjoueur.php?selection=ok#selection-joueurs');
        exit;
    }

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $num_licence = trim($_POST['num_licence'] ?? '');
    $date_naissance = trim($_POST['date_naissance'] ?? '');
    $taille_raw = str_replace(',', '.', trim($_POST['taille'] ?? ''));
    $poids_raw = str_replace(',', '.', trim($_POST['poids'] ?? ''));
    $statut = trim($_POST['statut'] ?? '');

    if (
        $nom === '' ||
        $prenom === '' ||
        $num_licence === '' ||
        $date_naissance === '' ||
        !is_numeric($taille_raw) ||
        !is_numeric($poids_raw) ||
        $statut === ''
    ) {
        $erreur = 'Merci de remplir correctement tous les champs.';
    } else {
        try {
            $ok = ajouterJoueur(
                $nom,
                $prenom,
                $num_licence,
                $date_naissance,
                (float) $taille_raw,
                (float) $poids_raw,
                $statut
            );

            if ($ok) {
                header('Location: indexjoueur.php?ajout=ok');
                exit;
            }
            $erreur = "L'ajout du joueur a échoué.";
        } catch (PDOException $e) {
            $erreur = 'Erreur base de données : vérifiez notamment que le numéro de licence est unique.';
        }
    }
}

if (isset($_GET['ajout']) && $_GET['ajout'] === 'ok') {
    $message = 'Joueur ajouté avec succès.';
}

$selectionActuelle = array_values(array_filter(
    $_SESSION['joueurs_selectionnes'],
    fn($id) => isset($joueursById[(int) $id])
));

function badgeStatutClass(string $statut): string
{
    return match ($statut) {
        'Actif' => 'badge badge-actif',
        'Blessé' => 'badge badge-blesse',
        'Suspendu' => 'badge badge-suspendu',
        'Absent' => 'badge badge-absent',
        default => 'badge',
    };
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des joueurs — Gestion Équipe Basket</title>
    <link rel="stylesheet" href="pageCSS/StyleAuth.css">
    <link rel="stylesheet" href="pageCSS/stylejoueur.css">
</head>
<body>
    <header class="auth-topbar">
        <div class="auth-topbar-inner">
            <span class="brand-badge" aria-hidden="true">🏀</span>
            <span class="auth-topbar-title">Gestion Équipe Basket</span>
        </div>
    </header>

    <main class="auth-wrapper">
        <section class="auth-card app-card">
            <div class="auth-header">
                <p class="eyebrow">Effectif</p>
                <h1>Liste des joueurs</h1>
                <p class="auth-subtitle">Consultez, sélectionnez et ajoutez des joueurs à l'équipe.</p>
            </div>

            <div class="auth-body">
                <?php if ($message !== ''): ?>
                    <div class="alert alert-success" role="status">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <?php if ($erreur !== ''): ?>
                    <div class="alert alert-error" role="alert">
                        <?php echo htmlspecialchars($erreur); ?>
                    </div>
                <?php endif; ?>

                <section id="selection-joueurs" class="selection-box" aria-label="Sélection manuelle des joueurs">
                    <div class="app-toolbar">
                        <h2 class="app-section-title">
                            Effectif enregistré (<?php echo count($selectionActuelle); ?> sélectionné<?php echo count($selectionActuelle) > 1 ? 's' : ''; ?>)
                        </h2>
                        <div class="toolbar-actions">
                            <?php if (!empty($selectionActuelle)): ?>
                                <form method="post" action="indexjoueur.php" class="inline-form">
                                    <input type="hidden" name="action_selection" value="vider_selection">
                                    <button type="submit" class="btn-secondary-link">Tout décocher</button>
                                </form>
                            <?php endif; ?>
                            <a class="btn-secondary-link" href="#ajout-joueur">+ Ajouter un joueur</a>
                        </div>
                    </div>

                    <?php if (isset($_GET['selection']) && $_GET['selection'] === 'ok'): ?>
                        <div class="alert alert-success" role="status">Sélection mise à jour.</div>
                    <?php endif; ?>

                    <?php if (empty($joueursById)): ?>
                        <p>Aucun joueur enregistré pour le moment.</p>
                    <?php else: ?>
                        <form method="post" action="indexjoueur.php">
                            <div class="table-wrapper">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Choisir</th>
                                            <th>Nom</th>
                                            <th>Prénom</th>
                                            <th>Date de naissance</th>
                                            <th>Licence</th>
                                            <th>Taille</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($joueursById as $id => $joueur): ?>
                                            <?php $checked = in_array($id, $selectionActuelle, true) ? 'checked' : ''; ?>
                                            <tr>
                                                <td>
                                                    <input type="checkbox" name="joueurs_ids[]" value="<?php echo $id; ?>" <?php echo $checked; ?>>
                                                </td>
                                                <td><?php echo htmlspecialchars($joueur['nom']); ?></td>
                                                <td><?php echo htmlspecialchars($joueur['prenom']); ?></td>
                                                <td><?php echo htmlspecialchars($joueur['date_naissance']); ?></td>
                                                <td><?php echo htmlspecialchars($joueur['num_licence'] ?? ''); ?></td>
                                                <td><?php echo htmlspecialchars((string) ($joueur['taille'] ?? '')); ?> cm</td>
                                                <td>
                                                    <span class="<?php echo htmlspecialchars(badgeStatutClass((string) ($joueur['statut'] ?? ''))); ?>">
                                                        <?php echo htmlspecialchars($joueur['statut'] ?? ''); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="form-actions">
                                <button type="submit" name="action_selection" value="enregistrer_selection" class="btn-primary">
                                    Enregistrer la sélection
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                </section>

                <hr class="app-divider">

                <section id="ajout-joueur" aria-labelledby="titre-ajout-joueur">
                    <h2 id="titre-ajout-joueur" class="app-section-title">Ajouter un joueur</h2>

                    <form method="post" action="indexjoueur.php">
                        <div class="form-grid">
                            <div class="form-field">
                                <label for="nom">Nom</label>
                                <input type="text" id="nom" name="nom" maxlength="50" required>
                            </div>

                            <div class="form-field">
                                <label for="prenom">Prénom</label>
                                <input type="text" id="prenom" name="prenom" maxlength="50" required>
                            </div>

                            <div class="form-field">
                                <label for="num_licence">Numéro de licence</label>
                                <input type="text" id="num_licence" name="num_licence" maxlength="50" required>
                            </div>

                            <div class="form-field">
                                <label for="date_naissance">Date de naissance</label>
                                <input type="date" id="date_naissance" name="date_naissance" required>
                            </div>

                            <div class="form-field">
                                <label for="taille">Taille (cm)</label>
                                <input type="number" id="taille" name="taille" step="1" min="100" max="260" required>
                            </div>

                            <div class="form-field">
                                <label for="poids">Poids (kg)</label>
                                <input type="number" id="poids" name="poids" step="0.1" min="30" max="200" required>
                            </div>

                            <div class="form-field form-field-full">
                                <label for="statut">Statut</label>
                                <select id="statut" name="statut" required>
                                    <option value="">-- Choisir --</option>
                                    <option value="Actif">Actif</option>
                                    <option value="Blessé">Blessé</option>
                                    <option value="Suspendu">Suspendu</option>
                                    <option value="Absent">Absent</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-actions">
                            <a class="btn-secondary-link" href="index.php">Retour à l'accueil</a>
                            <button type="submit" class="btn-primary">Ajouter le joueur</button>
                        </div>
                    </form>
                </section>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <p>Gestion Équipe Basket — Espace entraîneur</p>
    </footer>
</body>
</html>