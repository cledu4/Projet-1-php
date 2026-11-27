<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
exigerConnexion();
exigerMethodePost('mes-listes.php');

$utilisateur = utilisateurConnecte();
$listeId = lireId(INPUT_POST, 'liste_id');

if ($listeId === null) {
    ajouterMessage('Opération refusée : liste invalide.', 'erreur');
    rediriger('mes-listes.php');
}

try {
    if (supprimerListe($pdo, $listeId, $utilisateur['id'])) {
        ajouterMessage('Liste supprimée.');
    } else {
        ajouterMessage('Opération refusée : liste introuvable.', 'erreur');
    }
} catch (PDOException $exception) {
    error_log('Suppression de liste impossible : ' . $exception->getMessage());
    ajouterMessage('La suppression de la liste est temporairement impossible.', 'erreur');
}

rediriger('mes-listes.php');
