<?php

// Charge le fichier de connexion à la base de données une seule fois.
// __DIR__ garantit un chemin fiable quel que soit le script qui inclut ce DAO.
require_once __DIR__ . '/../Config/Connexion.php';

/**
 * Recherche un utilisateur en base à partir de son identifiant.
 *
 * @param string $identifiant Identifiant saisi lors de la connexion ou de l'inscription.
 * @return array|null Tableau associatif de l'utilisateur trouvé, ou null s'il n'existe pas.
 */
function trouverUtilisateurParIdentifiant(string $identifiant): ?array
{
    // Récupère l'instance PDO configurée pour la base basket_coach.
    $pdo = getPDO();

    // Prépare la requête avec un paramètre nommé (:identifiant) pour éviter l'injection SQL.
    $stmt = $pdo->prepare(
        'SELECT id_utilisateur, identifiant, mdp FROM utilisateur WHERE identifiant = :identifiant'
    );

    // Exécute la requête en liant la valeur de $identifiant au paramètre nommé.
    $stmt->execute(['identifiant' => $identifiant]);

    // Récupère la première ligne correspondante (ou false si aucun résultat).
    $user = $stmt->fetch();

    // Renvoie $user s'il est considéré comme vrai (parce que fetch renvoie un boolean) sinon renvie null
    return $user ?: null;
}

/**
 * Crée un nouvel utilisateur avec un mot de passe sécurisé.
 *
 * @param string $identifiant Identifiant unique de l'utilisateur.
 * @param string $mdpClair    Mot de passe en clair saisi par l'utilisateur.
 * @return bool True si l'insertion a réussi, false sinon.
 */
function creerUtilisateur(string $identifiant, string $mdpClair): bool
{
    // Récupère la connexion PDO.
    $pdo = getPDO();

    // Hache le mot de passe avec l'algorithme recommandé par défaut (jamais stocker en clair).
    $hash = password_hash($mdpClair, PASSWORD_DEFAULT);

    // Prépare l'insertion dans la table Utilisateur avec des paramètres nommés.
    $stmt = $pdo->prepare(
        'INSERT INTO utilisateur (identifiant, mdp) VALUES (:identifiant, :mdp)'
    );

    // Exécute l'insertion avec l'identifiant et le hash du mot de passe.
    return $stmt->execute([
        'identifiant' => $identifiant,
        'mdp'         => $hash,
    ]);
}

/**
 * Supprime un utilisateur
 *
 * @param string $identifiant Identifiant unique de l'utilisateur.
 * @return bool True si au moins une ligne a été supprimée, false sinon.
 */
function supprimerUtilisateur(string $identifiant): bool {
    $pdo = getPDO();

    $stmt = $pdo->prepare( 'DELETE FROM utilisateur WHERE identifiant = :identifiant');

    $stmt->execute([
        'identifiant' => $identifiant
    ]);
    return $stmt->rowCount() > 0;
}

/**
 * Modifie le mot de passe de l'utilisateur
 *
 * @param string $identifiant Identifiant unique de l'utilisateur.
 * @param string $nouveauMdp le mot de passe qui va remplacer le mdp actuel.
 * @return bool True si au moins une ligne a été modfié, false sinon.
 */
function modifierMotDePasse(string $identifiant,String $nouveauMdp): bool {

    $pdo = getPDO();

    $hash = password_hash($nouveauMdp, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare('UPDATE utilisateur SET mdp = :nouveauMdp WHERE identifiant = :identifiant');

    $stmt->execute([
        'identifiant' => $identifiant,
        'nouveauMdp' => $hash
    ]);
    return $stmt->rowCount() > 0;

}