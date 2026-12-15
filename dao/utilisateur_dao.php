<?php

// Charge le fichier de connexion à la base de données une seule fois.
// __DIR__ garantit un chemin fiable quel que soit le script qui inclut ce DAO.
require_once __DIR__ . '/../Config/connexion.php';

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
        'SELECT id_utilisateur, identifiant, mdp FROM Utilisateur WHERE identifiant = :identifiant'
    );

    // Exécute la requête en liant la valeur de $identifiant au paramètre nommé.
    $stmt->execute(['identifiant' => $identifiant]);

    // Récupère la première ligne correspondante (ou false si aucun résultat).
    $user = $stmt->fetch();

    // Retourne le tableau utilisateur si trouvé, sinon null (cohérent avec le type de retour ?array).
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
        'INSERT INTO Utilisateur (identifiant, mdp) VALUES (:identifiant, :mdp)'
    );

    // Exécute l'insertion avec l'identifiant et le hash du mot de passe.
    return $stmt->execute([
        'identifiant' => $identifiant,
        'mdp'         => $hash,
    ]);
}