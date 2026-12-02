<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
exigerConnexion();
exigerMethodePost('mes-listes.php');

$utilisateur = utilisateurConnecte();
$tacheId = lireId(INPUT_POST, 'tache_id');

if ($tacheId === null) {
    afficherIntrouvable();
}

$tache = chercherTacheParIdEtUtilisateur($pdo, $tacheId, $utilisateur['id']);

if ($tache === null) {
    afficherIntrouvable();
}

$listeId = (int) $tache['liste_id'];

try {
    if (supprimerTache($pdo, $tacheId, $utilisateur['id'])) {
        ajouterMessage('Tâche supprimée.');
    } else {
        afficherIntrouvable();
    }
} catch (PDOException $exception) {
    error_log('Suppression de tâche impossible : ' . $exception->getMessage());
    ajouterMessage('La suppression de la tâche est temporairement impossible.', 'erreur');
}

rediriger('liste.php?id=' . $listeId);
