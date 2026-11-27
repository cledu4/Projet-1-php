<?php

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
