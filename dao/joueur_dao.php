<?php

require_once __DIR__ . '/../Config/Connexion.php';


/**
 * Ajoute un joueur dans la BD
 *
 * @param string $nom            Nom du joueur.
 * @param string $prenom         Prénom du joueur.
 * @param string $num_licence    Numéro de licence du joueur.
 * @param string $date_naissance Date de naissance au format AAAA-MM-JJ.
 * @param float  $taille         Taille du joueur.
 * @param float  $poids          Poids du joueur.
 * @param string $statut         Statut du joueur.
 * @return bool True si l'insertion a réussi, false sinon.
 */
function ajouterJoueur(
    string $nom,
    string $prenom,
    string $num_licence,
    string $date_naissance,
    float $taille,
    float $poids,
    string $statut
): bool {
    $pdo = getPDO();

    $stmt = $pdo->prepare(
        'INSERT INTO joueur (nom, prenom, num_licence, date_naissance, taille, poids, statut)
         VALUES (:nom, :prenom, :num_licence, :date_naissance, :taille, :poids, :statut)'
    );

    $stmt->execute([
        'nom' => $nom,
        'prenom' => $prenom,
        'num_licence' => $num_licence,
        'date_naissance' => $date_naissance,
        'taille' => $taille,
        'poids' => $poids,
        'statut' => $statut,
    ]);

    return $stmt->rowCount() > 0;
}

/**
 * Liste les joueurs triés par nom puis prénom.
 *
 * @return array Liste des joueurs sous forme de tableaux associatifs.
 */
function listerJoueurs(): array
{
    $pdo = getPDO();
    $sql = 'SELECT id_joueur, nom, prenom, num_licence, date_naissance, taille, poids, statut
            FROM joueur
            ORDER BY nom ASC, prenom ASC';
    $stmt = $pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}