<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
exigerConnexion();
exigerMethodePost('mes-listes.php');

$utilisateur = utilisateurConnecte();
$tacheId = lireId(INPUT_POST, 'tache_id');

if ($tacheId === null) {
    ajouterMessage('Opération refusée : tâche invalide.', 'erreur');
    rediriger('mes-listes.php');
}

$tache = chercherTacheParIdEtUtilisateur($pdo, $tacheId, $utilisateur['id']);

if ($tache === null) {
    ajouterMessage('Opération refusée : tâche introuvable.', 'erreur');
    rediriger('mes-listes.php');
}

$listeId = (int) $tache['liste_id'];

try {
    if (supprimerTache($pdo, $tacheId, $utilisateur['id'])) {
        ajouterMessage('Tâche supprimée.');
    } else {
        ajouterMessage('Opération refusée : tâche introuvable.', 'erreur');
    }
} catch (PDOException $exception) {
    error_log('Suppression de tâche impossible : ' . $exception->getMessage());
    ajouterMessage('La suppression de la tâche est temporairement impossible.', 'erreur');
}

rediriger('liste.php?id=' . $listeId);
