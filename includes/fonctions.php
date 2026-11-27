<?php

declare(strict_types=1);

const LIBELLES_STATUTS = [
    'a_faire' => 'À faire',
    'en_cours' => 'En cours',
    'terminee' => 'Terminée',
];

const LIBELLES_PRIORITES = [
    'basse' => 'Basse',
    'normale' => 'Normale',
    'haute' => 'Haute',
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function chercherUtilisateurParIdentifiant(PDO $pdo, string $identifiant): ?array
{
    $requete = $pdo->prepare(
        'SELECT id, identifiant, mdp_hash
        FROM utilisateur
        WHERE identifiant = :identifiant'
    );
    $requete->execute(['identifiant' => $identifiant]);
    $utilisateur = $requete->fetch();

    return $utilisateur === false ? null : $utilisateur;
}

function ajouterUtilisateur(PDO $pdo, string $identifiant, string $mdpHash): void
{
    $requete = $pdo->prepare(
        'INSERT INTO utilisateur (identifiant, mdp_hash)
        VALUES (:identifiant, :mdp_hash)'
    );
    $requete->execute([
        'identifiant' => $identifiant,
        'mdp_hash' => $mdpHash,
    ]);
}

function obtenirListesUtilisateur(PDO $pdo, int $utilisateurId): array
{
    $requete = $pdo->prepare(
        'SELECT
            l.id,
            l.nom,
            l.date_creation,
            COUNT(t.id) AS nombre_taches,
            COUNT(CASE WHEN t.statut = :statut_termine THEN t.id END) AS taches_terminees
        FROM liste AS l
        LEFT JOIN tache AS t ON t.liste_id = l.id
        WHERE l.utilisateur_id = :utilisateur_id
        GROUP BY l.id, l.nom, l.date_creation
        ORDER BY l.date_creation DESC, l.id DESC'
    );
    $requete->execute([
        'statut_termine' => 'terminee',
        'utilisateur_id' => $utilisateurId,
    ]);

    return $requete->fetchAll();
}

function chercherListeParIdEtUtilisateur(PDO $pdo, int $listeId, int $utilisateurId): ?array
{
    $requete = $pdo->prepare(
        'SELECT id, nom, utilisateur_id, date_creation
        FROM liste
        WHERE id = :liste_id AND utilisateur_id = :utilisateur_id'
    );
    $requete->execute([
        'liste_id' => $listeId,
        'utilisateur_id' => $utilisateurId,
    ]);
    $liste = $requete->fetch();

    return $liste === false ? null : $liste;
}

function obtenirTachesListe(PDO $pdo, int $listeId, int $utilisateurId): array
{
    $requete = $pdo->prepare(
        'SELECT t.id, t.titre, t.description, t.priorite, t.statut, t.echeance, t.date_creation
        FROM tache AS t
        INNER JOIN liste AS l ON l.id = t.liste_id
        WHERE t.liste_id = :liste_id AND l.utilisateur_id = :utilisateur_id
        ORDER BY t.date_creation DESC, t.id DESC'
    );
    $requete->execute([
        'liste_id' => $listeId,
        'utilisateur_id' => $utilisateurId,
    ]);

    return $requete->fetchAll();
}

function utilisateurConnecte(): ?array
{
    $utilisateur = $_SESSION['utilisateur'] ?? null;

    if (
        !is_array($utilisateur)
        || !isset($utilisateur['id'], $utilisateur['identifiant'])
        || !is_int($utilisateur['id'])
        || $utilisateur['id'] < 1
        || !is_string($utilisateur['identifiant'])
    ) {
        return null;
    }

    return [
        'id' => $utilisateur['id'],
        'identifiant' => $utilisateur['identifiant'],
    ];
}

function exigerConnexion(): void
{
    if (utilisateurConnecte() !== null) {
        return;
    }

    ajouterMessage('Connectez-vous pour accéder à cette page.');
    header('Location: connexion.php');
    exit;
}

function ajouterMessage(string $message): void
{
    $_SESSION['message_flash'] = $message;
}

function afficherMessage(): void
{
    $message = $_SESSION['message_flash'] ?? null;
    unset($_SESSION['message_flash']);

    if (!is_string($message)) {
        return;
    }
    ?>
    <p class="flash-message" role="status"><?= e($message) ?></p>
    <?php
}
